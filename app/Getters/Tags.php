<?php

namespace App\Getters;
use Illuminate\Support\Facades\DB;




class Tags
{

    public function all()
    {
        $result = DB::select(DB::raw("SHOW COLUMNS FROM `grocery_transactions` WHERE Field = 'status'"));

        if (isset($result[0]->Type)) {
            // Extract the enum values
            preg_match('/^enum\((.*)\)$/', $result[0]->Type, $matches);
            if (!empty($matches[1])) {
                // Split and trim the values
                $enumValues = array_map(fn($value) => trim($value, "'"), explode(',', $matches[1]));

                // Only include specific values
                $allowedValues = ['michael', 'mark','ronald','jojo','len','cafe'];
                return array_filter($enumValues, fn($value) => in_array($value, $allowedValues));

            }
        }
    
        return [];
    }

}
