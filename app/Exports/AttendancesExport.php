<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class AttendancesExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Attendance::whereBetween('date', [$this->startDate, $this->endDate])
            ->get()
            ->map(function ($attendance) {
                return [
                    $attendance->user->cedula,
                    $attendance->user->nombre,
                    $attendance->user->apellido,
                    $attendance->user->ubicacion_fisica,
                    $attendance->user->telefono,
                    Carbon::parse($attendance->date)->format('d/m/Y'),
                    $attendance->time_in,
                    $attendance->time_out ?? 'N/A',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Cédula',
            'Nombre',
            'Apellido',
            'Pertenece',
            'Telefono',
            'Fecha',
            'Hora de Entrada',
            'Hora de Salida',
        ];
    }

    // Ajustar estilo de las celdas
    public function styles(Worksheet $sheet)
    {
        // Estilo de las celdas de encabezado
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => 'CCFFCC', // Verde claro
                ],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
        ]);

        // Ajustar tamaño del texto de los encabezados
        $sheet->getStyle('A1:H1')->getFont()->setSize(12);

        // Centrar contenido de las columnas
        $sheet->getStyle('A:H')->getAlignment()->setHorizontal('center');
    }

    // Ajustar el ancho de las columnas
    public function columnWidths(): array
    {
        return [
            'A' => 15, // Cédula
            'B' => 25, // Nombre
            'C' => 25, // Apellido
            'D' => 80, // Pertenece
            'E' => 25, // Telefono
            'F' => 15, // Fecha
            'G' => 20, // Hora de Entrada
            'H' => 20, // Hora de Salida
        ];
    }
}
