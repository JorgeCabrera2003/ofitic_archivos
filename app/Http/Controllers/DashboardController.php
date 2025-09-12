<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Registros;
use App\Models\ArchivosRegistro;
use Illuminate\Support\Carbon;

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
        $pdfCount = $docCount = $docxCount = $xlsCount = $xlsxCount = $jpgCount = $pngCount = $otherCount = 0;
        $registrosUltimos12Meses = [];

        // Datos para todos los roles
        if ($user->hasRole(['admin', 'editor', 'user'])) {
            // Distribución de tipos de archivos
            $archivos = ArchivosRegistro::all();
            
            foreach ($archivos as $archivo) {
                $extension = strtolower(pathinfo($archivo->nombre_original, PATHINFO_EXTENSION));
                
                switch ($extension) {
                    case 'pdf':
                        $pdfCount++;
                        break;
                    case 'doc':
                        $docCount++;
                        break;
                    case 'docx':
                        $docxCount++;
                        break;
                    case 'xls':
                        $xlsCount++;
                        break;
                    case 'xlsx':
                        $xlsxCount++;
                        break;
                    case 'jpg':
                    case 'jpeg':
                        $jpgCount++;
                        break;
                    case 'png':
                        $pngCount++;
                        break;
                    default:
                        $otherCount++;
                        break;
                }
            }
            
            // Registros de los últimos 12 meses (incluyendo meses con 0)
            $registrosUltimos12Meses = $this->getRegistrosUltimos12Meses();
        }

        return view('dashboard', compact(
            'pdfCount',
            'docCount',
            'docxCount',
            'xlsCount',
            'xlsxCount',
            'jpgCount',
            'pngCount',
            'otherCount',
            'registrosUltimos12Meses',
            'showWarning'
        ));
    }

    private function getRegistrosUltimos12Meses()
    {
        $registrosPorMes = [];
        $now = Carbon::now();
        
        // Generar los últimos 12 meses
        for ($i = 11; $i >= 0; $i--) {
            $fecha = $now->copy()->subMonths($i);
            $mes = $fecha->format('Y-m');
            $mesLabel = $fecha->translatedFormat('M Y');
            
            // Contar registros para este mes
            $count = Registros::whereYear('created_at', $fecha->year)
                ->whereMonth('created_at', $fecha->month)
                ->count();
            
            $registrosPorMes[] = [
                'mes' => $mesLabel,
                'cantidad' => $count
            ];
        }
        
        return $registrosPorMes;
    }
}