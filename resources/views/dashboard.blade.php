@extends('layouts.app')

@section('content')
<div class="max-w-7xl py-8 sm:py-10 mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Encabezado del usuario -->
    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden mb-6 p-5 sm:p-6 border border-gray-100 dark:border-gray-700/80 transition-colors">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <span class="p-2.5 rounded-xl bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 text-lg">
                    <i class="fas fa-user-circle"></i>
                </span>
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100">
                        Bienvenido, {{ auth()->user()->nombre ? auth()->user()->primer_nombre : auth()->user()->username }}
                    </h1>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                        Panel de Control General y Estadísticas del Sistema
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 font-mono">
                    <i class="fas fa-shield-alt text-xs"></i>
                    {{ auth()->user()->getRoleNames()->first() ?? 'Usuario' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Sección para usuarios no básicos (admin/editor/user) -->
    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor') || auth()->user()->hasRole('user'))
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Tarjeta: Distribución de Tipos de Archivos -->
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-5 sm:p-6 border border-gray-100 dark:border-gray-700/80 flex flex-col justify-between transition-colors">
            <div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-gray-700/60">
                    <div>
                        <h2 class="text-lg font-bold tracking-tight text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fas fa-chart-pie text-blue-500"></i> Distribución de Archivos
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Desglose de extensiones almacenadas</p>
                    </div>
                </div>
                
                <!-- Grid de tipos de archivo adaptativo (2 cols en móvil, 4 en tablet/desktop) -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs mb-3">
                    <div class="p-2 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-300 font-semibold">PDF</span>
                        <span class="text-red-500 font-bold font-mono">{{ $pdfCount }}</span>
                    </div>
                    <div class="p-2 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-300 font-semibold">DOC</span>
                        <span class="text-blue-500 font-bold font-mono">{{ $docCount }}</span>
                    </div>
                    <div class="p-2 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-300 font-semibold">DOCX</span>
                        <span class="text-blue-600 font-bold font-mono">{{ $docxCount }}</span>
                    </div>
                    <div class="p-2 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-300 font-semibold">XLS</span>
                        <span class="text-green-500 font-bold font-mono">{{ $xlsCount }}</span>
                    </div>
                    <div class="p-2 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-300 font-semibold">XLSX</span>
                        <span class="text-green-600 font-bold font-mono">{{ $xlsxCount }}</span>
                    </div>
                    <div class="p-2 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-300 font-semibold">JPG</span>
                        <span class="text-yellow-500 font-bold font-mono">{{ $jpgCount }}</span>
                    </div>
                    <div class="p-2 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-300 font-semibold">PNG</span>
                        <span class="text-purple-500 font-bold font-mono">{{ $pngCount }}</span>
                    </div>
                    <div class="p-2 rounded-xl bg-gray-50 dark:bg-gray-700/40 border border-gray-100 dark:border-gray-700/50 flex items-center justify-between">
                        <span class="text-gray-600 dark:text-gray-300 font-semibold">Otros</span>
                        <span class="text-gray-500 font-bold font-mono">{{ $otherCount }}</span>
                    </div>
                </div>
            </div>
            <div class="mt-4 relative" style="width: 100%; height: 210px;">
                <canvas id="archivosChart"></canvas>
            </div>
        </div>

        <!-- Tarjeta: Registros últimos 12 meses -->
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-5 sm:p-6 border border-gray-100 dark:border-gray-700/80 flex flex-col justify-between transition-colors">
            <div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-gray-700/60">
                    <div>
                        <h2 class="text-lg font-bold tracking-tight text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fas fa-chart-line text-emerald-500"></i> Registros de los Últimos 12 Meses
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Volumen mensual de actividad</p>
                    </div>
                </div>
                <div class="flex items-center justify-around p-3 bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-100 dark:border-gray-700/50 mb-3 text-center">
                    @php
                        $totalUltimoMes = end($registrosUltimos12Meses)['cantidad'];
                        $totalAnual = array_sum(array_column($registrosUltimos12Meses, 'cantidad'));
                    @endphp
                    <div>
                        <p class="text-2xl sm:text-3xl font-bold text-blue-600 dark:text-blue-400 font-mono">{{ $totalUltimoMes }}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-300 font-medium">En {{ end($registrosUltimos12Meses)['mes'] }}</p>
                    </div>
                    <div class="h-8 w-px bg-gray-200 dark:bg-gray-600"></div>
                    <div>
                        <p class="text-2xl sm:text-3xl font-bold text-emerald-600 dark:text-emerald-400 font-mono">{{ $totalAnual }}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-300 font-medium">Total Anual</p>
                    </div>
                </div>
            </div>
            <div class="mt-4 relative" style="width: 100%; height: 210px;">
                <canvas id="registrosChart"></canvas>
            </div>
        </div>
    </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Script para SweetAlert (seguridad de credenciales)
    @if($showWarning)
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'warning',
            title: 'Advertencia de Seguridad',
            html: `
                <p>Su nombre de usuario y contraseña coinciden con su cédula, lo cual es inseguro.</p>
                <p>Por favor, cámbielos lo antes posible.</p>
            `,
            confirmButtonText: 'Cambiar Ahora',
            showCancelButton: true,
            cancelButtonText: 'Más Tarde',
            reverseButtons: true,
            background: '#f8f9fa',
            iconColor: '#e74c3c'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('profile.edit') }}";
            }
        });
    });
    @endif

    // Script para gráficos de usuarios no básicos (admin/editor)
    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor') || auth()->user()->hasRole('user'))
    document.addEventListener('DOMContentLoaded', function() {
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#D1D5DB' : '#6B7280';
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.08)';
        const donutBorder = isDark ? '#1F2937' : '#ffffff';

        // Gráfico de distribución de tipos de archivos - DONUT CHART mejorado
        new Chart(document.getElementById('archivosChart'), {
            type: 'doughnut',
            data: {
                labels: ['PDF', 'DOC', 'DOCX', 'XLS', 'XLSX', 'JPG', 'PNG', 'Otros'],
                datasets: [{
                    label: 'Cantidad',
                    data: [
                        {{ $pdfCount }},
                        {{ $docCount }},
                        {{ $docxCount }},
                        {{ $xlsCount }},
                        {{ $xlsxCount }},
                        {{ $jpgCount }},
                        {{ $pngCount }},
                        {{ $otherCount }}
                    ],
                    backgroundColor: [
                        '#FF5252', // PDF - Rojo
                        '#2196F3', // DOC - Azul
                        '#1976D2', // DOCX - Azul oscuro
                        '#4CAF50', // XLS - Verde
                        '#388E3C', // XLSX - Verde oscuro
                        '#FFC107', // JPG - Amarillo
                        '#9C27B0', // PNG - Púrpura
                        '#607D8B'  // Otros - Gris azulado
                    ],
                    borderColor: donutBorder,
                    borderWidth: 2,
                    hoverBorderWidth: 3,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: '#ffffff',
                        borderWidth: 1,
                        padding: 12,
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.raw / total) * 100).toFixed(1);
                                return `${context.label}: ${context.raw} (${percentage}%)`;
                            }
                        }
                    }
                },
                animation: {
                    animateScale: true,
                    animateRotate: true,
                    duration: 1500,
                    easing: 'easeOutQuart'
                }
            }
        });

        // Gráfico de registros últimos 12 meses - MEJORADO
        const registrosData = @json($registrosUltimos12Meses);
        const meses = registrosData.map(item => item.mes);
        const cantidades = registrosData.map(item => item.cantidad);

        // Crear gradiente para las barras
        const createGradient = (ctx) => {
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(33, 150, 243, 0.8)');
            gradient.addColorStop(0.7, 'rgba(33, 150, 243, 0.4)');
            gradient.addColorStop(1, 'rgba(33, 150, 243, 0.2)');
            return gradient;
        };

        new Chart(document.getElementById('registrosChart'), {
            type: 'bar',
            data: {
                labels: meses,
                datasets: [{
                    label: 'Registros',
                    data: cantidades,
                    backgroundColor: function(context) {
                        const chart = context.chart;
                        const {ctx, chartArea} = chart;
                        if (!chartArea) return '#2196F3';
                        return createGradient(ctx);
                    },
                    borderColor: 'rgba(33, 150, 243, 0.8)',
                    borderWidth: 1,
                    borderRadius: 6,
                    hoverBackgroundColor: 'rgba(33, 150, 243, 0.9)',
                    hoverBorderColor: 'rgba(33, 150, 243, 1)',
                    hoverBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            stepSize: 1,
                            color: textColor
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45,
                            color: textColor,
                            font: {
                                size: 10
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: '#ffffff',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                return `Registros: ${context.raw}`;
                            }
                        }
                    }
                },
                animation: {
                    duration: 1500,
                    easing: 'easeOutQuart'
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    });
    @endif
</script>

<style>
    .small-input {
        height: 2rem;
        font-size: 0.875rem;
    }
    .error-message {
        color: #e53e3e;
        font-size: 0.75rem;
        margin-top: 0.25rem;
        display: none;
    }
    .help-text {
        color: #6b7280;
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }
    /* Mejoras visuales para los gráficos */
    canvas {
        border-radius: 8px;
    }
</style>
@endsection