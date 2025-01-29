<?php

namespace App\Http\Controllers\Finance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Finance;
use Carbon\Carbon;

class GcashController extends Controller
{

    public function index()
    {

        $gcash = Finance::where('category', 'gcash')->paginate(10);
    
        return view('finances.gcash.index', compact('gcash'));
    }
    

    public function store(Request $request)
    {
        // Create a new finance record
        $finance = new Finance();
        $finance->batch_date = Carbon::now()->format('Ymd');
        $finance->amount = $request->input('amount');
        $finance->category = 'gcash';
        $finance->type = $request->type == 'load' ? 'in' : $request->inout;
        $finance->sub_category = $request->input('accnt');
        $finance->note = $request->input('ref');
        $finance->stocks_updated = ($request->type == 'gcash') ? 0 : 1;
        $finance->save();

        // Redirect back with success message
        return redirect()->back()->with('success', 'Gcash added successfully!');
    }

    public function destroy($id)
    {
        // Find the expense by ID
        $expense = Finance::findOrFail($id);
    
        // Delete the expense
        $expense->delete();
    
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