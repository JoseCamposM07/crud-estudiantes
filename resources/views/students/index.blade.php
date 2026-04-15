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
                <th>Opciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->semester }}</td>
                    <td>{{ $student->career->name }}</td>
                    <td>
                        <a href="{{ route("students.updateForm", $student->id) }}">
                            <button>Cambio</button>
                        </a>

                        <form action="{{ route("students.delete", $student->id) }}" method="POST">
                            @csrf
                            @method("DELETE")
                            <button type="submit">Baja</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection