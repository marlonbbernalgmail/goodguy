<?php

namespace App\Http\Controllers;
use App\Getters\ProductSalesLast7Days;
use App\Getters\ProductStocksByCompany;
use App\Helpers\ExtractUniqueDates;
use App\Helpers\CalculateTotalAndAverage;

class JtiController extends Controller
{

    public function index(){

        $sales = ProductSalesLast7Days::get(['migp','migw','camp','camw','camr']);

        return view('productStocks',[
            'products' => ProductStocksByCompany::get('jti'),
            'sales' => $sales,
            'dates' => ExtractUniqueDates::get($sales),
            'company' => 'JTI',
            'totalAndAverage' => CalculateTotalAndAverage::get($sales)
        ]);

    }

}