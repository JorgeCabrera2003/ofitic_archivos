<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ArchivosRegistro;
use App\Models\Job;
use App\Models\Personal;
use App\Models\Registros;
use App\Models\Tipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MigracionExportController extends Controller
{
    /**
     * Valida el token de migración enviado por header Bearer o query param ?token=
     */
    private function authorizeMigrationRequest(Request $request): void
    {
        $configuredToken = env('MIGRATION_TOKEN', 'ofitic-sigear-migration-token');
        $providedToken = $request->bearerToken() ?: $request->query('token');

        if (!$providedToken || !hash_equals($configuredToken, $providedToken)) {
            abort(401, 'Token de migración inválido o no proporcionado.');
        }
    }

    /**
     * Limpia un nombre de carpeta para Nextcloud (en MAYÚSCULAS y sin caracteres de ruta).
     */
    public static function normalizeFolderName(string $name): string
    {
        $clean = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '-', trim($name));
        $clean = preg_replace('/\s+/', ' ', $clean);

        return mb_strtoupper($clean, 'UTF-8');
    }

    /**
     * Normaliza el nombre original del archivo completamente a MAYÚSCULAS.
     */
    public static function normalizeFileNameUpper(string $originalName): string
    {
        $clean = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', trim($originalName));
        $clean = preg_replace('/\s+/', ' ', $clean);

        return mb_strtoupper($clean, 'UTF-8');
    }

    /**
     * Analiza un Tipo del sistema actual y determina:
     * - Si contiene la palabra "recibido" o "recibidos" -> direccion = 'recibido' y limpia el nombre del tipo.
     * - En caso contrario -> direccion = 'enviado' y conserva el nombre del tipo.
     */
    public static function analyzeTipo(string $nombreTipo): array
    {
        $tieneRecibido = (bool) preg_match('/\brecibidos?\b/iu', $nombreTipo);

        if ($tieneRecibido) {
            $limpio = preg_replace('/\brecibidos?\b/iu', '', $nombreTipo);
            $limpio = trim(preg_replace('/[\s\-_]+/', ' ', $limpio), " \t\n\r\0\x0B-_");
            if ($limpio === '') {
                $limpio = 'DOCUMENTOS';
            }

            return [
                'direccion' => 'recibido',
                'carpeta_bandeja' => 'RECIBIDOS',
                'nombre_tipo_limpio' => self::normalizeFolderName($limpio),
            ];
        }

        return [
            'direccion' => 'enviado',
            'carpeta_bandeja' => 'ENVIADOS',
            'nombre_tipo_limpio' => self::normalizeFolderName($nombreTipo),
        ];
    }

    /**
     * Construye el manifiesto completo de migración hacia SIGEAR + Nextcloud.
     */
    public static function buildManifest(): array
    {
        $jobs = Job::withTrashed()->orderBy('id')->get();
        $tipos = Tipo::withTrashed()->orderBy('id')->get();
        $personals = Personal::with('roles')->orderBy('id')->get();
        $registros = Registros::with([
            'archivos',
            'ubicacion' => fn ($q) => $q->withTrashed(),
            'tipo_archivo' => fn ($q) => $q->withTrashed(),
        ])->orderBy('id')->get();

        // 1. Catálogo de Ubicaciones Físicas (Jobs)
        $ubicacionesCatalogo = $jobs->map(function (Job $job) {
            $esGobernacion = (bool) ($job->es_gobernacion ?? true);
            $nombreCarpeta = self::normalizeFolderName($job->nombre);

            return [
                'legacy_id' => $job->id,
                'nombre_original' => $job->nombre,
                'nombre_carpeta' => $nombreCarpeta,
                'es_gobernacion' => $esGobernacion,
                'ruta_base_nextcloud' => $esGobernacion
                    ? "GOBERNACION/{$nombreCarpeta}"
                    : $nombreCarpeta,
                'deleted_at' => $job->deleted_at?->toDateTimeString(),
            ];
        })->values();

        // 2. Catálogo de Tipos (unificando los que tenían "recibidos" en su nombre)
        $tiposAnalizados = [];
        $tiposUnificados = [];

        foreach ($tipos as $tipo) {
            $analisis = self::analyzeTipo($tipo->nombre);
            $nombreLimpio = $analisis['nombre_tipo_limpio'];

            $tiposAnalizados[$tipo->id] = [
                'legacy_id' => $tipo->id,
                'nombre_original' => $tipo->nombre,
                'nombre_limpio_sigear' => $nombreLimpio,
                'direccion_inferida' => $analisis['direccion'],
                'carpeta_bandeja' => $analisis['carpeta_bandeja'],
                'deleted_at' => $tipo->deleted_at?->toDateTimeString(),
            ];

            if (!isset($tiposUnificados[$nombreLimpio])) {
                $tiposUnificados[$nombreLimpio] = [
                    'nombre' => $nombreLimpio,
                    'legacy_ids_origen' => [$tipo->id],
                    'deleted_at' => $tipo->deleted_at?->toDateTimeString(),
                ];
            } else {
                $tiposUnificados[$nombreLimpio]['legacy_ids_origen'][] = $tipo->id;
                if ($tipo->deleted_at === null) {
                    $tiposUnificados[$nombreLimpio]['deleted_at'] = null;
                }
            }
        }

        // 3. Catálogo de Usuarios (Personals -> 1 único rol por usuario para Filament Shield)
        $usuariosCatalogo = $personals->map(function (Personal $personal) {
            return [
                'legacy_id' => $personal->id,
                'username' => $personal->username,
                'cedula' => $personal->cedula,
                'nombre' => $personal->nombre,
                'apellido' => $personal->apellido,
                'telefono' => $personal->telefono,
                'email' => $personal->email,
                'ubicacion_fisica' => $personal->ubicacion_fisica,
                'estatus' => $personal->estatus,
                'password_hash' => $personal->getAuthPassword(),
                'rol_unico' => $personal->getRoleNames()->first() ?? 'user',
                'created_at' => $personal->created_at?->toDateTimeString(),
            ];
        })->values();

        // 4. Documentos 1:1 (Aplanado de Registros + ArchivosRegistro + Detección de Colisiones)
        $archivosUnificados = [];
        $rutasOcupadas = [];
        $colisiones = [];
        $registrosSinArchivo = [];

        foreach ($registros as $registro) {
            $job = $registro->ubicacion;
            $tipo = $registro->tipo_archivo;

            $esGobernacion = $job ? (bool) ($job->es_gobernacion ?? true) : true;
            $nombreUbicacionCarpeta = $job ? self::normalizeFolderName($job->nombre) : 'SIN_UBICACION';
            $rutaBaseUbicacion = $esGobernacion
                ? "GOBERNACION/{$nombreUbicacionCarpeta}"
                : $nombreUbicacionCarpeta;

            $infoTipo = $tipo
                ? ($tiposAnalizados[$tipo->id] ?? self::analyzeTipo($tipo->nombre))
                : [
                    'nombre_limpio_sigear' => 'SIN_TIPO',
                    'direccion_inferida' => 'enviado',
                    'carpeta_bandeja' => 'ENVIADOS',
                ];

            $carpetaBandeja = $infoTipo['carpeta_bandeja'];
            $nombreTipoCarpeta = $infoTipo['nombre_limpio_sigear'] ?? $infoTipo['nombre_tipo_limpio'];
            $directorioNextcloud = "{$rutaBaseUbicacion}/{$carpetaBandeja}/{$nombreTipoCarpeta}";

            if ($registro->archivos->isEmpty()) {
                $registrosSinArchivo[] = [
                    'legacy_registro_id' => $registro->id,
                    'nro_registro' => $registro->nro_registro,
                    'descripcion' => $registro->descripcion,
                ];
                continue;
            }

            $totalAdjuntos = $registro->archivos->count();
            foreach ($registro->archivos->values() as $idx => $archivo) {
                $orden = $idx + 1;
                $nroRegistroFinal = $totalAdjuntos > 1 && $orden > 1
                    ? "{$registro->nro_registro}-{$orden}"
                    : $registro->nro_registro;

                $nombreArchivoMayusculas = self::normalizeFileNameUpper($archivo->nombre_original);
                $rutaCompletaNextcloud = "{$directorioNextcloud}/{$nombreArchivoMayusculas}";

                $existeEnDisco = Storage::disk('public')->exists($archivo->archivo_id);
                $rutaFisica = $existeEnDisco ? Storage::disk('public')->path($archivo->archivo_id) : null;

                $item = [
                    'legacy_archivo_id' => $archivo->id,
                    'legacy_registro_id' => $registro->id,
                    'nro_registro' => $nroRegistroFinal,
                    'nro_registro_original' => $registro->nro_registro,
                    'es_desglose_multiple' => $totalAdjuntos > 1,
                    'indice_en_registro' => $orden,
                    'total_en_registro' => $totalAdjuntos,
                    'descripcion' => $registro->descripcion,
                    'observacion' => $registro->observacion,
                    'job_legacy_id' => $job?->id,
                    'ubicacion_nombre' => $job?->nombre,
                    'es_gobernacion' => $esGobernacion,
                    'tipo_legacy_id' => $tipo?->id,
                    'tipo_nombre_original' => $tipo?->nombre,
                    'tipo_nombre_sigear' => $nombreTipoCarpeta,
                    'direccion' => $infoTipo['direccion_inferida'] ?? $infoTipo['direccion'],
                    'archivista_cedula' => $registro->archivista,
                    'fecha_documento' => $archivo->fecha_documento
                        ? $archivo->fecha_documento->format('Y-m-d')
                        : ($registro->created_at ? $registro->created_at->format('Y-m-d') : null),
                    'nombre_original_legacy' => $archivo->nombre_original,
                    'nombre_archivo_mayusculas' => $nombreArchivoMayusculas,
                    'directorio_nextcloud' => $directorioNextcloud,
                    'ruta_nextcloud_destino' => $rutaCompletaNextcloud,
                    'archivo_path_relativo' => $archivo->archivo_id,
                    'file_exists' => $existeEnDisco,
                    'size_bytes' => $existeEnDisco ? filesize($rutaFisica) : null,
                    'mime_type' => $existeEnDisco ? (mime_content_type($rutaFisica) ?: 'application/octet-stream') : null,
                    'sha256' => $existeEnDisco ? hash_file('sha256', $rutaFisica) : null,
                    'download_endpoint' => "/api/migracion/archivo/{$archivo->id}",
                    'tiene_colision_nombre' => false,
                    'created_at' => $registro->created_at?->toDateTimeString(),
                    'updated_at' => $registro->updated_at?->toDateTimeString(),
                ];

                if (isset($rutasOcupadas[$rutaCompletaNextcloud])) {
                    $item['tiene_colision_nombre'] = true;
                    $primerIndice = $rutasOcupadas[$rutaCompletaNextcloud];
                    $archivosUnificados[$primerIndice]['tiene_colision_nombre'] = true;

                    $colisiones[] = [
                        'ruta_conflicto' => $rutaCompletaNextcloud,
                        'archivo_existente' => [
                            'legacy_archivo_id' => $archivosUnificados[$primerIndice]['legacy_archivo_id'],
                            'nro_registro' => $archivosUnificados[$primerIndice]['nro_registro'],
                            'descripcion' => $archivosUnificados[$primerIndice]['descripcion'],
                            'fecha_documento' => $archivosUnificados[$primerIndice]['fecha_documento'],
                        ],
                        'archivo_en_conflicto' => [
                            'legacy_archivo_id' => $item['legacy_archivo_id'],
                            'nro_registro' => $item['nro_registro'],
                            'descripcion' => $item['descripcion'],
                            'fecha_documento' => $item['fecha_documento'],
                        ],
                    ];
                } else {
                    $rutasOcupadas[$rutaCompletaNextcloud] = count($archivosUnificados);
                }

                $archivosUnificados[] = $item;
            }
        }

        // 5. Carpetas que realmente deben crearse en Nextcloud (solo donde hay archivos)
        $carpetasRequeridas = collect($archivosUnificados)
            ->pluck('directorio_nextcloud')
            ->unique()
            ->sort()
            ->values();

        return [
            'metadata' => [
                'sistema_origen' => 'ofitic_archivos',
                'sistema_destino' => 'SIGEAR',
                'exported_at' => now()->toIso8601String(),
                'total_ubicaciones' => $ubicacionesCatalogo->count(),
                'total_tipos_originales' => count($tiposAnalizados),
                'total_tipos_unificados_sigear' => count($tiposUnificados),
                'total_usuarios' => $usuariosCatalogo->count(),
                'total_archivos_migrar' => count($archivosUnificados),
                'total_colisiones_nombre' => count($colisiones),
                'total_registros_sin_archivo' => count($registrosSinArchivo),
            ],
            'carpetas_nextcloud_requeridas' => $carpetasRequeridas,
            'colisiones_detectadas' => $colisiones,
            'registros_sin_archivo' => $registrosSinArchivo,
            'catalogos' => [
                'ubicaciones_fisicas' => $ubicacionesCatalogo,
                'tipos_originales' => array_values($tiposAnalizados),
                'tipos_unificados_sigear' => array_values($tiposUnificados),
                'usuarios' => $usuariosCatalogo,
            ],
            'archivos' => $archivosUnificados,
        ];
    }

    /**
     * GET /api/migracion/manifest
     */
    public function manifest(Request $request)
    {
        $this->authorizeMigrationRequest($request);

        return response()->json(self::buildManifest());
    }

    /**
     * GET /api/migracion/archivo/{id}
     */
    public function downloadArchivo(Request $request, $id)
    {
        $this->authorizeMigrationRequest($request);

        $archivo = ArchivosRegistro::findOrFail($id);

        if (!Storage::disk('public')->exists($archivo->archivo_id)) {
            return response()->json([
                'error' => 'El archivo físico no existe en el servidor origen.',
                'archivo_id' => $archivo->id,
                'path' => $archivo->archivo_id,
            ], 404);
        }

        $nombreMayusculas = self::normalizeFileNameUpper($archivo->nombre_original);

        return Storage::disk('public')->download($archivo->archivo_id, $nombreMayusculas);
    }
}

