<?php

namespace App\Console\Commands;

use App\Http\Controllers\Api\MigracionExportController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportarMigracionCommand extends Command
{
    protected $signature = 'ofitic:exportar-migracion {--output=storage/app/migracion_sigear_manifest.json : Ruta donde se guardará el manifiesto JSON}';

    protected $description = 'Genera el manifiesto JSON y reporte de auditoría para migrar datos y archivos hacia SIGEAR + Nextcloud';

    public function handle(): int
    {
        $this->info('Analizando datos de ofitic_archivos para migración hacia SIGEAR...');

        $manifest = MigracionExportController::buildManifest();
        $meta = $manifest['metadata'];

        $outputPath = base_path($this->option('output'));
        File::ensureDirectoryExists(dirname($outputPath));
        File::put($outputPath, json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $this->newLine();
        $this->table(
            ['Métrica', 'Total'],
            [
                ['Ubicaciones Físicas (Jobs)', $meta['total_ubicaciones']],
                ['Tipos Originales -> Tipos Unificados en SIGEAR', "{$meta['total_tipos_originales']} -> {$meta['total_tipos_unificados_sigear']}"],
                ['Usuarios (Personals)', $meta['total_usuarios']],
                ['Archivos a Migrar (Relación 1:1)', $meta['total_archivos_migrar']],
                ['Carpetas Nextcloud a Crear (Solo con archivos)', count($manifest['carpetas_nextcloud_requeridas'])],
                ['Colisiones de Nombre (para resolver caso por caso)', $meta['total_colisiones_nombre']],
                ['Registros sin archivo adjunto', $meta['total_registros_sin_archivo']],
            ]
        );

        if (!empty($manifest['colisiones_detectadas'])) {
            $this->warn('Se detectaron colisiones de nombre de archivo en la misma carpeta destino (el importador de SIGEAR preguntará caso por caso):');
            foreach ($manifest['colisiones_detectadas'] as $colision) {
                $this->line(" - [{$colision['ruta_conflicto']}] entre Registro {$colision['archivo_existente']['nro_registro']} y Registro {$colision['archivo_en_conflicto']['nro_registro']}");
            }
        }

        $this->info("Manifiesto exportado exitosamente en: {$outputPath}");

        return self::SUCCESS;
    }
}

