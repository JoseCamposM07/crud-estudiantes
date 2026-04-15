<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        $title = "Carreras";
        return view("careers.index", compact("title"));
    }
}
