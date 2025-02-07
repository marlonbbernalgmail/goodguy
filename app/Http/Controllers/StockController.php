<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Getters\ProductSalesLast7Days;
use App\Helpers\CalculateTotalAndAverage;
use App\Models\EconosaveItemStock;
use Illuminate\Support\Facades\DB;
use App\Models\EconosaveItem;
use Carbon\Carbon;

class StockController extends Controller
{


    public function index(){

        return view('stocks.index');

    }


    public function allProducts(Request $request)
    {

        // Base query for fetching products and stock counts
        $query = EconosaveItem::select(
            'econosave_items.*',
            'econosave_item_stocks.count as count',
            'econosave_item_stocks.category as category',
            'econosave_item_stocks.company as company'
        )
        ->leftJoin('econosave_item_stocks', 'econosave_items.stock_id', '=', 'econosave_item_stocks.id');
    
        // Search by item name
        if ($request->has('search') && $request->search) {
            $query->where('econosave_items.item_name', 'like', '%' . $request->search . '%');
        }
    
        if ($request->has('category') && $request->category) {
            if ($request->category == '__empty') {
                $query->whereNull('econosave_item_stocks.category'); // Handle empty categories
            } else {
                $query->where('econosave_item_stocks.category', $request->category);
            }
        }
    
        if ($request->has('company') && $request->company) {
            if ($request->company == '__empty') {
                $query->whereNull('econosave_item_stocks.company');
            } else {
                $query->where('econosave_item_stocks.company', $request->company);
            }
        }
    
        // Paginate results
        $products = $query->paginate(20);
    
        // Fetch sales for the last 7 days separately
        $last7DaysSales = DB::table('grocery_transaction_items')
            ->select('barcode', DB::raw('SUM(qty) as total_sales'))
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('barcode')
            ->pluck('total_sales', 'barcode');
    
        // Attach sales data to each product
        foreach ($products as $product) {
            $product->last_7_days_sales = $last7DaysSales[$product->barcode] ?? 0;
        }
    
        // Fetch unique categories dynamically
        $categories = EconosaveItemStock::select('category')
            ->distinct()
            ->orderBy('category', 'asc')
            ->pluck('category');

        // Fetch unique companies from item_stocks table
        $companies = EconosaveItemStock::select('company')
            ->distinct()
            ->whereNotNull('company')
            ->orderBy('company', 'asc')
            ->pluck('company');

        // Return the view with search and filter parameters
        return view('stocks.all', compact('products', 'categories', 'companies'))
            ->with('search', $request->search)
            ->with('category', $request->category)
            ->with('company', $request->company);
    }
    
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'field' => 'required|string',
            'value' => 'required',
        ]);
    
        $field = $validatedData['field'];
        $value = $validatedData['value'];
    
        // Restricted fields that only super admins can update
        $restrictedFields = ['item_price', 'bundle', 'mark_up', 'count', 'barcode'];
    
        // Check if the user is a super admin
        $isSuperAdmin = auth()->user()->role === 'super admin'; // Adjust role field if necessary
    
        // If the field is restricted and the user is not a super admin, return an error
        if (in_array($field, $restrictedFields) && !$isSuperAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to update this field.'
            ], 403);
        }
    
        $product = EconosaveItem::with('stock')->findOrFail($id);
    
        // Check if the field exists in the EconosaveItem model
        if (array_key_exists($field, $product->getAttributes())) {
            $product->$field = $value;
            $product->save();
        } 
        // Check if the field exists in the stocks relation
        elseif ($product->stock && array_key_exists($field, $product->stock->getAttributes())) {
            $product->stock->update([$field => $value]);
        } 
        else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid field provided.'
            ], 400);
        }
    
        return response()->json(['success' => true]);
    }
    
    
    
    // public function filtered(Request $request)
    // {
    //     $companies = DB::table('econosave_item_stocks')->distinct()->pluck('company');
    //     $categories = DB::table('econosave_item_stocks')->distinct()->pluck('category');
    
    //     $company = $request->input('company');
    //     $category = $request->input('category');
    
    //     // Fetch products filtered by company or category
    //     $productsQuery = EconosaveItem::select(
    //         'econosave_items.*',
    //         'econosave_item_stocks.count as count',
    //         'econosave_item_stocks.category as category',
    //         'econosave_item_stocks.company as company'
    //     )
    //     ->leftJoin('econosave_item_stocks', 'econosave_items.stock_id', '=', 'econosave_item_stocks.id');
    
    //     if ($company) {
    //         $productsQuery->where('econosave_item_stocks.company', $company);
    //     }
    //     if ($category) {
    //         $productsQuery->where('econosave_item_stocks.category', $category);
    //     }
    
    //     $products = $productsQuery->get();
    
    //     // Extract barcodes from the fetched products
    //     $barcodes = $products->pluck('barcode')->toArray();
    
    //     // Use ProductSalesLast7Days to fetch sales
    //     $sales = ProductSalesLast7Days::get($barcodes);
    
    //     // Map sales data to use product names instead of barcodes
    //     $salesWithNames = [];
    //     foreach ($products as $product) {
    //         $productName = $product->item_name;
    //         $salesWithNames[$productName] = $sales[$product->barcode] ?? [];
    //     }
    
    //     // Calculate total and average using the helper
    //     $totalAndAverage = CalculateTotalAndAverage::get($salesWithNames);
    
    //     // Attach sales data and total sales to each product
    //     foreach ($products as $product) {
    //         $product->last_7_days_sales = array_sum($sales[$product->barcode] ?? []);
    //     }
    
    //     // Sort products by total sales in descending order
    //     $products = $products->sortByDesc('last_7_days_sales');
    
    //     // Extract unique dates from sales
    //     $dates = array_keys($sales ? array_merge(...array_values($sales)) : []);
    //     rsort($dates);
    
    //     return view('stocks.filtered', [
    //         'products' => $products,
    //         'sales' => $sales,
    //         'dates' => $dates,
    //         'company' => $company,
    //         'category' => $category,
    //         'companies' => $companies,
    //         'categories' => $categories,
    //         'totalAndAverage' => $totalAndAverage,
    //     ]);
    // }
    
    public function filtered(Request $request)
    {
        $companies = DB::table('econosave_item_stocks')->distinct()->pluck('company');
        $categories = DB::table('econosave_item_stocks')->distinct()->pluck('category');
        $suppliers = DB::table('suppliers')->pluck('name', 'id'); // Fetch supplier names with their IDs

    
        $company = $request->input('company');
        $category = $request->input('category');
    
        // Fetch products filtered by company or category
        $productsQuery = EconosaveItem::select(
            'econosave_items.*',
            'econosave_item_stocks.count as count',
            'econosave_item_stocks.category as category',
            'econosave_item_stocks.company as company',
            'econosave_item_stocks.stock_lo as stock_lo'
        )
        ->leftJoin('econosave_item_stocks', 'econosave_items.stock_id', '=', 'econosave_item_stocks.id');
    
        if ($company) {
            $productsQuery->where('econosave_item_stocks.company', $company);
        }

        if ($category) {
            $productsQuery->where('econosave_item_stocks.category', $category);
        }

        if ($request->has('supplier') && $request->supplier) {
            $productsQuery->where('econosave_items.supplier_id', $request->supplier);
        }   
    
        $products = $productsQuery->get();
    
        // Extract barcodes from the fetched products
        $barcodes = $products->pluck('barcode')->toArray();
    
        // Use ProductSalesLast7Days to fetch sales
        $sales = ProductSalesLast7Days::get($barcodes);
    
        // Map sales data to use product names instead of barcodes
        $salesWithNames = [];
        foreach ($products as $product) {
            $productName = $product->item_name;
            $salesWithNames[$productName] = $sales[$product->barcode] ?? [];
        }
    
        // Calculate total and average using the helper
        $totalAndAverage = CalculateTotalAndAverage::get($salesWithNames);
    
        // Attach sales data, total sales, and suggested replenishment quantity to each product
        foreach ($products as $product) {
            $product->last_7_days_sales = array_sum($sales[$product->barcode] ?? []);
            $averageDailySales = $product->last_7_days_sales / 7;
            $product->suggested_replenishment = max(0, ($averageDailySales * 10) - ($product->count ?? 0));
        }
    
        // Sort products by total sales in descending order
        $products = $products->sortByDesc('last_7_days_sales');
    
        // Extract unique dates from sales
        $dates = array_keys($sales ? array_merge(...array_values($sales)) : []);
        rsort($dates);
    
        return view('stocks.filtered', [
            'products' => $products,
            'sales' => $sales,
            'dates' => $dates,
            'company' => $company,
            'category' => $category,
            'companies' => $companies,
            'categories' => $categories,
            'totalAndAverage' => $totalAndAverage,
            'suppliers' => $suppliers,
        ]);
    }
    

    public function updateCount(Request $request, $id)
    {

        // Validate the input
        $request->validate([
            'count' => 'required|numeric|min:0'
        ]);

        // Update the stock
        $stock = EconosaveItemStock::findOrFail($id);
        $stock->update(['count' => $request->input('count')]);

        return response()->json(['success' => true]);
    }

    public function dailySales($id)
    {
        $product = EconosaveItem::findOrFail($id);
    
        // Fetch daily sales for the last 100 days
        $rawSales = DB::table('grocery_transaction_items')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(qty) as total_sales'))
            ->where('barcode', $product->barcode)
            ->where('created_at', '>=', now()->subDays(100))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'desc') // Fetch latest dates first
            ->get();
    
        // Transform sales data into a calendar-friendly format
        $salesData = [];
        foreach ($rawSales as $sales) {
            $dayOfWeek = Carbon::createFromFormat('Y-m-d', $sales->date)->dayOfWeekIso;
            $salesData[] = [
                'dayOfWeek' => $dayOfWeek, // 1 = Monday, 7 = Sunday
                'total_sales' => $sales->total_sales,
            ];
        }
    
        return view('stocks.daily_sales', [
            'product' => $product,
            'salesData' => $salesData,
        ]);
    }
    
    public function updateStockLo(Request $request, $id)
    {

        $stock = EconosaveItemStock::findOrFail($id);
        $stock->update(['stock_lo' => $request->input('stock_lo')]);
    
        return response()->json(['success' => true]);
    }

    public function stockAlert(Request $request)
    {
        $categories = EconosaveItemStock::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
    
        $query = EconosaveItem::with('stock')
            ->whereHas('stock', function ($query) use ($request) {
                $query->where('count', '<=', DB::raw('stock_lo'));
                if ($request->has('category') && $request->category !== 'all') {
                    $query->where('category', $request->category);
                }
            });
    
        $products = $query->get();
    
        return view('stocks.stock_alert', compact('products', 'categories'));
    }

}
