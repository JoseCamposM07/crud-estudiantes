@extends('layouts.layout')
@section('content')
    <h1>Carreras</h1>
    <a href="{{ route("careers.createForm") }}">Alta de Carrera</a>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Opciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($careers as $career)
                <tr>
                    <td>{{ $career->name }}</td>
                    <td>{{ $career->description }}</td>
                    <td>
                        <a href="#">
                            <button>Baja</button>
                        </a>

                        <a href="{{ route("careers.updateForm", $career->id) }}">
                            <button>Cambio</button>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection