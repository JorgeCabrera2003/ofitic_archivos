<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $datos;
    protected $params;

    public function __construct($datos, $params)
    {
        $this->datos = $datos;
        $this->params = $params;
    }

    public function collection()
    {
        return collect($this->datos);
    }

    public function headings(): array
    {
        if ($this->params['tipo_reporte'] === 'archivos') {
            return [
                'ID',
                'Nombre Archivo',
                'Registro Asociado',
                'Archivista',
                'Oficina',
                'Tipo',
                'Fecha Creación'
            ];
        }

        return [
            'N° Registro',
            'Descripción',
            'Archivista',
            'Oficina',
            'Tipo',
            'Cant. Archivos',
            'Fecha Creación'
        ];
    }

    public function map($item): array
    {
        if ($this->params['tipo_reporte'] === 'archivos') {
            return [
                $item->id,
                $item->nombre_original,
                $item->registro->nro_registro ?? 'N/A',
                $item->registro->personal->nombre_completo ?? 'N/A',
                $item->registro->ubicacion->nombre ?? 'N/A',
                $item->registro->tipo_archivo->nombre ?? 'N/A',
                $item->created_at ? $item->created_at->format('d/m/Y H:i') : 'N/A'
            ];
        }

        return [
            $item->nro_registro,
            $item->descripcion,
            $item->personal->nombre_completo ?? 'N/A',
            $item->ubicacion->nombre ?? 'N/A',
            $item->tipo_archivo->nombre ?? 'N/A',
            $item->archivos->count(),
            $item->created_at ? $item->created_at->format('d/m/Y H:i') : 'N/A'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A:G' => ['alignment' => ['wrapText' => true]],
        ];
    }

    public function title(): string
    {
        return $this->params['tipo_reporte'] === 'registros' ? 'Registros' : 'Archivos';
    }
}