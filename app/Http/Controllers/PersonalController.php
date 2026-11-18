<?php

namespace App\Http\Controllers;

use App\Models\Personal;
use App\Models\Cliente;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Job;
use Carbon\Carbon;

class PersonalController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }
    // Mostrar todos los registros
    // Mostrar todos los registros con la lógica de pagos y verificación
    public function index(Request $request)
    {
        $hoy = Carbon::today()->toDateString();

        $query = Personal::select(
            'personals.*',

        )
            ->where('estatus', 'activo')
            ->orderBy('ubicacion_fisica', 'desc');

        // Filtro por búsqueda general (cédula, nombre, apellido o usuario)
        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function($q) use ($term) {
                $q->where('cedula', 'like', '%' . $term . '%')
                  ->orWhere('nombre', 'like', '%' . $term . '%')
                  ->orWhere('apellido', 'like', '%' . $term . '%')
                  ->orWhere('username', 'like', '%' . $term . '%');
            });
        }

        // Paginación con persistencia de query params
        $personals = $query->paginate(5)->withQueryString();

        // Mapear para agregar campo virtual `verified`
        $personals->getCollection()->transform(function ($personal) use ($hoy) {
            $fechaPago = $personal->fecha_ultimo_pago ? Carbon::parse($personal->fecha_ultimo_pago) : null;
            $personal->verified = $fechaPago && $fechaPago->gte($hoy) ? 1 : 0;
            return $personal;
        });

        return view('personal.index', compact('personals'));
    }


    public function create()
    {
        $jobs = Job::all(); // Obtiene todos los registros de la tabla jobs
        $roles = Role::all();
        return view('personal.create', compact('jobs', 'roles'));
    }

    public function edit($id)
    {
        $personal = Personal::findOrFail($id);
        $jobs = Job::all();
        $roles = Role::all();
        return view('personal.edit', compact('personal', 'jobs', 'roles'));
    }


    // Mostrar un solo registro
    public function show($id)
    {
        $personal = Personal::find($id);

        if ($personal) {
            return response()->json($personal);
        } else {
            return response()->json(['message' => 'Personal no encontrado'], 404);
        }
    }

    // Crear un nuevo registro
    public function store(Request $request)
    {
        $request->validate([
            'cedula' => 'required|string|unique:personals,cedula',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:15',
            'email' => 'nullable|email|unique:personals,email',
            'ubicacion_fisica' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'role' => 'required',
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

            // Mensajes para teléfono
            'telefono.string' => 'El teléfono debe ser texto válido.',
            'telefono.max' => 'El teléfono no puede tener más de 15 caracteres.',

            // Mensajes para contacto_emergencia
            'contacto_emergencia.string' => 'El teléfono debe ser texto válido.',
            'contacto_emergencia.max' => 'El teléfono no puede tener más de 15 caracteres.',

            // Mensajes para email
            'email.email' => 'Debe ingresar un correo electrónico válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',

            // Mensajes para ubicación física
            'ubicacion_fisica.string' => 'La ubicación debe ser texto válido.',
            'ubicacion_fisica.max' => 'La ubicación no puede tener más de 255 caracteres.',

            // Mensajes para foto
            'photo.image' => 'El archivo debe ser una imagen válida.',
            'photo.mimes' => 'Solo se permiten imágenes en formato JPG, JPEG o PNG.',
            'photo.max' => 'La imagen no puede pesar más de 2MB.',

            // Mensajes para rol
            'role.required' => 'Debe seleccionar un rol.',
        ]);

        // Si existe una foto, se sube
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');

            // Generar un nombre personalizado, por ejemplo con timestamp y el nombre original
            $filename = $request->cedula . '.' . $file->getClientOriginalExtension();

            // Guardar la imagen con ese nombre en el disco 'public' y en la carpeta 'photos'
            $photoPath = $file->storeAs('photos', $filename, 'public');
        }


        $personal = Personal::create([
            'cedula' => $request->cedula,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'ubicacion_fisica' => $request->ubicacion_fisica,
            'estatus' => 'activo', // Si no se proporciona estatus, usa 'activo' por defecto
            'photo' => $photoPath,
            'username' => $request->cedula,
            'password' => bcrypt($request->cedula),
        ]);

        $personal->assignRole($request->role);

        return redirect()->route('personal.index')->with('success', 'Personal creado exitosamente.');
    }

    // Actualizar un registro existente
    public function update(Request $request, $id)
    {
        $personal = Personal::find($id);

        if (!$personal) {
            return redirect()->route('personal.index')->with('error', 'Personal no encontrado.');
        }

        $request->validate([
            'cedula' => 'required|string|unique:personals,cedula,' . $id,
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:15',
            'email' => 'nullable|email|unique:personals,email,' . $id,
            'ubicacion_fisica' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'username' => 'required|string|max:255|unique:personals,username,' . $id,
            'password' => 'nullable|min:6|confirmed',
            'role' => 'required',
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

            // Mensajes para role
            'role.required' => 'Debe seleccionar un rol.',
        ]);

        // Manejo de la foto
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');

            // Generar un nombre personalizado con la cédula
            $filename = $request->cedula . '.' . $file->getClientOriginalExtension();

            // Eliminar la foto anterior si existe
            if ($personal->photo && Storage::exists('public/photos/' . $personal->photo)) {
                Storage::delete('public/photos/' . $personal->photo);
            }

            // Guardar la nueva foto con el nombre personalizado
            $photoPath = $file->storeAs('photos', $filename, 'public');
        } else {
            // Mantener la foto anterior si no se sube una nueva
            $photoPath = $personal->photo;
        }


        // Actualizar el registro
        $personal->update([
            'cedula' => $request->cedula,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'ubicacion_fisica' => $request->ubicacion_fisica,
            'photo' => $photoPath,
            'username' => $request->username
        ]);

        if ($request->filled('password')) {
            $personal->update(['password' => bcrypt($request->password)]);
        }

        $personal->syncRoles([$request->role]);

        return redirect()->route('personal.index')->with('success', 'Personal actualizado exitosamente.');
    }


    // Eliminar un registro
    public function destroy($id)
    {
        // Obtener el usuario autenticado
        $authUser = Auth::user();

        // Obtener el usuario a desactivar
        $personal = Personal::find($id);

        // Verificar si el usuario existe
        if (!$personal) {
            return response()->json([
                'icon' => 'error',
                'tittle' => 'Upss...',
                'message' => 'Personal no encontrado'
            ], 404);
        }

        // Verificar si el usuario autenticado es un administrador
        if (!$authUser || ($authUser->role !== 'admin' && $personal->role == "admin")) {
            return response()->json([
                'icon' => 'error',
                'tittle' => 'Upss...',
                'message' => 'No tienes permisos para realizar esta acción'
            ], 403);
        }

        // Evitar que el usuario se desactive a sí mismo
        if ($authUser->id === $personal->id) {
            return response()->json([
                'icon' => 'error',
                'tittle' => 'Upss...',
                'message' => 'No puedes desactivarte a ti mismo'
            ], 403);
        }

        // Cambiar el estado del usuario a inactivo
        $personal->update([
            'estatus' => 'inactivo'
        ]);

        // Invalidar la sesión del usuario si está autenticado
        if (Auth::check() && Auth::id() === $personal->id) {
            Auth::logout();
        }

        return response()->json([
            'icon' => 'success',
            'tittle' => '¡Eliminado!',
            'message' => 'Personal eliminado correctamente'
        ]);
    }

    public function deleted(Request $request)
    {
        $query = Personal::where('estatus', 'inactivo');

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function($q) use ($term) {
                $q->where('cedula', 'like', '%' . $term . '%')
                  ->orWhere('nombre', 'like', '%' . $term . '%')
                  ->orWhere('apellido', 'like', '%' . $term . '%')
                  ->orWhere('username', 'like', '%' . $term . '%');
            });
        }

        $deletedPersonals = $query->paginate(5)->withQueryString();
        return view('personal.deleted', compact('deletedPersonals'));
    }

    public function restore($id)
    {
        $personal = Personal::where('estatus', 'inactivo')->findOrFail($id);
        $personal->update(['estatus' => 'activo']);

        return response()->json(['message' => 'Personal recuperado correctamente']);
    }

    public function buscarCliente($cedula)
    {
        $cliente = Cliente::where('cedula', $cedula)->first();

        if ($cliente) {
            return response()->json([
                'nombre' => $cliente->nombre,
                'apellido' => $cliente->apellido,
                'gender' => $cliente->gender,
            ]);
        }

        return response()->json(null);
    }
}
