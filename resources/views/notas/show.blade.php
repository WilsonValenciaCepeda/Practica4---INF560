@extends('layouts.app')

@section('title', $nota->titulo)

@section('content')
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold">{{ $nota->titulo }}</h2>
        <p class="text-sm text-gray-500">{{ $nota->categoria }} · {{ $nota->created_at->format('d/m/Y H:i') }}</p>
        <p class="mt-4 whitespace-pre-line">{{ $nota->contenido }}</p>
        <p class="mt-2">⭐ {{ $nota->fijado ? 'Fijado' : 'No fijado' }}</p>
        <div class="mt-6 flex space-x-2">
            <a href="{{ route('notas.edit', $nota) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">Editar</a>
            <a href="{{ route('notas.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Volver</a>
        </div>
    </div>
@endsection