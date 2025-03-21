<?php

namespace App\Http\Controllers\Apis\Econosave;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\Models\ApiProduct;

class ProductsController extends Controller
{
    public function products()
    {
        $products = ApiProduct::paginate(30)->map(function ($product) {
            return [
                "id" => $product->id,
                "name" => $product->item_name,
                "slug" => Str::slug($product->item_name),
                "description" => "", // Assuming description is not available in the current schema
                "image" => [
                    "id" => $product->id,
                    "thumbnail" => "/assets/images/products/p-1.png", // Assuming thumbnail is not available in the current schema
                    "original" => "/assets/images/products/p-1-m.png" // Assuming original image is not available in the current schema
                ],
                "gallery" => [
                    [
                        "id" => 1,
                        "thumbnail" => "/assets/images/products/p-1-1.png",
                        "original" => "/assets/images/products/p-1-1.png"
                    ],
                    [
                        "id" => 2,
                        "thumbnail" => "/assets/images/products/p-1-2.png",
                        "original" => "/assets/images/products/p-1-2.png"
                    ],
                    [
                        "id" => 3,
                        "thumbnail" => "/assets/images/products/p-1-3.png",
                        "original" => "/assets/images/products/p-1-3.png"
                    ]
                ], // Assuming you have a separate table for gallery images
                "quantity" => $product->stock->count ?? 0, // Assuming you have a relationship with the stock table
                "price" => $product->item_price,
                "sale_price" => $product->new_item_price,
                "unit" => "1 each", // Assuming unit is not available in the current schema
                "tag" => [
                    [
                        "id" => 1,
                        "name" => "Fresh food",
                        "slug" => "fresh-food"
                    ],
                    [
                        "id" => 2,
                        "name" => "Organic",
                        "slug" => "organic"
                    ],
                    [
                        "id" => 3,
                        "name" => "Cilantro",
                        "slug" => "cilantro"
                    ],
                    [
                        "id" => 4,
                        "name" => "Dry Food",
                        "slug" => "dry-food"
                    ]
                ] // Assuming you have a separate table for tags
            ];
        });

        return response()->json($products);
    }

    public function categories()
    {
        $path = storage_path('apiSample/categories.json'); 
        if (!File::exists($path)) {
            return response()->json(['error' => 'File not found.'], 404);
        }

        $file = File::get($path);
        $categories = json_decode($file, true);

        return response()->json($categories);
    }

    public function search()
    {
        $path = storage_path('apiSample/search.json'); 
        if (!File::exists($path)) {
            return response()->json(['error' => 'File not found.'], 404);
        }

        $file = File::get($path);
        $searchResults = json_decode($file, true);

        return response()->json($searchResults);
    }
}