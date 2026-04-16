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
                "semester" => "required|numeric|min:1|max:12",
                "career" => "required"
            ],
            [
                "name.required" => "El nombre del estudiante es obligatorio.",
                "name.string" => "El nombre del estudiante debe ser texto",
                "name.max" => "El nombre del estudiante debe tener 255 carácteres como máximo",
                "email.required" => "El correo del estudiante es obligatorio",
                "semester.required" => "El semestre del estudiante es obligatorio",
                "semester.numeric" => "El semestre del estudiante debe ser un número",
                "semester.min" => "El semestre mínimo del estudiante debe ser 1",
                "semester.max" => "El semestre máximo del estudiante debe ser 12",
                "career.required" => "La carrera del estudiante es obligatoria"
            ]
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
                "semester" => "required|numeric|min:1|max:12",
                "career" => "required"
            ],
            [
                "name.required" => "El nombre del estudiante es obligatorio.",
                "name.string" => "El nombre del estudiante debe ser texto",
                "name.max" => "El nombre del estudiante debe tener 255 carácteres como máximo",
                "email.required" => "El correo del estudiante es obligatorio",
                "semester.required" => "El semestre del estudiante es obligatorio",
                "semester.numeric" => "El semestre del estudiante debe ser un número",
                "semester.min" => "El semestre mínimo del estudiante debe ser 1",
                "semester.max" => "El semestre máximo del estudiante debe ser 12",
                "career.required" => "La carrera del estudiante es obligatoria"
            ]
        );

        $student = Student::findOrFail($id);
        $student->name = $request->name;
        $student->email = $request->email;
        $student->semester = $request->semester;
        $student->id_career = $request->career;

        $student->save();

        return redirect()->route("students")->with("success", "Cambio a estudiante exitoso");
    }

    public function delete($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->back()->with("success", "Baja de estudiante exitosa");
    }
}
