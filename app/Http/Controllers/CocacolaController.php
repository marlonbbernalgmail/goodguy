<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\EconosaveItem;
use App\Models\EconosaveItemStock;
use App\Models\CashOnhand;



class CocacolaController extends Controller
{

    public function index(){
        return view('cocacola.index');
    }

    public function calculator(){
        return view('cocacola.calculator');
    }
}