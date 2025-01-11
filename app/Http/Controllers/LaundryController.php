<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\LaundryCustomer;
use App\Models\LaundryList;
use App\Models\LaundrySupplies;
use App\Models\LaundryPayment;
use Illuminate\Support\Facades\DB;
use LPrice;
use Carbon\Carbon;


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

    public function drop_ex(Request $request)
    {
        return Inertia::render('Laundry/DropEx',['customers' => LaundryCustomer::all()]);
    }

    public function pick_up(Request $request)
    {
        $dates = DB::table('laundry_lists')
        ->select('batch_date as name')
        ->distinct()
        ->get();
        return Inertia::render('Laundry/PickUp',['customers' => LaundryCustomer::all(), 'dates' => $dates]);
    }

    public function pick_up_by_name(Request $request){

        $lists = LaundryList::where('customer_id',$request->id)->get();

        return Inertia::render('Laundry/PickUpByName',['customer' => $request->all(), 'lists' => $lists ]);

    }

    public function pick_up_by_date(Request $request){

        $lists = DB::table('laundry_lists')
            ->leftJoin('laundry_customers', 'laundry_customers.id', '=', 'laundry_lists.customer_id')
            ->where('batch_date',$request->name)
            ->select('laundry_lists.*', 'laundry_customers.name as name')
            ->get();

        return Inertia::render('Laundry/PickUpByDate',['lists' => $lists, 'batch_date' => $request->name ]);
    }

    public function create_customer(Request $r)
    {
        $res = LaundryCustomer::where('name', 'LIKE', "%{$r->name}%")->first();
        if($res){
            $customer = $res;
        }else{
            $customer = LaundryCustomer::create([
                'name' => $r->name,
                'contact' => $r->contact
            ]);
        }

        $listId = LaundryList::create([
            'customer_id' => $customer->id,
            'batch_date' => Carbon::now()->format('Ymd')
        ]);
        return to_route('laundry-list',['list_id' => $listId]);

    }

    public function new_list(Request $r){
        $listId = LaundryList::create([
            'customer_id' => $r->id,
            'batch_date' => Carbon::now()->format('Ymd')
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

    public function list_status(Request $request)
    {
        $list = DB::table('laundry_lists')
            ->leftJoin('laundry_customers', 'laundry_customers.id', '=', 'laundry_lists.customer_id')
            ->where('laundry_lists.id', $request->list_id)
            ->select('laundry_lists.*', 'laundry_customers.name as name')
            ->first();
        return Inertia::render('Laundry/ListStatus',['list' => $list]);
    }

    public function update(Request $r){
        $total = 0;
        $all = $r->all();
        foreach($all as $k => $v){
            $price = 0;
            switch($k){
                case 'wash':
                    $price = LPrice::WASH;
                break;

                case 'dry':
                    $price = LPrice::DRY;
                break;

                case 'fold':
                    $price = LPrice::FOLD;
                break;

                case 'detergent':
                    $price = LPrice::DETERGENT;
                break;

                case 'fabcon':
                    $price = LPrice::FABCON;
                break;

                case 'plastic':
                    $price = LPrice::PLASTIC;
                break;

                case 'bleach':
                    $price = LPrice::BLEACH;
                break;

                case 'extra_dry':
                    $price = LPrice::EXTRA_DRY;
                break;                                
            }
            $total += ($v * $price);
        }
        LaundryList::where( 'id' , $r->id)->update([
            'wash' => $r->wash,
            'dry' => $r->dry,
            'fold' => $r->fold,
            'detergent' => $r->detergent,
            'fabcon' => $r->fabcon,
            'bleach' => $r->bleach,
            'plastic' => $r->plastic,
            'extra_dry' => $r->extra_dry,
            'total' => $total        
        ]);
    }

    public function update_status(Request $r){
        LaundryList::where( 'id' , $r->id)->update([
            'amount_received' => $r->amount_received,
            'notes' => $r->notes,
            'is_picked_up' => $r->is_picked_up == '1' ? 'true' : 'false',
            'is_paid' => $r->is_paid == '1' ? 'true' : 'false',       
        ]);

        $list = LaundryList::find($r->id);
        $list->amount_received = $r->amount_received;
        $list->notes = $r->notes;

        if($r->is_paid == '1') {
            LaundryPayment::create([
                'list_id' => $r->id,
                'amount' => $r->amount_received,
                'batch_date' => Carbon::now()->format('Ymd')                
            ]);
            $list->is_paid = 'true';
        }


        if($r->is_picked_up == '1') {
            $list->status = 'picked up';
        }
        
        $list->save();
    }

    public function set_status(Request $r){
        LaundryList::where( 'id' , $r->id)->update([
            'status' => $r->status    
        ]);
    }

    public function task(Request $request)
    {
        $pending = LaundryList::where( 'status' , 'pending')->count();
        $ongoing = LaundryList::where( 'status' , 'ongoing')->count();
        $ready4pu = LaundryList::where( 'status' , 'ready for pick up')->count();
        return Inertia::render('Laundry/Task',['pending' => $pending, 'ongoing' => $ongoing, 'ready4pu' => $ready4pu]);
    }

    public function task_pending(Request $request)
    {
        $lists = DB::table('laundry_lists')
        ->leftJoin('laundry_customers', 'laundry_customers.id', '=', 'laundry_lists.customer_id')
        ->where('laundry_lists.status', 'pending')
        ->select('laundry_lists.*', 'laundry_customers.name as name')
        ->get();
        return Inertia::render('Laundry/TaskPending',['lists' => $lists]);
    }
    
    public function task_ongoing(Request $request)
    {
        $lists = DB::table('laundry_lists')
        ->leftJoin('laundry_customers', 'laundry_customers.id', '=', 'laundry_lists.customer_id')
        ->where('laundry_lists.status', 'ongoing')
        ->select('laundry_lists.*', 'laundry_customers.name as name')
        ->get();
        return Inertia::render('Laundry/TaskOngoing',['lists' => $lists]);
    }

    public function task_ready_for_pick_up(Request $request)
    {
        $lists = DB::table('laundry_lists')
        ->leftJoin('laundry_customers', 'laundry_customers.id', '=', 'laundry_lists.customer_id')
        ->where('laundry_lists.status', 'ready for pick up')
        ->select('laundry_lists.*', 'laundry_customers.name as name')
        ->get();
        return Inertia::render('Laundry/TaskReady4PU',['lists' => $lists]);
    }
    
    public function supplies(Request $request)
    {
        $supplies = LaundrySupplies::orderBy('id', 'DESC')->simplePaginate(5);
        // pre($supplies);
        return Inertia::render('Laundry/Supplies', ['supplies' => $supplies]);
    }

    public function supplies_add(Request $request)
    {
        $dt = Carbon::now();
        LaundrySupplies::create([
            'type' => $request->type,
            'amount' => $request->amount,
            'date' => $dt->toFormattedDateString(),
            'time' => $dt->format('h:i:s A')
        ]);
    }

    public function reports(Request $request){

        $reports = DB::table('laundry_payments')
            ->select('batch_date', DB::raw('sum(amount) as total'))
            ->groupBy('batch_date')
            ->orderBy('batch_date', 'DESC')
            ->simplePaginate(5);
        return Inertia::render('Laundry/Reports',['reports' => $reports]);
    }

    public function delete_record(Request $r){
        LaundryList::where('id',$r->id)->delete();
    }

    public function salesByDate($date){

    }

}
