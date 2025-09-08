@extends('layouts.app')

@section('content')
<style>
    /* Estilos base para los campos del formulario */
    .personal-input-field {
        padding: 0.25rem 0.5rem;
        border: 1px solid #ccc;
        border-radius: 0.25rem;
        width: 100%;
    }

    .personal-select-field {
        padding: 0.25rem 0.5rem;
        border: 1px solid #ccc;
        border-radius: 0.25rem;
        width: 100%;
    }

    .personal-input-large {
        flex-grow: 2;
        /* Ocupa más espacio */
    }

    .personal-input-small {
        flex-grow: 1;
        /* Ocupa menos espacio */
    }

    .left-5 {
        left: 1.25rem;
    }

    /* Estilos para pantallas pequeñas (hasta 767px) */
    @media (max-width: 767px) {
        .personal-flex-col {
            flex-direction: column;
            /* Los elementos se apilan verticalmente */
        }

        .personal-gap-2 {
            gap: 0.5rem;
            /* Espacio entre los elementos */
        }

        .personal-input-large {
            width: 60%; /* Ajusta el ancho del campo de búsqueda */
        }

        .personal-input-small {
            width: 30%; /* Ajusta el ancho del select */
        }

        .personal-select-field {
            width: 100%; /* Ocupa todo el ancho disponible */
        }

        .personal-button {
            width: 10%; /* El botón ocupa todo el ancho */
            
        }

        /* Contenedor de los inputs */
        .input-container {
            display: flex;
            flex-wrap: wrap; /* Permite que los elementos se envuelvan */
            gap: 0.5rem; /* Espacio entre los inputs */
        }
    }

    /* Estilos para pantallas grandes (768px en adelante) */
    @media (min-width: 768px) {
        .personal-md-flex-row {
            flex-direction: row;
            /* Los elementos se colocan en una fila */
        }

        .personal-md-flex-row .personal-input-large {
            flex: 2;
            /* Ocupa más espacio */
        }

        .personal-md-flex-row .personal-input-small {
            flex: 0.1;
            /* Ocupa menos espacio */
        }

        .personal-md-flex-row .personal-button {
            width: auto;
            /* El botón tiene un ancho automático */
        }

        .personal-select-field {
            padding: 0.25rem 0.5rem;
            border: 1px solid #ccc;
            border-radius: 0.25rem;
            width: 30%;
        }
    }
</style>
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <h1 class="text-xl sm:text-3xl font-semibold mb-4">Lista de Personal</h1>

                <form method="GET" action="{{ route('personal.index') }}" class="text-xs mb-4 flex personal-flex-col personal-md-flex-row personal-gap-2">
                    <div class="flex flex-1">
                        <!-- Input de búsqueda por cédula -->
                         <input type="text" id="cedula" name="search" placeholder="Buscar por cédula" value="{{ request('search') }}"
                             class="personal-input-field personal-input-large mr-2">
                     </div>
                    <div class="flex">
                        <!-- Botón de búsqueda -->
                        <button type="submit" class="ml-2 personal-button bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 personal-input-small">
                            Buscar
                        </button>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300 dark:border-gray-700 text-left text-sm">
                        <thead class="bg-gray-200 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-2 text-center">Foto</th>
                                <th>Usuario</th>
                                <th>Cédula</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Teléfono</th>
                                <th class="px-4 py-3 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs">
                            @foreach($personals as $personal)
                            <tr
                                class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                <td class="px-4 py-2 text-center">
                                    <img src="{{ $personal->photo ?  asset('storage/' . $personal->photo) : asset('storage/photos/default.png') }}"
                                        onerror="this.onerror=null; this.src='{{ asset('storage/photos/default.png') }}';"
                                        alt="Foto" class="w-8 h-8 m-1 rounded-2xl">
                                </td>
                                <td>{{ $personal->username }}</td>
                                <td>{{ $personal->cedula }}</td>
                                <td>{{ $personal->nombre }}</td>
                                <td>{{ $personal->apellido }}</td>
                                <td>{{ $personal->telefono ?? 'N/A' }}</td>                           
                                <td class="px-4 py-2 flex justify-center">
                                    <a href="{{ route('personal.edit', $personal->id) }}"
                                        class="bg-blue-500 text-white px-3 py-1 rounded-l-md hover:bg-blue-600 transition">Editar</a>

                                    <form action="{{ route('personal.destroy', $personal->id) }}" method="POST"
                                        class="delete-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="bg-red-500 text-white px-3 py-1 rounded-r-md hover:bg-red-600 transition">
                                            Eliminar
                                        </button>
                                    </form>
                                           

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $personals->links() }}
                </div>

            </div>
        </div>
    </div>

    <a href="{{ route('personal.deleted') }}"
        class="fixed bottom-5 inferior left-5 bg-red-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg hover:bg-red-600 transition-all">
        <i class="fas fa-trash text-2xl"></i>
    </a>
    <a href="{{ route('personal.create') }}"
        class="fixed bottom-5 inferior right-5 bg-blue-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg hover:bg-blue-600 transition-all">
        <i class="fas fa-plus text-2xl"></i>
    </a>
</div>

<!-- Incluir SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
    // Manejar el evento de envío del formulario de eliminación
    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            document.getElementById('loading').style.display = 'none';
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡Quedará completamente inactivo!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Enviar el formulario de eliminación
                    document.getElementById('loading').style.display = 'flex';
                    fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                _method: 'PATCH'
                            })
                        })
                        .then(response => {
                            // Verificar si la respuesta es exitosa (status 200-299)
                            if (!response.ok) {
                                // Si la respuesta no es exitosa, lanzar un error
                                throw new Error();
                            }
                            return response.json();
                        })
                        .then(data => {
                            // Mostrar mensaje de éxito
                            document.getElementById('loading').style.display = 'none';
                            Swal.fire({
                                icon: 'success',
                                title: '¡Eliminado!',
                                text: data.message,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                // Recargar la página después de eliminar
                                window.location.reload();
                                document.getElementById('loading').style.display = 'flex';
                            });
                        })
                        .catch(error => {
                            // Manejar errores (403, 404, etc.)
                            document.getElementById('loading').style.display = 'none';
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Hubo un problema al eliminar el registro.',
                                timer: 3000
                            });
                        });
                } else {
                    document.getElementById('loading').style.display = 'none';
                }
            });
        });
    });

    @if(session('error'))
    Swal.fire({
        icon: 'error',
        title: '{{ session('
        error ') }}',
        showConfirmButton: false,
        timer: 3000
    }).then(() => {
        {{ session()->forget('error') }}
    });
    @endif
});

    
    const cedulaInput = document.getElementById("cedula");

    cedulaInput.addEventListener("keypress", function(e) {
        validarKeyPress(/^[0-9\b]*$/, e, this, max = 8);
    });

    function validarKeyPress(er, e, input, max = null) {
        const key = e.keyCode;
        const tecla = String.fromCharCode(key);
        const a = er.test(tecla);

        if (!a || (max !== null && input.value.length >= max)) {
            e.preventDefault();
        }
    }
</script>
@endsection