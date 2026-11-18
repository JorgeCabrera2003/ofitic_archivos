@extends('layouts.guest')

@section('content')

<div class="bg-white/90 dark:bg-gray-800/95 shadow-2xl rounded-xl p-8 w-full max-w-md backdrop-blur-md relative mx-3 border border-gray-100 dark:border-gray-700 transition-colors">

    <!-- Botón de cambio de tema en Login -->
    <div class="absolute top-4 right-4">
        <button type="button" onclick="toggleTheme()" 
                class="p-2 rounded-lg text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                title="Cambiar tema">
            <i class="fas fa-moon dark:hidden"></i>
            <i class="fas fa-sun hidden dark:inline text-yellow-400"></i>
        </button>
    </div>

    <!-- Título -->
    <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-gray-100 mb-6">Iniciar Sesión</h2>

    <!-- Mostrar mensaje de error si hay intentos fallidos o bloqueo -->
    @if ($errors->any())
        <div id="error-message" class="text-red-500 dark:text-red-400 text-sm text-center mb-4 bg-red-50 dark:bg-red-900/30 p-2.5 rounded-lg border border-red-200 dark:border-red-800">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
        @csrf

        <!-- Username -->
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nombre de Usuario</label>
            <input type="text" id="username" name="username" placeholder="Tu nombre de usuario"
                class="block w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                required>
        </div>

        <!-- Contraseña -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Tu contraseña"
                class="block w-full px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                required>
        </div>

        <!-- Mostrar el tiempo restante de bloqueo si es necesario -->
        @if(session('error') && session('remainingTime'))
            <div id="lock-time" class="text-red-500 dark:text-red-400 text-center text-sm mt-2">
                Te has bloqueado por múltiples intentos fallidos. El tiempo restante es:
                <span id="remaining-time" class="font-bold">{{ session('remainingTime') }}</span> segundos.
            </div>
        @endif

        <!-- Botón de enviar -->
        <div class="pt-2">
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-500 text-white font-semibold py-2.5 px-4 rounded-lg shadow-md hover:shadow-lg transition duration-200">
                Ingresar
            </button>
        </div>
    </form>
</div>

<script>
    function toggleTheme() {
        if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
            localStorage.theme = 'light';
        } else {
            document.documentElement.classList.add('dark');
            localStorage.theme = 'dark';
        }
    }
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
