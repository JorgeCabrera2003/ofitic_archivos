<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CONTABILIDAD') }}</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Agregar SweetAlert2 CDN en el <head> -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="{{ asset('css/fonts.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito';
        }

        /* Contenedor de la barra de progreso */
        .progress-container {
            width: 100%;
            height: 20px;
            background-color: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 10px;
        }

        /* Barra de progreso */
        .progress-bar {
            width: 0;
            height: 100%;
            background-color: #5DB7F0;
            border-radius: 10px;
            transition: width 5s linear;
            /* Duración de 5 segundos */
        }

        .container {
            display: flex;
            flex-direction: column;
            /* Por defecto, los elementos se apilan verticalmente */
        }

        /* Media query para pantallas pequeñas (≥ 640px) */
        @media (min-width: 640px) {
            .container {
                flex-direction: row;
                /* Cambia a fila horizontal */
            }
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-gray-900 antialiased" style="background-image: url('{{ asset('setting/fondo/2.png') }}');
                background-size: cover; 
                background-position: center; 
                background-repeat: no-repeat; 
                background-attachment: fixed;">


    <main>
        @yield('content')
    </main>
</body>
<!-- Agregar SweetAlert2 Script justo antes del cierre del </body> -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.all.min.js"></script>

</html>