<?php

namespace App\Http\Controllers;

use App\Models\Tipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TipoController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin|editor']);
    }

    public function index(Request $request)
    {
        $query = Tipo::query();

        // Filtro por nombre
        if ($request->filled('nombre')) {
            $query->where('nombre', 'like', '%' . $request->nombre . '%');
        }

        // Filtros por fecha de creación
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        $tipos = $query->orderBy('nombre')->paginate(10)->withQueryString();

        return view('tipos.index', compact('tipos'));
    }

    public function create()
    {
        return view('tipos.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:tipos,nombre',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Tipo::create([
            'nombre' => $request->nombre,
        ]);

        return redirect()->route('tipos.index')
            ->with('success', 'Tipo creado exitosamente.');
    }

    public function edit($id)
    {
        $tipo = Tipo::findOrFail($id);
        return view('tipos.edit', compact('tipo'));
    }

    public function update(Request $request, $id)
    {
        $tipo = Tipo::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255|unique:tipos,nombre,' . $id,
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $tipo->update([
            'nombre' => $request->nombre,
        ]);

        return redirect()->route('tipos.index')
            ->with('success', 'Tipo actualizado exitosamente.');
    }

    public function destroy($id)
    {
        try {
            $tipo = Tipo::findOrFail($id);
            
            // Verificar si hay registros asociados a este tipo
            if ($tipo->registros()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar el tipo porque tiene registros asociados.'
                ], 422);
            }

            $tipo->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Tipo eliminado exitosamente.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el tipo: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleted()
    {
        $tipos = Tipo::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(10);
        return view('tipos.deleted', compact('tipos'));
    }

    public function restore($id)
    {
        $tipo = Tipo::onlyTrashed()->findOrFail($id);
        $tipo->restore();

        return redirect()->route('tipos.deleted')
            ->with('success', 'Tipo restaurado exitosamente.');
    }
}