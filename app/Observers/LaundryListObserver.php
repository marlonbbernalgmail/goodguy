<?php

namespace App\Observers;

use App\Models\LaundryList;
use Carbon\Carbon;

class LaundryListObserver
{

    public function updated(LaundryList $laundryList)
    {
        // Check if the status has changed to 'ready for pick up'
        if ($laundryList->isDirty('status') && $laundryList->status === 'ready for pick up') {
            // Execute the additional process
            $this->processReadyForPickUp($laundryList);
        }
    }

    protected function processReadyForPickUp(LaundryList $laundryList)
    {
        $laundryList->task_done_at = Carbon::now()->format('Y-m-d H:i:s'); // Use Carbon for formatting
        $laundryList->saveQuietly();
    }
}
