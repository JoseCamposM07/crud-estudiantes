@extends('layouts.layout')
@section('content')
    <h2>Cambio a Estudiante</h2>
    
    <form action="{{ route("students.update", $student->id) }}" method="POST">
        @csrf
        @method("PUT")
        <label for="name">Nombre del alumno</label>
        <input type="text" name="name" id="name" value="{{ $student->name }}">

        <label for="email">Correo del alumno</label>
        <input type="email" name="email" id="email" value="{{ $student->email }}">

        <label for="semester">Semestre del alumno</label>
        <input type="number" name="semester" id="semester" value="{{ $student->semester }}">

        <label for="career">Carrera del alumno</label>
        <select name="career" id="career">
            <option value="">Seleccione una carrera</option>
            @foreach ($careers as $career)
                <option value="{{ $career->id }}" {{ $student->id_career == $career->id ? 'selected' : '' }}>
                    {{ $career->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">
            Guardar Cambios
        </button>
    </form>
@endsection