<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('especie_id')
                ->constrained('especies')
                ->onDelete('cascade');
            $table->string('codigo_historial', 30)->unique();
            $table->string('nombre', 100);
            $table->string('raza', 80);
            $table->integer('edad_meses')->default(0);
            $table->string('nombre_propietario', 150);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
