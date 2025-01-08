<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Finance;
use App\Models\Supplier;
use Carbon\Carbon;


class FinanceController extends Controller
{

    public function index(){

        return view('finances.index');

    }

    public function deliveries(){

        $finances = Finance::with('supplier')->paginate(10);
        $suppliers = Supplier::all();
        return view('finances.deliveries', compact('finances', 'suppliers'));

    }

    public function deliveries_store(Request $request){

        $request->validate([
            'amount' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);
    
        // Save the data to the finances table
        Finance::create([
            'amount' => $request->amount,
            'type' => 'out', // Default to 'out'
            'category' => 'deliveries', // Default to 'deliveries'
            'batch_date' => Carbon::now()->format('Ymd'),
            'supplier_id' => $request->supplier_id,
        ]);
    
        return redirect()->back()->with('success', 'Delivery added successfully!');

    }

}