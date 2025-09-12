@extends('layouts.app')

@section('content')
<style>
    .reporte-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 2rem;
    }

    .filtro-card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .filtro-group {
        margin-bottom: 15px;
    }

    .filtro-label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #374151;
    }

    .filtro-input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
    }

    .filtro-select {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
        background: white;
    }

    .btn-descargar {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 6px;
        font-weight: 500;
        text-decoration: none;
        margin-right: 10px;
        cursor: pointer;
    }

    .btn-pdf {
        background: #dc2626;
        color: white;
        border: none;
    }

    .btn-pdf:hover {
        background: #b91c1c;
    }

    .btn-excel {
        background: #16a34a;
        color: white;
        border: none;
    }

    .btn-excel:hover {
        background: #15803d;
    }

    .resultado-container {
        background: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-top: 20px;
    }

    .filtros-adicionales-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    /* Estilos para la tercera card como estaba originalmente */
    .card-expandida {
        grid-column: 1 / -1;
    }

    .menu-superior {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 20px;
        padding: 15px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .btn-menu {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .btn-menu.active {
        background: #2563eb;
        color: white;
        border-color: #2563eb;
    }

    .btn-menu:not(.active) {
        background: transparent;
        color: #2563eb;
        border-color: #2563eb;
    }

    .btn-menu:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }

    .botones-descarga {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 30px;
        padding: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @media (max-width: 1024px) {
        .filtros-adicionales-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .filtros-adicionales-grid {
            grid-template-columns: 1fr;
        }
        
        .menu-superior {
            flex-direction: column;
            gap: 10px;
        }
        
        .btn-menu {
            width: 100%;
            justify-content: center;
        }
        
        .botones-descarga {
            flex-direction: column;
        }
    }
</style>

<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <h1 class="text-xl sm:text-3xl font-semibold mb-6">Generador de Reportes</h1>

                <!-- Mostrar mensajes de éxito/error -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <form id="reporteForm" action="{{ route('reportes.generar') }}" method="POST">
                    @csrf
                    
                    <div class="reporte-container">
                        <!-- Columna 1: Tipo de Reporte y Filtros Básicos -->
                        <div class="filtro-card">
                            <h2 class="text-lg font-semibold mb-4">Configuración del Reporte</h2>
                            
                            <div class="filtro-group">
                                <label class="filtro-label">Tipo de Reporte *</label>
                                <select name="tipo_reporte" class="filtro-select" required>
                                    <option value="registros" {{ ($params['tipo_reporte'] ?? '') == 'registros' ? 'selected' : '' }}>Registros</option>
                                    <option value="archivos" {{ ($params['tipo_reporte'] ?? '') == 'archivos' ? 'selected' : '' }}>Archivos</option>
                                </select>
                            </div>

                            <div class="filtro-group">
                                <label class="filtro-label">Formato *</label>
                                <select name="formato" class="filtro-select" required>
                                    <option value="pdf" {{ ($params['formato'] ?? '') == 'pdf' ? 'selected' : '' }}>PDF</option>
                                    <option value="excel" {{ ($params['formato'] ?? '') == 'excel' ? 'selected' : '' }}>Excel</option>
                                </select>
                            </div>

                            <div class="filtro-group">
                                <label class="filtro-label">N° de Registro</label>
                                <input type="text" name="nro_registro" 
                                       placeholder="Buscar por número" class="filtro-input"
                                       value="{{ $params['nro_registro'] ?? '' }}">
                            </div>
                        </div>

                        <!-- Columna 2: Filtros por Fecha -->
                        <div class="filtro-card">
                            <h2 class="text-lg font-semibold mb-4">Filtros por Fecha</h2>
                            
                            <div class="filtro-group">
                                <label class="filtro-label">Fecha Desde</label>
                                <input type="date" name="fecha_desde" class="filtro-input"
                                       value="{{ $params['fecha_desde'] ?? '' }}">
                            </div>

                            <div class="filtro-group">
                                <label class="filtro-label">Fecha Hasta</label>
                                <input type="date" name="fecha_hasta" class="filtro-input"
                                       value="{{ $params['fecha_hasta'] ?? '' }}">
                            </div>
                        </div>

                        <!-- Columna 3: Filtros Adicionales (ESTILO ORIGINAL) -->
                        <div class="filtro-card card-expandida">
                            <h2 class="text-lg font-semibold mb-4">Filtros Adicionales</h2>
                            
                            <div class="filtros-adicionales-grid">
                                <div class="filtro-group">
                                    <label class="filtro-label">Archivista</label>
                                    <select name="archivista" class="filtro-select">
                                        <option value="">Todos los archivistas</option>
                                        @foreach($archivistas as $archivista)
                                            <option value="{{ $archivista->cedula }}" 
                                                {{ ($params['archivista'] ?? '') == $archivista->cedula ? 'selected' : '' }}>
                                                {{ $archivista->nombre }} {{ $archivista->apellido }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="filtro-group">
                                    <label class="filtro-label">Tipo de Archivo</label>
                                    <select name="tipo" class="filtro-select">
                                        <option value="">Todos los tipos</option>
                                        @foreach($tipos as $tipo)
                                            <option value="{{ $tipo->id }}" 
                                                {{ ($params['tipo'] ?? '') == $tipo->id ? 'selected' : '' }}>
                                                {{ $tipo->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="filtro-group">
                                    <label class="filtro-label">Oficina</label>
                                    <select name="oficina" class="filtro-select">
                                        <option value="">Todas las oficinas</option>
                                        @foreach($oficinas as $oficina)
                                            <option value="{{ $oficina->id }}" 
                                                {{ ($params['oficina'] ?? '') == $oficina->id ? 'selected' : '' }}>
                                                {{ $oficina->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 text-center">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            <i class="fas fa-cog mr-2"></i> Aplicar Filtros
                        </button>
                    </div>
                </form>

                <!-- Botones de descarga (colocados abajo) -->
                @if(!empty($params))
                <div class="botones-descarga">
                    <form id="pdfForm" action="{{ route('reportes.descargar-pdf') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-menu bg-red-600 hover:bg-red-700 text-white">
                            <i class="fas fa-file-pdf mr-2"></i> Descargar PDF
                        </button>
                    </form>
                    
                    <form id="excelForm" action="{{ route('reportes.descargar-excel') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-menu bg-green-600 hover:bg-green-700 text-white">
                            <i class="fas fa-file-excel mr-2"></i> Descargar Excel
                        </button>
                    </form>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validación en tiempo real de fechas
    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.addEventListener('change', validarFechas);
    });
});

function validarFechas() {
    const fechaDesde = document.querySelector('input[name="fecha_desde"]').value;
    const fechaHasta = document.querySelector('input[name="fecha_hasta"]').value;
    
    if (fechaDesde && fechaHasta && new Date(fechaDesde) > new Date(fechaHasta)) {
        alert('La fecha "Desde" no puede ser mayor que la fecha "Hasta"');
        return false;
    }
    return true;
}

// Esta función se ejecutará cuando se complete la descarga
function ocultarLoading() {
    document.getElementById('loading').style.display = 'none';
}

// Escuchar el evento beforeunload para ocultar el loading cuando se complete la descarga
window.addEventListener('beforeunload', function() {
    // Pequeño retraso para asegurar que la descarga ha comenzado
    setTimeout(ocultarLoading, 1000);
});
</script>
@endsection