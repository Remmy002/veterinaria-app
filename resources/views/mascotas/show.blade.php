@extends('layouts.app')
@section('title', $mascota->nombre)

@section('content')
<div class="max-w-2xl mx-auto">
  <a href="{{ route('mascotas.index') }}"
     class="text-sm text-slate-500 hover:text-slate-800 mb-4 inline-block">← Volver</a>

  <div class="bg-white rounded shadow-sm p-6">
    <div class="flex items-center gap-2 mb-4">
      <span class="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded text-xs font-medium">
        {{ $mascota->especie->nombre }}
      </span>
      @if($mascota->especie->requiere_vacuna_rabia)
        <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs">
          💉 Requiere vacuna antirrábica
        </span>
      @endif
    </div>

    <h1 class="text-2xl font-bold mb-1">{{ $mascota->nombre }}</h1>
    <p class="text-slate-500 font-mono text-sm mb-4">{{ $mascota->codigo_historial }}</p>

    <dl class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
      <dt class="text-slate-500">Raza</dt>
      <dd>{{ $mascota->raza }}</dd>
      <dt class="text-slate-500">Edad</dt>
      <dd>{{ $mascota->edad_meses }} meses</dd>
      <dt class="text-slate-500">Propietario</dt>
      <dd>{{ $mascota->nombre_propietario }}</dd>
      <dt class="text-slate-500">Registrada</dt>
      <dd>{{ $mascota->created_at->format('d/m/Y H:i') }}</dd>
    </dl>
  </div>

  <div class="flex gap-3 mt-4">
    <a href="{{ route('mascotas.edit', $mascota) }}"
       class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded text-sm">Editar</a>
    <form action="{{ route('mascotas.destroy', $mascota) }}" method="POST"
          onsubmit="return confirm('¿Eliminar esta mascota?')">
      @csrf @method('DELETE')
      <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm">
        Eliminar
      </button>
    </form>
  </div>
</div>
@endsection