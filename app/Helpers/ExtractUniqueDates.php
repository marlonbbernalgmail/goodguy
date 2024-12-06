<?php

namespace App\Helpers;


class ExtractUniqueDates
{
    public static function get($array)
    {

        // Extract unique dates
        $uniqueDates = [];
        foreach ($array as $subArray) {
            $uniqueDates = array_merge($uniqueDates, array_keys($subArray));
        }
        $uniqueDates = array_unique($uniqueDates);
        rsort($uniqueDates); // Optional: Sort the dates

        // Print unique dates
        return $uniqueDates;

    }

}