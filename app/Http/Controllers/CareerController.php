<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Career;

class CareerController extends Controller
{
    public function index()
    {
        $title = "Carreras";
        $careers = Career::all();
        return view("careers.index", compact("title", "careers"));
    }

    public function createForm()
    {
        $title = "Alta de Carrera";
        return view("careers.create", compact("title"));
    }
}
