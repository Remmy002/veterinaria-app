<?php

namespace Database\Seeders;

use App\Models\Especie;
use Illuminate\Database\Seeder;

class EspecieSeeder extends Seeder
{
    public function run(): void
    {
        Especie::factory(5)->create();
    }
}