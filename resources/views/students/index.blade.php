@extends('layouts.layout')
@section('content')
    <h1>Estudiantes</h1>
    <a href="{{ route("students.createForm") }}">Alta de Estudiante</a>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Semestre</th>
                <th>Carrera</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->semester }}</td>
                    <td>{{ $student->career->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection