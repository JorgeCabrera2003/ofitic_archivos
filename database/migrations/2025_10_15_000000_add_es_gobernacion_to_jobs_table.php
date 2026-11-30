<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('jobs') && !Schema::hasColumn('jobs', 'es_gobernacion')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->boolean('es_gobernacion')->default(true)->after('nombre');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('jobs') && Schema::hasColumn('jobs', 'es_gobernacion')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->dropColumn('es_gobernacion');
            });
        }
    }
};

