@extends('layouts.app')

@section('title', 'Crear nota')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-gray-900 rounded-xl border border-gray-800 p-6">
            <h2 class="text-2xl font-light text-gray-200 mb-6">📝 Nueva nota</h2>
            
            <form action="{{ route('notas.store') }}" method="POST">
                @csrf
                
                <div class="mb-5">
                    <label class="block text-gray-300 text-sm mb-2">Título</label>
                    <input type="text" name="titulo" value="{{ old('titulo') }}" 
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-gray-200 focus:outline-none focus:border-gray-500 transition">
                    @error('titulo') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div class="mb-5">
                    <label class="block text-gray-300 text-sm mb-2">Contenido</label>
                    <textarea name="contenido" rows="6" 
                              class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-gray-200 focus:outline-none focus:border-gray-500 transition">{{ old('contenido') }}</textarea>
                    @error('contenido') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div class="mb-5">
                    <label class="block text-gray-300 text-sm mb-2">Categoría</label>
                    <select name="categoria" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 text-gray-200 focus:outline-none focus:border-gray-500">
                        <option value="Personal">Personal</option>
                        <option value="Trabajo">Trabajo</option>
                        <option value="Estudio">Estudio</option>
                        <option value="Ideas">Ideas</option>
                    </select>
                    @error('categoria') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                
                <div class="mb-6">
                    <label class="flex items-center gap-2 text-gray-300 text-sm">
                        <input type="checkbox" name="fijado" value="1" {{ old('fijado') ? 'checked' : '' }}
                               class="bg-gray-800 border-gray-700 rounded">
                        ⭐ Fijar esta nota (aparecerá destacada)
                    </label>
                </div>
                
                <div class="flex gap-3">
                    <button type="submit" class="px-6 py-2 bg-gray-700 hover:bg-gray-600 text-gray-200 rounded-lg transition">
                        Guardar nota
                    </button>
                    <a href="{{ route('notas.index') }}" class="px-6 py-2 border border-gray-700 text-gray-400 rounded-lg hover:bg-gray-800 transition">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection