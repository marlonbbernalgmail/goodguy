<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Reminder;

class ReminderController extends Controller
{

    public function index(){

        return view('reminders.index',['reminders' => Reminder::all()]);

    }

    public function add(){
        return view('reminders.add');
    }

    public function save(Request $request){
        Reminder::create(
            [
                'title' => $request->title,
                'details' => $request->details    
            ]
        );

        return redirect()->back();
    }

}