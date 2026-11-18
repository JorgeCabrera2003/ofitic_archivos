@extends('layouts.app')

@section('content')
<div class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700/80 transition-colors">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 pb-4 border-b border-gray-200 dark:border-gray-700 gap-3">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-gray-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-trash-restore text-red-500"></i>
                        Tipos de Archivo Eliminados
                    </h1>

                    <a href="{{ route('tipos.index') }}"
                       class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 border border-gray-300 dark:border-gray-600 px-4 py-2 rounded-xl text-xs font-semibold shadow-sm transition btn-tactile">
                        <i class="fas fa-arrow-left"></i> Volver a Tipos Activos
                    </a>
                </div>

                <!-- 1. VISTA TABULAR PARA TABLET Y ESCRITORIO (sm en adelante) -->
                <div class="hidden sm:block overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-100/95 dark:bg-gray-700/95 backdrop-blur-sm sticky top-0 z-10 text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                            <tr>
                                <th scope="col" class="px-4 py-3.5 text-center w-20">ID</th>
                                <th scope="col" class="px-4 py-3.5 text-left">Nombre del Tipo</th>
                                <th scope="col" class="px-4 py-3.5 text-center w-48">Fecha Eliminación</th>
                                <th scope="col" class="px-4 py-3.5 text-center w-32">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800 text-center text-sm">
                            @forelse($tipos as $tipo)
                            <tr class="hover:bg-red-50/30 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3 font-semibold text-gray-900 dark:text-gray-100">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-mono font-semibold bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-600">
                                        #{{ $tipo->id }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-left font-medium text-gray-800 dark:text-gray-200 flex items-center gap-2">
                                    <i class="fas fa-tag text-gray-400 text-xs flex-shrink-0"></i>
                                    <span>{{ $tipo->nombre }}</span>
                                </td>
                                <td class="px-4 py-3 text-gray-600 dark:text-gray-300 font-mono text-xs">{{ $tipo->deleted_at ? $tipo->deleted_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <form action="{{ route('tipos.restore', $tipo->id) }}" method="POST" class="restore-form inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-xl text-xs font-semibold shadow-sm transition inline-flex items-center gap-1.5 btn-tactile"
                                                title="Restaurar tipo">
                                            <i class="fas fa-trash-restore text-xs"></i> Restaurar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-trash text-4xl text-gray-300 dark:text-gray-600 mb-1"></i>
                                        <span class="font-medium text-sm">No hay tipos de archivo en la papelera de reciclaje.</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 2. VISTA EN TARJETAS ADAPTATIVAS PARA SMARTPHONES (sm:hidden) -->
                <div class="sm:hidden space-y-3">
                    @forelse($tipos as $tipo)
                    <div class="bg-white dark:bg-gray-800/90 rounded-2xl p-4 border border-gray-200/90 dark:border-gray-700/80 shadow-sm space-y-3">
                        <div class="flex items-start justify-between gap-2 pb-2 border-b border-gray-100 dark:border-gray-700/60">
                            <div class="flex items-center gap-2">
                                <span class="p-1.5 rounded-lg bg-red-100 dark:bg-red-900/50 text-red-600 dark:text-red-400 text-xs">
                                    <i class="fas fa-tag"></i>
                                </span>
                                <span class="font-bold text-gray-900 dark:text-gray-100 text-sm">
                                    {{ $tipo->nombre }}
                                </span>
                            </div>
                            <span class="font-mono text-xs px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-600 flex-shrink-0">
                                #{{ $tipo->id }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between pt-1 text-xs">
                            <span class="text-gray-500 dark:text-gray-400 flex items-center gap-1 font-mono">
                                <i class="fas fa-calendar-times text-red-400"></i>
                                {{ $tipo->deleted_at ? $tipo->deleted_at->format('d/m/Y H:i') : 'N/A' }}
                            </span>

                            <form action="{{ route('tipos.restore', $tipo->id) }}" method="POST" class="restore-form inline">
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
                        <i class="fas fa-trash text-4xl text-gray-300 dark:text-gray-600 mb-2"></i>
                        <p class="font-medium text-sm">No hay tipos de archivo en la papelera de reciclaje.</p>
                    </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $tipos->links() }}
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.restore-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: '¿Restaurar tipo de archivo?',
                    text: "El tipo de archivo volverá a estar activo en el sistema.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Sí, restaurar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endsection