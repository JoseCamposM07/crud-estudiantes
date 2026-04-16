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

    public function create(Request $request)
    {
        $request->validate(
            [
                "name" => "required"
            ],
            [
                "name.required" => "El nombre de la carrera es obligatorio."
            ]
        );

        $career = new Career();
        $career->name = $request->name;
        $career->description = $request->description;

        $career->save();

        return redirect()->route("careers")->with("success", "Alta de carrera exitosa");
    }

    public function updateForm($id)
    {
        $title = "Cambio a Carrera";
        $career = Career::findOrFail($id);
        return view("careers.update", compact("title", "career"));
    }

    public function update(Request $request, $id)
    {
        $request->validate(
            [
                "name" => "required"
            ]
        );

        $career = Career::findOrFail($id);
        $career->name = $request->name;
        $career->description = $request->description;

        $career->save();

        return redirect()->route("careers")->with("success", "Cambio a carrera exitoso");
    }

    public function delete($id)
    {
        $career = Career::findOrFail($id);
        $career->delete();

        return redirect()->back()->with("success", "Baja de carrera exitosa");
    }
}
