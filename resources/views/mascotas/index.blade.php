@extends('layouts.app')
@section('title', 'Mascotas')

@section('content')
<div class="flex items-center justify-between mb-6">
  <h1 class="text-2xl font-bold">Registro de Mascotas</h1>
</div>

@if($mascotas->isEmpty())
  <p class="text-slate-500 italic">No hay mascotas registradas aún.</p>
@else
  <div class="bg-white rounded shadow-sm overflow-hidden">
    <table class="w-full text-sm">
      <thead class="bg-emerald-800 text-white text-left">
        <tr>
          <th class="px-4 py-3">Código</th>
          <th class="px-4 py-3">Nombre</th>
          <th class="px-4 py-3">Especie</th>
          <th class="px-4 py-3">Raza</th>
          <th class="px-4 py-3">Edad (meses)</th>
          <th class="px-4 py-3">Propietario</th>
          <th class="px-4 py-3 text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @foreach($mascotas as $mascota)
          <tr class="border-b border-slate-100 {{ $loop->even ? 'bg-slate-50' : 'bg-white' }}">
            <td class="px-4 py-3 font-mono text-xs">{{ $mascota->codigo_historial }}</td>
            <td class="px-4 py-3 font-medium">{{ $mascota->nombre }}</td>
            <td class="px-4 py-3">
              <span class="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded text-xs">
                {{ $mascota->especie->nombre }}
              </span>
            </td>
            <td class="px-4 py-3">{{ $mascota->raza }}</td>
            <td class="px-4 py-3 text-center">{{ $mascota->edad_meses }}</td>
            <td class="px-4 py-3">{{ $mascota->nombre_propietario }}</td>
            <td class="px-4 py-3 text-center">
              <div class="flex gap-2 justify-center">
                <a href="{{ route('mascotas.show', $mascota) }}"
                   class="text-blue-600 hover:underline text-xs">Ver</a>
                <a href="{{ route('mascotas.edit', $mascota) }}"
                   class="text-amber-600 hover:underline text-xs">Editar</a>
                <form action="{{ route('mascotas.destroy', $mascota) }}" method="POST"
                      onsubmit="return confirm('¿Seguro que deseas eliminar esta mascota?')">
                  @csrf @method('DELETE')
                  <button class="text-red-600 hover:underline text-xs">Eliminar</button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
  <div class="mt-6">{{ $mascotas->links() }}</div>
@endif
@endsection