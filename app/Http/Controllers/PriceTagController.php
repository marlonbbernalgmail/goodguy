<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EconosaveItem;
use App\Models\ForPrint;
use Barryvdh\DomPDF\Facade\Pdf;

class PriceTagController extends Controller
{
    public function generate()
    {
        $items = ForPrint::join('econosave_items','econosave_items.id','=','for_prints.item_id')
                    ->select('econosave_items.item_price', 'econosave_items.short_name')
                    ->get();

        // Example data for the PDF
        $data = $items->toArray();

        // Load the Blade view and pass the data
        $pdf = Pdf::loadView('priceTags.price-tags', compact('data'));

        // Return the generated PDF for download
        return $pdf->download('price_tags.pdf');
    }

    public function index(){

        $items = ForPrint::join('econosave_items','econosave_items.id','=','for_prints.item_id')
                    ->select('econosave_items.item_name', 'econosave_items.short_name', 'for_prints.id as id', 'for_prints.item_id')
                    ->get();

        return view('priceTags.index',compact('items'));

    }

    public function add(){

        return view('priceTags.add');

    }

    public function save(Request $request){

        $item = EconosaveItem::where('barcode', $request->barcode)->first();
        ForPrint::create([
            'item_id' => $item->id
        ]);

        return redirect('price-tags');

    }

    public function edit($id){

        $item = EconosaveItem::where('id', $id)->first();

        return view('priceTags.edit',compact('item'));
    
    }

    public function update(Request $request){

        $item = EconosaveItem::where('id', $request->id)->first();

        $item->short_name = $request->short_name;

        $item->update();

        return redirect('price-tags');

    }

    public function delete($id){

        $data = ForPrint::find($id);

        $data->delete();

        return redirect()->back();

    }

}