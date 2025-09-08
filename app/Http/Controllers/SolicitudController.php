<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Personal;
use App\Models\SolicitudCliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class SolicitudController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'user.status']);
    }

    public function index(Request $request)
    {
        $query = SolicitudCliente::with('personal');
        if (auth()->user()->hasRole('user')) {
            $query->where('solicitante', Auth::user()->cedula);
        }
        if ($request->has('search') && $request->search) {
            $query->where('cedula', 'like', '%' . $request->search . '%');
        }

        $solicitudes = $query->orderBy('created_at', 'desc')->paginate(5);

        return view('solicitud.index', compact('solicitudes'));
    }

    public function create()
    {
        return view('solicitud.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'cedula' => 'required|string|unique:solicitud_cliente,cedula',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fecnac' => 'required|date',
            'gender' => 'required|string|max:10',
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'cedula.required' => 'El número de cédula es obligatorio.',
            'cedula.string' => 'La cédula debe ser una cadena de texto válida.',
            'cedula.unique' => 'Esta cédula ya está registrada en el sistema.',
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto válido.',
            'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',
            'apellido.required' => 'El apellido es obligatorio.',
            'apellido.string' => 'El apellido debe ser texto válido.',
            'apellido.max' => 'El apellido no puede tener más de 100 caracteres.',
            'fecnac.date' => 'Debe ingresar una fecha de nacimiento válida.',
            'gender.required' => 'El género es obligatorio.',
            'gender.string' => 'El género debe ser texto válido.',
            'gender.max' => 'El género no puede tener más de 10 caracteres.',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $photoPath = $file->storeAs('solicitud_cliente', $filename, 'public');
        } else {
            return back()->with('error', 'La imagen es obligatoria.');
        }

        SolicitudCliente::create([
            'cedula' => $request->cedula,
            'nac' => $request->nac,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'fecnac' => $request->fecnac,
            'gender' => $request->gender,
            'ruta_imagen' => $photoPath,
            'solicitante' => Auth::user()->cedula,
            'estatus' => 'En espera'
        ]);

        return redirect()->route('solicitud.index')->with('success', 'Solicitud creada exitosamente.');
    }

    public function show(SolicitudCliente $solicitud)
    {
        $solicitud->load('personal');

        $imagenUrl = null;
        if ($solicitud->ruta_imagen) {
            $imagenUrl = asset('storage/' . $solicitud->ruta_imagen);
        }

        return response()->json([
            'cedula' => $solicitud->cedula,
            'nac' => $solicitud->nac,
            'nombre' => $solicitud->nombre,
            'apellido' => $solicitud->apellido,
            'gender' => $solicitud->gender,
            'imagen_url' => $imagenUrl,
            'personal' => $solicitud->personal,
            'estatus' => $solicitud->estatus,
            'fecnac' => \Carbon\Carbon::parse($solicitud->fecnac)->format('d/m/Y'),
            'fecha' => $solicitud->created_at->format('d/m/Y H:i')
        ]);
    }

    public function updateStatus(Request $request, SolicitudCliente $solicitud)
    {
        $request->validate([
            'estado' => 'required|in:Aprobada,Denegada'
        ]);

        $solicitud->estatus = $request->estado;

        $solicitud->save();

        // Si se aprueba, crear el cliente
        if ($request->estado == 'Aprobada') {
            Cliente::create([
                'cedula' => $solicitud->cedula,
                'nac' => $solicitud->nac,
                'nombre' => $solicitud->nombre,
                'apellido' => $solicitud->apellido,
                'fecnac' => $solicitud->fecnac,
                'gender' => $solicitud->gender,
                'type' => 0, // Si no se proporciona estatus, usa 'activo' por defecto
                'nuevo' => 0,
            ]);
        }

        return response()->json([
            'message' => 'Estado de la solicitud actualizado correctamente'
        ]);
    }

    public function aprobarSolicitud($id)
    {
        $solicitud = SolicitudCliente::findOrFail($id);

        if ($solicitud->estatus === 'Aprobada') {
            return back()->with('info', 'La solicitud ya fue aprobada.');
        }

        Personal::create([
            'username' => strtolower($solicitud->nombre . '.' . $solicitud->apellido),
            'cedula' => $solicitud->cedula,
            'nombre' => $solicitud->nombre,
            'apellido' => $solicitud->apellido,
            'estatus' => 'activo',
            'password' => bcrypt('defaultpassword'),
            'photo' => $solicitud->ruta_imagen,
            'gender' => $solicitud->gender,
            'fecnac' => $solicitud->fecnac
        ]);

        $solicitud->estatus = 'Aprobada';
        $solicitud->save();

        return back()->with('success', 'Solicitud aprobada y cliente registrado.');
    }

    public function denegarSolicitud($id)
    {
        $solicitud = SolicitudCliente::findOrFail($id);

        if ($solicitud->estatus === 'Denegada') {
            return back()->with('info', 'La solicitud ya fue denegada.');
        }

        $solicitud->estatus = 'Denegada';
        $solicitud->save();

        return back()->with('warning', 'Solicitud denegada.');
    }
}
