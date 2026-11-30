# Guía de Exportación para Migración hacia SIGEAR (Filament + Nextcloud)

Este documento detalla los componentes preparados en **`ofitic_archivos`** (sistema actual) para exportar de manera limpia, segura y auditable todos los catálogos, registros y archivos hacia el nuevo sistema **`SIGEAR`**.

---

## 1. Clasificación Previa de Oficinas (`jobs.es_gobernacion`)

Antes de ejecutar la migración, el sistema actual permite clasificar cada oficina para definir cómo se estructurarán las carpetas raíz en Nextcloud:

- **Migración:** `database/migrations/2025_10_15_000000_add_es_gobernacion_to_jobs_table.php` agrega la columna booleana `es_gobernacion` (por defecto `true`) a la tabla `jobs`.
- **Interfaz Web (`/jobs`):**
  - En la tabla de **Gestión de Oficinas**, la columna **Clasificación** muestra un botón interactivo por fila para alternar con un clic entre:
    - **Gobernación (`es_gobernacion = true`):** Carpeta destino `/GOBERNACION/<DEPENDENCIA>/...`
    - **Ente Externo (`es_gobernacion = false`):** Carpeta destino en la raíz `/<ENTE_EXTERNO>/...`
  - También está disponible en los formularios de creación/edición y en el filtro de búsqueda.

---

## 2. Endpoints API de Exportación (Puente entre Servidores)

Para permitir la migración tanto en entorno local como entre **servidores separados**, `ofitic_archivos` expone dos endpoints REST definidos en `routes/api.php` y gestionados por `App\Http\Controllers\Api\MigracionExportController`:

### Autenticación
Ambos endpoints requieren el token configurado en `.env`:
```env
MIGRATION_TOKEN=ofitic-sigear-migration-token
```
Puede enviarse en el encabezado `Authorization: Bearer <TOKEN>` o como parámetro `?token=<TOKEN>`.

### Endpoints Disponibles
1. **`GET /api/migracion/manifest`**
   Genera un JSON autodescriptivo con:
   - `metadata`: Totales de ubicaciones, tipos originales vs. tipos unificados, usuarios, archivos 1:1, colisiones detectadas y registros sin archivo.
   - `catalogos.ubicaciones_fisicas`: Todas las oficinas (`Job::withTrashed()`) con su marca `es_gobernacion` y su `ruta_base_nextcloud`.
   - `catalogos.tipos_unificados_sigear`: Catálogo de tipos aplicando la regla de normalización:
     - Si el nombre del tipo contiene **`"recibido"`** o **`"recibidos"`** (ej. `"Oficios Recibidos"`), se infiere `direccion = "recibido"` (carpeta `RECIBIDOS`) y se limpia el nombre del tipo (`"OFICIOS"`).
     - Todos los demás tipos reciben `direccion = "enviado"` (carpeta `ENVIADOS`).
   - `catalogos.usuarios`: Lista de `personals` con su `password_hash` original y su rol único (`rol_unico`).
   - `archivos`: Lista aplanada **1:1** (un archivo por registro) con:
     - `nombre_archivo_mayusculas`: `nombre_original` convertido completamente a **MAYÚSCULAS** (`mb_strtoupper`).
     - `directorio_nextcloud` y `ruta_nextcloud_destino`.
     - Verificación física en `storage/app/public/ArchivosRegistro/` (`file_exists`, `size_bytes`, `mime_type`, `sha256`).
     - `tiene_colision_nombre`: Marca si dos archivos comparten el mismo nombre en la misma carpeta destino.
   - `colisiones_detectadas`: Listado previo de todos los pares de archivos con conflicto de nombre para revisión anticipada.
   - `carpetas_nextcloud_requeridas`: Lista exacta de carpetas que realmente tienen documentos.

2. **`GET /api/migracion/archivo/{id}`**
   Descarga por stream HTTP el binario físico del registro `archivos_registro.id` desde `storage/app/public/ArchivosRegistro/` con su nombre ya en mayúsculas.

---

## 3. Comando Artisan de Auditoría y Exportación Offline

Si se desea auditar el estado de la base de datos antes de migrar o generar un respaldo JSON local para transferencia sin red directa:

```bash
php artisan ofitic:exportar-migracion
```
*(Con Podman: `podman exec -it ofitic_app php artisan ofitic:exportar-migracion`)*

El comando imprime en consola una tabla de auditoría con los totales, advierte si existen colisiones de nombres de archivo y guarda el manifiesto completo en:
`storage/app/migracion_sigear_manifest.json`

