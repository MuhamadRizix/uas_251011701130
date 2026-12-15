<?php

namespace App\Http\Controllers;

use App\Models\Dessert;

class HomeController extends Controller
{
    public function index()
    {
        $desserts = Dessert::latest()->get();

        return view('home', compact('desserts'));
    }
}
