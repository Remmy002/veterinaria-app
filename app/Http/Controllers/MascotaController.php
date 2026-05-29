<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use App\Models\Especie;
use App\Http\Requests\MascotaRequest;

class MascotaController extends Controller
{
    public function index()
    {
        $mascotas = Mascota::with('especie')->latest()->paginate(10);
        return view('mascotas.index', compact('mascotas'));
    }

    public function create()
    {
        $especies = Especie::orderBy('nombre')->get();
        return view('mascotas.create', compact('especies'));
    }

    public function store(MascotaRequest $request)
    {
        Mascota::create($request->validated());
        return redirect()->route('mascotas.index')
                         ->with('success', 'Mascota registrada correctamente.');
    }

    public function show(Mascota $mascota)
    {
        $mascota->load('especie');
        return view('mascotas.show', compact('mascota'));
    }

    public function edit(Mascota $mascota)
    {
        $especies = Especie::orderBy('nombre')->get();
        return view('mascotas.edit', compact('mascota', 'especies'));
    }

    public function update(MascotaRequest $request, Mascota $mascota)
    {
        $mascota->update($request->validated());
        return redirect()->route('mascotas.index')
                         ->with('success', 'Mascota actualizada correctamente.');
    }

    public function destroy(Mascota $mascota)
    {
        $mascota->delete();
        return redirect()->route('mascotas.index')
                         ->with('success', 'Mascota eliminada correctamente.');
    }
}