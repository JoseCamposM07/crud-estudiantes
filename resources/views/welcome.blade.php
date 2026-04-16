@extends('layouts.layout')
@section('content')
    <h1 class="text-5xl mb-5 font-semibold text-red-900">Sistema ABC de Estudiantes</h1>

    <div class="w-100 bg-blue-200 border-blue-900 border-2 rounded-xl px-3 pt-3 pb-5 mb-5">
        <h1 class="text-2xl font-bold mb-2 text-blue-900">Estudiantes</h1>
        <h3 class="text-lg mb-4 font-semibold text-blue-600">Página de acciones para los estudiantes</h3>
        <a href="{{ route("students") }}" class="border-2 rounded-lg p-2 bg-blue-600 border-blue-900 font-semibold text-blue-200">
            Ir a Estudiantes
        </a>
    </div>

    <div class="w-100 bg-green-200 border-green-900 border-2 rounded-xl px-3 pt-3 pb-5 mb-5">
        <h1 class="text-2xl font-bold mb-2 text-green-900">Carreras</h1>
        <h3 class="text-lg mb-4 font-semibold text-green-600">Página de acciones para las carreras</h3>
        <a href="{{ route("careers") }}" class="border-2 rounded-lg p-2 bg-green-600 border-green-900 font-semibold text-green-200">
            Ir a Carreras
        </a>
    </div>
@endsection