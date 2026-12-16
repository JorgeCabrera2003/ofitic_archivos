<?php

namespace App\Http\Controllers;

use App\Models\Registros;
use App\Models\ArchivosRegistro;
use App\Models\Tipo;
use App\Models\Personal;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class RegistroController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin|editor|user']);
    }

    public function index(Request $request)
    {
        $query = Registros::with(['personal', 'ubicacion', 'tipo_archivo', 'archivos'])
            ->orderBy('created_at', 'desc');

        // Filtros
        if ($request->filled('archivo_id')) {
            $archivoIdClean = ltrim(trim((string) $request->archivo_id), '#');
            if ($archivoIdClean !== '' && ctype_digit($archivoIdClean)) {
                $query->whereHas('archivos', function ($q) use ($archivoIdClean) {
                    $q->where('id', (int) $archivoIdClean);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('nro_registro')) {
            $query->where('nro_registro', 'like', '%' . $request->nro_registro . '%');
        }

        if ($request->filled('descripcion')) {
            $query->where('descripcion', 'like', '%' . $request->descripcion . '%');
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('oficina')) {
            $query->where('oficina', $request->oficina);
        }

        // Filtros por fecha de creación del registro en el sistema
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        // Filtros por fecha propia de los documentos individuales
        if ($request->filled('fecha_doc_desde')) {
            $query->whereHas('archivos', function ($q) use ($request) {
                $q->whereDate('fecha_documento', '>=', $request->fecha_doc_desde);
            });
        }

        if ($request->filled('fecha_doc_hasta')) {
            $query->whereHas('archivos', function ($q) use ($request) {
                $q->whereDate('fecha_documento', '<=', $request->fecha_doc_hasta);
            });
        }

        $registros = $query->paginate(10)->withQueryString();
        $tipos = Tipo::all();
        $oficinas = Job::all();

        return view('registro.index', compact('registros', 'tipos', 'oficinas'));
    }

    public function getArchivos($id)
    {
        $registro = Registros::with('archivos')->findOrFail($id);

        return response()->json([
            'archivos' => $registro->archivos,
            'observacion' => $registro->observacion,
            'nro_registro' => $registro->nro_registro,
            'fecha_creacion_registro' => $registro->created_at ? $registro->created_at->format('d/m/Y H:i') : 'N/A'
        ]);
    }

    // Mostrar formulario de creación
    public function create()
    {
        $archivistas = Personal::where('estatus', 'activo')->get();
        $tipos = Tipo::all();
        $oficinas = Job::all();

        return view('registro.create', compact('archivistas', 'tipos', 'oficinas'));
    }

    // Almacenar un nuevo registro
    public function store(Request $request)
    {
        // Determinar el archivista según el rol del usuario
        $archivista = $request->archivista;

        if (!(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor'))) {
            // Si no es admin ni editor, usar la cédula del usuario actual
            $archivista = auth()->user()->cedula;
        }

        $validator = Validator::make($request->all(), [
            'nro_registro' => 'required|string|unique:registros,nro_registro',
            'descripcion' => 'required|string',
            'observacion' => 'nullable|string',
            'archivista' => [
                'required',
                'exists:personals,cedula',
                function ($attribute, $value, $fail) use ($archivista) {
                    // Validar que si no es admin/editor, el archivista sea el usuario actual
                    if (!(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor')) && $value != $archivista) {
                        $fail('No tiene permisos para seleccionar otro archivista.');
                    }
                }
            ],
            'oficina' => 'required|exists:jobs,id',
            'tipo' => 'required|exists:tipos,id',
            'archivos' => 'required|array',
            'archivos.*' => 'file', // Sin restricciones de tipo o tamaño
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Crear el registro
        $registro = Registros::create([
            'nro_registro' => $request->nro_registro,
            'descripcion' => $request->descripcion,
            'observacion' => $request->observacion,
            'archivista' => $archivista, // Usamos el archivista determinado
            'oficina' => $request->oficina,
            'tipo' => $request->tipo,
        ]);

        // Procesar archivos si existen
        if ($request->hasFile('archivos')) {
            $fechasArchivos = $request->input('fechas_archivos', []);

            foreach ($request->file('archivos') as $index => $archivo) {
                $nombreOriginal = $archivo->getClientOriginalName();
                $ruta = $archivo->store('ArchivosRegistro', 'public');
                $fechaDoc = !empty($fechasArchivos[$index]) ? $fechasArchivos[$index] : now()->toDateString();

                ArchivosRegistro::create([
                    'registro_id' => $registro->id,
                    'archivo_id' => $ruta,
                    'nombre_original' => $nombreOriginal,
                    'fecha_documento' => $fechaDoc,
                    'estado' => 'activo'
                ]);
            }
        }

        return redirect()->route('registro.index')
            ->with('success', 'Registro creado exitosamente.');
    }

    // Mostrar un registro específico
    public function show($id)
    {
        $registro = Registros::with(['personal', 'ubicacion', 'tipo_archivo', 'archivos'])->findOrFail($id);

        return view('registro.show', compact('registro'));
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $registro = Registros::with('archivos')->findOrFail($id);
        $archivistas = Personal::where('estatus', 'activo')->get();
        $tipos = Tipo::all();
        $oficinas = Job::all();

        return view('registro.edit', compact('registro', 'archivistas', 'tipos', 'oficinas'));
    }

    // Actualizar un registro existente
    public function update(Request $request, $id)
    {
        $registro = Registros::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nro_registro' => 'required|string|unique:registros,nro_registro,' . $id,
            'descripcion' => 'required|string',
            'observacion' => 'nullable|string',
            'archivista' => 'required|exists:personals,cedula',
            'oficina' => 'required|exists:jobs,id',
            'tipo' => 'required|exists:tipos,id',
            'archivos' => 'nullable|array',
            'archivos.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'archivos_eliminados' => 'nullable|array',
            'archivos_eliminados.*' => 'exists:archivos_registro,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Actualizar el registro
        $registro->update([
            'nro_registro' => $request->nro_registro,
            'descripcion' => $request->descripcion,
            'observacion' => $request->observacion,
            'archivista' => $request->archivista,
            'oficina' => $request->oficina,
            'tipo' => $request->tipo,
        ]);

        // Actualizar fechas de archivos existentes
        if ($request->has('fechas_existentes')) {
            foreach ($request->fechas_existentes as $archivoId => $fecha) {
                if (!empty($fecha)) {
                    ArchivosRegistro::where('id', $archivoId)->update(['fecha_documento' => $fecha]);
                }
            }
        }

        // Eliminar archivos marcados para eliminación
        if ($request->has('archivos_eliminados')) {
            foreach ($request->archivos_eliminados as $archivoId) {
                $archivo = ArchivosRegistro::find($archivoId);

                if ($archivo) {
                    // Eliminar el archivo físico del almacenamiento
                    if (Storage::disk('public')->exists($archivo->archivo_id)) {
                        Storage::disk('public')->delete($archivo->archivo_id);
                    }

                    // Eliminar el registro de la base de datos
                    $archivo->delete();
                }
            }
        }

        // Agregar nuevos archivos
        if ($request->hasFile('archivos')) {
            $fechasArchivos = $request->input('fechas_archivos', []);

            foreach ($request->file('archivos') as $index => $archivo) {
                $nombreOriginal = $archivo->getClientOriginalName();
                $ruta = $archivo->store('ArchivosRegistro', 'public');
                $fechaDoc = !empty($fechasArchivos[$index]) ? $fechasArchivos[$index] : now()->toDateString();

                ArchivosRegistro::create([
                    'registro_id' => $registro->id,
                    'archivo_id' => $ruta,
                    'nombre_original' => $nombreOriginal,
                    'fecha_documento' => $fechaDoc,
                    'estado' => 'activo'
                ]);
            }
        }

        return redirect()->route('registro.index')
            ->with('success', 'Registro actualizado exitosamente.');
    }

    // Eliminar un registro
    public function destroy($id)
    {
        try {
            $registro = Registros::with('archivos')->findOrFail($id);

            // Eliminar archivos físicos asociados al registro
            foreach ($registro->archivos as $archivo) {
                if (Storage::disk('public')->exists($archivo->archivo_id)) {
                    Storage::disk('public')->delete($archivo->archivo_id);
                }
            }

            // Eliminar el registro de la base de datos
            // La relación en el modelo se encargará de borrar los ArchivosRegistro
            $registro->delete();

            // Devolver una respuesta JSON exitosa
            return response()->json([
                'success' => true,
                'message' => 'Registro eliminado exitosamente.'
            ]);
        } catch (\Exception $e) {
            // En caso de error, devolver una respuesta JSON de error
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el registro: ' . $e->getMessage()
            ], 500); // Código de error del servidor
        }
    }

    // Descargar un archivo
    public function downloadArchivo($id)
    {
        $archivo = ArchivosRegistro::findOrFail($id);

        if (Storage::disk('public')->exists($archivo->archivo_id)) {
            return Storage::disk('public')->download($archivo->archivo_id, $archivo->nombre_original);
        }

        return redirect()->back()
            ->with('error', 'El archivo no existe.');
    }
}
