@extends('layouts.app')

@section('content')
<div class="py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700/80 transition-colors p-6 sm:p-8">
            
            <!-- Encabezado -->
            <div class="flex items-center justify-between pb-5 mb-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-id-badge"></i>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                            Mi Perfil de Usuario
                        </h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Detalles de la cuenta institucional e información personal
                        </p>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}" 
                   class="inline-flex items-center gap-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 px-3.5 py-2 rounded-xl transition shadow-sm hover:shadow">
                    <i class="fas fa-edit"></i> Editar Datos
                </a>
            </div>

            @php
                $photo = $personal->photo ?? null;
                $nombre = $personal->nombre ?? "N/A";
                $apellido = $personal->apellido ?? "N/A";
                $telefono = $personal->telefono ?? "No registrado";
                $contactoEmergencia = $personal->contacto_emergencia ?? "No registrado";
                $gender = ($personal->gender == 'M') ? 'Masculino' : (($personal->gender == 'F') ? 'Femenino' : 'Otro');
            @endphp

            <!-- Contenido del perfil -->
            <div class="flex flex-col sm:flex-row gap-8 items-center sm:items-start">
                <!-- Avatar y Nombre -->
                <div class="flex flex-col items-center text-center sm:w-1/3">
                    <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-blue-500 shadow-lg mb-3 bg-gray-100 dark:bg-gray-700">
                        <img src="{{ $photo ? asset('storage/' . $photo) : asset('storage/photos/default.png') }}"
                             onerror="this.onerror=null; this.src='{{ asset('storage/photos/default.png') }}';"    
                             alt="Foto de perfil" class="w-full h-full object-cover">
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">{{ $nombre }} {{ $apellido }}</h2>
                    <p class="text-xs font-semibold text-blue-600 dark:text-blue-400">@ {{ $personal->username }}</p>
                    <span class="inline-flex items-center gap-1 mt-2 text-xs font-semibold px-2.5 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 border border-blue-200 dark:border-blue-700">
                        <i class="fas fa-id-card text-[10px]"></i> C.I. {{ $personal->cedula }}
                    </span>
                </div>

                <!-- Detalles de la cuenta -->
                <div class="flex-1 w-full bg-gray-50/70 dark:bg-gray-700/40 rounded-2xl p-5 border border-gray-200 dark:border-gray-600 space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600/60 text-sm">
                        <span class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fas fa-envelope text-gray-400"></i> Correo Electrónico
                        </span>
                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ $personal->email }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600/60 text-sm">
                        <span class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fas fa-phone text-gray-400"></i> Teléfono
                        </span>
                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ $telefono }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600/60 text-sm">
                        <span class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fas fa-phone-alt text-gray-400"></i> Contacto Emergencia
                        </span>
                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ $contactoEmergencia }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600/60 text-sm">
                        <span class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fas fa-venus-mars text-gray-400"></i> Género
                        </span>
                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ $gender }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 text-sm">
                        <span class="text-gray-500 dark:text-gray-400 text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fas fa-building text-gray-400"></i> Ubicación Física
                        </span>
                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ $personal->ubicacion_fisica ?? 'No asignada' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
