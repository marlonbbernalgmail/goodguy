<?php

namespace App\Services;

use App\Models\GeneralTracker;
use Carbon\Carbon;

class CashRegisterServices
{
    public function add($amount)
    {
        // Increase the cash register by the absolute amount.
        return $this->update($amount, 'add');
    }

    public function subtract($amount)
    {
        // Decrease the cash register by the absolute amount.
        return $this->update($amount, 'subtract');
    }

    private function update($amount, $operation)
    {
        // Get today's date in the desired timezone.
        $today = Carbon::now('Asia/Manila')->toDateString();
        
        // Try to retrieve a tracker record for today with type 'cash_registry'
        $tracker = GeneralTracker::where('type', 'cash_registry')
            ->whereDate('created_at', $today)
            ->first();
        
        if ($tracker) {
            if ($operation === 'add') {
                $tracker->amount = $tracker->amount + abs($amount);
            } elseif ($operation === 'subtract') {
                $tracker->amount = $tracker->amount - abs($amount);
            }
            $tracker->save();
        } else {
            $initialAmount = ($operation === 'add') ? abs($amount) : -abs($amount);
            $tracker = GeneralTracker::create([
                'type'       => 'cash_registry',
                'amount'     => $initialAmount,
                'created_at' => Carbon::now('Asia/Manila'),
                'updated_at' => Carbon::now('Asia/Manila'),
            ]);
        }
        
        return $tracker;
    }
}