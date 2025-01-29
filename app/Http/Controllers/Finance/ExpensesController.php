<?php

namespace App\Http\Controllers\Finance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Finance;
use Carbon\Carbon;

class ExpensesController extends Controller
{

    public function index()
    {
        // Retrieve finances with category 'expenses', paginate with 10 records per page
        $expenses = Finance::where('category', 'expenses')->paginate(10);
    
        // Pass the expenses data to the view
        return view('finances.expenses.index', compact('expenses'));
    }
    

    public function store(Request $request)
    {
        // Validate the incoming data
        $request->validate([
            'amount' => 'required|numeric',
            'note' => 'required|string|max:255',
            'category' => 'required|string|in:food,gas,rent,office_supplies,other',
        ]);

        // Create a new finance record
        $finance = new Finance();
        $finance->batch_date = Carbon::now()->format('Ymd');
        $finance->amount = $request->input('amount');
        $finance->category = 'expenses';
        $finance->sub_category = $request->input('category');
        $finance->note = $request->input('note');
        $finance->save();

        // Redirect back with success message
        return redirect()->back()->with('success', 'Expense added successfully!');
    }

    public function destroy($id)
    {
        // Find the expense by ID
        $expense = Finance::findOrFail($id);
    
        // Delete the expense
        $expense->delete();
    
        // Redirect back with success message
        return redirect()->back()->with('success', 'Expense deleted successfully!');

    }
    
    public function update(Request $request)
    {
        // Validate incoming data
        $request->validate([
            'amount' => 'required|numeric',
            'note' => 'required|string|max:255',
            'category' => 'required|string|in:food,gas,rent,office_supplies,other',
        ]);
    
        // Find the expense by ID and update it
        $expense = Finance::findOrFail($request->expense_id);
        $expense->amount = $request->amount;
        $expense->note = $request->note;
        $expense->sub_category = $request->category;
        $expense->save();
    
        // Redirect back with success message
        return redirect()->back()->with('success', 'Expense updated successfully!');
    }
    
}