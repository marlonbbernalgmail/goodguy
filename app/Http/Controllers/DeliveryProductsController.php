<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\DeliveryProduct;


class DeliveryProductsController extends Controller
{

    public function index(){

        $products = DeliveryProduct::orderBy('id', 'DESC')->paginate(5);
        return Inertia::render('DeliveryProducts/Index',[
            'products' => $products
        ]);

    }

    public function create(Request $request)
    {
        DeliveryProduct::create([
            'name' => $request->input('product_name'),
            'pick_up_price' => $request->input('pick_up_price'),
            'delivery_price' => $request->input('delivery_price')
        ]);        
    }
}