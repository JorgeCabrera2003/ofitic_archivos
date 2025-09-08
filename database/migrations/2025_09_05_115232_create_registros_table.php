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
        Schema::create('registros', function (Blueprint $table) {
            $table->id(); // Campo de ID auto incrementable
            $table->string('archivista');
            $table->string('nro_registro')->unique();
            $table->text('descripcion'); // Apellido
            $table->string('oficina');
            $table->string('tipo'); // Género
            $table->timestamps(); // Created at y Updated at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registros');
    }
};
