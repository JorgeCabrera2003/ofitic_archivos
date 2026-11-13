<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Verifica si un índice existe en una tabla sin lanzar error.
     */
    private function hasIndex(string $table, string $indexName): bool
    {
        $database = DB::getDatabaseName();
        $count = DB::table('information_schema.statistics')
            ->where('table_schema', $database)
            ->where('table_name', $table)
            ->where('index_name', $indexName)
            ->count();

        return $count > 0;
    }

    /**
     * Verifica si una clave foránea existe en una tabla.
     */
    private function hasForeignKey(string $table, string $constraintName): bool
    {
        $database = DB::getDatabaseName();
        $count = DB::table('information_schema.table_constraints')
            ->where('table_schema', $database)
            ->where('table_name', $table)
            ->where('constraint_name', $constraintName)
            ->where('constraint_type', 'FOREIGN KEY')
            ->count();

        return $count > 0;
    }

    public function up(): void
    {
        // 1. Tabla: archivos_registro
        if (!Schema::hasTable('archivos_registro')) {
            Schema::create('archivos_registro', function (Blueprint $table) {
                $table->id();
                $table->string('registro_id');
                $table->string('archivo_id');
                $table->string('nombre_original');
                $table->string('estado')->default('activo');
                $table->timestamps();
            });
        } else {
            Schema::table('archivos_registro', function (Blueprint $table) {
                if (!Schema::hasColumn('archivos_registro', 'registro_id')) {
                    $table->string('registro_id');
                }
                if (!Schema::hasColumn('archivos_registro', 'archivo_id')) {
                    $table->string('archivo_id');
                }
                if (!Schema::hasColumn('archivos_registro', 'nombre_original')) {
                    $table->string('nombre_original');
                }
                if (!Schema::hasColumn('archivos_registro', 'estado')) {
                    $table->string('estado')->default('activo');
                }
                if (!Schema::hasColumn('archivos_registro', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('archivos_registro', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });
        }

        // 2. Tabla: clientes
        if (!Schema::hasTable('clientes')) {
            Schema::create('clientes', function (Blueprint $table) {
                $table->increments('id');
                $table->string('nac', 100)->nullable();
                $table->string('cedula', 100)->nullable();
                $table->string('apellido', 100)->nullable();
                $table->string('nombre', 100)->nullable();
                $table->string('gender', 100)->nullable();
                $table->string('fecnac', 100)->nullable();
                $table->string('type', 1)->default('1');
            });
        } else {
            Schema::table('clientes', function (Blueprint $table) {
                if (!Schema::hasColumn('clientes', 'nac')) {
                    $table->string('nac', 100)->nullable();
                }
                if (!Schema::hasColumn('clientes', 'cedula')) {
                    $table->string('cedula', 100)->nullable();
                }
                if (!Schema::hasColumn('clientes', 'apellido')) {
                    $table->string('apellido', 100)->nullable();
                }
                if (!Schema::hasColumn('clientes', 'nombre')) {
                    $table->string('nombre', 100)->nullable();
                }
                if (!Schema::hasColumn('clientes', 'gender')) {
                    $table->string('gender', 100)->nullable();
                }
                if (!Schema::hasColumn('clientes', 'fecnac')) {
                    $table->string('fecnac', 100)->nullable();
                }
                if (!Schema::hasColumn('clientes', 'type')) {
                    $table->string('type', 1)->default('1');
                }
            });
        }

        // 3. Tabla: failed_jobs
        if (!Schema::hasTable('failed_jobs')) {
            Schema::create('failed_jobs', function (Blueprint $table) {
                $table->id();
                $table->string('uuid')->unique();
                $table->text('connection');
                $table->text('queue');
                $table->longText('payload');
                $table->longText('exception');
                $table->timestamp('failed_at')->useCurrent();
            });
        } elseif (!$this->hasIndex('failed_jobs', 'failed_jobs_uuid_unique')) {
            Schema::table('failed_jobs', function (Blueprint $table) {
                $table->unique('uuid', 'failed_jobs_uuid_unique');
            });
        }

        // 4. Tabla: fingerprints
        if (!Schema::hasTable('fingerprints')) {
            Schema::create('fingerprints', function (Blueprint $table) {
                $table->id();
                $table->binary('fingerprint');
                $table->integer('fid');
                $table->text('case_id');
                $table->timestamps();
            });
        }

        // 5. Tabla: jobs
        if (!Schema::hasTable('jobs')) {
            Schema::create('jobs', function (Blueprint $table) {
                $table->id();
                $table->string('nombre');
                $table->timestamps();
                $table->softDeletes();
            });
        } else {
            Schema::table('jobs', function (Blueprint $table) {
                if (!Schema::hasColumn('jobs', 'nombre')) {
                    $table->string('nombre')->after('id');
                }
                if (!Schema::hasColumn('jobs', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('jobs', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
                if (!Schema::hasColumn('jobs', 'deleted_at')) {
                    $table->softDeletes();
                }
            });

            if ($this->hasIndex('jobs', 'jobs_nombre_unique')) {
                Schema::table('jobs', function (Blueprint $table) {
                    $table->dropUnique('jobs_nombre_unique');
                });
            }
        }

        // 6. Tabla: password_reset_tokens
        if (!Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        // 7. Tabla: personals
        if (!Schema::hasTable('personals')) {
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
        } else {
            if (!$this->hasIndex('personals', 'personals_cedula_unique')) {
                Schema::table('personals', function (Blueprint $table) {
                    $table->unique('cedula', 'personals_cedula_unique');
                });
            }
            if (!$this->hasIndex('personals', 'personals_email_unique')) {
                Schema::table('personals', function (Blueprint $table) {
                    $table->unique('email', 'personals_email_unique');
                });
            }
        }

        // 8. Tabla: personal_access_tokens
        if (!Schema::hasTable('personal_access_tokens')) {
            Schema::create('personal_access_tokens', function (Blueprint $table) {
                $table->id();
                $table->morphs('tokenable');
                $table->string('name');
                $table->string('token', 64)->unique();
                $table->text('abilities')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();
            });
        } else {
            if (!$this->hasIndex('personal_access_tokens', 'personal_access_tokens_token_unique')) {
                Schema::table('personal_access_tokens', function (Blueprint $table) {
                    $table->unique('token', 'personal_access_tokens_token_unique');
                });
            }
            if (!$this->hasIndex('personal_access_tokens', 'personal_access_tokens_tokenable_type_tokenable_id_index')) {
                Schema::table('personal_access_tokens', function (Blueprint $table) {
                    $table->index(['tokenable_type', 'tokenable_id'], 'personal_access_tokens_tokenable_type_tokenable_id_index');
                });
            }
        }

        // 9. Tabla: registros (incluyendo observacion e índice único en nro_registro)
        if (!Schema::hasTable('registros')) {
            Schema::create('registros', function (Blueprint $table) {
                $table->id();
                $table->string('archivista');
                $table->string('nro_registro')->unique();
                $table->text('descripcion');
                $table->text('observacion')->nullable();
                $table->string('oficina');
                $table->string('tipo');
                $table->timestamps();
            });
        } else {
            Schema::table('registros', function (Blueprint $table) {
                if (!Schema::hasColumn('registros', 'archivista')) {
                    $table->string('archivista');
                }
                if (!Schema::hasColumn('registros', 'nro_registro')) {
                    $table->string('nro_registro');
                }
                if (!Schema::hasColumn('registros', 'descripcion')) {
                    $table->text('descripcion');
                }
                if (!Schema::hasColumn('registros', 'observacion')) {
                    $table->text('observacion')->nullable()->after('descripcion');
                }
                if (!Schema::hasColumn('registros', 'oficina')) {
                    $table->string('oficina');
                }
                if (!Schema::hasColumn('registros', 'tipo')) {
                    $table->string('tipo');
                }
                if (!Schema::hasColumn('registros', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('registros', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });

            if (!$this->hasIndex('registros', 'registros_nro_registro_unique')) {
                Schema::table('registros', function (Blueprint $table) {
                    $table->unique('nro_registro', 'registros_nro_registro_unique');
                });
            }
        }

        // 10. Tabla: tipos (incluyendo deleted_at e índice único en nombre)
        if (!Schema::hasTable('tipos')) {
            Schema::create('tipos', function (Blueprint $table) {
                $table->id();
                $table->string('nombre')->unique();
                $table->softDeletes();
                $table->timestamps();
            });
        } else {
            Schema::table('tipos', function (Blueprint $table) {
                if (!Schema::hasColumn('tipos', 'nombre')) {
                    $table->string('nombre');
                }
                if (!Schema::hasColumn('tipos', 'deleted_at')) {
                    $table->softDeletes()->after('nombre');
                }
                if (!Schema::hasColumn('tipos', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('tipos', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });

            if (!$this->hasIndex('tipos', 'tipos_nombre_unique')) {
                Schema::table('tipos', function (Blueprint $table) {
                    $table->unique('nombre', 'tipos_nombre_unique');
                });
            }
        }
    }

    public function down(): void
    {
        // No destructivo para proteger la base de datos existente
    }
};
