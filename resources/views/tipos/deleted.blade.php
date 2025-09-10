@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <h1 class="text-xl sm:text-3xl font-semibold mb-4">Tipos Eliminados</h1>

                <div class="overflow-x-auto mt-4">
                    <table class="min-w-full border border-gray-300 dark:border-gray-700 text-sm">
                        <thead class="bg-gray-200 dark:bg-gray-700 text-base">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Fecha Eliminación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-base text-center">
                            @foreach($tipos as $tipo)
                            <tr class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                <td>{{ $tipo->id }}</td>
                                <td>{{ $tipo->nombre }}</td>
                                <td>{{ $tipo->deleted_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-2 flex justify-center items-center space-x-1">
                                    <form action="{{ route('tipos.restore', $tipo->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="bg-green-500 text-white p-1 rounded hover:bg-green-600 transition text-xs"
                                                title="Restaurar tipo">
                                            <i class="fas fa-trash-restore"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $tipos->links() }}
                </div>

                <div class="mt-4">
                    <a href="{{ route('tipos.index') }}"
                       class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition">
                        Volver a Tipos Activos
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection