<?php

namespace App\Http\Controllers;

use App\Models\Registros;
use App\Models\ArchivosRegistro;
use App\Models\Personal;
use App\Models\Tipo;
use App\Models\Job;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportesExport;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin|archivista|user']);
    }

    public function index(Request $request)
    {
        $archivistas = Personal::where('estatus', 'activo')->get();
        $tipos = Tipo::all();
        $oficinas = Job::all();

        // Cargar parámetros previos si existen
        $params = session()->get('reporte_params', []);

        return view('reportes.index', compact('archivistas', 'tipos', 'oficinas', 'params'));
    }

    public function generarReporte(Request $request)
    {
        $request->validate([
            'tipo_reporte' => 'required|in:registros,archivos',
            'formato' => 'required|in:pdf,excel',
            'fecha_desde' => 'nullable|date',
            'fecha_hasta' => 'nullable|date|after_or_equal:fecha_desde',
        ]);

        // Almacenar parámetros en sesión para la descarga
        session()->put('reporte_params', $request->all());

        // Redirigir con mensaje de éxito
        return redirect()->route('reportes.index')
            ->with('success', 'Parámetros guardados. Ahora puede descargar su reporte.');
    }

    public function descargarPDF(Request $request)
    {
        // Obtener parámetros de la sesión
        $params = session()->get('reporte_params', []);
        
        // Verificar si los parámetros existen
        if (empty($params) || !isset($params['tipo_reporte'])) {
            return redirect()->route('reportes.index')
                ->with('error', 'Primero debe generar un reporte desde el formulario.');
        }
        
        $datos = $this->obtenerDatosReporte($params);
        
        $pdf = Pdf::loadView('reportes.pdf', [
            'datos' => $datos,
            'params' => $params,
            'titulo' => $this->generarTituloReporte($params)
        ]);

        $nombreArchivo = $this->generarNombreArchivo($params, 'pdf');
        
        return $pdf->download($nombreArchivo);
    }

    public function descargarExcel(Request $request)
    {
        // Obtener parámetros de la sesión
        $params = session()->get('reporte_params', []);
        
        // Verificar si los parámetros existen
        if (empty($params) || !isset($params['tipo_reporte'])) {
            return redirect()->route('reportes.index')
                ->with('error', 'Primero debe generar un reporte desde el formulario.');
        }
        
        $datos = $this->obtenerDatosReporte($params);
        
        $nombreArchivo = $this->generarNombreArchivo($params, 'xlsx');
        
        return Excel::download(new ReportesExport($datos, $params), $nombreArchivo);
    }

    private function obtenerDatosReporte($params)
    {
        $tipoReporte = $params['tipo_reporte'] ?? 'registros';
        
        if ($tipoReporte === 'archivos') {
            return $this->obtenerDatosArchivos($params);
        }
        
        return $this->obtenerDatosRegistros($params);
    }

    private function obtenerDatosRegistros($params)
    {
        $query = Registros::with(['personal', 'ubicacion', 'tipo_archivo', 'archivos'])
            ->orderBy('created_at', 'desc');

        // Aplicar filtros
        $this->aplicarFiltros($query, $params);

        return $query->get();
    }

    private function obtenerDatosArchivos($params)
    {
        $query = ArchivosRegistro::with(['registro.personal', 'registro.ubicacion', 'registro.tipo_archivo'])
            ->orderBy('created_at', 'desc');

        // Aplicar filtros a través de la relación registro
        if (!empty($params['archivista'])) {
            $query->whereHas('registro', function($q) use ($params) {
                $q->where('archivista', $params['archivista']);
            });
        }

        if (!empty($params['tipo'])) {
            $query->whereHas('registro', function($q) use ($params) {
                $q->where('tipo', $params['tipo']);
            });
        }

        if (!empty($params['oficina'])) {
            $query->whereHas('registro', function($q) use ($params) {
                $q->where('oficina', $params['oficina']);
            });
        }

        // Filtros por fecha
        if (!empty($params['fecha_desde'])) {
            $query->whereDate('created_at', '>=', $params['fecha_desde']);
        }

        if (!empty($params['fecha_hasta'])) {
            $query->whereDate('created_at', '<=', $params['fecha_hasta']);
        }

        // Filtro por número de registro
        if (!empty($params['nro_registro'])) {
            $query->whereHas('registro', function($q) use ($params) {
                $q->where('nro_registro', 'like', '%' . $params['nro_registro'] . '%');
            });
        }

        return $query->get();
    }

    private function aplicarFiltros($query, $params)
    {
        if (!empty($params['nro_registro'])) {
            $query->where('nro_registro', 'like', '%' . $params['nro_registro'] . '%');
        }

        if (!empty($params['archivista'])) {
            $query->where('archivista', $params['archivista']);
        }

        if (!empty($params['tipo'])) {
            $query->where('tipo', $params['tipo']);
        }

        if (!empty($params['oficina'])) {
            $query->where('oficina', $params['oficina']);
        }

        if (!empty($params['fecha_desde'])) {
            $query->whereDate('created_at', '>=', $params['fecha_desde']);
        }

        if (!empty($params['fecha_hasta'])) {
            $query->whereDate('created_at', '<=', $params['fecha_hasta']);
        }
    }

    private function generarTituloReporte($params)
    {
        $tipoReporte = ($params['tipo_reporte'] ?? 'registros') === 'registros' ? 'Registros' : 'Archivos';
        $titulo = "Reporte de $tipoReporte";
        
        $filtros = [];
        
        if (!empty($params['fecha_desde'])) {
            $filtros[] = 'Desde: ' . Carbon::parse($params['fecha_desde'])->format('d/m/Y');
        }
        
        if (!empty($params['fecha_hasta'])) {
            $filtros[] = 'Hasta: ' . Carbon::parse($params['fecha_hasta'])->format('d/m/Y');
        }
        
        if (!empty($params['archivista'])) {
            $archivista = Personal::where('cedula', $params['archivista'])->first();
            if ($archivista) {
                $filtros[] = 'Archivista: ' . $archivista->nombre . ' ' . $archivista->apellido;
            }
        }
        
        if (!empty($params['tipo'])) {
            $tipo = Tipo::find($params['tipo']);
            if ($tipo) {
                $filtros[] = 'Tipo: ' . $tipo->nombre;
            }
        }
        
        if (!empty($params['oficina'])) {
            $oficina = Job::find($params['oficina']);
            if ($oficina) {
                $filtros[] = 'Oficina: ' . $oficina->nombre;
            }
        }
        
        if (!empty($params['nro_registro'])) {
            $filtros[] = 'N° Registro: ' . $params['nro_registro'];
        }
        
        if (!empty($filtros)) {
            $titulo .= ' (' . implode(', ', $filtros) . ')';
        }
        
        return $titulo;
    }

    private function generarNombreArchivo($params, $extension)
    {
        $tipoReporte = ($params['tipo_reporte'] ?? 'registros') === 'registros' ? 'registros' : 'archivos';
        $fecha = Carbon::now()->format('Ymd_His');
        
        return "reporte_{$tipoReporte}_{$fecha}.{$extension}";
    }
}