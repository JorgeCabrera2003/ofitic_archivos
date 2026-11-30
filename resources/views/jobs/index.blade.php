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

                    <div class="flex items-center gap-2">
                        @if(request()->anyFilled(['nombre', 'es_gobernacion', 'fecha_desde', 'fecha_hasta']))
                            <button onclick="limpiarFiltros()" class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 dark:text-red-400 hover:underline mr-1">
                                <i class="fas fa-times-circle"></i> Quitar filtros
                            </button>
                        @endif

                        @if (auth()->user()->hasAnyRole(['admin', 'editor']))
                            <a href="{{ route('jobs.deleted') }}" 
                               class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-600 transition shadow-sm btn-tactile"
                               title="Ver Oficinas Eliminadas">
                                <i class="fas fa-trash-alt text-red-500"></i>
                                <span>Papelera</span>
                            </a>
                            <a href="{{ route('jobs.create') }}" 
                               class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 px-3.5 py-2 rounded-xl transition shadow-sm hover:shadow btn-tactile">
                                <i class="fas fa-plus"></i>
                                <span>Nueva Oficina</span>
                            </a>
                        @endif
                    </div>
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
                            @if(request()->anyFilled(['nombre', 'es_gobernacion', 'fecha_desde', 'fecha_hasta']))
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

                            <!-- 1.b Filtro por Tipo de Ente -->
                            <div class="w-full sm:w-52 flex-shrink-0">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-sitemap text-gray-400 mr-1"></i> Tipo de Ente
                                </label>
                                <select name="es_gobernacion"
                                        class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                                    <option value="">Todos</option>
                                    <option value="1" {{ request('es_gobernacion') === '1' ? 'selected' : '' }}>Gobernación</option>
                                    <option value="0" {{ request('es_gobernacion') === '0' ? 'selected' : '' }}>Ente Externo</option>
                                </select>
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
                @if(request()->anyFilled(['nombre', 'es_gobernacion', 'fecha_desde', 'fecha_hasta']))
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
                        @if(request()->filled('es_gobernacion'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>Tipo:</strong> {{ request('es_gobernacion') === '1' ? 'Gobernación' : 'Ente Externo' }}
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

                <!-- 1. VISTA TABULAR PARA TABLET Y ESCRITORIO (sm en adelante) -->
                <div class="hidden sm:block overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-100/95 dark:bg-gray-700/95 backdrop-blur-sm sticky top-0 z-10 text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                            <tr>
                                <th scope="col" class="px-4 py-3.5 text-center w-20">ID</th>
                                <th scope="col" class="px-4 py-3.5 text-left">Nombre de la Oficina</th>
                                <th scope="col" class="px-4 py-3.5 text-center w-48">Clasificación</th>
                                <th scope="col" class="px-4 py-3.5 text-center w-40">Fecha Creación</th>
                                <th scope="col" class="px-4 py-3.5 text-center w-32">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800 text-center text-sm">
                            @forelse($jobs as $job)
                            <tr class="hover:bg-blue-50/40 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-mono font-semibold bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-600">
                                        #{{ $job->id }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-left font-medium text-gray-800 dark:text-gray-200 flex items-center gap-2">
                                    <i class="fas fa-building text-blue-500 text-xs flex-shrink-0"></i>
                                    <span>{{ $job->nombre }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button"
                                            onclick="toggleGobernacion({{ $job->id }}, this)"
                                            title="Clic para cambiar entre Gobernación y Ente Externo"
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold transition shadow-sm cursor-pointer {{ ($job->es_gobernacion ?? true) ? 'bg-blue-100 text-blue-800 hover:bg-blue-200 dark:bg-blue-900/60 dark:text-blue-200' : 'bg-amber-100 text-amber-800 hover:bg-amber-200 dark:bg-amber-900/60 dark:text-amber-200' }}">
                                        <i class="fas {{ ($job->es_gobernacion ?? true) ? 'fa-landmark' : 'fa-external-link-alt' }} text-[10px]"></i>
                                        <span class="badge-label">{{ ($job->es_gobernacion ?? true) ? 'Gobernación' : 'Ente Externo' }}</span>
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300 font-mono text-xs">{{ $job->created_at ? $job->created_at->format('d/m/Y') : 'N/A' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-2">
                                        <!-- Botón de editar -->
                                        <a href="{{ route('jobs.edit', $job->id) }}"
                                            class="bg-blue-600 hover:bg-blue-700 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                            title="Editar oficina">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>

                                        <!-- Botón de eliminar -->
                                        <form action="{{ route('jobs.destroy', $job->id) }}" method="POST"
                                            class="delete-form inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                                    title="Eliminar oficina">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-building text-4xl text-gray-300 dark:text-gray-600 mb-1"></i>
                                        <span class="font-medium text-sm">No se encontraron oficinas registradas.</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 2. VISTA EN TARJETAS ADAPTATIVAS PARA SMARTPHONES (sm:hidden) -->
                <div class="sm:hidden space-y-3">
                    @forelse($jobs as $job)
                    <div class="bg-white dark:bg-gray-800/90 rounded-2xl p-4 border border-gray-200/90 dark:border-gray-700/80 shadow-sm space-y-3">
                        <div class="flex items-start justify-between gap-2 pb-2 border-b border-gray-100 dark:border-gray-700/60">
                            <div class="flex items-center gap-2">
                                <span class="p-1.5 rounded-lg bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 text-xs">
                                    <i class="fas fa-building"></i>
                                </span>
                                <span class="font-bold text-gray-900 dark:text-gray-100 text-sm">
                                    {{ $job->nombre }}
                                </span>
                            </div>
                            <span class="font-mono text-xs px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-600 flex-shrink-0">
                                #{{ $job->id }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between pt-1 text-xs">
                            <span class="text-gray-500 dark:text-gray-400 flex items-center gap-1 font-mono">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                                {{ $job->created_at ? $job->created_at->format('d/m/Y') : 'N/A' }}
                            </span>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('jobs.edit', $job->id) }}"
                                   class="bg-blue-600 hover:bg-blue-700 active:scale-95 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                   title="Editar oficina">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" class="delete-form inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 active:scale-95 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                            title="Eliminar oficina">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-200 dark:border-gray-700 text-center text-gray-500 dark:text-gray-400">
                        <i class="fas fa-building text-4xl text-gray-300 dark:text-gray-600 mb-2"></i>
                        <p class="font-medium text-sm">No se encontraron oficinas registradas.</p>
                    </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $jobs->links() }}
                </div>

            </div>
        </div>
    </div>

    <!-- Botón flotante para crear nueva oficina (visible en móviles) -->
    <a href="{{ route('jobs.create') }}"
        class="fixed bottom-6 right-6 fab-btn z-40 bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center shadow-2xl hover:bg-blue-500 hover:scale-105 active:scale-95 transition-all focus:outline-none focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800 btn-tactile sm:hidden"
        title="Crear Nueva Oficina">
        <i class="fas fa-plus text-lg"></i>
    </a>

    <!-- Enlace a oficinas eliminadas (visible en móviles) -->
    <a href="{{ route('jobs.deleted') }}"
        class="fixed bottom-6 left-6 fab-btn z-40 bg-gray-600 hover:bg-gray-500 text-white rounded-full w-12 h-12 flex items-center justify-center shadow-2xl hover:scale-105 active:scale-95 transition-all focus:outline-none focus:ring-4 focus:ring-gray-300 btn-tactile sm:hidden"
        title="Ver Oficinas Eliminadas">
        <i class="fas fa-trash-restore text-lg"></i>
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

    function toggleGobernacion(jobId, btn) {
        fetch(`/jobs/${jobId}/toggle-gobernacion`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const label = btn.querySelector('.badge-label');
                const icon = btn.querySelector('i');
                label.textContent = data.label;
                if (data.es_gobernacion) {
                    btn.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold transition shadow-sm cursor-pointer bg-blue-100 text-blue-800 hover:bg-blue-200 dark:bg-blue-900/60 dark:text-blue-200';
                    icon.className = 'fas fa-landmark text-[10px]';
                } else {
                    btn.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold transition shadow-sm cursor-pointer bg-amber-100 text-amber-800 hover:bg-amber-200 dark:bg-amber-900/60 dark:text-amber-200';
                    icon.className = 'fas fa-external-link-alt text-[10px]';
                }
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function() {
        @if(request()->anyFilled(['nombre', 'es_gobernacion', 'fecha_desde', 'fecha_hasta']))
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
