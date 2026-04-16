@extends('layouts.layout')
@section('content')
    <h2 class="text-5xl mb-5 font-semibold text-blue-900">Cambio a Estudiante</h2>
    
    <form action="{{ route("students.update", $student->id) }}" method="POST" class="flex flex-col w-125 border-2 border-blue-900 rounded-xl p-4 gap-2">
        @csrf
        @method("PUT")
        
        <div class="flex flex-col mb-3">
            <label for="name" class="text-md font-bold text-blue-900">
                Nombre del alumno <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" id="name" value="{{ $student->name }}" class="border-2 border-blue-900 rounded-lg p-1">
            @error("name")
                <span class="text-red-500 text-sm font-semibold">{{ $message }}</span>
            @enderror
        </div>

        <div>
            <label for="email" class="text-md font-bold text-blue-900">
                Correo del alumno <span class="text-red-500">*</span>
            </label>
            <input type="email" name="email" id="email" value="{{ $student->email }}" class="border-2 border-blue-900 rounded-lg p-1">
            @error("email")
                <span class="text-red-500 text-sm font-semibold">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col mb-3">
            <label for="semester" class="text-md font-bold text-blue-900">
                Semestre del alumno <span class="text-red-500">*</span>
            </label>
            <input type="number" name="semester" id="semester" value="{{ $student->semester }}" class="border-2 border-blue-900 rounded-lg p-1">
            @error("semester")
                <span class="text-red-500 text-sm font-semibold">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex flex-col mb-3">
            <label for="career" class="text-md font-bold text-blue-900">
                Carrera del alumno <span class="text-red-500">*</span>
            </label>
            <select name="career" id="career" class="border-2 border-blue-900 rounded-lg p-1 mb-3">
                <option value="">Seleccione una carrera</option>
                @foreach ($careers as $career)
                    <option value="{{ $career->id }}" {{ $student->id_career == $career->id ? 'selected' : '' }}>
                        {{ $career->name }}
                    </option>
                @endforeach
            </select>
            @error("career")
                <span class="text-red-500 text-sm font-semibold">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="border-2 border-blue-900 bg-blue-200 rounded-lg text-blue-900 font-bold p-2 hover:cursor-pointer">
            Guardar Cambios
        </button>
    </form>
@endsection