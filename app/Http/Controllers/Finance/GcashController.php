<?php

namespace App\Http\Controllers\Finance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Finance;
use App\Models\GeneralTracker;
use Carbon\Carbon;

class GcashController extends Controller
{


    public function index()
    {
        // Get all gcash records from the general_tracker
        $gcashStatus = GeneralTracker::where('type', 'gcash')->get();
    
        // Get all finance records with category 'gcash'
        $gcash = Finance::where('category', 'gcash')->orderBy('id', 'desc')->paginate(10);
        
        return view('finances.gcash.index', compact('gcash', 'gcashStatus'));
    }
    
    

    public function store(Request $request)
    {

        $enteredAmount = $request->input('amount');
        
        // Create a new finance record
        $finance = new Finance();
        $finance->batch_date = Carbon::now()->format('Ymd');
        $finance->amount = $enteredAmount; // The entered amount, which includes the charge
        $finance->category = 'gcash';
        $finance->type = $request->type == 'load' ? 'in' : $request->inout;
        $finance->sub_category = $request->input('accnt');
        $finance->note = $request->input('ref');
        $finance->stocks_updated = ($request->type == 'gcash') ? 0 : 1;
        $finance->save();
        
        // Update the general_tracker based on the type
        $flag = $request->input('accnt');
        
        $generalTracker = GeneralTracker::where('type', 'gcash')->where('flag', $flag)->first();
        
        if ($generalTracker) {
            // If type is 'in', subtract the actual amount (after charge) from the general_tracker
            if ($request->inout == 'in') {
                $charge = ceil($enteredAmount / 2010) * 10;
                $actualAmount = $enteredAmount - $charge;
                $generalTracker->amount -= $actualAmount;
            }
            // If type is 'out', add the actual amount (after charge) to the general_tracker
            else if ($request->inout == 'out') {
                $charge = ceil($enteredAmount / 1990) * 10;
                $actualAmount = $enteredAmount + $charge;
                $generalTracker->amount += $actualAmount;
            }
            
            $generalTracker->save();
        }
        
        // Redirect back with success message
        return redirect()->back()->with('success', 'Gcash added successfully!');
    }
    

    public function destroy($id)
    {
        // Find the finance record by ID
        $finance = Finance::findOrFail($id);
    
        // Get the entered amount and apply the charge logic
        $enteredAmount = $finance->amount;
        $charge = ceil($enteredAmount / 2010) * 10;
        // $actualAmount = $enteredAmount - $charge; // The actual amount after the charge
    
        // Get the flag (account number)
        $flag = $finance->sub_category;
    
        // Update the general_tracker based on the type of deletion
        $generalTracker = GeneralTracker::where('type', 'gcash')->where('flag', $flag)->first();
    
        if ($generalTracker) {
            // If type was 'in', add the actual amount (after charge) back to the general_tracker
            if ($finance->type == 'in') {
                $charge = ceil($enteredAmount / 2010) * 10;
                $actualAmount = $enteredAmount - $charge;
                $generalTracker->amount -= $actualAmount;
            }
            // If type was 'out', subtract the actual amount (after charge) from the general_tracker
            else if ($finance->type == 'out') {
                $charge = ceil($enteredAmount / 1990) * 10;
                $actualAmount = $enteredAmount + $charge;
                $generalTracker->amount -= $actualAmount;
            }
    
            $generalTracker->save();
        }
    
        // Delete the finance record
        $finance->delete();
    
        // Redirect back with success message
        return redirect()->back()->with('success', 'Gcash Transaction deleted successfully!');
    }
    
    
    
    public function update(Request $request)
    {

        // Find the expense by ID and update it
        $finance = Finance::findOrFail($request->gcash_id);
        $finance->amount = $request->amount;
        $finance->category = 'gcash';
        $finance->type = $request->type == 'load' ? 'in' : $request->inout;
        $finance->sub_category = $request->input('accnt');
        $finance->note = $request->input('note');
        $finance->stocks_updated = ($request->type == 'gcash') ? 0 : 1;
        $finance->save();
    
        // Redirect back with success message
        return redirect()->back()->with('success', 'Gcash Transaction updated successfully!');
    }
    
}