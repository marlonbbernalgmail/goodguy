<?php
namespace App\Http\Controllers;
use App\Getters\ProductSalesLast7Days;
use App\Getters\ProductStocksByCompany;
use App\Helpers\ExtractUniqueDates;
use App\Helpers\CalculateTotalAndAverage;



class RcController extends Controller
{

    public function index(){

        $sales = ProductSalesLast7Days::get(['rc8', 'jl8', 'fs8', 'rcm', 'jlm', 'fsm', 'rcq', 'jlq', 'fsq']);

        return view('productStocks',[
            'products' => ProductStocksByCompany::get('arc'),
            'sales' => $sales,
            'dates' => ExtractUniqueDates::get($sales),
            'company' => 'ARC',
            'totalAndAverage' => CalculateTotalAndAverage::get($sales)
        ]);

    }

}