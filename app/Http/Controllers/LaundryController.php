<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;


class LaundryController extends Controller
{

    public function index(Request $request)
    {
        return Inertia::render('Laundry/Index');
    }


}
