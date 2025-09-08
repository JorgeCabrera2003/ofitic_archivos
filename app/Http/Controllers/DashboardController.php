<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $showWarning = false;

        // Verificar seguridad de credenciales
        if ($user->username === $user->cedula && Hash::check($user->cedula, $user->password)) {
            $showWarning = true;
        }

        // Inicializar todas las variables para evitar errores
        $countF = $countM = $countO = $countA = $countD = $countE = 0;

        // Datos para todos los roles
        if ($user->hasRole(['admin', 'editor', 'user'])) {
            $countF = DB::table('clientes')->where('gender', 'F')->count();
            $countM = DB::table('clientes')->where('gender', 'M')->count();
            $countO = DB::table('clientes')->where('gender', 'O')->count();
            
            // Si es usuario normal, filtrar por sus solicitudes
            // if ($user->hasRole('user')) {
            //     $countA = SolicitudCliente::where('estatus', 'Aprobada')
            //         ->where('solicitante', $user->cedula)
            //         ->count();
                    
            //     $countD = SolicitudCliente::where('estatus', 'Denegada')
            //         ->where('solicitante', $user->cedula)
            //         ->count();
                    
            //     $countE = SolicitudCliente::where('estatus', 'En espera')
            //         ->where('solicitante', $user->cedula)
            //         ->count();
            // } else {
            //     // Para admin y editor, mostrar todas las solicitudes
            //     $countA = SolicitudCliente::where('estatus', 'Aprobada')->count();
            //     $countD = SolicitudCliente::where('estatus', 'Denegada')->count();
            //     $countE = SolicitudCliente::where('estatus', 'En espera')->count();
            // }
        }

        return view('dashboard', compact(
            'countF',
            'countM',
            'countO',
            'countA',
            'countD',
            'countE',
            'showWarning'
        ));
    }
}