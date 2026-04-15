@extends('layouts.layout')
@section('content')
    <h2>Alta de Estudiante</h2>
    
    <form action="{{ route("students.create") }}" method="POST">
        @csrf
        <label for="name">Nombre del alumno</label>
        <input type="text" name="name" id="name">

        <label for="email">Correo del alumno</label>
        <input type="email" name="email" id="email">

        <label for="semester">Semestre del alumno</label>
        <input type="number" name="semester" id="semester">

        <button type="submit">
            Guardar Estudiante
        </button>
    </form>
@endsection