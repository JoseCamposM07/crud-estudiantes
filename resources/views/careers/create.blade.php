@extends('layouts.layout')
@section('content')
    <h1>Alta de Carrera</h1>

    <form action="{{ route("careers.create") }}" method="POST">
        @csrf
        <label for="name">Nombre de la Carrera</label>
        <input type="text" name="name" id="name">

        <label for="description">Descripción de la Carrera</label>
        <textarea name="description" id="description"></textarea>

        <button type="submit">
            Guardar Carrera
        </button>
    </form>
@endsection