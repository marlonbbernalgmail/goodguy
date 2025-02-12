<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GroceryTransaction;
use Carbon\Carbon;
use App\Models\DailyCashTracker;
use App\Models\Finance;

class DailyReportController extends Controller
{


    public function index()
    {
        $currentTime = Carbon::now()->format('F j, Y g:i A');

        
        // Fetch the daily sales report, grouped by batch_date
        $sales = GroceryTransaction::selectRaw('batch_date, SUM(total) as daily_total')
            ->where('status', 'paid')
            ->groupBy('batch_date')
            ->orderBy('batch_date', 'desc')
            ->paginate(10); // Pagination for sales data
    
        // Fetch the daily cash report from the finances table, filtered by type 'in' and grouped by batch_date
        $cashIn = \App\Models\Finance::selectRaw('batch_date, SUM(amount) as daily_cash_in_total')
            ->where('type', 'in')
            ->groupBy('batch_date')
            ->orderBy('batch_date', 'desc')
            ->paginate(10); // Pagination for cash in data
    
        // Fetch the daily cashout report from the finances table, filtered by type 'out' and grouped by batch_date
        $cashout = \App\Models\Finance::selectRaw('batch_date, SUM(amount) as daily_cashout_total')
            ->where('type', 'out')
            ->groupBy('batch_date')
            ->orderBy('batch_date', 'desc')
            ->paginate(10); // Pagination for cashout data
    
        // Fetch the actual funds onhand (daily_cash_tracker) based on batch_date
        $dailyCashTracker = DailyCashTracker::select('batch_date', 'amount')
            ->get() // Get all the daily cash tracker entries
            ->keyBy('batch_date'); // Key by batch_date for easy lookup
    
        // Calculate "Opening Cash" for the previous day
        $mergedData = $sales->map(function($sale) use ($cashIn, $cashout, $dailyCashTracker) {
            $cash = $cashout->firstWhere('batch_date', $sale->batch_date);
            $cashIn = $cashIn->firstWhere('batch_date', $sale->batch_date);
            $dailyCash = $dailyCashTracker->get($sale->batch_date);
            
            // Get the opening cash from the previous day
            $previousDay = Carbon::parse($sale->batch_date)->subDay()->format('Ymd');
            $openingCash = isset($dailyCashTracker[$previousDay]) ? $dailyCashTracker[$previousDay]->amount : 0;
    
            $sale->daily_cash_in_total = $cashIn ? $cashIn->daily_cash_in_total : 0;
            $sale->daily_cashout_total = $cash ? $cash->daily_cashout_total : 0;
            $sale->daily_cash_tracker_total = $dailyCash ? $dailyCash->amount : 0; // Add the daily cash tracker value
            $sale->opening_cash = $openingCash; // Set the opening cash
    
            return $sale;
        });
    
        // Pass the merged data and pagination links to the view
        return view('finances.dailyReport.index', compact('mergedData', 'sales', 'cashIn', 'cashout', 'dailyCashTracker', 'currentTime'));
    }
    
    


    public function saveCash(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'date' => 'required|date',
        ]);
    
        // Save the cash data, passing the manually selected date
        DailyCashTracker::saveCash($request->amount, $request->date);
    
        return redirect()->back()->with('success', 'Cash added successfully!');
    }

    public function cashIn($batchDate)
    {
        // Fetch the cash in data for the selected batch_date
        $cashIns = Finance::where('type', 'in')
            ->where('batch_date', $batchDate)
            ->get();
    
        return view('finances.dailyReport.cashIn', compact('cashIns', 'batchDate'));
    }
    
    public function cashOut($batchDate) {
        $cashOuts = Finance::where('batch_date', $batchDate)
                          ->where('type', 'out')
                          ->get();
        return view('finances.dailyReport.cashOut', compact('cashOuts', 'batchDate'));
    }
    
}
