<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\LaundryCustomer;
use App\Models\LaundryList;
use Illuminate\Support\Facades\DB;


class LaundryController extends Controller
{

    public function index(Request $request)
    {
        return Inertia::render('Laundry/Index');
    }

    public function drop_off(Request $request)
    {
        return Inertia::render('Laundry/DropOff');
    }

    public function drop_new(Request $request)
    {
        return Inertia::render('Laundry/DropNew');
    }

    public function pick_up(Request $request)
    {
        return Inertia::render('Laundry/PickUp');
    }

    public function create_customer(Request $r)
    {
        $customer = LaundryCustomer::create([
            'name' => $r->name,
            'contact' => $r->contact
        ]);
        $listId = LaundryList::create([
            'customer_id' => $customer->id
        ]);
        return to_route('laundry-list',['list_id' => $listId]);
    }

    public function list(Request $request)
    {
        $list = DB::table('laundry_lists')
        ->leftJoin('laundry_customers', 'laundry_customers.id', '=', 'laundry_lists.customer_id')
        ->where('laundry_lists.id', $request->list_id)
        ->select('laundry_lists.*', 'laundry_customers.name as name')
        ->first();
        return Inertia::render('Laundry/List',['list' => $list]);
    }

}
