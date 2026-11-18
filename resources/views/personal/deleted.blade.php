@extends('layouts.app')

@section('content')
<div class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700/80 transition-colors">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 pb-4 border-b border-gray-200 dark:border-gray-700 gap-3">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-gray-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-user-times text-red-600 dark:text-red-400"></i>
                        Personal Inactivo / Papelera
                    </h1>

                    @if(request()->filled('search'))
                        <a href="{{ route('personal.deleted') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 dark:text-red-400 hover:underline">
                            <i class="fas fa-times-circle"></i> Quitar filtros
                        </a>
                    @endif
                </div>

                <!-- SECCIÓN DE BÚSQUEDA -->
                <div class="mb-6 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden bg-gray-50/50 dark:bg-gray-800/60 shadow-sm p-4">
                    <form method="GET" action="{{ route('personal.deleted') }}" class="flex flex-col sm:flex-row gap-3 items-center">
                        <div class="relative flex-1 w-full">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="fas fa-search text-sm"></i>
                            </span>
                            <input type="text" name="search" placeholder="Buscar personal inactivo por cédula, nombre o usuario..." 
                                   value="{{ request('search') }}"
                                   class="w-full pl-10 pr-4 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[40px]">
                        </div>
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit" 
                                    class="flex-1 sm:flex-initial bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg shadow-sm hover:shadow transition flex items-center justify-center gap-1.5 text-sm h-[40px] whitespace-nowrap">
                                <i class="fas fa-search text-xs"></i> Buscar
                            </button>
                            @if(request()->filled('search'))
                            <a href="{{ route('personal.deleted') }}" 
                               class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 border border-gray-300 dark:border-gray-600 font-medium px-4 py-2 rounded-lg transition flex items-center justify-center gap-1.5 text-sm h-[40px] whitespace-nowrap"
                               title="Limpiar búsqueda">
                                <i class="fas fa-undo text-xs"></i> Limpiar
                            </a>
                            @endif
                        </div>
                    </form>
                </div>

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
                                <th scope="col" class="px-4 py-3.5 text-left">Género</th>
                                <th scope="col" class="px-4 py-3.5 text-center w-28">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800 text-sm">
                            @forelse($deletedPersonals as $personal)
                            <tr class="hover:bg-red-50/30 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-2.5 text-center">
                                    <div class="flex justify-center">
                                        <img src="{{ $personal->photo ?  asset('storage/' . $personal->photo) : asset('storage/photos/default.png') }}"
                                             onerror="this.onerror=null; this.src='{{ asset('storage/photos/default.png') }}';"
                                             alt="Foto" class="w-9 h-9 rounded-full object-cover border border-gray-200 dark:border-gray-600 shadow-sm opacity-75">
                                    </div>
                                </td>
                                <td class="px-4 py-2.5 font-medium text-gray-900 dark:text-gray-100 font-mono text-xs">{{ $personal->username }}</td>
                                <td class="px-4 py-2.5 text-gray-700 dark:text-gray-300 font-mono text-xs">{{ $personal->cedula }}</td>
                                <td class="px-4 py-2.5 text-gray-800 dark:text-gray-200 font-medium">{{ $personal->nombre }}</td>
                                <td class="px-4 py-2.5 text-gray-800 dark:text-gray-200">{{ $personal->apellido }}</td>
                                <td class="px-4 py-2.5 text-gray-600 dark:text-gray-400 font-mono text-xs">{{ $personal->telefono ?? 'N/A' }}</td>
                                <td class="px-4 py-2.5 text-gray-600 dark:text-gray-400 text-xs">{{ $personal->gender ?? 'N/A' }}</td>
                                <td class="px-4 py-2.5 whitespace-nowrap text-center">
                                    <form action="{{ route('personal.restore', $personal->id) }}" method="POST"
                                          class="delete-form inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center gap-1.5 btn-tactile"
                                                title="Restaurar personal">
                                            <i class="fas fa-trash-restore text-xs"></i> Restaurar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-check-circle text-4xl text-emerald-500/80 mb-1"></i>
                                        <p class="font-medium text-sm">No hay registros de personal en la papelera.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 2. VISTA EN TARJETAS ADAPTATIVAS PARA SMARTPHONES (md:hidden) -->
                <div class="md:hidden space-y-3">
                    @forelse($deletedPersonals as $personal)
                    <div class="bg-white dark:bg-gray-800/90 rounded-2xl p-4 border border-gray-200/90 dark:border-gray-700/80 shadow-sm space-y-3">
                        <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-gray-100 dark:border-gray-700/60">
                            <div class="flex items-center gap-3">
                                <img src="{{ $personal->photo ? asset('storage/' . $personal->photo) : asset('storage/photos/default.png') }}"
                                     onerror="this.onerror=null; this.src='{{ asset('storage/photos/default.png') }}';"
                                     alt="Foto" class="w-10 h-10 rounded-full object-cover border border-gray-200 dark:border-gray-600 shadow-sm opacity-75">
                                <div>
                                    <h3 class="font-bold text-gray-900 dark:text-gray-100 text-sm leading-tight">
                                        {{ $personal->nombre }} {{ $personal->apellido }}
                                    </h3>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 font-mono">
                                        {{ '@' . $personal->username }}
                                    </span>
                                </div>
                            </div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-mono font-semibold bg-red-50 dark:bg-red-900/40 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800">
                                C.I: {{ $personal->cedula }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between pt-1 text-xs">
                            <span class="text-gray-600 dark:text-gray-300 flex items-center gap-1.5 font-mono">
                                <i class="fas fa-phone-alt text-gray-400"></i>
                                {{ $personal->telefono ?? 'Sin teléfono' }}
                            </span>

                            <form action="{{ route('personal.restore', $personal->id) }}" method="POST" class="delete-form inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white px-3 py-1.5 rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center gap-1.5 btn-tactile">
                                    <i class="fas fa-trash-restore text-xs"></i> Restaurar
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-200 dark:border-gray-700 text-center text-gray-500 dark:text-gray-400">
                        <i class="fas fa-check-circle text-4xl text-emerald-500/80 mb-2"></i>
                        <p class="font-medium text-sm">No hay registros de personal en la papelera.</p>
                    </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $deletedPersonals->links() }}
                </div>

            </div>
        </div>
    </div>

    <a href="{{ route('personal.index') }}"
        class="fixed bottom-5 inferior right-5 bg-red-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-xl hover:bg-red-600 transition-all">
        <i class="fas fa-reply text-3xl"></i>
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
                    text: "¡Volverá a tener acceso al sistema!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, restaurar',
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
                            .then(response => response.json())
                            .then(data => {
                                if (data.message) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: '¡Restaurado!',
                                        text: data.message,
                                        showConfirmButton: false,
                                        timer: 1500
                                    }).then(() => {
                                        // Recargar la página después de eliminar
                                        document.getElementById('loading').style.display = 'none';
                                        window.location.reload();
                                        document.getElementById('loading').style.display = 'flex';
                                    });
                                }
                            })
                            .catch(error => {
                                document.getElementById('loading').style.display = 'none';
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Hubo un problema al restaurar el registro.',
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
            title: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 3000
        }).then(() => {
            {{ session() -> forget('error') }}
        });
        @endif
    });
</script>
@endsection