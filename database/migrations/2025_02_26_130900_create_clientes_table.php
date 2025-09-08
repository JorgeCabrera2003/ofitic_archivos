<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id(); // Campo de ID auto incrementable
            $table->string('nac');
            $table->string('cedula')->unique(); // Cédula única
            $table->string('nombre'); // Nombre
            $table->string('apellido'); // Apellido
            $table->string('gender'); // Género
            $table->date('fecnac'); // Fecha de Nacimiento
            $table->boolean('type')->default(0);
            $table->boolean('nuevo')->default(0);
            $table->timestamps(); // Created at y Updated at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clientes');
    }
}
