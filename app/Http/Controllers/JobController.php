<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin|editor']);
    }

    public function index(Request $request)
    {
        $query = Job::query();

        // Filtro por nombre
        if ($request->filled('nombre')) {
            $query->where('nombre', 'like', '%' . $request->nombre . '%');
        }

        // Filtro por tipo de ente (Gobernación vs Ente Externo)
        if ($request->filled('es_gobernacion') && in_array($request->es_gobernacion, ['0', '1'], true)) {
            $query->where('es_gobernacion', $request->es_gobernacion === '1');
        }

        // Filtros por fecha de creación
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        $jobs = $query->orderBy('nombre')->paginate(10)->withQueryString();

        return view('jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('jobs.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:jobs,nombre',
            'es_gobernacion' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Job::create([
            'nombre' => $request->nombre,
            'es_gobernacion' => $request->boolean('es_gobernacion'),
        ]);

        return redirect()->route('jobs.index')
            ->with('success', 'Oficina creada exitosamente.');
    }

    public function edit($id)
    {
        $job = Job::findOrFail($id);
        return view('jobs.edit', compact('job'));
    }

    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:jobs,nombre,' . $id,
            'es_gobernacion' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $job->update([
            'nombre' => $request->nombre,
            'es_gobernacion' => $request->boolean('es_gobernacion'),
        ]);

        return redirect()->route('jobs.index')
            ->with('success', 'Oficina actualizada exitosamente.');
    }

    public function toggleGobernacion($id)
    {
        $job = Job::findOrFail($id);
        $job->update([
            'es_gobernacion' => !$job->es_gobernacion,
        ]);

        return response()->json([
            'success' => true,
            'es_gobernacion' => (bool) $job->es_gobernacion,
            'label' => $job->es_gobernacion ? 'Gobernación' : 'Ente Externo',
            'message' => 'Clasificación actualizada a ' . ($job->es_gobernacion ? 'Dependencia de Gobernación' : 'Ente Externo') . '.',
        ]);
    }

    public function destroy($id)
    {
        try {
            $job = Job::findOrFail($id);
            
            // Verificar si hay registros asociados a esta oficina
            // if ($job->registros()->count() > 0) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'No se puede eliminar la oficina porque tiene registros asociados.'
            //     ], 422);
            // }

            $job->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Oficina eliminada exitosamente.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la oficina: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleted()
    {
        $jobs = Job::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(10);
        return view('jobs.deleted', compact('jobs'));
    }

    public function restore($id)
    {
        $job = Job::onlyTrashed()->findOrFail($id);
        $job->restore();

        return redirect()->route('jobs.deleted')
            ->with('success', 'Oficina restaurada exitosamente.');
    }
}