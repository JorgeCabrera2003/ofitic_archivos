@extends('layouts.app')

@section('content')
<div class="max-w-full py-10 mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Encabezado del usuario -->
    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden mb-6 p-6">
        <div class="flex items-center">
            <i class="fas fa-user text-xl text-blue-500 mr-2"></i>
            <h1 class="text-xl font-bold text-gray-900 dark:text-gray-100">Bienvenido, {{ auth()->user()->username }}</h1>
        </div>
    </div>

    <!-- Sección para usuarios no básicos (admin/editor) -->
    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor') || auth()->user()->hasRole('user'))
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Tarjeta: Usuarios por Género -->
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="mb-2 text-xl font-bold tracking-tight text-gray-900 dark:text-white">Usuarios por Género</h2>
                    <i class="fas fa-users text-xl text-gray-500"></i>
                </div>
                <div class="flex justify-center gap-4">
                    <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Femenino: <span class="text-pink-500">{{ $countF }}</span></p>
                    <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Masculino: <span class="text-blue-500">{{ $countM }}</span></p>
                    <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Otro: <span class="text-gray-500">{{ $countO }}</span></p>
                </div>
            </div>
            <div class="mt-4" style="width: 100%; height: 150px;">
                <canvas id="myChart"></canvas>
            </div>
        </div>
        <!-- Tarjeta: Solicitudes -->
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="mb-2 text-xl font-bold tracking-tight text-gray-900 dark:text-white">Solicitudes en el sistema</h2>
                    <i class="fas fa-file-signature text-xl text-gray-500"></i>
                </div>
                <div class="flex justify-center gap-4">
                    <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Aprobadas: <span class="text-green-500">{{ $countA }}</span></p>
                    <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Denegadas: <span class="text-pink-500">{{ $countD }}</span></p>
                    <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">En espera: <span class="text-blue-300">{{ $countE }}</span></p>
                </div>
            </div>
            <div class="mt-4" style="width: 100%; height: 150px;">
                <canvas id="myChart2"></canvas>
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
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('profile.edit') }}";
            }
        });
    });
    @endif

    // Script para gráficos de usuarios no básicos (admin/editor)
    @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor') || auth()->user()->hasRole('user'))
    let tazaOficial;

    document.addEventListener('DOMContentLoaded', function() {
        // Gráfico de usuarios por género
        new Chart(document.getElementById('myChart'), {
            type: 'pie',
            data: {
                labels: ['F', 'M', 'O'],
                datasets: [{
                    label: 'Cantidad',
                    data: [{{ $countF }}, {{ $countM }}, {{ $countO }}],
                    backgroundColor: ['#E91E63', '#2196F3', '#9E9E9E'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
        new Chart(document.getElementById('myChart2'), {
            type: 'pie',
            data: {
                labels: ['A', 'D', 'E'],
                datasets: [{
                    label: 'Cantidad',
                    data: [{{ $countA }}, {{ $countD }}, {{ $countE }}],
                    backgroundColor: ['#3BCC12', '#FC0A0A',  '#7FAAAD'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    });

    @endif
</script>
@endsection