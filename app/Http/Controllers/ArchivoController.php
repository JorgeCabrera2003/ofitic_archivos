<?php

namespace App\Http\Controllers;

use App\Models\Archivos_Registro;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Job;
use App\Models\SubidaArchivo;
use Carbon\Carbon;

class ArchivoController extends Controller
{
    public function __construct()
    {
        
    }
    // Mostrar todos los registros
    // Mostrar todos los registros con la lógica de pagos y verificación
    public function index(Request $request)
    {
        $query = Archivos_Registro::select('*');

        // Filtro por cédula
        if ($request->has('search') && $request->search) {
            $query->where('cedula', 'like', '%' . $request->search . '%');
        }

        // Paginación
        $Archivos = $query->paginate(5);

        return view('Archivo.index', compact('Archivos'));
    }


    public function create()
    {
        $jobs = Job::all(); // Obtiene todos los registros de la tabla jobs
        $roles = Role::all();
        return view('Archivo.create', compact('jobs', 'roles'));
    }

    public function edit($id)
    {
        $Archivo = Archivo_Registro::findOrFail($id);
        $jobs = Job::all();
        $roles = Role::all();
        return view('Archivo.edit', compact('Archivo', 'jobs', 'roles'));
    }


    // Mostrar un solo registro
    public function show($id)
    {
        $Archivo = Archivo_Registro::find($id);

        if ($Archivo) {
            return response()->json($Archivo);
        } else {
            return response()->json(['message' => 'Archivo no encontrado'], 404);
        }
    }

    // Crear un nuevo registro
    public function store(Request $request)
    {
        $request->validate([
            'nac' => 'required|string|max:10',
            'cedula' => 'required|string',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fecnac' => 'nullable|date',
            'gender' => 'required|string|max:10',
        ], [

            // Mensajes para cédula
            'cedula.required' => 'El número de cédula es obligatorio.',
            'cedula.string' => 'La cédula debe ser una cadena de texto válida.',
            'cedula.unique' => 'Esta cédula ya está registrada en el sistema.',

            // Mensajes para nombre
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto válido.',
            'nombre.max' => 'El nombre no puede tener más de 100 caracteres.',

            // Mensajes para apellido
            'apellido.required' => 'El apellido es obligatorio.',
            'apellido.string' => 'El apellido debe ser texto válido.',
            'apellido.max' => 'El apellido no puede tener más de 100 caracteres.',

            // Mensajes para fecha de nacimiento
            'fecnac.date' => 'Debe ingresar una fecha de nacimiento válida.',

            // Mensajes para género
            'gender.required' => 'El género es obligatorio.',
            'gender.string' => 'El género debe ser texto válido.',
            'gender.max' => 'El género no puede tener más de 10 caracteres.',

        ]);




        $Archivo = Archivo_Registro::create([
            'cedula' => $request->cedula,
            'nac' => $request->nac,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'fecnac' => $request->fecnac,
            'gender' => $request->gender,
            'type' => 0, // Si no se proporciona estatus, usa 'activo' por defecto
            'nuevo' => 0,
        ]);

        return redirect()->route('Archivo.index')->with('success', 'Archivo creado exitosamente.');
    }

    public function solicitud(Request $request)
    {
        $query = SubidaArchivo_Registro::with('personal');

        if ($request->has('search') && $request->search) {
            $query->where('cedula', 'like', '%' . $request->search . '%');
        }

        $solicitudes = $query->orderBy('fecha_subida', 'desc')->paginate(5);

        return view('Archivo.solicitud', compact('solicitudes'));
    }

    public function verSolicitud($id)
    {
        $solicitud = SubidaArchivo_Registro::with('personal')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'cedula' => $solicitud->cedula,
                'nombre' => $solicitud->nombre,
                'apellido' => $solicitud->apellido,
                'genero' => $solicitud->gender,
                'imagen' => asset('storage/' . $solicitud->ruta_imagen),
                'solicitante' => $solicitud->personal ? $solicitud->personal->nombre . ' ' . $solicitud->personal->apellido : 'No asignado',
                'fecha' => $solicitud->fecha_subida->format('d/m/Y H:i'),
                'estatus' => $solicitud->estatus
            ]
        ]);
    }

    public function aprobarSolicitud($id)
    {
        $solicitud = SubidaArchivo_Registro::findOrFail($id);

        // Validar que no esté ya aprobada
        if ($solicitud->estatus === 'Aprobada') {
            return back()->with('info', 'La solicitud ya fue aprobada.');
        }

        // Registrar como Archivo (en tabla personals)
        Personal::create([
            'username' => strtolower($solicitud->nombre . '.' . $solicitud->apellido),
            'cedula' => $solicitud->cedula,
            'nombre' => $solicitud->nombre,
            'apellido' => $solicitud->apellido,
            'estatus' => 'activo',
            'password' => bcrypt('defaultpassword'), // Puedes cambiar esto
            'photo' => $solicitud->ruta_imagen,
            // Agrega más campos si necesitas
        ]);

        // Marcar como aprobada
        $solicitud->estatus = 'Aprobada';
        $solicitud->save();

        return back()->with('success', 'Solicitud aprobada y Archivo registrado.');
    }

    public function denegarSolicitud($id)
    {
        $solicitud = SubidaArchivo_Registro::findOrFail($id);

        if ($solicitud->estatus === 'Denegada') {
            return back()->with('info', 'La solicitud ya fue denegada.');
        }

        $solicitud->estatus = 'Denegada';
        $solicitud->save();

        return back()->with('warning', 'Solicitud denegada.');
    }

    // Actualizar un registro existente
    public function update(Request $request, $id)
    {
        $Archivo = Archivo_Registro::find($id);

        if (!$Archivo) {
            return redirect()->route('Archivo.index')->with('error', 'Archivo no encontrado.');
        }

        $request->validate([
            'nac' => 'required|string|max:10',
            'cedula' => 'required|string',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'fecnac' => 'nullable|date',
            'gender' => 'required|string|max:100',
        ], [
            // Mensajes para cedula
            'cedula.required' => 'El número de cédula es obligatorio.',
            'cedula.string' => 'La cédula debe ser una cadena de texto.',
            'cedula.unique' => 'Esta cédula ya está registrada en el sistema.',

            // Mensajes para nombre
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no puede exceder los 100 caracteres.',

            // Mensajes para apellido
            'apellido.required' => 'El apellido es obligatorio.',
            'apellido.string' => 'El apellido debe ser texto.',
            'apellido.max' => 'El apellido no puede exceder los 100 caracteres.',

            // Mensajes para fecnac
            'fecnac.date' => 'La fecha de nacimiento debe ser una fecha válida.',

            // Mensajes para gender
            'gender.required' => 'El género es obligatorio.',
            'gender.string' => 'El género debe ser texto.',
            'gender.max' => 'El género no puede exceder los 100 caracteres.',

            // Mensajes para telefono
            'telefono.string' => 'El teléfono debe ser texto.',
            'telefono.max' => 'El teléfono no puede exceder los 15 caracteres.',

            // Mensajes para contacto_emergencia
            'contacto_emergencia.string' => 'El teléfono debe ser texto.',
            'contacto_emergencia.max' => 'El teléfono no puede exceder los 15 caracteres.',

            // Mensajes para email
            'email.email' => 'Debe ingresar un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',

            // Mensajes para ubicacion_fisica
            'ubicacion_fisica.string' => 'La ubicación física debe ser texto.',
            'ubicacion_fisica.max' => 'La ubicación física no puede exceder los 255 caracteres.',

            // Mensajes para photo
            'photo.image' => 'El archivo debe ser una imagen.',
            'photo.mimes' => 'La imagen debe ser de tipo: jpg, jpeg o png.',
            'photo.max' => 'La imagen no puede pesar más de 2MB.',

            // Mensajes para username
            'username.required' => 'El nombre de usuario es obligatorio.',
            'username.string' => 'El nombre de usuario debe ser texto.',
            'username.max' => 'El nombre de usuario no puede exceder los 255 caracteres.',
            'username.unique' => 'Este nombre de usuario ya está en uso.',

            // Mensajes para password
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);



        // Actualizar el registro
        $Archivo->update([
            'cedula' => $request->cedula,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'fecnac' => $request->fecnac,
            'gender' => $request->gender,
            'nac' => $request->nac,
        ]);


        return redirect()->route('Archivo.index')->with('success', 'Archivo actualizado exitosamente.');
    }


    public function destroy($id)
    {
        // Obtener el usuario autenticado
        $authUser = Auth::user();

        // Obtener el Archivo a eliminar
        $Archivo = Archivo_Registro::find($id);

        // Verificar si el Archivo existe
        if (!$Archivo) {
            return response()->json([
                'icon' => 'error',
                'title' => 'Upss...',
                'message' => 'Archivo no encontrado'
            ], 404);
        }

        // Verificar si el usuario autenticado es un administrador
        if (!$authUser || ($authUser->role !== 'admin' && $Archivo->role == "admin")) {
            return response()->json([
                'icon' => 'error',
                'title' => 'Upss...',
                'message' => 'No tienes permisos para realizar esta acción'
            ], 403);
        }

        try {
            // Eliminación física del registro
            $Archivo->delete();

            return response()->json([
                'icon' => 'success',
                'title' => '¡Eliminado!',
                'message' => 'Archivo eliminado permanentemente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'icon' => 'error',
                'title' => 'Error',
                'message' => 'Ocurrió un error al eliminar el Archivo_Registro: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleted()
    {
        $deletedArchivos = Archivo_Registro::where('estatus', 'inactivo')->paginate(5);
        return view('Archivo.deleted', compact('deletedArchivos'));
    }

    public function restore($id)
    {
        $Archivo = Archivo_Registro::where('estatus', 'inactivo')->findOrFail($id);
        $Archivo->update(['estatus' => 'activo']);

        return response()->json(['message' => 'Archivo recuperado correctamente']);
    }

    public function buscarArchivo($cedula)
    {
        $Archivo = Archivo_Registro::where('cedula', $cedula)->first();

        if ($Archivo) {
            return response()->json([
                'nombre' => $Archivo->nombre,
                'apellido' => $Archivo->apellido,
                'gender' => $Archivo->gender,
            ]);
        }

        return response()->json(null);
    }
}
