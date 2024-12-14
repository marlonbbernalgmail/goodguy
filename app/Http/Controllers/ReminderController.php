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

        return redirect('/reminder');

    }

    public function delete($id){
        // Find the reminder by ID
        $reminder = Reminder::find($id);

        if (!$reminder) {
            return redirect()->back()->with('error', 'Reminder not found.');
        }

        // Delete the reminder
        $reminder->delete();

        // Redirect back with success message
        return redirect('/reminder')->with('success', 'Reminder deleted successfully.');       
    }

    public function edit($id){

        $reminder = Reminder::find($id);

        return view('reminders.edit',['reminder' => $reminder]);

    }

    public function update(Request $request, $id){

        $reminder = Reminder::find($id);

        if (!$reminder) {
            return redirect()->back()->with('error', 'Reminder not found.');
        }
    
        $reminder->title = $request->title;
        $reminder->details = $request->details;

        $reminder->update();

        return redirect('/reminder')->with('success', 'Reminder deleted successfully.');
        
    }

}