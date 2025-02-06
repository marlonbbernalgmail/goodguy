<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\LaundryCustomer;
use App\Models\LaundryList;
use App\Models\LaundrySupplies;
use App\Models\LaundryPayment;
use Illuminate\Support\Facades\DB;
use LPrice;
use Carbon\Carbon;


class laundry2Controller extends Controller
{

    public function index(Request $request)
    {
        return view('laundry.index');
    }

    public function reports(Request $request)
    {
        return view('laundry.reports');
    }

    public function reports_dailySales(Request $request)
    {
        // Query 1: Totals from laundry_lists grouped by batch_date
        $laundryTotals = LaundryList::selectRaw('
                batch_date, 
                SUM(wash) as total_wash, 
                SUM(dry) as total_dry, 
                SUM(fold) as total_fold
            ')
            ->groupBy('batch_date')
            ->orderBy('batch_date', 'desc')
            ->get()
            ->keyBy('batch_date'); // Key by batch_date for easier lookup
    
        // Query 2: Totals from laundry_payments grouped by batch_date
        $paymentTotals = LaundryPayment::selectRaw('
                batch_date, 
                SUM(amount) as total_payments
            ')
            ->groupBy('batch_date')
            ->orderBy('batch_date', 'desc')
            ->get()
            ->keyBy('batch_date'); // Key by batch_date for easier lookup
    
        // Combine unique batch_dates from both datasets
        $allBatchDates = $laundryTotals->keys()->merge($paymentTotals->keys())->unique()->sortDesc();
    
        // Map over the combined batch_dates to calculate totals
        $totals = $allBatchDates->map(function ($batchDate) use ($laundryTotals, $paymentTotals) {
            $laundry = $laundryTotals->get($batchDate);
            $payment = $paymentTotals->get($batchDate);
    
            return [
                'batch_date' => $batchDate,
                'total_wash' => $laundry->total_wash ?? 0,
                'total_dry' => $laundry->total_dry ?? 0,
                'total_fold' => $laundry->total_fold ?? 0,
                'total_list_amount' => $laundry->total_list_amount ?? 0,
                'total_payments' => $payment->total_payments ?? 0,
            ];
        });
    
        // Paginate the results (manually for arrays)
        $currentPage = request()->get('page', 1);
        $perPage = 10;
        $paginatedTotals = new \Illuminate\Pagination\LengthAwarePaginator(
            $totals->slice(($currentPage - 1) * $perPage, $perPage),
            $totals->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url()]
        );
    
        return view('laundry.dailySales', ['totals' => $paginatedTotals]);
    }

    public function drop(Request $request)
    {

        // Validate the request
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
        ]);

        // Clean the input by trimming spaces and converting to lowercase for comparison
        $cleanedName = strtolower(trim($validated['customer_name']));

        // Find or create the customer using case-insensitive and space-trimmed matching
        $customer = LaundryCustomer::whereRaw('LOWER(TRIM(name)) = ?', [$cleanedName])
            ->first();

        if (!$customer) {
            // If no customer exists, create a new one
            $customer = LaundryCustomer::create([
                'name' => $validated['customer_name'], // Use the exact name as input
            ]);
        }

        // Create a new laundry_list entry using the customer ID
        $laundryList = LaundryList::create([
            'customer_id' => $customer->id,
            'batch_date' => now()->format('Ymd'), // Use current date as batch date
            'wash' => 0, // Default values for a new entry
            'dry' => 0,
            'fold' => 0,
            'detergent' => 0,
            'fabcon' => 0,
            'bleach' => 0,
            'plastic' => 0,
            'extra_dry' => 0,
            'total' => 0,
            'is_picked_up' => 'false',
            'status' => 'pending',
            'is_paid' => 'false',
            'amount_received' => null,
            'notes' => null,
        ]);

