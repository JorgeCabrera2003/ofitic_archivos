@extends('layouts.app')

@section('content')
<style>
    /* Estilos base para los campos del formulario */
    .cliente-input-field {
        padding: 0.25rem 0.5rem;
        border: 1px solid #ccc;
        border-radius: 0.25rem;
        width: 100%;
    }

    .cliente-select-field {
        padding: 0.25rem 0.5rem;
        border: 1px solid #ccc;
        border-radius: 0.25rem;
        width: 100%;
    }

    .cliente-input-large {
        flex-grow: 2;
        /* Ocupa más espacio */
    }

    .cliente-input-small {
        flex-grow: 1;
        /* Ocupa menos espacio */
    }

    .left-5 {
        left: 1.25rem;
    }

    /* Estilos para pantallas pequeñas (hasta 767px) */
    @media (max-width: 767px) {
        .cliente-flex-col {
            flex-direction: column;
            /* Los elementos se apilan verticalmente */
        }

        .cliente-gap-2 {
            gap: 0.5rem;
            /* Espacio entre los elementos */
        }

        .cliente-input-large {
            width: 60%; /* Ajusta el ancho del campo de búsqueda */
        }

        .cliente-input-small {
            width: 30%; /* Ajusta el ancho del select */
        }

        .cliente-select-field {
            width: 100%; /* Ocupa todo el ancho disponible */
        }

        .cliente-button {
            width: 10%; /* El botón ocupa todo el ancho */
            
        }

        /* Contenedor de los inputs */
        .input-container {
            display: flex;
            flex-wrap: wrap; /* Permite que los elementos se envuelvan */
            gap: 0.5rem; /* Espacio entre los inputs */
        }
    }

    tbody tr {
        height: 1rem; /* Altura mínima para cada fila */
    }
    
    tbody td {
        padding: 0.25rem 0.2rem; /* Aumenta el padding vertical */
    }
    
    /* O si prefieres más espacio entre filas */
    tbody tr:not(:last-child) {
        margin-bottom: 0.2rem; /* Espacio entre filas */
    }
    
    /* También puedes combinar ambos */
    tbody tr {
        height: 1rem;
        margin-bottom: 0.2rem;
    }
    
    tbody td {
        padding: 0.4rem 0.5rem; /* Más espacio interno */
    }

    /* Estilos para pantallas grandes (768px en adelante) */
    @media (min-width: 768px) {
        .cliente-md-flex-row {
            flex-direction: row;
            /* Los elementos se colocan en una fila */
        }

        .cliente-md-flex-row .cliente-input-large {
            flex: 2;
            /* Ocupa más espacio */
        }

        .cliente-md-flex-row .cliente-input-small {
            flex: 0.1;
            /* Ocupa menos espacio */
        }

        .cliente-md-flex-row .cliente-button {
            width: auto;
            /* El botón tiene un ancho automático */
        }

        .cliente-select-field {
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

                <h1 class="text-xl sm:text-3xl font-semibold mb-4">Lista de cliente</h1>

                <form method="GET" action="{{ route('cliente.index') }}" class="text-xs mb-4 flex cliente-flex-col cliente-md-flex-row cliente-gap-2">
                    <div class="flex flex-1">
                        <!-- Input de búsqueda por cédula -->
                         <input type="text" id="cedula" name="search" placeholder="Buscar por cédula" value="{{ request('search') }}"
                             class="cliente-input-field cliente-input-large mr-2">
                     </div>
                    <div class="flex">
                        <!-- Botón de búsqueda -->
                        <button type="submit" class="ml-2 cliente-button bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 cliente-input-small">
                            Buscar
                        </button>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300 dark:border-gray-700 text-sm">
                        <thead class="bg-gray-200 dark:bg-gray-700 text-base">
                            <tr>
                                <th>Cédula</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Género</th>
                                @if (!auth()->user()->hasAnyRole('user'))
                                <th>Acciones</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="text-base text-center">
                            @foreach($clientes as $cliente)
                            <tr
                                class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                <td>{{ $cliente->cedula }}</td>
                                <td>{{ $cliente->nombre }}</td>
                                <td>{{ $cliente->apellido }}</td>
                                <td>{{ $cliente->gender == 'M' ? 'MASCULINO' : ($cliente->gender == 'F' ? 'FEMENINO' : 'OTRO') }}</td>
                                @if (!auth()->user()->hasAnyRole('user'))
                                <td class="px-4 py-2 flex justify-center">
                                    <a href="{{ route('cliente.edit', $cliente->id) }}"
                                        class="bg-blue-500 text-white px-3 py-1 rounded-l-md hover:bg-blue-600 transition">Editar</a>

                                    <form action="{{ route('cliente.destroy', $cliente->id) }}" method="POST"
                                        class="delete-form">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="bg-red-500 text-white rounded-r-md px-3 py-1 hover:bg-red-600 transition">
                                            Eliminar
                                        </button>
                                    </form>      

                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $clientes->links() }}
                </div>

            </div>
        </div>
    </div>
    <a href="{{ route('solicitud.index') }}"
        class="fixed bottom-5 inferior left-5 bg-yellow-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg hover:bg-yellow-600 transition-all">
        <i class="fas fa-clipboard-list text-2xl"></i>
    </a>
    @if (auth()->user()->hasAnyRole(['admin', 'editor']))
    <a href="{{ route('cliente.create') }}"
        class="fixed bottom-5 inferior right-5 bg-blue-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg hover:bg-blue-600 transition-all">
        <i class="fas fa-plus text-2xl"></i>
    </a>
    @endif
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
                            if (!response.ok) {
                                // Mostrar detalles de la respuesta no exitosa en consola
                                console.error('Error en la respuesta:', response.status, response.statusText);
                                return response.json().then(errData => {
                                    // Mostrar detalles del error del servidor en consola
                                    console.error('Detalles del error:', errData);
                                    throw new Error(errData.message || 'Error en la solicitud');
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            document.getElementById('loading').style.display = 'none';
                            Swal.fire({
                                icon: 'success',
                                title: '¡Eliminado!',
                                text: data.message,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                window.location.reload();
                                document.getElementById('loading').style.display = 'flex';
                            });
                        })
                        .catch(error => {
                            // Mostrar el error completo en la consola
                            console.error('Error completo:', error);
                            console.error('Stack trace:', error.stack);
                            
                            document.getElementById('loading').style.display = 'none';
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Hubo un problema al eliminar el registro: ' + error.message,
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