<?php

use App\Http\Controllers\IndexController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get("/", [IndexController::class, "index"])->name("home");

// ====================
// Rutas de Estudiantes
// ====================
Route::get("/students", [StudentController::class, "index"])->name("students");

Route::get("/students/createForm", [StudentController::class, "createForm"])->name("students.createForm");

Route::post("/students/create", [StudentController::class, "create"])->name("students.create");

Route::get("/students/{id}/updateForm", [StudentController::class, "updateForm"])->name("students.updateForm");

Route::put("/students/{id}/update", [StudentController::class, "update"])->name("students.update");

Route::delete("/students/{id}/delete", [StudentController::class, "delete"])->name("students.delete");