        // Redirect to the single list page for modification
        return redirect(url("/laundry/list/{$laundryList->id}"));
    }

    public function list($id)
    {

        // Retrieve the laundry list by its ID
        $laundryList = LaundryList::with('customer')->find($id);

        if(!$laundryList){
            return redirect(url("/laundry/pending"));
        }

        if($laundryList->status == 'ready for pick up'){
            return redirect(url("/laundry/pickup/{$laundryList->id}"));
        }

        // Pass the data to the view
        return view('laundry.list', compact('laundryList'));
    }

    public function updateList(Request $request, $id)
    {
        // Validate the incoming request
        $validated = $request->validate([
            'wash' => 'sometimes|integer|min:0',
            'dry' => 'sometimes|integer|min:0',
            'fold' => 'sometimes|integer|min:0',
            'detergent' => 'sometimes|integer|min:0',
            'fabcon' => 'sometimes|integer|min:0',
            'bleach' => 'sometimes|integer|min:0',
            'plastic' => 'sometimes|integer|min:0',
            'extra_dry' => 'sometimes|integer|min:0',
        ]);

        // Define prices for each item
        $prices = [
            'wash' => LPrice::WASH,       // Price per wash
            'dry' => LPrice::DRY,        // Price per dry
            'fold' => LPrice::FOLD,       // Price per fold
            'detergent' => LPrice::DETERGENT,  // Price per detergent
            'fabcon' => LPrice::FABCON,     // Price per fabcon
            'bleach' => LPrice::BLEACH,     // Price per bleach
            'plastic' => LPrice::PLASTIC,    // Price per plastic
            'extra_dry' => LPrice::EXTRA_DRY  // Price per extra dry
        ];


        // Find the laundry list
        $laundryList = LaundryList::findOrFail($id);

        // Update the individual fields if present in the request
        $laundryList->fill($validated);

        // Calculate the total dynamically
        $total = 0;
        foreach ($prices as $field => $price) {
            $total += ($laundryList->{$field} ?? 0) * $price;
        }

        // Update the total field
        $laundryList->total = $total;

        // Save the updated laundry list
        $laundryList->save();

        return response()->json([
            'message' => 'Laundry list updated successfully!',
            'total' => $laundryList->total,
        ]);
    }

    public function pickups()
    {

        $forPickUpLists = LaundryList::with('customer')
            ->where('status', 'ready for pick up')
            ->paginate(10); // Add pagination

        return view('laundry.pickup', compact('forPickUpLists'));
    }

    public function pickup($id)
    {

        $list = LaundryList::with('customer')->find($id);

        if(!$list){
            return redirect(url("/laundry/pickups"));
        }

        return view('laundry.pick', compact('list'));
    }

    public function updateStatus(Request $request, $id)
    {

        // Fetch the laundry list
        $laundryList = LaundryList::findOrFail($id);
    
        // Validate the payment amount
        $request->validate([
            'amount' => 'numeric|min:0',
        ]);

        $paymentAmount = $request->input('amount');

        // Log the payment into the daily payments table
        LaundryPayment::create([
            'list_id' => $id,
            'amount' => $paymentAmount,
            'batch_date' => Carbon::now()->format('Ymd'), // YYYYMMDD format
        ]);    

        // Update the amount received
        $laundryList->amount_received += $paymentAmount;
        // Check  if fully paid
        if ($laundryList->amount_received >= $laundryList->total) {
            $laundryList->is_paid = 'true';
            $laundryList->status = 'picked up';
        } else {
            $laundryList->is_paid = 'false';
        }
    
        // Save the updates
        $laundryList->save();
    
        // Provide feedback to the user
        if ($laundryList->is_paid === 'true') {
           return redirect(url('laundry/pickups'));
        } else {
            return redirect()->back()->with('error', 'Bill should be fully paid before pick up!');
        }

    }
    
    public function updateStatusPendingOngoing($id)
    {
        // Fetch the laundry list
        $laundryList = LaundryList::findOrFail($id);
    
        // Update status based on the current value
        if ($laundryList->status === 'pending') {
            $laundryList->status = 'ongoing';
        } elseif ($laundryList->status === 'ongoing') {
            $laundryList->status = 'ready for pick up';
        } else {
            return redirect()->back()->with('error', 'Status cannot be updated further!');
        }
    
        // Save the updated status
        $laundryList->save();
    
        // Provide feedback
        return redirect()->back()->with('success', 'Laundry status updated successfully!');
    }
    


    public function tasks(Request $request)
    {

        $counts = LaundryList::selectRaw("
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN status = 'ongoing' THEN 1 ELSE 0 END) as ongoing_count,
                    SUM(CASE WHEN status = 'ready for pick up' THEN 1 ELSE 0 END) as ready_for_pickup_count
                ")->first();

        return view('laundry.tasks', compact('counts'));
    }

    public function pay(Request $request, $id)
    {
        // Validate the payment amount
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);
    
        // Fetch the laundry list
        $laundryList = LaundryList::findOrFail($id);
    
        // Update the payment details
        $laundryList->amount_received += $request->input('amount'); // Add to existing amount received
        if ($laundryList->amount_received >= $laundryList->total) {
            $laundryList->is_paid = 'true'; // Mark as paid if the full amount is received
        }

        LaundryPayment::create([
            'list_id' => $id,
            'amount' => $request->input('amount'),
            'batch_date' => Carbon::now()->format('Ymd')                
        ]);

        $laundryList->save();
    
        // Redirect with a success message
        return redirect()->back()->with('success', 'Payment successful!');
    }
       
    public function pending()
    {
        $lists = LaundryList::with('customer')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->paginate(10); // Adjust pagination as needed

        $status = 'Pending';
    
        return view('laundry.pending', compact('lists', 'status'));
    }

    public function ongoing()
    {
        $lists = LaundryList::with('customer')
            ->where('status', 'ongoing')
            ->orderBy('created_at', 'asc')
            ->paginate(10); // Adjust pagination as needed

        $status = 'Ongoing';
    
        return view('laundry.pending', compact('lists', 'status'));
    }
    
    public function admin(Request $request){

        return view('laundry.admin');

    }

    public function admin_tags()
    {

        $forPickUpLists = LaundryList::with('customer')
            ->where('status', 'ready for pick up')
            ->paginate(10); // Add pagination

        return view('laundry.admin_tags', compact('forPickUpLists'));
    }

    public function adminTagList(Request $request, $id)
    {
        $request->validate([
            'tag' => 'required|in:void,inhouse',
        ]);
    
        $laundryList = LaundryList::findOrFail($id);
        $laundryList->status = $request->input('tag');
        $laundryList->save();
    
        return response()->json(['message' => "List tagged as '{$request->input('tag')}' successfully!"]);
    }
    
    public function adminDeleteList($id)
    {
        $laundryList = LaundryList::findOrFail($id);
        $laundryList->delete();
    
        return response()->json(['message' => 'List deleted successfully!']);
    }
       
    public function adminEdits()
    {

        $lists = LaundryList::with(['customer'])
            ->withSum('payments', 'amount')
            ->orderBy('id', 'desc')
            ->paginate(10); // Add pagination

        return view('laundry.adminEdits', compact('lists'));
    }

    public function adminEdit($id)
    {
        $list = LaundryList::with('customer')->findOrFail($id);

        return view('laundry.adminEdit', compact('list'));
    }

    public function adminReceived($id)
    {
        $payments = LaundryPayment::where('list_id', $id)      
                    ->get();
        return view('laundry.adminPaymentEdit', compact('payments'));
    }  
    
    public function adminUpdatePayment(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);
    
        $payment = LaundryPayment::findOrFail($id);
        $payment->amount = $request->input('amount');
        $payment->save();
    
        return response()->json(['success' => true, 'message' => 'Payment updated successfully!']);
    }
    
    public function adminDeletePayment($id)
    {
        $payment = LaundryPayment::findOrFail($id);
        $payment->delete();
    
        return response()->json(['success' => true, 'message' => 'Payment deleted successfully!']);
    }

    public function adminDeletePayment2($id)
    {
        $payment = LaundryPayment::findOrFail($id);
        $payment->delete();
    
        return redirect()->back()->with('success', 'Payment deleted successfully!');

    }

    public function taskDoneToday(){


        // Fetch tasks for today and include customer name
        $tasks = LaundryList::with('customer')
                            ->whereDate('task_done_at', Carbon::today())
                            ->get(['task_done_at', 'wash', 'dry', 'fold', 'customer_id']);

        // Calculate totals
        $totals = [
            'wash' => $tasks->sum('wash'),
            'dry' => $tasks->sum('dry'),
            'fold' => $tasks->sum('fold'),
        ];
    
        return view('laundry.taskDoneToday', compact('tasks', 'totals'));

    }

    public function adminDelete($id){

        $laundryList = LaundryList::findOrFail($id);

        // Optionally handle related records, e.g., payments
        $laundryList->payments()->delete(); // Assuming there's a `payments` relationship
    
        $laundryList->delete();
    
        return redirect()->back()->with('success', 'Record deleted successfully.');

    }

    public function tasksDoneDaily()
    {
        $tasks = LaundryList::selectRaw('DATE(task_done_at) as task_date, SUM(wash) as total_wash, SUM(dry) as total_dry, SUM(fold) as total_fold')
            ->whereNotNull('task_done_at') // Ensure task_done_at is not null
            ->groupBy('task_date')
            ->orderBy('task_date', 'desc')
            ->paginate(10); // Paginate results with 10 records per page
    
        return view('laundry.taskDoneDaily', compact('tasks'));
    }
    
    public function salesByDate($date){

        // Fetch payment details for the given batch date
        $payments = LaundryPayment::where('batch_date', $date)
            ->with('laundryList.customer') // Include related laundry list and customer details
            ->get();

        // Calculate the total payments received
        $totalPayments = $payments->sum('amount');

        $date = Carbon::createFromFormat('Ymd', $date)->format('F j, Y');

        return view('laundry.salesByDate', compact('payments', 'totalPayments', 'date'));

    }

    public function tagAs( Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:inhouse,void,picked up',
        ]);
    
        $status = $request->input('status');

        $laundryList = LaundryList::findOrFail($id);
        $laundryList->status = $status;

        if($status == 'picked up'){
            $laundryList->is_picked_up = 'true';
            $laundryList->amount_received = $laundryList->total;
        }

        $laundryList->notes = 'Tagged as ' . $status;
        
        $laundryList->save();
    
        return redirect('/laundry/pickups')->with('success', "List tagged as '{$request->input('tag')}' successfully!");
    }


}
