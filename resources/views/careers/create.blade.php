@extends('layouts.layout')
@section('content')
    <h1 class="text-5xl mb-5 font-semibold text-green-900">Alta de Carrera</h1>

    <form action="{{ route("careers.create") }}" method="POST" class="flex flex-col w-125 border-2 border-green-900 rounded-xl p-4 gap-2">
        @csrf

        <div class="flex flex-col mb-3">
            <label for="name" class="text-md font-bold text-green-900">
                Nombre de la Carrera <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" id="name" class="border-2 border-green-900 rounded-lg p-1">
            @error("name")
                <span class="text-red-500 text-sm font-semibold">{{ $message }}</span>
            @enderror
        </div>

        <label for="description" class="text-md font-bold text-green-900">
            Descripción de la Carrera
        </label>
        <textarea name="description" id="description" cols="5" class="h-40 border-2 border-green-900 rounded-lg p-1 mb-3"></textarea>

        <button type="submit" class="border-2 border-green-900 bg-green-200 rounded-lg text-green-900 font-bold p-2 hover:cursor-pointer">
            Guardar Carrera
        </button>
    </form>
@endsection