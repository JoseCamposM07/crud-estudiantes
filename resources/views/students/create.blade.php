@extends('layouts.layout')
@section('content')
    <h2>Alta de Estudiante</h2>
    
    <form action="#" method="POST">
        @csrf
        <label for="name">Nombre del alumno</label>
        <input type="text">

        <label for="email">Correo del alumno</label>
        <input type="email">

        <label for="semester">Semestre del alumno</label>
        <input type="number">

        <button type="submit">
            Guardar Estudiante
        </button>
    </form>
@endsection