<?php

namespace App\Http\Controllers\Finance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Finance;



class FinanceController extends Controller
{

    public function index(){

        return view('finances.index');

    }

}