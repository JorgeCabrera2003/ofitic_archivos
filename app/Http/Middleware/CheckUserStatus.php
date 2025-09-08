<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        // Verificar si el usuario está autenticado
        if (Auth::check()) {
            // Obtener el usuario autenticado
            $user = Auth::user();

            // Verificar si el usuario está inactivo
            if ($user->estatus === 'inactivo') {
                // Cerrar la sesión del usuario
                Auth::logout();

                // Redirigir al usuario a la página de inicio de sesión con un mensaje
                return redirect()->route('login')->with('username', 'Tu cuenta ha sido desactivada.');
            }
        }

        // Continuar con la solicitud
        return $next($request);
    }
}