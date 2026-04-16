<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Career;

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
        $careers = Career::all();
        return view("students.create", compact("title", "careers"));
    }

    public function create(Request $request)
    {
        $request->validate(
            [
                "name" => "required|string|max:255",
                "email" => "required",
                "semester" => "required|min:1|max:12",
                "career" => "required"
            ],
        );

        $student = new Student();
        $student->name = $request->name;
        $student->email = $request->email;
        $student->semester = $request->semester;
        $student->id_career = $request->career;

        $student->save();

        return redirect()->route("students")->with("success","Alta de estudiante correcta");
    }

    public function updateForm($id)
    {
        $title = "Cambio a Estudiante";
        $student = Student::findOrFail($id);
        $careers = Career::all();

        return view("students.update", compact("title", "student", "careers"));
    }

    public function update(Request $request, $id)
    {
        $request->validate(
            [
                "name" => "required|string|max:255",
                "email" => "required",
                "semester" => "required|min:1|max:12",
                "career" => "required"
            ],
        );

        $student = Student::findOrFail($id);
        $student->name = $request->name;
        $student->email = $request->email;
        $student->semester = $request->semester;
        $student->id_career = $request->career;

        $student->save();

        return redirect()->route("students");
    }

    public function delete($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->back();
    }
}
