@extends('layouts.guest')

@section('content')

<div class="bg-white/80 shadow-lg rounded-lg p-8 w-full max-w-md backdrop-blur-md relative mx-3">


    <!-- Logo (comentado, puedes descomentarlo si lo necesitas) -->
    <!-- 
    <div class="flex justify-center mb-6">
        <img src="{{ asset('setting/logo/1.png') }}" alt="Logo" class="w-32 h-auto">
    </div>
    -->

    <!-- Título -->
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-4">Iniciar Sesión</h2>

    <!-- Mostrar mensaje de error si hay intentos fallidos o bloqueo -->
    @if ($errors->any())
        <div id="error-message" class="text-red-500 text-center mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Username -->
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Nombre de Usuario</label>
            <input type="text" id="username" name="username" placeholder="Tu nombre de usuario"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                required>
        </div>

        <!-- Contraseña -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Tu contraseña"
                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                required>
        </div>

        <!-- Mostrar el tiempo restante de bloqueo si es necesario -->
        @if(session('error') && session('remainingTime'))
            <div id="lock-time" class="text-red-500 text-center mt-2">
                Te has bloqueado por múltiples intentos fallidos. El tiempo restante es:
                <span id="remaining-time">{{ session('remainingTime') }}</span> segundos.
            </div>
        @endif

        <!-- Botón de enviar -->
        <div>
            <button type="submit"
                class="w-full bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                Ingresar
            </button>
        </div>
    </form>
</div>

<script>
    @if(session('error') && session('remainingTime'))
        let remainingTime = {{ session('remainingTime') }};
        let timerElement = document.getElementById('remaining-time');
        
        setInterval(function() {
            if (remainingTime > 0) {
                remainingTime--;
                timerElement.textContent = remainingTime;
            }
        }, 1000);
    @endif

    // Ocultar el mensaje de error después de 3 segundos
    setTimeout(function() {
        let errorMessage = document.getElementById('error-message');
        if (errorMessage) {
            errorMessage.style.display = 'none';
        }
    }, 3000);
</script>

@endsection
