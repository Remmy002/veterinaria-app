<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mascota extends Model
{
    use HasFactory;

    protected $fillable = [
        'especie_id', 'codigo_historial', 'nombre',
        'raza', 'edad_meses', 'nombre_propietario',
    ];

    protected $casts = ['edad_meses' => 'integer'];

    public function especie()
    {
        return $this->belongsTo(Especie::class);
    }
}