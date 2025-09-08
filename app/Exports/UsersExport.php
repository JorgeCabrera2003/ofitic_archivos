<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UsersExport implements FromCollection, WithHeadings, WithStyles
{
    protected $users;
    protected $inicio;
    protected $fin;

    public function __construct($users, $inicio, $fin)
    {
        $this->users = $users;
        $this->inicio = $inicio;
        $this->fin = $fin;
    }

    public function collection()
    {
        return $this->users->map(function ($user) {
            // Obtener el último pago
            $pago = $user->payments->sortByDesc('payment_date')->first();

            // Obtener asistencia en el rango
            $asistenciaUser = $user->asistencias
                ->whereBetween('dia', [$this->inicio, $this->fin])
                ->first();

            // Calcular membresía en base a la fecha de corte del último pago
            $solvencia = $pago && Carbon::parse($pago->payment_date)->gte(Carbon::today());


            return [
                'Nombre' => $user->nombre,
                'Apellido' => $user->apellido,
                'Cédula' => $user->cedula,
                'Genero' => $user->gender == 'M' ? 'Masculino' : ($user->gender == 'F' ? 'Femenino' : 'Otro'),
                'Teléfono' => $user->telefono ?? 'N/A',
                'Ubicacion fisica' => $user->ubicacion_fisica,
                'Monto Pagado' => $pago ? $pago->amount . $pago->currency : 'Sin pago',
                'Fecha de Pago' => $pago ? $pago->created_at : 'N/A',
                'Fecha de Corte' => $pago ? $pago->payment_date : 'N/A',
                'Entrada' => $asistenciaUser ? $asistenciaUser->time_in : 'N/A',
                'Salida' => $asistenciaUser->time_out ?? 'N/A',
                'Membresía' => $solvencia ? 'Activo' : 'Vencida',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Apellido',
            'Cédula',
            'Genero',
            'Teléfono',
            'Ubicacion fisica',
            'Monto Pagado',
            'Fecha de Pago',
            'Fecha de Corte',
            'Entrada',
            'Salida',
            'Membresía',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Aplicar estilos a la cabecera
        $sheet->getStyle('A1:L1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '27272b'], // Fondo oscuro
            ],
        ]);

        // Aplicar estilos a las filas de datos
        $sheet->getStyle('A2:L' . ($this->users->count() + 1))->applyFromArray([
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFFFFF'], // Fondo blanco
            ],
        ]);

        // Aplicar estilos condicionales a la columna "Membresía"
        foreach ($this->users as $index => $user) {
            $row = $index + 2;

            $pago = $user->payments->sortByDesc('payment_date')->first();
            $activo = $pago && Carbon::parse($pago->payment_date)->gte(Carbon::today());

            if ($activo) {
                $sheet->getStyle('L' . $row)->applyFromArray([
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '00FF00'], // Verde
                    ],
                ]);
            } else {
                $sheet->getStyle('L' . $row)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FF0000'], // Rojo
                    ],
                ]);
            }
        }


        // Ajustar el ancho de las columnas
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(25);
        $sheet->getColumnDimension('G')->setWidth(15);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(20);
        $sheet->getColumnDimension('J')->setWidth(15);
        $sheet->getColumnDimension('K')->setWidth(15);
        $sheet->getColumnDimension('L')->setWidth(15);
    }
}
