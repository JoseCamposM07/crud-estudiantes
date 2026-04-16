@extends('layouts.layout')
@section('content')
    <h1 class="text-5xl mb-5 font-semibold text-green-900">Cambio a Carrera</h1>

    <form action="{{ route("careers.update", $career->id) }}" method="POST" class="flex flex-col w-125 border-2 border-green-900 rounded-xl p-4 gap-2">
        @csrf
        @method("PUT")

        <div class="flex flex-col mb-3">
            <label for="name" class="text-md font-bold text-green-900">
                Nombre de la Carrera <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name" id="name" value="{{ $career->name }}" class="border-2 border-green-900 rounded-lg p-1">
            @error("name")
                <span class="text-red-500 text-sm font-semibold">{{ $message }}</span>
            @enderror
        </div>

        <label for="description" class="text-md font-bold text-green-900">
            Descripción de la Carrera
        </label>
        <textarea name="description" id="description" cols="5" class="h-40 resize-none border-2 border-green-900 rounded-lg p-1 mb-3">
            {{ $career->description }}
        </textarea>

        <button type="submit" class="border-2 border-green-900 bg-green-200 rounded-lg text-green-900 font-bold p-2 hover:cursor-pointer">
            Guardar Cambios
        </button>
    </form>
@endsection