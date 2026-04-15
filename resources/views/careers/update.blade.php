@extends('layouts.layout')
@section('content')
    <h1>Cambio a Carrera</h1>

    <form action="#" method="POST">
        @csrf
        <label for="name">Nombre de la Carrera</label>
        <input type="text" name="name" id="name" value="{{ $career->name }}">

        <label for="description">Descripción de la Carrera</label>
        <textarea name="description" id="description">{{ $career->description }}</textarea>

        <button type="submit">
            Guardar Carrera
        </button>
    </form>
@endsection