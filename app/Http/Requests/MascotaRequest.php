<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MascotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mascotaId = $this->route('mascota')?->id ?? 'NULL';

        return [
            'especie_id'         => 'required|exists:especies,id',
            'codigo_historial'   => 'required|string|max:30|unique:mascotas,codigo_historial,' . $mascotaId,
            'nombre'             => 'required|string|max:100',
            'raza'               => 'required|string|max:80',
            'edad_meses'         => 'required|integer|min:0',
            'nombre_propietario' => 'required|string|max:150',
        ];
    }

    public function messages(): array
    {
        return [
            'especie_id.required'         => 'Debes seleccionar una especie.',
            'especie_id.exists'           => 'La especie seleccionada no existe.',
            'codigo_historial.required'   => 'El código de historial es obligatorio.',
            'codigo_historial.unique'     => 'Este código de historial ya está registrado.',
            'nombre.required'             => 'El nombre de la mascota es obligatorio.',
            'raza.required'               => 'La raza es obligatoria.',
            'edad_meses.required'         => 'La edad en meses es obligatoria.',
            'edad_meses.min'              => 'La edad no puede ser negativa.',
            'nombre_propietario.required' => 'El nombre del propietario es obligatorio.',
        ];
    }
}