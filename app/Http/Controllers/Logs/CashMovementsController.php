<?php

namespace App\Http\Controllers\Logs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CashMovement;
use App\Services\CashMovementServices;
use Carbon\Carbon;

class CashMovementsController extends Controller
{
    public function index()
    {
        $movements = CashMovement::where('date', Carbon::today('Asia/Manila')->format('Y-m-d'))
            ->orderBy('time', 'desc')
            ->paginate(20);
        
        // If no movements today, get latest one
        if ($movements->isEmpty()) {
            $movements = CashMovement::orderBy('created_at', 'desc')
                ->limit(1)
                ->get();
        }

        $currentDateTime = Carbon::now('Asia/Manila')->format('F j, Y g:i A');

        return view('logs.cashMovements.index', compact('movements', 'currentDateTime'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'activity' => 'required|string'
        ]);

        $result = CashMovementServices::store($request->activity, $request->amount);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Cash movement recorded successfully.',
                'data' => $result['data']
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 500);
        }
    }
}