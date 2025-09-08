<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personal;
use App\Models\Payment;
use PDF;
use Carbon\Carbon;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function generatePDF(Request $request)
    {
        $request->validate([
            'verified' => 'nullable|in:0,1',
            'formato' => 'required|in:pdf,excel',
            'inicio' => 'nullable|date',
            'fin' => 'nullable|date|after_or_equal:inicio',
            'filtro_asistencia' => 'nullable|in:con_asistencia,todos',
        ]);

        $inicio = $request->inicio;
        $fin = $request->fin;
        $filtro = $request->filtro_asistencia ?? 'con_asistencia';

        // Traer personal con asistencias en el rango
        $users = Personal::with(['asistencias' => function ($query) use ($inicio, $fin) {
            if ($inicio && $fin) {
                $query->whereBetween('dia', [$inicio, $fin]);
            }
        }])
            ->where('estatus', 'activo')
            ->get();

        // Aplicar verificación dinámica
        $users = $users->map(function ($user) {
            $user->verified = $user->verified_dinamico; // Actualizar el atributo para uso posterior
            return $user;
        });

        // Filtrar por membresía si se solicitó
        if ($request->filled('verified')) {
            $users = $users->filter(function ($user) use ($request) {
                return $user->verified == (int)$request->verified;
            });
        }

        // Filtrar por asistencia si se seleccionó "solo asistentes"
        if ($filtro === 'con_asistencia') {
            $users = $users->filter(fn($user) => $user->asistencias->isNotEmpty());
        }

        if ($users->isEmpty()) {
            return redirect()->back()->with('error', 'No se encontraron usuarios con los filtros seleccionados.');
        }

        $hoy = Carbon::now()->format('d-m-Y');

        if ($request->formato === 'pdf') {
            $pdf = PDF::loadView('reports.users', [
                'users' => $users,
                'inicio' => $inicio,
                'fin' => $fin,
            ])->setPaper('A4', 'landscape');

            return $pdf->stream("Reporte personal {$hoy}.pdf");
        }

        if ($request->formato === 'excel') {
            return Excel::download(new UsersExport($users, $inicio, $fin), "Reporte personal {$hoy}.xlsx");
        }
    }


    public function generatePaymentPDF($personalId)
    {
        // Obtener el último pago del personal específico
        $lastPayment = Payment::where('personal_id', $personalId)
            ->orderByDesc('created_at')
            ->first();

        // Obtener los datos del personal asociado al pago
        $personal = $lastPayment ? Personal::where('cedula', $lastPayment->personal_id)->first() : null;

        if (!$personal) {
            return redirect()->back()->with('error', 'No se encontró esta persona.');
        }

        // Obtener verificación dinámica
        $verificado = 0;
        if ($lastPayment && Carbon::parse($lastPayment->payment_date)->gte(Carbon::today())) {
            $verificado = 1;
        }

        $formattedPaymentDate = Carbon::parse($lastPayment->payment_date)->format('d/m/Y');

        $pdf = PDF::loadView('reports.payment', [
            'user' => [
                "nombre" => $personal->nombre,
                "apellido" => $personal->apellido,
                "cedula" => $personal->cedula,
                "verified" => $verificado,
                "amount" => $lastPayment->amount,
                "currency" => $lastPayment->currency,
                "payment_method" => $lastPayment->payment_method,
                "reference" => $lastPayment->reference,
                "payment_date" => $formattedPaymentDate,
            ],
        ]);

        return $pdf->stream('recibo_pago.pdf');
    }


    public function generatePaymentsReport(Request $request)
    {
        $request->validate([
            'formato' => 'required|in:pdf,excel',
            'inicio' => 'nullable|date',
            'fin' => 'nullable|date|after_or_equal:inicio',
        ]);

        $pagos = Payment::with('personal:cedula,nombre,apellido')
            ->when($request->filled('inicio') && $request->filled('fin'), function ($query) use ($request) {
                $inicio = Carbon::parse($request->inicio)->startOfDay();
                $fin = Carbon::parse($request->fin)->endOfDay();
                $query->whereBetween('created_at', [$inicio, $fin]);
            })
            ->get()
            ->map(function ($pago) {
                $verificado = 0;
                if ($pago->payment_date && Carbon::parse($pago->payment_date)->gte(Carbon::today())) {
                    $verificado = 1;
                }

                return [
                    'nombre' => $pago->personal->nombre ?? 'Desconocido',
                    'apellido' => $pago->personal->apellido ?? '',
                    'verificado' => $verificado,
                    'currency' => $pago->currency,
                    'payment_method' => $pago->payment_method,
                    'amount' => $pago->amount,
                    'payment_date' => $pago->payment_date,
                    'reference' => $pago->reference,
                    'created_at' => $pago->created_at,
                ];
            });

        if ($pagos->isEmpty()) {
            return redirect()->back()->with('success_payments', 'No se encontraron pagos con los filtros seleccionados.');
        }

        $hoy = Carbon::now()->format('d-m-Y');

        if ($request->formato == 'pdf') {
            $pdf = PDF::loadView('reports.payments', [
                'pagos' => $pagos,
                "fechaActual" => $hoy,
                'inicio' => $request->inicio ?? null,
                'fin' => $request->fin ?? null
            ]);
            return $pdf->stream("Reporte pagos {$hoy}.pdf");
        }

        if ($request->formato == 'excel') {
            return Excel::download(new \App\Exports\PaymentsExport($pagos), "Reporte pagos {$hoy}.xlsx");
        }
    }
}
