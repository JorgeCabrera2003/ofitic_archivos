@extends('layouts.app')

@section('content')
<div class="py-10">
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700/80 transition-colors p-6 sm:p-8">
            
            <!-- Encabezado del Formulario -->
            <div class="flex items-center justify-between pb-5 mb-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                            Editar Oficina
                        </h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Modifique la denominación de la oficina o departamento
                        </p>
                    </div>
                </div>

                <a href="{{ route('jobs.index') }}" 
                   class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 px-3 py-1.5 rounded-xl transition border border-gray-200 dark:border-gray-600 shadow-sm">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>

            <form action="{{ route('jobs.update', $job->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="nombre" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                        <i class="fas fa-building text-gray-400 mr-1"></i> Nombre de la Oficina <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nombre" id="nombre"
                           value="{{ old('nombre', $job->nombre) }}"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]"
                           placeholder="Ej: DIRECCIÓN DE ADMINISTRACIÓN, GESTIÓN HUMANA..."
                           required autofocus>
                    @error('nombre')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1 font-medium">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">El nombre de la oficina debe ser único</p>
                </div>

                <div>
                    <label for="es_gobernacion" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                        <i class="fas fa-sitemap text-gray-400 mr-1"></i> Tipo de Ente / Clasificación <span class="text-red-500">*</span>
                    </label>
                    <select name="es_gobernacion" id="es_gobernacion"
                            class="w-full px-3.5 py-2 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                        <option value="1" {{ old('es_gobernacion', $job->es_gobernacion ? '1' : '0') == '1' ? 'selected' : '' }}>Dependencia de la Gobernación</option>
                        <option value="0" {{ old('es_gobernacion', $job->es_gobernacion ? '1' : '0') == '0' ? 'selected' : '' }}>Ente Externo</option>
                    </select>
                    @error('es_gobernacion')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1 font-medium">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Botones de Acción -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('jobs.index') }}"
                       class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium text-sm transition flex items-center justify-center gap-2 shadow-sm">
                        <i class="fas fa-times text-xs"></i> Cancelar
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm transition flex items-center justify-center gap-2 shadow-sm hover:shadow">
                        <i class="fas fa-save text-xs"></i> Actualizar Oficina
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
