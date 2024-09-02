<?php
namespace App\Http\Controllers;
use App\Models\Customer;
use Illuminate\Http\Request;
use Inertia\Inertia;


class CustomerController extends Controller
{
    public function create_customer(Request $request)
    {
        Customer::create([
            'name' => $request->input('name')
        ]);
    }

    public function index(){

        $customers = Customer::orderBy('id', 'DESC')->paginate(5);
        return Inertia::render('CustomerCreate',[
            'customers' => $customers
        ]);
    }
}