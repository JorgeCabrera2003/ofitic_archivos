<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('archivos_registro', function (Blueprint $table) {
            if (!Schema::hasColumn('archivos_registro', 'fecha_documento')) {
                $table->date('fecha_documento')->nullable()->after('nombre_original');
            }
        });

        // Poblar la fecha de documentos existentes con la fecha en que se subieron (created_at)
        DB::table('archivos_registro')
            ->whereNull('fecha_documento')
            ->whereNotNull('created_at')
            ->update([
                'fecha_documento' => DB::raw('DATE(created_at)')
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('archivos_registro', function (Blueprint $table) {
            if (Schema::hasColumn('archivos_registro', 'fecha_documento')) {
                $table->dropColumn('fecha_documento');
            }
        });
    }
};
