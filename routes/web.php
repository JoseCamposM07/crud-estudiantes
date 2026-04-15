<?php

use App\Http\Controllers\CareerController;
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



// =================
// Rutas de Carreras
// =================

Route::get("/careers", [CareerController::class, "index"])->name("careers");

Route::get("/careers/createForm", [CareerController::class, "createForm"])->name("careers.createForm");

Route::post("/careers/create", [CareerController::class, "create"])->name("careers.create");

Route::get("/careers/{id}/updateForm", [CareerController::class, "updateForm"])->name("careers.updateForm");

Route::put("/careers/{id}/update", [CareerController::class, "update"])->name("careers.update");

Route::delete("/careers/{id}/delete", [CareerController::class, "delete"])->name("careers.delete");