<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $titulo }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #2c5282; padding-bottom: 10px; }
        .header h1 { font-size: 18px; margin: 0; color: #2c5282; }
        .header .filtros { font-size: 11px; color: #718096; margin-top: 5px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th { background-color: #f7fafc; border: 1px solid #e2e8f0; padding: 8px; text-align: left; font-weight: bold; }
        .table td { border: 1px solid #e2e8f0; padding: 8px; }
        .table tr:nth-child(even) { background-color: #f8fafc; }
        .footer { margin-top: 30px; padding-top: 10px; border-top: 1px solid #e2e8f0; text-align: center; font-size: 11px; color: #718096; }
        .text-center { text-align: center; }
        .badge { padding: 3px 8px; border-radius: 12px; font-size: 10px; display: inline-block; }
        .badge-success { background-color: #c6f6d5; color: #22543d; }
        .no-data { text-align: center; padding: 40px; color: #718096; font-style: italic; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $titulo }}</h1>
        <div class="filtros">
            Generado el: {{ now()->format('d/m/Y H:i') }} | 
            Sistema de Archivos - OFITIC
        </div>
    </div>

    @if(count($datos) > 0)
        @if($params['tipo_reporte'] === 'archivos')
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Archivo</th>
                    <th>Registro Asociado</th>
                    <th>Archivista</th>
                    <th>Oficina</th>
                    <th>Tipo</th>
                    <th>Fecha Creación</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datos as $archivo)
                <tr>
                    <td>{{ $archivo->id }}</td>
                    <td>{{ $archivo->nombre_original }}</td>
                    <td>{{ $archivo->registro->nro_registro ?? 'N/A' }}</td>
                    <td>{{ $archivo->registro->personal->nombre ?? 'N/A' }} {{ $archivo->registro->personal->apellido ?? '' }}</td>
                    <td>{{ $archivo->registro->ubicacion->nombre ?? 'N/A' }}</td>
                    <td>{{ $archivo->registro->tipo_archivo->nombre ?? 'N/A' }}</td>
                    <td>{{ $archivo->created_at ? $archivo->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <table class="table">
            <thead>
                <tr>
                    <th>N° Registro</th>
                    <th>Descripción</th>
                    <th>Archivista</th>
                    <th>Oficina</th>
                    <th>Tipo</th>
                    <th class="text-center">Archivos</th>
                    <th>Fecha Creación</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datos as $registro)
                <tr>
                    <td>{{ $registro->nro_registro }}</td>
                    <td>{{ Str::limit($registro->descripcion, 50) }}</td>
                    <td>{{ $registro->personal->nombre ?? 'N/A' }} {{ $registro->personal->apellido ?? '' }}</td>
                    <td>{{ $registro->ubicacion->nombre ?? 'N/A' }}</td>
                    <td>{{ $registro->tipo_archivo->nombre ?? 'N/A' }}</td>
                    <td class="text-center">
                        <span class="badge badge-success">{{ $registro->archivos->count() }}</span>
                    </td>
                    <td>{{ $registro->created_at ? $registro->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    @else
        <div class="no-data">
            <h3>No se encontraron datos para el reporte</h3>
            <p>No hay registros que coincidan con los criterios de búsqueda seleccionados.</p>
        </div>
    @endif

    <div class="footer">
        Total de registros: {{ count($datos) }} | 
        Generado el: {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>