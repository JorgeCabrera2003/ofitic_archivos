@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <h1 class="text-xl sm:text-2xl font-semibold mb-4">
                    {{ isset($tipo) ? 'Editar Tipo' : 'Crear Nuevo Tipo' }}
                </h1>

                <form action="{{ isset($tipo) ? route('tipos.update', $tipo->id) : route('tipos.store') }}" method="POST">
                    @csrf
                    @if(isset($tipo))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label for="nombre" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nombre del Tipo *
                        </label>
                        <input type="text" name="nombre" id="nombre"
                               value="{{ old('nombre', $tipo->nombre ?? '') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                               required>
                        @error('nombre')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-between items-center">
                        <a href="{{ route('tipos.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 transition">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition">
                            {{ isset($tipo) ? 'Actualizar' : 'Crear' }} Tipo
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection