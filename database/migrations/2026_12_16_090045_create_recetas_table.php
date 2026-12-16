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
        Schema::create('recetas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 150);
            $table->text('descripcion');
            $table->integer('duracion');
            $table->string('dificultad', 20);
            $table->string('imagen')->nullable();
            $table->boolean('es_publica')->default(true);
            $table->integer('raciones');

            $table->foreignId('usuario_id')->constrained('usuarios');
            $table->foreignId('categoria_id')->constrained('categorias');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recetas');
    }
};
