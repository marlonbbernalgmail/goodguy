<?php

namespace App\Getters;
use Illuminate\Support\Facades\DB;




class Tags
{

    public function allowedChanges()
    {
        $result = $this->tags();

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


    public function all(array $excludedTags = [])
    {
        // Fetch tags from the database
        $result = $this->tags();
    
        // Check if the 'Type' property exists in the first result
        if (!empty($result) && isset($result[0]->Type)) {
            // Extract enum values from the 'Type' property using regex
            if (preg_match('/^enum\((.*)\)$/', $result[0]->Type, $matches)) {
                // If matches are found, split the values by comma and trim surrounding quotes
                $tags = array_map(
                    fn($value) => trim($value, "'"), 
                    explode(',', $matches[1])
                );
    
                // Exclude specified tags
                return array_filter($tags, fn($tag) => !in_array($tag, $excludedTags));
            }
        }
    
        // Return an empty array if no enum values are found
        return [];
    }

    private function tags(){

        return DB::select(DB::raw("SHOW COLUMNS FROM `grocery_transactions` WHERE Field = 'status'"));

    }

}
