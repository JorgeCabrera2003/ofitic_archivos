@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <!-- Título de la página -->
                <h1 class="text-2xl font-semibold mb-4">Perfil de Usuario</h1>

                <!-- Tarjeta de información del perfil -->
                <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                    <!-- Columna izquierda: Foto y datos básicos -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-sm">
                        <div class="flex flex-col items-center space-y-4">
                            <!-- Foto de perfil -->
                            @php
                            $photo = $personal->photo ?? null;
                            $verified = $personal->verified ?? null;
                            $fecha_ultimo_pago = $personal->fecha_ultimo_pago ?? null;
                            $nombre = $personal->nombre ?? "N/A";
                            $apellido = $personal->apellido ?? "N/A";
                            $telefono = $personal->telefono ?? "N/A";
                            $gender = $personal->gender = 'M' ? 'MASCULINO' : 'FEMENINO' ?? "N/A";
                            @endphp
                            
                            <img src="{{ $photo ? asset('storage/' . $photo) : asset('storage/photos/default.png') }}"
                                onerror="this.onerror=null; this.src='{{ asset('storage/photos/default.png') }}';"    
                                alt="Foto de perfil" class="w-32 h-32 rounded-full object-cover border-4 border-blue-500">

                            <!-- Nombre y cédula -->
                            <div class="text-center">
                                <h2 class="text-xl font-semibold">{{ $nombre }} {{ $apellido }}</h2>
                                <p class="text-gray-600 dark:text-gray-300">Cédula de identidad: {{ $personal->cedula }}</p>
                            </div>
                        </div>

                        <!-- Información básica -->
                        <div class="mt-6 space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Teléfono:</span>
                                <span class="font-medium">{{ $telefono }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Contacto Emergencia:</span>
                                <span class="font-medium">{{ $personal->contacto_emergencia }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Género:</span>
                                <span class="font-medium">{{ $gender }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Email:</span>
                                <span class="font-medium">{{ $personal->email }}</span>
                            </div>
                        </div>
                        <div class="space-y-4 mt-6">
                            <a href="{{ route('profile.edit') }}"
                                class="w-full bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition flex items-center justify-center">
                                <i class="fas fa-edit mr-2"></i> Editar Perfil
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    function generatePayment(cedula, fechaUltimoPago) {
        if (!fechaUltimoPago) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'No hay pagos registrados para generar un recibo.',
                timer: 3000
            });
        } else {
            // Abrir en una nueva pestaña
           
        }
    }
</script>
@endsection