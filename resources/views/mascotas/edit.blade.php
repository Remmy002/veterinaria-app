@extends('layouts.app')
@section('title', 'Editar Mascota')

@section('content')
<div class="max-w-2xl mx-auto">
  <h1 class="text-2xl font-bold mb-6">Editar Mascota</h1>

  <form action="{{ route('mascotas.update', $mascota) }}" method="POST"
        class="bg-white rounded shadow-sm p-6 space-y-4">
    @csrf
    @method('PUT')

    <div>
      <label class="block text-sm font-medium mb-1">Especie</label>
      <select name="especie_id"
              class="w-full border rounded px-3 py-2 @error('especie_id') border-red-500 @enderror">
        <option value="">Selecciona una especie...</option>
        @foreach($especies as $especie)
          <option value="{{ $especie->id }}"
            {{ old('especie_id', $mascota->especie_id) == $especie->id ? 'selected' : '' }}>
            {{ $especie->nombre }}
          </option>
        @endforeach
      </select>
      @error('especie_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Código de Historial</label>
      <input type="text" name="codigo_historial"
             value="{{ old('codigo_historial', $mascota->codigo_historial) }}"
             class="w-full border rounded px-3 py-2 @error('codigo_historial') border-red-500 @enderror">
      @error('codigo_historial') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Nombre de la Mascota</label>
      <input type="text" name="nombre"
             value="{{ old('nombre', $mascota->nombre) }}"
             class="w-full border rounded px-3 py-2 @error('nombre') border-red-500 @enderror">
      @error('nombre') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Raza</label>
      <input type="text" name="raza"
             value="{{ old('raza', $mascota->raza) }}"
             class="w-full border rounded px-3 py-2 @error('raza') border-red-500 @enderror">
      @error('raza') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Edad (en meses)</label>
      <input type="number" name="edad_meses" min="0"
             value="{{ old('edad_meses', $mascota->edad_meses) }}"
             class="w-full border rounded px-3 py-2 @error('edad_meses') border-red-500 @enderror">
      @error('edad_meses') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Nombre del Propietario</label>
      <input type="text" name="nombre_propietario"
             value="{{ old('nombre_propietario', $mascota->nombre_propietario) }}"
             class="w-full border rounded px-3 py-2 @error('nombre_propietario') border-red-500 @enderror">
      @error('nombre_propietario') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3 pt-2">
      <button type="submit"
              class="bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-2 rounded">
        Actualizar
      </button>
      <a href="{{ route('mascotas.show', $mascota) }}"
         class="text-slate-600 px-4 py-2 rounded border hover:bg-slate-50">Cancelar</a>
    </div>
  </form>
</div>
@endsection