<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Personal;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Método para mostrar el formulario de login
    public function loginView()
    {
        return view('auth.login');  // Asegúrate de que la vista 'auth.login' exista
    }

    // Método para manejar el inicio de sesión
    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        // Buscar al usuario en la base de datos
        $user = DB::table('personals')->where('username', $username)->first();

        // Validación de existencia del usuario
        if (!isset($user)) {
            return back()->withErrors([
                'username' => "Usuario invalido",
            ]);
        }

        // Claves únicas en caché por usuario
        $attemptsKey = "login_attempts_{$username}";
        $lockTimeKey = "lock_time_{$username}";

        // Obtener intentos fallidos y tiempo de bloqueo específico del usuario
        $attempts = Cache::get($attemptsKey, 0);
        $lockTime = Cache::get($lockTimeKey);

        // Si el usuario está bloqueado, verificar el tiempo restante
        if ($lockTime && Carbon::now()->lt($lockTime)) {
            $remainingTime = Carbon::now()->diffInSeconds($lockTime);
            return back()->withErrors([
                'username' => "Demasiados intentos fallidos. Intenta nuevamente en {$remainingTime} segundos.",
            ]);
        } elseif ($lockTime) {
            // Si el bloqueo ha terminado, resetear intentos y bloqueo
            Cache::forget($attemptsKey);
            Cache::forget($lockTimeKey);
        }

        if ($user->estatus == "inactivo") {
            return back()->withErrors([
                'username' => "Su usuario esta inactivo",
            ]);
        }

        // Si el usuario existe y la contraseña es correcta, iniciar sesión
        if ($user && Hash::check($password, $user->password)) {
            Auth::loginUsingId($user->id);
            Cache::forget($attemptsKey); // Resetear intentos fallidos
            return redirect()->route('dashboard');
        }

        // Credenciales incorrectas, incrementar intentos
        $attempts++;
        Cache::put($attemptsKey, $attempts, 60 * 60); // Persistir intentos por 1 hora

        if ($attempts >= 3) {
            // Bloquear por 1 minuto
            $lockTime = Carbon::now()->addMinute();
            Cache::put($lockTimeKey, $lockTime, 60);
        }

        return back()->withErrors([
            'username' => 'Las credenciales proporcionadas son incorrectas.',
        ]);
    }

    // Método para registro de nuevo usuario
    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:255',
            'cedula' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,editor,user',
        ]);

        $user = User::create([
            'username' => $data['username'],
            'cedula' => $data['cedula'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        $role = Role::findByName($data['role']);
        $user->assignRole($role);

        Auth::login($user);
        return redirect()->route('dashboard');
    }

    // Método para cerrar sesión
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
