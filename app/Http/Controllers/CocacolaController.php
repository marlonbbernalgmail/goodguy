<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\EconosaveItem;
use App\Models\EconosaveItemStock;
use App\Models\CashOnhand;
use LPrice;


class CocacolaController extends Controller
{

    public function index(){
        return view('cocacola.index');
    }

    public function calculator(Request $request){

        $items = [
            'c8' => [LPrice::C8, LPrice::B8, 0],
            's8' => [LPrice::C8, LPrice::B8, 0],
            'r8' => [LPrice::C8, LPrice::B8, 0],
            'ck' => [LPrice::CK, LPrice::BL, 0],
            'sk' => [LPrice::CK, LPrice::BL, 0],
            'rk' => [LPrice::CK, LPrice::BL, 0],
            'cxl' => [LPrice::CXL, 0, 0],
            'sxl' => [LPrice::CXL, 0, 0],
            'rxl' => [LPrice::CXL, 0, 0],
            'cm' => [LPrice::CM, 0, 0],
            'sm' => [LPrice::CM, 0, 0],
            'rm' => [LPrice::CM, 0, 0],
            'b8' => [LPrice::B8, 0, 0],
            'bl' => [LPrice::BL, 0, 0],
            'sh8' => [LPrice::SH8, 0, 0],
            'shl' => [LPrice::SHL, 0, 0]
        ];       

        if ($request->isMethod('post')) {

            $data = $request->all();

            foreach($data as $k => $v){
                if (array_key_exists($k, $items)) {
                    $items[$k][2] = $v;
                }
            }
            
        }

        return view('cocacola.calculator',['data' => $items]);
        
    }

}