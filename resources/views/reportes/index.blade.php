@extends('layouts.app')

@section('content')
<div class="py-6 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Encabezado de la Sección -->
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white flex items-center gap-2.5">
                <i class="fas fa-file-invoice text-blue-600 dark:text-blue-400"></i>
                <span>Generador de Reportes</span>
            </h1>
            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                Configura los parámetros y descarga informes consolidados del sistema en formato PDF o Excel.
            </p>
        </div>

        <!-- Mensajes de Notificación -->
        @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-300 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <i class="fas fa-check-circle text-lg text-emerald-600 dark:text-emerald-400"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-50 dark:bg-red-950/40 border border-red-300 dark:border-red-800 text-red-800 dark:text-red-200 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <i class="fas fa-exclamation-circle text-lg text-red-600 dark:text-red-400"></i>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Tarjeta Principal del Generador -->
        <div class="bg-white dark:bg-gray-800/90 shadow-xl rounded-2xl border border-gray-200 dark:border-gray-700/80 overflow-hidden">
            <form id="reporteForm" action="{{ route('reportes.generar') }}" method="POST" class="p-5 sm:p-7">
                @csrf
                
                <!-- Cuadrícula Responsiva de Bloques de Filtros -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    <!-- BLOQUE 1: Configuración Principal -->
                    <div class="bg-gray-50/70 dark:bg-gray-700/40 border border-gray-200 dark:border-gray-700 rounded-xl p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 pb-3 mb-4 border-b border-gray-200 dark:border-gray-600/80">
                                <i class="fas fa-sliders-h text-blue-500"></i>
                                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-800 dark:text-gray-100">
                                    Configuración
                                </h2>
                            </div>
                            
                            <div class="space-y-4">
                                <!-- Tipo de Reporte -->
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                                        Tipo de Reporte <span class="text-red-500">*</span>
                                    </label>
                                    <select name="tipo_reporte" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[40px]" required>
                                        <option value="registros" {{ ($params['tipo_reporte'] ?? '') == 'registros' ? 'selected' : '' }}>
                                            <i class="fas fa-list"></i> Registros
                                        </option>
                                        <option value="archivos" {{ ($params['tipo_reporte'] ?? '') == 'archivos' ? 'selected' : '' }}>
                                            <i class="fas fa-paperclip"></i> Archivos Adjuntos
                                        </option>
                                    </select>
                                </div>

                                <!-- Formato -->
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                                        Formato de Salida <span class="text-red-500">*</span>
                                    </label>
                                    <select name="formato" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[40px]" required>
                                        <option value="pdf" {{ ($params['formato'] ?? '') == 'pdf' ? 'selected' : '' }}>Documento PDF (.pdf)</option>
                                        <option value="excel" {{ ($params['formato'] ?? '') == 'excel' ? 'selected' : '' }}>Hoja de Cálculo Excel (.xlsx)</option>
                                    </select>
                                </div>

                                <!-- N° de Registro -->
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                                        N° de Registro (Opcional)
                                    </label>
                                    <input type="text" name="nro_registro" 
                                           placeholder="Ej: REG-001 o 662.26" 
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[40px]"
                                           value="{{ $params['nro_registro'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BLOQUE 2: Filtros por Fecha -->
                    <div class="bg-gray-50/70 dark:bg-gray-700/40 border border-gray-200 dark:border-gray-700 rounded-xl p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 pb-3 mb-4 border-b border-gray-200 dark:border-gray-600/80">
                                <i class="fas fa-calendar-alt text-emerald-500"></i>
                                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-800 dark:text-gray-100">
                                    Rango de Fechas
                                </h2>
                            </div>
                            
                            <div class="space-y-4">
                                <!-- Fecha Desde -->
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                                        Fecha Desde
                                    </label>
                                    <input type="date" name="fecha_desde" 
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[40px]"
                                           value="{{ $params['fecha_desde'] ?? '' }}">
                                </div>

                                <!-- Fecha Hasta -->
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                                        Fecha Hasta
                                    </label>
                                    <input type="date" name="fecha_hasta" 
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[40px]"
                                           value="{{ $params['fecha_hasta'] ?? '' }}">
                                </div>

                                <div class="p-3 bg-blue-50/70 dark:bg-gray-800/80 rounded-lg border border-blue-200/60 dark:border-gray-600 text-xs text-gray-600 dark:text-gray-300 flex items-start gap-2">
                                    <i class="fas fa-info-circle text-blue-500 mt-0.5 flex-shrink-0"></i>
                                    <span>Deja las fechas en blanco si deseas abarcar el historial completo de registros.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BLOQUE 3: Criterios Específicos -->
                    <div class="bg-gray-50/70 dark:bg-gray-700/40 border border-gray-200 dark:border-gray-700 rounded-xl p-5 flex flex-col justify-between md:col-span-2 lg:col-span-1">
                        <div>
                            <div class="flex items-center gap-2 pb-3 mb-4 border-b border-gray-200 dark:border-gray-600/80">
                                <i class="fas fa-filter text-purple-500"></i>
                                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-800 dark:text-gray-100">
                                    Criterios Específicos
                                </h2>
                            </div>
                            
                            <div class="space-y-4 md:space-y-0 md:grid md:grid-cols-3 md:gap-4 lg:grid-cols-1 lg:space-y-4">
                                <!-- Tipo de Archivo -->
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                                        Tipo de Archivo
                                    </label>
                                    <select name="tipo" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[40px]">
                                        <option value="">Todos los tipos</option>
                                        @foreach($tipos as $tipo)
                                            <option value="{{ $tipo->id }}" 
                                                {{ ($params['tipo'] ?? '') == $tipo->id ? 'selected' : '' }}>
                                                {{ $tipo->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Oficina -->
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                                        Oficina / Dependencia
                                    </label>
                                    <select name="oficina" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[40px]">
                                        <option value="">Todas las oficinas</option>
                                        @foreach($oficinas as $oficina)
                                            <option value="{{ $oficina->id }}" 
                                                {{ ($params['oficina'] ?? '') == $oficina->id ? 'selected' : '' }}>
                                                {{ $oficina->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Archivista -->
                                <div>
                                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                                        Archivista Responsable
                                    </label>
                                    <select name="archivista" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[40px]">
                                        <option value="">Todos los archivistas</option>
                                        @foreach($archivistas as $archivista)
                                            <option value="{{ $archivista->cedula }}" 
                                                {{ ($params['archivista'] ?? '') == $archivista->cedula ? 'selected' : '' }}>
                                                {{ $archivista->nombre_corto ?? ($archivista->nombre . ' ' . $archivista->apellido) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botón de Aplicar Filtros -->
                <div class="mt-7 pt-5 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <button type="submit" 
                            class="w-full sm:w-auto min-w-[200px] bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-xl shadow-sm hover:shadow transition flex items-center justify-center gap-2 text-sm">
                        <i class="fas fa-cog"></i>
                        <span>Generar / Aplicar Filtros</span>
                    </button>
                </div>
            </form>

            <!-- Sección de Descarga Directa (cuando hay parámetros generados) -->
            @if(!empty($params))
            <div class="p-5 sm:p-7 bg-gray-50/90 dark:bg-gray-900/60 border-t border-gray-200 dark:border-gray-700">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fas fa-check-circle text-emerald-500"></i>
                            <span>Reporte configurado y listo para descargar</span>
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Haz clic en el formato deseado para iniciar la exportación instantánea.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                        <form id="pdfForm" action="{{ route('reportes.descargar-pdf') }}" method="POST" class="flex-1 sm:flex-initial">
                            @csrf
                            <button type="submit" 
                                    class="w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded-xl shadow-sm hover:shadow transition flex items-center justify-center gap-2 text-sm">
                                <i class="fas fa-file-pdf"></i>
                                <span>Descargar PDF</span>
                            </button>
                        </form>
                        
                        <form id="excelForm" action="{{ route('reportes.descargar-excel') }}" method="POST" class="flex-1 sm:flex-initial">
                            @csrf
                            <button type="submit" 
                                    class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2 px-4 rounded-xl shadow-sm hover:shadow transition flex items-center justify-center gap-2 text-sm">
                                <i class="fas fa-file-excel"></i>
                                <span>Descargar Excel</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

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
        Swal.fire({
            icon: 'warning',
            title: 'Rango de Fechas Inválido',
            text: 'La fecha "Desde" no puede ser mayor que la fecha "Hasta".',
            confirmButtonColor: '#2563eb'
        });
        return false;
    }
    return true;
}

// Ocultar loading tras descarga
function ocultarLoading() {
    const loading = document.getElementById('loading');
    if (loading) {
        loading.style.display = 'none';
    }
}

window.addEventListener('beforeunload', function() {
    setTimeout(ocultarLoading, 1000);
});
</script>
@endsection
