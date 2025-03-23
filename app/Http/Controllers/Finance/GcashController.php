<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Finance;
use App\Models\GeneralTracker;
use App\Services\CashRegisterServices;
use Carbon\Carbon;

class GcashController extends Controller
{
    protected CashRegisterServices $cashRegister;

    public function __construct(CashRegisterServices $cashRegister)
    {
        $this->cashRegister = $cashRegister;
    }

    public function index()
    {
        $gcashStatus = GeneralTracker::where('type', 'gcash')->get();
        $gcash = Finance::where('category', 'gcash')->orderBy('id', 'desc')->paginate(10);
        return view('finances.gcash.index', compact('gcash', 'gcashStatus'));
    }

    public function store(Request $request)
    {
        $enteredAmount = $request->input('amount');
        $finance = new Finance();
        $finance->batch_date = Carbon::now()->format('Ymd');
        $finance->amount = $enteredAmount;
        $finance->category = 'gcash';
        $finance->type = $request->type == 'load' ? 'in' : $request->inout;
        $finance->sub_category = $request->input('accnt');
        $finance->note = $request->input('ref');
        $finance->stocks_updated = ($request->type == 'gcash') ? 0 : 1;
        $finance->save();

        $flag = $request->input('accnt');
        $generalTracker = GeneralTracker::where('type', 'gcash')->where('flag', $flag)->first();

        if ($generalTracker && $request->type == 'gcash') {

            $calculated = $this->calculateActual($enteredAmount, $finance->type);
            $generalTracker->amount = $calculated['actualAmount'];
            if ($request->inout == 'in') {
                $this->cashRegister->add($enteredAmount);
            } else {
                $this->cashRegister->subtract($calculated['actualAmount'] - $calculated['charge']);
            }
            
        } else {
            $generalTracker->amount = $enteredAmount;
            $this->cashRegister->add($enteredAmount);
        }

        $generalTracker->save();

        return redirect()->back()->with('success', 'Gcash added successfully!');
    }

    public function destroy($id)
    {
        $finance = Finance::findOrFail($id);
        $enteredAmount = $finance->amount;
        $flag = $finance->sub_category;
        $generalTracker = GeneralTracker::where('type', 'gcash')->where('flag', $flag)->first();
        if ($generalTracker) {
            $calculated = $this->calculateActual($enteredAmount, $finance->type);
            $generalTracker->amount = $calculated['actualAmount'];
            $generalTracker->save();
            if ($finance->type == 'in') {
                $this->cashRegister->subtract($enteredAmount);
            } else if ($finance->type == 'out') {
                $this->cashRegister->add($calculated['actualAmount'] - $calculated['charge']);
            }
        }
        $finance->delete();
        return redirect()->back()->with('success', 'Gcash Transaction deleted successfully!');
    }

    public function update(Request $request)
    {
        $finance = Finance::findOrFail($request->gcash_id);
        $financeType = $finance->stocks_updated ? 'load' : $finance->type;
        $this->reverseCashRegister($finance->amount, $financeType);

        $requestedAmount = $request->amount;

        if ($request->type == 'gcash') {
            $calculated = $this->calculateActual($requestedAmount, $request->inout);
            if ($request->inout == 'in') {
                $this->cashRegister->add($requestedAmount);
            } else if ($request->inout == 'out') {
                $this->cashRegister->subtract($calculated['actualAmount'] - $calculated['charge']);
            }
        } else {
            $this->cashRegister->add($requestedAmount);
        }

        $finance->amount = $requestedAmount;
        $finance->category = 'gcash';
        $finance->type = $request->type == 'load' ? 'in' : $request->inout;
        $finance->sub_category = $request->input('accnt');
        $finance->note = $request->input('note');
        $finance->stocks_updated = ($request->type == 'gcash') ? 0 : 1;
        $finance->save();
        return redirect()->back()->with('success', 'Gcash Transaction updated successfully!');
    }

    private function calculateActual($enteredAmount, $type)
    {
        if ($type === 'in') {
            $charge = ceil($enteredAmount / 2010) * 10;
            $actualAmount = $enteredAmount - $charge;
        } elseif ($type === 'out') {
            $charge = ceil($enteredAmount / 2000) * 10;
            $actualAmount = $enteredAmount + $charge;
        } else {
            $charge = 0;
            $actualAmount = $enteredAmount;
        }
        return ['charge' => $charge, 'actualAmount' => $actualAmount];
    }

    private function reverseCashRegister($enteredAmount, $type)
    {
        switch ($type) {
            case 'in':
                $this->cashRegister->subtract($enteredAmount);
                break;
            case 'out':
                $this->cashRegister->add($enteredAmount);
                break;
            case 'load':
                $this->cashRegister->subtract($enteredAmount);
                break;
        }
        return null;
    }
}