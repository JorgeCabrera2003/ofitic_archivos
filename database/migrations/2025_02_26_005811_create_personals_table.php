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
        Schema::create('personals', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->string('cedula')->unique();
            $table->string('nombre', 100);
            $table->string('apellido', 100);
            $table->string('telefono', 15)->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('ubicacion_fisica')->default('GOBERNACION DE LARA');
            $table->enum('estatus', ['activo', 'inactivo'])->default('activo');
            $table->string('photo')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personals');
    }
};
