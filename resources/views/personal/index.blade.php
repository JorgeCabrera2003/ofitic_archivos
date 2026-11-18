@extends('layouts.app')

@section('content')
<div class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700/80 transition-colors">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 pb-4 border-b border-gray-200 dark:border-gray-700 gap-3">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-gray-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-users-cog text-blue-600 dark:text-blue-400"></i>
                        Lista de Personal
                    </h1>

                    <div class="flex items-center gap-2">
                        @if(request()->filled('search'))
                            <a href="{{ route('personal.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 dark:text-red-400 hover:underline mr-1">
                                <i class="fas fa-times-circle"></i> Quitar filtros
                            </a>
                        @endif
                        <a href="{{ route('personal.deleted') }}" 
                           class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 px-3 py-2 rounded-xl border border-gray-200 dark:border-gray-600 transition shadow-sm btn-tactile"
                           title="Ver Personal Inactivo">
                            <i class="fas fa-trash-alt text-red-500"></i>
                            <span>Papelera</span>
                        </a>
                        <a href="{{ route('personal.create') }}" 
                           class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 px-3.5 py-2 rounded-xl transition shadow-sm hover:shadow btn-tactile">
                            <i class="fas fa-user-plus"></i>
                            <span>Nuevo Personal</span>
                        </a>
                    </div>
                </div>

                <!-- SECCIÓN DE FILTRO DE BÚSQUEDA REDISEÑADA -->
                <div class="mb-6 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden bg-gray-50/50 dark:bg-gray-800/60 shadow-sm p-4">
                    <form method="GET" action="{{ route('personal.index') }}" class="flex flex-col sm:flex-row gap-3 items-center">
                        <div class="relative flex-1 w-full">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="fas fa-search text-sm"></i>
                            </span>
                            <input type="text" name="search" placeholder="Buscar personal por cédula, nombre, apellido o usuario..." 
                                   value="{{ request('search') }}"
                                   class="w-full pl-10 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[40px]">
                        </div>
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit" 
                                    class="flex-1 sm:flex-initial bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg shadow-sm hover:shadow transition flex items-center justify-center gap-1.5 text-sm h-[40px] whitespace-nowrap">
                                <i class="fas fa-search text-xs"></i> Buscar
                            </button>
                            @if(request()->filled('search'))
                            <a href="{{ route('personal.index') }}" 
                               class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 border border-gray-300 dark:border-gray-600 font-medium px-4 py-2 rounded-lg transition flex items-center justify-center gap-1.5 text-sm h-[40px] whitespace-nowrap"
                               title="Limpiar búsqueda">
                                <i class="fas fa-undo text-xs"></i> Limpiar
                            </a>
                            @endif
                        </div>
                    </form>
                </div>

                @if(request()->filled('search'))
                <div class="mb-5 p-3.5 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800/80 rounded-xl shadow-sm">
                    <div class="flex items-center gap-2 mb-2 text-xs font-bold text-blue-900 dark:text-blue-300 uppercase tracking-wider">
                        <i class="fas fa-info-circle"></i> Búsqueda aplicada:
                    </div>
                    <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                        <strong>Término:</strong> {{ request('search') }}
                    </span>
                </div>
                @endif

                <!-- CONTENEDOR DE DATOS: RESPONSIVE DUAL (TABLA EN DESKTOP / TARJETAS EN MÓVIL) -->
                
                <!-- 1. VISTA TABULAR PARA TABLET Y ESCRITORIO (md en adelante) -->
                <div class="hidden md:block overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-100/95 dark:bg-gray-700/95 backdrop-blur-sm sticky top-0 z-10 text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                            <tr>
                                <th scope="col" class="px-4 py-3.5 text-center w-16">Foto</th>
                                <th scope="col" class="px-4 py-3.5 text-left">Usuario</th>
                                <th scope="col" class="px-4 py-3.5 text-left">Cédula</th>
                                <th scope="col" class="px-4 py-3.5 text-left">Nombre</th>
                                <th scope="col" class="px-4 py-3.5 text-left">Apellido</th>
                                <th scope="col" class="px-4 py-3.5 text-left">Teléfono</th>
                                <th scope="col" class="px-4 py-3.5 text-center w-28">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800 text-sm">
                            @forelse($personals as $personal)
                            <tr class="hover:bg-blue-50/40 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-2.5 text-center">
                                    <div class="flex justify-center">
                                        <img src="{{ $personal->photo ? asset('storage/' . $personal->photo) : asset('storage/photos/default.png') }}"
                                             onerror="this.onerror=null; this.src='{{ asset('storage/photos/default.png') }}';"
                                             alt="Foto" class="w-9 h-9 rounded-full object-cover border border-gray-200 dark:border-gray-600 shadow-sm">
                                    </div>
                                </td>
                                <td class="px-4 py-2.5 font-medium text-gray-900 dark:text-gray-100">
                                    <span class="inline-flex items-center gap-1 font-mono text-xs">
                                        {{ $personal->username }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-gray-700 dark:text-gray-300 font-mono text-xs">{{ $personal->cedula }}</td>
                                <td class="px-4 py-2.5 text-gray-800 dark:text-gray-200 font-medium">{{ $personal->nombre }}</td>
                                <td class="px-4 py-2.5 text-gray-800 dark:text-gray-200">{{ $personal->apellido }}</td>
                                <td class="px-4 py-2.5 text-gray-600 dark:text-gray-400 font-mono text-xs">{{ $personal->telefono ?? 'N/A' }}</td>                           
                                <td class="px-4 py-2.5 whitespace-nowrap text-center">
                                    <div class="flex justify-center items-center gap-2">
                                        <a href="{{ route('personal.edit', $personal->id) }}"
                                           class="bg-blue-600 hover:bg-blue-700 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                           title="Editar personal">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>

                                        <form action="{{ route('personal.destroy', $personal->id) }}" method="POST"
                                              class="delete-form inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                                    title="Eliminar personal">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-user-slash text-4xl text-gray-300 dark:text-gray-600 mb-1"></i>
                                        <p class="font-medium text-sm">No se encontraron registros de personal</p>
                                        @if(request()->filled('search'))
                                            <a href="{{ route('personal.index') }}" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">Limpiar búsqueda</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 2. VISTA EN TARJETAS ADAPTATIVAS PARA SMARTPHONES (md:hidden) -->
                <div class="md:hidden space-y-3">
                    @forelse($personals as $personal)
                    <div class="bg-white dark:bg-gray-800/90 rounded-2xl p-4 border border-gray-200/90 dark:border-gray-700/80 shadow-sm space-y-3">
                        <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-gray-100 dark:border-gray-700/60">
                            <div class="flex items-center gap-3">
                                <img src="{{ $personal->photo ? asset('storage/' . $personal->photo) : asset('storage/photos/default.png') }}"
                                     onerror="this.onerror=null; this.src='{{ asset('storage/photos/default.png') }}';"
                                     alt="Foto" class="w-10 h-10 rounded-full object-cover border border-gray-200 dark:border-gray-600 shadow-sm">
                                <div>
                                    <h3 class="font-bold text-gray-900 dark:text-gray-100 text-sm leading-tight">
                                        {{ $personal->nombre }} {{ $personal->apellido }}
                                    </h3>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 font-mono">
                                        {{ '@' . $personal->username }}
                                    </span>
                                </div>
                            </div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-mono font-semibold bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                                C.I: {{ $personal->cedula }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between pt-1 text-xs">
                            <span class="text-gray-600 dark:text-gray-300 flex items-center gap-1.5 font-mono">
                                <i class="fas fa-phone-alt text-gray-400"></i>
                                {{ $personal->telefono ?? 'Sin teléfono' }}
                            </span>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('personal.edit', $personal->id) }}"
                                   class="bg-blue-600 hover:bg-blue-700 active:scale-95 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                   title="Editar personal">
                                    <i class="fas fa-edit text-xs"></i>
                                </a>
                                <form action="{{ route('personal.destroy', $personal->id) }}" method="POST" class="delete-form inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 active:scale-95 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                            title="Eliminar personal">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-200 dark:border-gray-700 text-center text-gray-500 dark:text-gray-400">
                        <i class="fas fa-user-slash text-4xl text-gray-300 dark:text-gray-600 mb-2"></i>
                        <p class="font-medium text-sm">No se encontraron registros de personal.</p>
                    </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $personals->links() }}
                </div>

            </div>
        </div>
    </div>

    <!-- Botón flotante a eliminados (visible en móviles) -->
    <a href="{{ route('personal.deleted') }}"
        class="fixed bottom-6 left-6 fab-btn z-40 bg-gray-600 hover:bg-gray-500 text-white rounded-full w-12 h-12 flex items-center justify-center shadow-2xl hover:scale-105 active:scale-95 transition-all focus:outline-none focus:ring-4 focus:ring-gray-300 btn-tactile sm:hidden"
        title="Ver Personal Inactivo">
        <i class="fas fa-trash-restore text-lg"></i>
    </a>
    
    <!-- Botón flotante a crear (visible en móviles) -->
    <a href="{{ route('personal.create') }}"
        class="fixed bottom-6 right-6 fab-btn z-40 bg-blue-600 hover:bg-blue-500 text-white rounded-full w-12 h-12 flex items-center justify-center shadow-2xl hover:scale-105 active:scale-95 transition-all focus:outline-none focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800 btn-tactile sm:hidden"
        title="Crear Nuevo Personal">
        <i class="fas fa-plus text-lg"></i>
    </a>
