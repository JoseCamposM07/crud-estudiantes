@extends('layouts.layout')
@section('content')
    <h1 class="text-5xl mb-5 font-semibold text-blue-900">Estudiantes</h1>
    <div class="flex w-295 justify-end mb-5">
        <a href="{{ route("students.createForm") }}" class="border-2 rounded-lg p-2 bg-blue-600 border-blue-900 font-semibold text-blue-200">
            Alta de Estudiante
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-700 p-2 text-white font-semibold mb-3 flex w-full justify-center">
            {{ session('success') }}
        </div>
    @endif

    <table class="border-2 border-blue-900">
        <thead>
            <tr class="border-b-2 border-dashed border-b-blue-900">
                <th class="min-w-60 max-w-xl text-left pl-2 border-r-2 border-r-blue-900 text-lg">
                    Nombre
                </th>

                <th class="min-w-80 max-w-xl text-left pl-2 border-r-2 border-r-blue-900 text-lg">
                    Correo
                </th>

                <th class="min-w-35 max-w-xl text-left pl-2 border-r-2 border-r-blue-900 text-lg">
                    Semestre
                </th>
                
                <th class="min-w-90 max-w-3xl text-left pl-2 border-r-2 border-r-blue-900 text-lg">
                    Carrera
                </th>

                <th class="min-w-30 text-left pl-2 text-lg">Opciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr class="border-b-2 border-b-blue-900 border-dashed">
                    <td class="pl-2 border-r-2 border-r-blue-900">{{ $student->name }}</td>
                    <td class="pl-2 border-r-2 border-r-blue-900">{{ $student->email }}</td>
                    <td class="pl-2 border-r-2 border-r-blue-900">{{ $student->semester }}° semestre</td>
                    <td class="pl-2 border-r-2 border-r-blue-900">{{ $student->career->name }}</td>
                    <td class="flex flex-col justify-center items-center py-2">
                        <form action="{{ route("students.delete", $student->id) }}" method="POST" id="delete-student-{{ $student->id }}">
                            @csrf
                            @method("DELETE")
                            <button type="button" class="bg-red-200 border-red-900 border-2 rounded-lg p-1 text-red-900 font-semibold hover:cursor-pointer" onclick="confirmDelete({{ $student->id }})">
                                Baja
                            </button>
                        </form>

                        <a href="{{ route("students.updateForm", $student->id) }}">
                            <button class="bg-blue-200 border-blue-900 border-2 rounded-lg p-1 text-blue-900 font-semibold hover:cursor-pointer">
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
                title: "Baja estudiante",
                text: "Desea dar de baja al estudiante?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Dar de baja",
                confirmButtonColor: "#3085D6",
                cancelButtonText: "Cancelar",
                cancelButtonColor: "#D33"
            }).then((result) => {
                if(result.isConfirmed){
                    document.getElementById("delete-student-"+id).submit();
                }
            })
        }
    </script>
@endsection