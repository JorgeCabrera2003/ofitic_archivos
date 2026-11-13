@extends('layouts.app')

@section('content')
<style>
    .filtros-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 12px;
        margin-bottom: 1rem;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .filtro-group {
        display: flex;
        flex-direction: column;
    }

    .filtro-label {
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #495057;
    }

    .btn-buscar {
        background-color: #007bff;
        color: white;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 0.25rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        align-self: end;
        height: fit-content;
    }

    .btn-buscar:hover {
        background-color: #0056b3;
    }

    .btn-limpiar {
        background-color: #6c757d;
        color: white;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 0.25rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        align-self: end;
        height: fit-content;
    }

    .btn-limpiar:hover {
        background-color: #545b62;
    }

    .filtros-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        cursor: pointer;
        padding: 0.5rem;
        background-color: #e9ecef;
        border-radius: 0.25rem;
    }

    .filtros-header h3 {
        margin: 0;
        font-size: 1rem;
        color: #495057;
    }

    .filtros-content {
        display: none;
    }

    .filtros-content.active {
        display: block;
    }

    @media (max-width: 767px) {
        .filtros-container {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .btn-buscar, .btn-limpiar {
            width: 100%;
            margin-top: 0.5rem;
        }
    }
</style>

<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <h1 class="text-xl sm:text-3xl font-semibold mb-4">Gestión de Oficinas</h1>

                <!-- Header de filtros -->
                <div class="filtros-header" onclick="toggleFiltros()">
                    <h3>🔍 Filtros de Búsqueda</h3>
                    <span id="filtros-icon">▼</span>
                </div>

                <!-- Formulario de filtros -->
                <form method="GET" action="{{ route('jobs.index') }}" id="filtrosForm" class="filtros-content">
                    <div class="filtros-container">
                        <!-- Búsqueda por nombre -->
                        <div class="filtro-group">
                            <label class="filtro-label">Nombre de la Oficina</label>
                            <input type="text" name="nombre" placeholder="Buscar por nombre" 
                                   value="{{ request('nombre') }}" class="registro-input-field">
                        </div>

                        <!-- Botones de acción -->
                        <div class="filtro-group" style="display: flex; gap: 10px;">
                            <button type="submit" class="btn-buscar">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                            <button type="button" onclick="limpiarFiltros()" class="btn-limpiar">
                                <i class="fas fa-times"></i> Limpiar
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Información de filtros aplicados -->
                @if(request()->filled('nombre'))
                <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                    <h4 class="font-semibold text-blue-800 mb-2">Filtros aplicados:</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                            Nombre: {{ request('nombre') }}
                        </span>
                    </div>
                </div>
                @endif

                <div class="overflow-x-auto mt-4">
                    <table class="min-w-full border border-gray-300 dark:border-gray-700 text-sm">
                        <thead class="bg-gray-200 dark:bg-gray-700 text-base">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Fecha Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-base text-center">
                            @foreach($jobs as $job)
                            <tr class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                <td>{{ $job->id }}</td>
                                <td>{{ $job->nombre }}</td>
                                <td>{{ $job->created_at ? $job->created_at->format('d/m/Y') : 'N/A' }}</td>
                                <td class="px-4 py-2 flex justify-center items-center space-x-1">
                                    <!-- Botón de editar -->
                                    <a href="{{ route('jobs.edit', $job->id) }}"
                                        class="bg-blue-500 text-white p-1 rounded hover:bg-blue-600 transition text-xs"
                                        title="Editar oficina">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- Botón de eliminar -->
                                    <form action="{{ route('jobs.destroy', $job->id) }}" method="POST"
                                        class="delete-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="bg-red-500 text-white p-1 rounded hover:bg-red-600 transition text-xs"
                                                title="Eliminar oficina">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $jobs->links() }}
                </div>

            </div>
        </div>
    </div>

    <!-- Botón flotante para crear nueva oficina -->
    <a href="{{ route('jobs.create') }}"
        class="fixed bottom-5 right-5 z-50 bg-blue-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg hover:bg-blue-600 transition-all">
        <i class="fas fa-plus text-2xl"></i>
    </a>

    <!-- Enlace a oficinas eliminadas -->
    <a href="{{ route('jobs.deleted') }}"
        class="fixed bottom-5 left-5 z-50 bg-gray-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg hover:bg-gray-600 transition-all">
        <i class="fas fa-trash-restore text-2xl"></i>
    </a>
</div>

<!-- Incluir SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function toggleFiltros() {
        const filtrosContent = document.getElementById('filtrosForm');
        const filtrosIcon = document.getElementById('filtros-icon');
        
        filtrosContent.classList.toggle('active');
        filtrosIcon.textContent = filtrosContent.classList.contains('active') ? '▲' : '▼';
    }

    function limpiarFiltros() {
        document.getElementById('filtrosForm').reset();
        window.location.href = "{{ route('jobs.index') }}";
    }

    document.addEventListener("DOMContentLoaded", function() {
        @if(request()->filled('nombre'))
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