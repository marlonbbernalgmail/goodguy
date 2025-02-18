<?php

namespace App\Services;
use App\Models\GroceryTransaction;
use App\Models\CashMovement;
use App\Models\Finance;
use Carbon\Carbon;

class CashMovementServices
{
    public static function store($activity, $amount)
    {
        try {
            $today = Carbon::now('Asia/Manila')->format('Y-m-d');
            
            // Get gcash transactions for today
            $gcashIn = Finance::where('batch_date', $today)
                ->where('category', 'gcash')
                ->where('type', 'in')
                ->sum('amount');
                
            $gcashOut = Finance::where('batch_date', $today)
                ->where('category', 'gcash')
                ->where('type', 'out')
                ->sum('amount');
                
            $netGcash = $gcashIn - $gcashOut;

            // Get today's total sales
            $todaysSales = GroceryTransaction::where('batch_date',  Carbon::now('Asia/Manila')->format('Ymd'))
                ->where('status', 'paid')
                ->sum('total'); 
            
                
            $todaysSales += $netGcash;

            $LastCashMovementRecord = CashMovement::orderBy('created_at', 'desc')->first();

            if($LastCashMovementRecord){
                $vault = $LastCashMovementRecord->vault;
                $register = $LastCashMovementRecord->register;
            } else {
                $vault = 0;
                $register = 0;
            }

            $cashMovement = new CashMovement();

            switch($activity) {
                case 'to_vault_from_register':
                    $register -= $amount;
                    $vault += $amount;
                    break;
                case 'to_register_from_vault':
                    $vault -= $amount;
                    $register += $amount;
                    break;
                case 'from_vault':
                    $vault -= $amount;
                    break;
                case 'from_register':
                    $register -= $amount;
                    break;
                case 'to_vault':
                    $vault += $amount;
                    break;
                case 'to_register':
                    $register += $amount;
                    break;
            }

            $cashMovement->register = $register;
            $cashMovement->vault = $vault;
            $cashMovement->sales = ($register + $todaysSales);
            $cashMovement->activity = str_replace('_', ' ', $activity);

            $cashMovement->save();

            return [
                'success' => true,
                'message' => 'Cash movement recorded successfully',
                'data' => $cashMovement
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to record cash movement: ' . $e->getMessage()
            ];
        }
    }
}