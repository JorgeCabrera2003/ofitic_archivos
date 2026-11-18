<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0078A6" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0f172a" media="(prefers-color-scheme: dark)">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <title>{{ config('app.name', 'CONTABILIDAD') }}</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- cdn select2 stylesheet -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">

    <!-- Agregar SweetAlert2 CDN en el <head> -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="{{ asset('css/fonts.css') }}" rel="stylesheet">

    <style>
        .cursor-pointer {
            cursor: pointer;
        }

        .flex-row {
            display: flex;
            flex-direction: column;
            /* Por defecto, las cards se apilan verticalmente */

        }

        html, body {
            min-height: 100vh;
        }

        /* Estilos base para las cards */
        body {
            font-family: 'Nunito';
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1 0 auto;
            width: 100%;
        }

        footer {
            margin-top: auto;
            width: 100%;
            background: #111827;
            color: #d1d5db;
            padding: 1rem 0;
            text-align: center;
            z-index: 10;
        }

        @media (max-width: 767px) {
            .nav-text {
                display: none;
            }
        }

        @media (min-width: 768px) {
            .nav-text {
                display: inline;
            }

            /* Estilos para pantallas grandes (computadoras) */
            .flex-row {
                flex-direction: row;
                /* Las cards se colocan una al lado de la otra */
            }
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="text-gray-900 dark:text-gray-100 antialiased bg-[#0078A6] dark:bg-slate-900 min-h-screen flex flex-col transition-colors duration-200">
    @include('components.loading')
    @include('components.header')
    <main class="flex-grow w-full">
        @yield('content')
    </main>
    @include('components.footer')

</body>
<!-- Agregar SweetAlert2 Script justo antes del cierre del </body> -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.all.min.js"></script>

<script>
    @if($errors -> any())
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        html: `
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            `,
        timer: 3000
    });
    @endif
    document.addEventListener('DOMContentLoaded', function() {
        // Mostrar el spinner cuando se hace clic en un enlace que no tiene target="_blank"
        document.querySelectorAll('a:not([target="_blank"]):not([href="#"])').forEach(function(link) {
            link.addEventListener('click', function(event) {
                document.getElementById('loading').style.display = 'flex';
            });
        });

        // Mostrar el spinner cuando se envía un formulario que no tiene target="_blank"
        document.querySelectorAll('form').forEach(function(form) {
            form.addEventListener('submit', function(event) {
                // Verificar si el formulario tiene target="_blank"
                if (form.getAttribute('target') !== '_blank') {
                    document.getElementById('loading').style.display = 'flex';
                }
            });
        });
    });

    // Ocultar el spinner cuando la página se muestra (incluyendo al navegar hacia atrás)
    window.addEventListener('pageshow', function(event) {
        // Verificar si la página se está mostrando desde la caché (navegación hacia atrás)
        if (event.persisted) {
            document.getElementById('loading').style.display = 'none';
        }
    });

    // Ocultar el spinner cuando la página haya cargado
    window.addEventListener('load', function() {
        document.getElementById('loading').style.display = 'none';
    });
</script>

</html>