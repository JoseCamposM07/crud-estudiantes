<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $title = "Estudiantes";
        $students = Student::with("Career")->get();
        return view("students.index", compact("title", "students"));
    }

    public function createForm()
    {
        $title = "Alta de Estudiante";
        return view("students.create", compact("title"));
    }

    public function create(Request $request)
    {
        $request->validate(
            [
                "name" => "required|string|max:255",
                "email" => "required",
                "semester" => "required|min:1|max:12"
            ],
        );

        $student = new Student();
        $student->name = $request->name;
        $student->email = $request->email;
        $student->semester = $request->semester;
        $student->id_career = 1;

        $student->save();

        return redirect()->route("students");
    }
}
