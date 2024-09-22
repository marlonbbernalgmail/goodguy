<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\DeliveryProduct;


class DeliveryProductsController extends Controller
{

    public function index(){

        $products = DeliveryProduct::orderBy('id', 'DESC')->simplePaginate(5);
        // pre($products->toArray());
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

    public function edit(Request $request){

        $product = DeliveryProduct::find($request->id);
        return Inertia::render('DeliveryProducts/EditProduct',[
            'product' => $product
        ]);
    }

    public function update(Request $request){
        DeliveryProduct::find($request->id)->update([
            'name' => $request->product_name,
            'pick_up_price' => $request->pick_up_price,
            'delivery_price' => $request->delivery_price
        ]);
        return to_route('delivery-products');
    }
}