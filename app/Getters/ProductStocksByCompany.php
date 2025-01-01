<?php
namespace App\Getters;

use Illuminate\Support\Facades\DB;

class ProductStocksByCompany
{
    /**
     * Get product stocks filtered by a specific field and value.
     *
     * @param string $field The field to filter by (e.g., 'company', 'category').
     * @param string $value The value to filter by.
     * @return \Illuminate\Support\Collection
     */
    private static function getByField(string $field, string $value)
    {
        return DB::table('econosave_items')
            ->join('econosave_item_stocks', 'econosave_items.stock_id', '=', 'econosave_item_stocks.id')
            ->where("econosave_item_stocks.$field", $value)
            ->select('econosave_items.*', 'econosave_item_stocks.*')
            ->get();
    }

    /**
     * Get product stocks filtered by company.
     *
     * @param string $company The company to filter by.
     * @return \Illuminate\Support\Collection
     */
    public static function get($company)
    {
        return self::getByField('company', $company);
    }

    /**
     * Get product stocks filtered by category.
     *
     * @param string $category The category to filter by.
     * @return \Illuminate\Support\Collection
     */
    public static function getByCategory($category)
    {
        return self::getByField('category', $category);
    }
}
