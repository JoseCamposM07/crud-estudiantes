<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        $title = "Inicio";
        return view("welcome", compact("title"));
    }
}
