<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $title = "Estudiantes";
        return view("students.index", compact("title"));
    }

    public function createForm()
    {
        $title = "Alta de Estudiante";
        return view("students.create", compact("title"));
    }
}
