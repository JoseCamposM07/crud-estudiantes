@extends('layouts.layout')
@section('content')
    <h1>Cambio a Carrera</h1>

    <form action="{{ route("careers.update", $career->id) }}" method="POST">
        @csrf
        @method("PUT")
        <label for="name">Nombre de la Carrera</label>
        <input type="text" name="name" id="name" value="{{ $career->name }}">

        <label for="description">Descripción de la Carrera</label>
        <textarea name="description" id="description">{{ $career->description }}</textarea>

        <button type="submit">
            Guardar Cambios
        </button>
    </form>
@endsection