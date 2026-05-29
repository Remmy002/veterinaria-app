<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Especie extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'requiere_vacuna_rabia'];

    protected $casts = ['requiere_vacuna_rabia' => 'boolean'];

    public function mascotas()
    {
        return $this->hasMany(Mascota::class);
    }
}