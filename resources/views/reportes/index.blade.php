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

    /* ELIMINADO: Estilos de loading que causaban problemas */
    /*
    .loading {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.8);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }

    .loading-spinner {
        width: 50px;
        height: 50px;
        border: 5px solid #f3f3f3;
        border-top: 5px solid #3498db;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    */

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

    .card-expandida {
        grid-column: 1 / -1;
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
    }
</style>

<!-- ELIMINADO: Overlay de carga que causaba problemas -->
<!--
<div id="loading" class="loading">
    <div class="loading-spinner"></div>
</div>
-->

<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <h1 class="text-xl sm:text-3xl font-semibold mb-6">Generador de Reportes</h1>

                <!-- Menú superior -->
                <div class="menu-superior">
                    <button type="button" onclick="descargarPDF()" class="btn-menu">
                        <i class="fas fa-file-pdf"></i> Descargar PDF
                    </button>
                    <button type="button" onclick="descargarExcel()" class="btn-menu">
                        <i class="fas fa-file-excel"></i> Descargar Excel
                    </button>
                </div>

                <form id="reporteForm">
                    @csrf
                    
                    <div class="reporte-container">
                        <!-- Columna 1: Tipo de Reporte y Filtros Básicos -->
                        <div class="filtro-card">
                            <h2 class="text-lg font-semibold mb-4">Configuración del Reporte</h2>
                            
                            <div class="filtro-group">
                                <label class="filtro-label">Tipo de Reporte *</label>
                                <select name="tipo_reporte" class="filtro-select" required>
                                    <option value="registros">Registros</option>
                                    <option value="archivos">Archivos</option>
                                </select>
                            </div>

                            <div class="filtro-group">
                                <label class="filtro-label">N° de Registro</label>
                                <input type="text" name="nro_registro" 
                                       placeholder="Buscar por número" class="filtro-input">
                            </div>
                        </div>

                        <!-- Columna 2: Filtros por Fecha -->
                        <div class="filtro-card">
                            <h2 class="text-lg font-semibold mb-4">Filtros por Fecha</h2>
                            
                            <div class="filtro-group">
                                <label class="filtro-label">Fecha Desde</label>
                                <input type="date" name="fecha_desde" class="filtro-input">
                            </div>

                            <div class="filtro-group">
                                <label class="filtro-label">Fecha Hasta</label>
                                <input type="date" name="fecha_hasta" class="filtro-input">
                            </div>
                        </div>

                        <!-- Columna 3: Filtros Adicionales (Ocupa todo el ancho) - MODIFICADO -->
                        <div class="filtro-card card-expandida">
                            <h2 class="text-lg font-semibold mb-4">Filtros Adicionales</h2>
                            
                            <!-- MODIFICADO: Aseguramos que los 3 inputs estén en la misma fila -->
                            <div class="filtros-adicionales-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
                                <div class="filtro-group">
                                    <label class="filtro-label">Archivista</label>
                                    <select name="archivista" class="filtro-select">
                                        <option value="">Todos los archivistas</option>
                                        @foreach($archivistas as $archivista)
                                            <option value="{{ $archivista->cedula }}">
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
                                            <option value="{{ $tipo->id }}">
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
                                            <option value="{{ $oficina->id }}">
                                                {{ $oficina->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>

                <!-- Mensajes de resultado -->
                <div id="resultado-container" class="resultado-container mt-6" style="display: none;">
                    <div id="mensaje-resultado"></div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cargar valores guardados si existen
    const savedParams = localStorage.getItem('reporteParams');
    if (savedParams) {
        const params = JSON.parse(savedParams);
        const form = document.getElementById('reporteForm');
        
        Object.keys(params).forEach(key => {
            const element = form.querySelector(`[name="${key}"]`);
            if (element) {
                element.value = params[key];
            }
        });
    }

    // Agregar clase active al botón del menú cuando se hace clic
    document.querySelectorAll('.btn-menu').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.btn-menu').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Remover la clase active después de 2 segundos
            setTimeout(() => {
                this.classList.remove('active');
            }, 2000);
        });
    });
});

function validarFechas() {
    const fechaDesde = document.querySelector('input[name="fecha_desde"]').value;
    const fechaHasta = document.querySelector('input[name="fecha_hasta"]').value;
    
    if (fechaDesde && fechaHasta && new Date(fechaDesde) > new Date(fechaHasta)) {
        mostrarMensaje('La fecha "Desde" no puede ser mayor que la fecha "Hasta"', 'error');
        return false;
    }
    return true;
}

function obtenerParametros() {
    const form = document.getElementById('reporteForm');
    const formData = new FormData(form);
    const params = {};
    
    for (let [key, value] of formData.entries()) {
        params[key] = value;
    }
    
    // Guardar parámetros en localStorage
    localStorage.setItem('reporteParams', JSON.stringify(params));
    
    return params;
}

// ELIMINADA: Función de mostrarLoading que ya no es necesaria
/*
function mostrarLoading(mostrar) {
    document.getElementById('loading').style.display = mostrar ? 'flex' : 'none';
}
*/

function mostrarMensaje(mensaje, tipo = 'success') {
    const container = document.getElementById('resultado-container');
    const mensajeDiv = document.getElementById('mensaje-resultado');
    
    const icon = tipo === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    const color = tipo === 'success' ? 'text-green-600' : 'text-red-600';
    
    mensajeDiv.innerHTML = `
        <div class="flex items-center ${color}">
            <i class="fas ${icon} mr-3 text-xl"></i>
            <span class="font-medium">${mensaje}</span>
        </div>
    `;
    
    container.style.display = 'block';
    
    if (tipo === 'success') {
        setTimeout(() => {
            container.style.display = 'none';
        }, 3000);
    }
}

function descargarPDF() {
    if (!validarFechas()) return;
    
    const params = obtenerParametros();
    
    // Usar fetch para descargar el PDF sin recargar la página
    fetch('{{ route("reportes.descargar-pdf") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(params)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Error al generar el PDF');
        }
        return response.blob();
    })
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        
        // Generar nombre del archivo con fecha y tipo de reporte
        const tipoReporte = params.tipo_reporte || 'reporte';
        const fecha = new Date().toISOString().slice(0, 10);
        a.download = `reporte_${tipoReporte}_${fecha}.pdf`;
        
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        mostrarMensaje('PDF descargado exitosamente');
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarMensaje('Error al descargar el PDF: ' + error.message, 'error');
    });
}

function descargarExcel() {
    if (!validarFechas()) return;
    
    const params = obtenerParametros();
    
    // Usar fetch para descargar el Excel sin recargar la página
    fetch('{{ route("reportes.descargar-excel") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify(params)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Error al generar el Excel');
        }
        return response.blob();
    })
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        
        // Generar nombre del archivo con fecha y tipo de reporte
        const tipoReporte = params.tipo_reporte || 'reporte';
        const fecha = new Date().toISOString().slice(0, 10);
        a.download = `reporte_${tipoReporte}_${fecha}.xlsx`;
        
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        mostrarMensaje('Excel descargado exitosamente');
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarMensaje('Error al descargar el Excel: ' + error.message, 'error');
    });
}

// Validación en tiempo real de fechas
document.querySelectorAll('input[type="date"]').forEach(input => {
    input.addEventListener('change', validarFechas);
});
</script>
@endsection