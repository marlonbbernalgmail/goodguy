<?php

namespace App\Helpers;


class CalculateTotalAndAverage
{
    public static function get($data)
    {

        // Initialize an array to store the results
        $results = [];

        // Loop through the main array
        foreach ($data as $key => $subArray) {
            $total = array_sum($subArray); // Calculate total
            $count = count($subArray); // Calculate number of entries
            $avg = $count > 0 ? $total / 7 : 0; // Divide by 7 (as per example structure)

            // Store the results
            $results[$key] = [
                'total' => $total,
                'avg' => round($avg, 3), // Round the average to 3 decimal places
            ];
        }

        $results = collect($results)->sortByDesc('total')->toArray();
        
        return $results;

    }

}
