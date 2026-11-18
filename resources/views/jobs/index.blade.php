@extends('layouts.app')

@section('content')
<style>
    .filtros-content {
        display: none;
        animation: fadeIn 0.25s ease-in-out;
    }

    .filtros-content.active {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    #filtros-icon {
        transition: transform 0.2s ease-in-out;
        display: inline-block;
    }

    #filtros-icon.rotated {
        transform: rotate(180deg);
    }
</style>

<div class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700/80 transition-colors">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 pb-4 border-b border-gray-200 dark:border-gray-700 gap-3">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-gray-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-building text-blue-600 dark:text-blue-400"></i>
                        Gestión de Oficinas
                    </h1>

                    @if(request()->filled('nombre'))
                        <button onclick="limpiarFiltros()" class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 dark:text-red-400 hover:underline">
                            <i class="fas fa-times-circle"></i> Quitar filtros
                        </button>
                    @endif
                </div>

                <!-- SECCIÓN DE FILTROS REDISEÑADA -->
                <div class="mb-6 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden bg-gray-50/50 dark:bg-gray-800/60 shadow-sm">
                    <button type="button" 
                            onclick="toggleFiltros()" 
                            class="w-full flex items-center justify-between px-5 py-3.5 bg-gray-100 hover:bg-gray-200/80 dark:bg-gray-700/60 dark:hover:bg-gray-700 transition text-left focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <div class="flex items-center gap-2.5">
                            <span class="p-1.5 rounded-lg bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400">
                                <i class="fas fa-filter text-sm"></i>
                            </span>
                            <span class="font-semibold text-sm sm:text-base text-gray-800 dark:text-gray-200">
                                Filtros de Búsqueda
                            </span>
                            @if(request()->anyFilled(['nombre', 'fecha_desde', 'fecha_hasta']))
                                <span class="bg-blue-600 text-white text-xs font-semibold px-2 py-0.5 rounded-full ml-1">
                                    Filtros activos
                                </span>
                            @endif
                        </div>
                        <span id="filtros-icon" class="text-gray-500 dark:text-gray-400 text-sm">
                            <i class="fas fa-chevron-down"></i>
                        </span>
                    </button>

                    <!-- Formulario de filtros -->
                    <form method="GET" action="{{ route('jobs.index') }}" id="filtrosForm" class="filtros-content p-5 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800/90">
                        <div class="flex flex-col lg:flex-row gap-4 items-end">
                            <!-- 1. Búsqueda por nombre (Más grande y amplio: ocupa todo el ancho disponible) -->
                            <div class="w-full lg:flex-1">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-building text-gray-400 mr-1"></i> Nombre de la Oficina
                                </label>
                                <input type="text" name="nombre" placeholder="Buscar oficina por nombre..." 
                                       value="{{ request('nombre') }}" 
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                            </div>

                            <!-- 2. Fecha Desde -->
                            <div class="w-full sm:w-44 flex-shrink-0">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-calendar-alt text-gray-400 mr-1"></i> Fecha Desde
                                </label>
                                <input type="date" name="fecha_desde" 
                                       value="{{ request('fecha_desde') }}" 
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                            </div>

                            <!-- 3. Fecha Hasta -->
                            <div class="w-full sm:w-44 flex-shrink-0">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-calendar-check text-gray-400 mr-1"></i> Fecha Hasta
                                </label>
                                <input type="date" name="fecha_hasta" 
                                       value="{{ request('fecha_hasta') }}" 
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                            </div>

                            <!-- 4. Botones de acción alineados (Buscar compacto y Limpiar) -->
                            <div class="w-full sm:w-auto flex items-center gap-2 flex-shrink-0">
                                <button type="submit" 
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg shadow-sm hover:shadow transition flex items-center justify-center gap-1.5 text-sm h-[38px] whitespace-nowrap">
                                    <i class="fas fa-search text-xs"></i> Buscar
                                </button>
                                <button type="button" 
                                        onclick="limpiarFiltros()" 
                                        class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 border border-gray-300 dark:border-gray-600 font-medium px-3.5 py-2 rounded-lg transition flex items-center justify-center gap-1.5 text-sm h-[38px] whitespace-nowrap"
                                        title="Limpiar filtros">
                                    <i class="fas fa-undo text-xs"></i> Limpiar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Información de filtros aplicados -->
                @if(request()->anyFilled(['nombre', 'fecha_desde', 'fecha_hasta']))
                <div class="mb-5 p-3.5 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800/80 rounded-xl shadow-sm">
                    <div class="flex items-center gap-2 mb-2 text-xs font-bold text-blue-900 dark:text-blue-300 uppercase tracking-wider">
                        <i class="fas fa-info-circle"></i> Filtros aplicados actualmente:
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @if(request('nombre'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>Nombre:</strong> {{ request('nombre') }}
                        </span>
                        @endif
                        @if(request('fecha_desde'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>Desde:</strong> {{ \Carbon\Carbon::parse(request('fecha_desde'))->format('d/m/Y') }}
                        </span>
                        @endif
                        @if(request('fecha_hasta'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>Hasta:</strong> {{ \Carbon\Carbon::parse(request('fecha_hasta'))->format('d/m/Y') }}
                        </span>
                        @endif
                    </div>
                </div>
                @endif

                <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700/80 text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-center">ID</th>
                                <th scope="col" class="px-4 py-3 text-left">Nombre</th>
                                <th scope="col" class="px-4 py-3 text-center">Fecha Creación</th>
                                <th scope="col" class="px-4 py-3 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800 text-center text-sm">
                            @forelse($jobs as $job)
                            <tr class="hover:bg-blue-50/40 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-100">{{ $job->id }}</td>
                                <td class="px-4 py-3 text-left font-medium text-gray-800 dark:text-gray-200">{{ $job->nombre }}</td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $job->created_at ? $job->created_at->format('d/m/Y') : 'N/A' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-1.5">
                                        <!-- Botón de editar -->
                                        <a href="{{ route('jobs.edit', $job->id) }}"
                                            class="bg-blue-600 hover:bg-blue-700 text-white w-7 h-7 rounded-lg flex items-center justify-center transition shadow-sm"
                                            title="Editar oficina">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>

                                        <!-- Botón de eliminar -->
                                        <form action="{{ route('jobs.destroy', $job->id) }}" method="POST"
                                            class="delete-form inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white w-7 h-7 rounded-lg flex items-center justify-center transition shadow-sm"
                                                    title="Eliminar oficina">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                    No se encontraron oficinas registradas.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $jobs->links() }}
                </div>

            </div>
        </div>
    </div>

    <!-- Botón flotante para crear nueva oficina -->
    <a href="{{ route('jobs.create') }}"
        class="fixed bottom-6 right-6 z-40 bg-blue-600 text-white rounded-full w-14 h-14 flex items-center justify-center shadow-2xl hover:bg-blue-500 hover:scale-105 transition-all focus:outline-none focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800"
        title="Crear Nueva Oficina">
        <i class="fas fa-plus text-xl"></i>
    </a>

    <!-- Enlace a oficinas eliminadas -->
    <a href="{{ route('jobs.deleted') }}"
        class="fixed bottom-6 left-6 z-40 bg-gray-600 text-white rounded-full w-14 h-14 flex items-center justify-center shadow-2xl hover:bg-gray-500 hover:scale-105 transition-all focus:outline-none focus:ring-4 focus:ring-gray-300"
        title="Ver Oficinas Eliminadas">
        <i class="fas fa-trash-restore text-xl"></i>
    </a>
</div>

<!-- Incluir SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function toggleFiltros() {
        const filtrosContent = document.getElementById('filtrosForm');
        const filtrosIcon = document.getElementById('filtros-icon');
        
        filtrosContent.classList.toggle('active');
        filtrosIcon.classList.toggle('rotated');
    }

    function limpiarFiltros() {
        document.getElementById('filtrosForm').reset();
        window.location.href = "{{ route('jobs.index') }}";
    }

    document.addEventListener("DOMContentLoaded", function() {
        @if(request()->anyFilled(['nombre', 'fecha_desde', 'fecha_hasta']))
        toggleFiltros();
        @endif

        // Manejar eliminación de oficinas
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "¡La oficina será eliminada!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, ¡eliminar!',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('loading').style.display = 'flex';
                        
                        const formData = new FormData(form);

                        fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        })
                        .then(response => {
                            document.getElementById('loading').style.display = 'none';
                            if (!response.ok) {
                                return response.json().then(err => { throw new Error(err.message) });
                            }
                            return response.json();
                        })
                        .then(data => {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Eliminada!',
                                text: data.message,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            form.closest('tr').remove();
                        })
                        .catch(error => {
                            document.getElementById('loading').style.display = 'none';
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: error.message || 'Hubo un problema al eliminar la oficina.'
                            });
                        });
                    }
                });
            });
        });

        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000
        });
        @endif

        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 3000
        });
        @endif
    });
</script>
@endsection
