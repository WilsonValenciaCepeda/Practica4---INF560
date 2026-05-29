@extends('layouts.app')

@section('title', 'Mis notas')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-light text-gray-200">Todas las notas</h2>
            <p class="text-gray-500 text-sm mt-1">Gestiona tus apuntes fácilmente</p>
        </div>
        <a href="{{ route('notas.create') }}" 
           class="group px-5 py-2.5 bg-gray-800 hover:bg-gray-700 text-gray-200 rounded-lg transition-all duration-200 flex items-center gap-2 border border-gray-700">
            <span class="text-xl">+</span>
            <span class="text-sm font-medium">Nueva nota</span>
        </a>
    </div>

    @if($notas->isEmpty())
        <div class="text-center py-16 bg-gray-900/30 rounded-xl border border-gray-800">
            <p class="text-gray-500">📭 No hay notas aún. ¡Crea tu primera nota!</p>
        </div>
    @else
        <div class="grid gap-3">
            @foreach($notas as $nota)
                <div class="card-hover bg-gray-900 rounded-lg border border-gray-800 p-5 {{ $nota->fijado ? 'border-l-4 border-l-yellow-600' : '' }}">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                @if($nota->fijado)
                                    <span class="text-yellow-600 text-sm">⭐</span>
                                @endif
                                <h3 class="text-lg font-medium text-gray-200">{{ $nota->titulo }}</h3>
                                <span class="text-xs px-2 py-1 bg-gray-800 rounded-full text-gray-400">
                                    {{ $nota->categoria }}
                                </span>
                            </div>
                            <p class="text-gray-400 text-sm leading-relaxed">
                                {{ Str::limit($nota->contenido, 120) }}
                            </p>
                            <p class="text-gray-600 text-xs mt-2">
                                {{ $nota->created_at->format('d/m/Y · H:i') }}
                            </p>
                        </div>
                        <div class="flex gap-2 ml-4">
                            <a href="{{ route('notas.show', $nota) }}" 
                               class="text-gray-400 hover:text-blue-400 text-sm transition px-2 py-1">
                                Ver
                            </a>
                            <a href="{{ route('notas.edit', $nota) }}" 
                               class="text-gray-400 hover:text-yellow-400 text-sm transition px-2 py-1">
                                Editar
                            </a>
                            <form action="{{ route('notas.destroy', $nota) }}" method="POST" onsubmit="return confirm('¿Eliminar esta nota?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-400 text-sm transition px-2 py-1">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection