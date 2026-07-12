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
    Schema::create('libros', function (Blueprint $table) {
        $table->id(); // ID autoincrementable
        $table->string('titulo'); // Título del libro
        $table->string('autor'); // Nombre del autor
        $table->string('isbn'); // ISBN del libro
        $table->string('editorial'); // Editorial del libro
        $table->string('categoria')->nullable(); // Categoría del libro (opcional)
        $table->string('descripcion')->nullable(); // Descripción del libro (opcional)
        $table->integer('anio_publicacion')->nullable(); // Año (opcional)
        $table->timestamps(); // Crea las columnas created_at y updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
