<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\GroceryTransaction;
use App\Models\GroceryTransactionItem;
use App\Models\CashOnhand;
use App\Getters\Tags;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;



class TagController extends Controller
{

    protected $tags;

    public function __construct(Tags $tags)
    {
        $this->tags = $tags;
    }

    public function index(Request $request){

        $transactions = [];
        $grandTotal = 0;

        if ($request->isMethod('post')) {

            $dataType = $request->input('dataType'); 
            $transactions = GroceryTransaction::where('status', $dataType)->get();
            $grandTotal = $transactions->sum('total');

            // Format the batch_date
            foreach ($transactions as $transaction) {
                $transaction->batch_date = Carbon::parse($transaction->batch_date)->format('F j, Y'); 
                $transaction->total = number_format($transaction->total, 2);
            }

        }

        return view('tag.index',[
            'tags' => $this->tags->allowedChanges(),
            'transactions' => $transactions,
            'grandTotal' => $grandTotal
        ]);

    }

    // Method to fetch transaction details
    public function getTransactionDetails($transactionId)
    {
        // Fetch items related to the transaction ID
        $transactionItems = GroceryTransactionItem::where('transaction_id', $transactionId)->get();

        return response()->json($transactionItems);
    }

    // Method to mark a transaction as paid
    public function markAsPaid($transactionId)
    {
        // Find the transaction by ID
        $transaction = GroceryTransaction::find($transactionId);

        // Check if the transaction exists
        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found.'], 404);
        }

        if($transaction->status == 'jojo' || $transaction->status == 'len'){

            $user = Auth::user();

            $role = $user->role; // Access the role attribute

            if ($role !== 'super admin') {
                return response()->json(['message' => 'Unauthorized'], 403); // Prevent data manipulation for non-admin users
            }
            
        }
        
        // Update the status to 'paid'

        $transaction->status = 'paid';

        CashOnhand::create([
            'amount' => $transaction->total,
            'from' => 'sales',
            'batch_date' => Carbon::now()->format('Ymd')
        ]);

        $transaction->save();

        // Return a success response
        return response()->json(['message' => 'Transaction marked as paid successfully.'], 200);
    }

    public function markAllAsPaid(Request $request)
    {
        $user = Auth::user();
        $dataType = $request->dataType;

        if ($dataType !== 'cafe' && $user->role !== 'super admin') {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $query = GroceryTransaction::where('status', $dataType);

        $grandTotal = $query->sum('total');
        $query->update(['status' => 'paid']);

        CashOnhand::create([
            'amount' => $grandTotal,
            'from' => 'sales',
            'batch_date' => Carbon::now()->format('Ymd')
        ]);

        return response()->json([
            'message' => 'All transactions marked as paid successfully.',
            'grandTotal' => $grandTotal
        ], 200);
    }

}