<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\EconosaveItem;
use App\Models\EconosaveItemStock;
use App\Getters\ProductSalesLast7Days;
use App\Getters\ProductStocksByCompany;
use App\Helpers\ExtractUniqueDates;
use LPrice;


class SmbController extends Controller
{

    
    public function index(){

        $sales = ProductSalesLast7Days::get(['rhl', 'rh5', 'gran', 'pp', 'sml', 'smla', 'mabe','rh65', 'rh60','rhl118','rhl125','gran110','gran118']);

        return view('productStocks',[
            'products' => ProductStocksByCompany::get('smb'),
            'sales' => $sales,
            'dates' => ExtractUniqueDates::get($sales),
            'company' => 'SMB'
        ]);

    }

}