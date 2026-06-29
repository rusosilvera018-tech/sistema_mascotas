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
    Schema::create('pets', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');     // Nombre de la mascota [6]
        $table->string('especie');  // Especie (Perro, Gato, etc.) [6]
        $table->integer('edad');     // Edad [6]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
