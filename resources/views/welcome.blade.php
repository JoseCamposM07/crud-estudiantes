@extends('layouts.layout')
@section('content')
    <h1>Sistema ABC de Estudiantes</h1>

    <div>
        <h1>Estudiantes</h1>
        <h3>Página de acciones para los estudiantes</h3>
        <a href="{{ route("students") }}">
            Ir a Estudiantes
        </a>
    </div>

    <div>
        <h1>Carreras</h1>
        <h3>Página de acciones para las carreras</h3>
        <a href="{{ route("careers") }}">
            Ir a Carreras
        </a>
    </div>
@endsection