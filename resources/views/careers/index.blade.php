@extends('layouts.layout')
@section('content')
    <h1 class="text-5xl mb-5 font-semibold text-green-900">Carreras</h1>
    <div class="flex w-295 justify-end mb-5">
        <a href="{{ route("careers.createForm") }}" class="border-2 rounded-lg p-2 bg-green-600 border-green-900 font-semibold text-green-200">
            Alta de Carrera
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-700 p-2 text-white font-semibold mb-3 flex w-full justify-center">
            {{ session('success') }}
        </div>
    @endif

    <table class="border-2 border-green-900">
        <thead>
            <tr class="border-b-2 border-dashed border-b-green-900">
                <th class="min-w-90 text-left pl-2 border-r-2 border-r-green-900 text-lg">
                    Nombre
                </th>

                <th class="min-w-90 max-w-160 text-left pl-2 border-r-2 border-r-green-900 text-lg">
                    Descripción
                </th>

                <th class="min-w-30 text-left pl-2 text-lg">Opciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($careers as $career)
                <tr class="border-b-2 border-b-green-900 border-dashed">
                    <td class="pl-2 border-r-2 border-r-green-900">{{ $career->name }}</td>
                    <td class="min-w-90 max-w-160 pl-2 border-r-2 border-r-green-900">{{ $career->description }}</td>
                    <td class="flex flex-col justify-center items-center py-2">
                        <form action="{{ route("careers.delete", $career->id) }}" method="POST" id="delete-career-{{ $career->id }}">
                            @csrf
                            @method("DELETE")
                            <button type="button" class="bg-red-200 border-red-900 border-2 rounded-lg p-1 text-red-900 font-semibold hover:cursor-pointer" onclick="confirmDelete({{ $career->id }})">
                                Baja
                            </button>
                        </form>

                        <a href="{{ route("careers.updateForm", $career->id) }}">
                            <button class="bg-green-200 border-green-900 border-2 rounded-lg p-1 text-green-900 font-semibold hover:cursor-pointer">
                                Cambio
                            </button>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        function confirmDelete(id){
            Swal.fire({
                title: "Baja de carrera",
                text: "Desea dar de baja la carrera?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Dar de baja",
                confirmButtonColor: "#3085D6",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#D33"
            }).then((result) => {
                document.getElementById("delete-career-"+id).submit();
            })
        }
    </script>
@endsection