<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Finance;
use Carbon\Carbon;

class CashFlowController extends Controller
{
    public function index()
    {
        $cash = Finance::whereIn('category', ['laundry sales', 'online shop', 'others'])
            ->orderBy('id', 'desc')
            ->paginate(10);
        
        return view('finances.cashFlow.index', compact('cash'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|in:laundry sales,online shop,others',
            'amount' => 'required|numeric|min:0',
            'note' => 'nullable|string|max:255',
            'type' => 'required|in:in,out'
        ]);
    
        $finance = new Finance();
        $finance->category = $request->category;
        $finance->amount = $request->amount;
        $finance->note = $request->note;
        $finance->type = $request->type;
        $finance->batch_date = Carbon::now()->format('Ymd');
        $finance->save();
    
        return redirect()->back()->with('success', 'Cash flow entry added successfully');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:finances,id',
            'category' => 'required|in:laundry sales,online shop,others',
            'amount' => 'required|numeric|min:0',
            'note' => 'nullable|string|max:255',
            'type' => 'required|in:in,out'
        ]);

        $finance = Finance::findOrFail($request->id);
        $finance->category = $request->category;
        $finance->amount = $request->amount;
        $finance->note = $request->note;
        $finance->type = $request->type;
        $finance->save();

        return redirect()->back()->with('success', 'Cash flow entry updated successfully');
    }

    public function delete($id)
    {
        $finance = Finance::findOrFail($id);
        $finance->delete();

        return redirect()->back()->with('success', 'Cash flow entry deleted successfully');
    }
}