</div>

<!-- Incluir SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
    // Manejar el evento de envío del formulario de eliminación
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            document.getElementById('loading').style.display = 'none';
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡Quedará completamente inactivo!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Enviar el formulario de eliminación
                    document.getElementById('loading').style.display = 'flex';
                    fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                _method: 'PATCH'
                            })
                        })
                        .then(response => {
                            // Verificar si la respuesta es exitosa (status 200-299)
                            if (!response.ok) {
                                // Si la respuesta no es exitosa, lanzar un error
                                throw new Error();
                            }
                            return response.json();
                        })
                        .then(data => {
                            // Mostrar mensaje de éxito
                            document.getElementById('loading').style.display = 'none';
                            Swal.fire({
                                icon: 'success',
                                title: '¡Eliminado!',
                                text: data.message,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                // Recargar la página después de eliminar
                                window.location.reload();
                                document.getElementById('loading').style.display = 'flex';
                            });
                        })
                        .catch(error => {
                            // Manejar errores (403, 404, etc.)
                            document.getElementById('loading').style.display = 'none';
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Hubo un problema al eliminar el registro.',
                                timer: 3000
                            });
                        });
                } else {
                    document.getElementById('loading').style.display = 'none';
                }
            });
        });
    });

    @if(session('error'))
    Swal.fire({
        icon: 'error',
        title: '{{ session('
        error ') }}',
        showConfirmButton: false,
        timer: 3000
    }).then(() => {
        {{ session()->forget('error') }}
    });
    @endif
});

    
    const cedulaInput = document.getElementById("cedula");

    cedulaInput.addEventListener("keypress", function(e) {
        validarKeyPress(/^[0-9\b]*$/, e, this, max = 8);
    });

    function validarKeyPress(er, e, input, max = null) {
        const key = e.keyCode;
        const tecla = String.fromCharCode(key);
        const a = er.test(tecla);

        if (!a || (max !== null && input.value.length >= max)) {
            e.preventDefault();
        }
    }
</script>
@endsection