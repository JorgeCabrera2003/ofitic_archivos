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
            width: 60%;
            /* Ajusta el ancho del campo de búsqueda */
        }

        .cliente-input-small {
            width: 30%;
            /* Ajusta el ancho del select */
        }

        .cliente-select-field {
            width: 100%;
            /* Ocupa todo el ancho disponible */
        }

        .cliente-button {
            width: 10%;
            /* El botón ocupa todo el ancho */

        }

        /* Contenedor de los inputs */
        .input-container {
            display: flex;
            flex-wrap: wrap;
            /* Permite que los elementos se envuelvan */
            gap: 0.5rem;
            /* Espacio entre los inputs */
        }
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

    /* Estilos para los badges de estado */
    .badge {
        display: inline-block;
        padding: 0.25em 0.4em;
        font-size: 75%;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.25rem;
    }

    .bg-secondary {
        background-color: #6c757d;
        color: white;
    }

    .bg-info {
        background-color: yellow;
        color: black;
    }

    .bg-success {
        background-color: #28a745;
        color: white;
    }

    .bg-danger {
        background-color: #dc3545;
        color: white;
    }

    .bg-dark {
        background-color: #343a40;
        color: white;
    }
</style>
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <h1 class="text-xl sm:text-3xl font-semibold mb-4">Lista de solicitudes</h1>

                <form method="GET" action="{{ route('solicitud.index') }}" class="text-xs mb-4 flex cliente-flex-col cliente-md-flex-row cliente-gap-2">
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
                    <table class="min-w-full border border-gray-300 dark:border-gray-700 text-left text-sm">
                        <thead class="bg-gray-200 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-2">#</th>
                                <th class="px-4 py-2">Cédula</th>
                                <th class="px-4 py-2">Solicitante</th>
                                <th class="px-4 py-2">Fecha de Subida</th>
                                <th class="px-4 py-2">Estado</th>
                                <th class="px-4 py-2 text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs">
                            @foreach($solicitudes as $solicitud)
                            <tr class="border-b border-gray-300 dark:border-gray-700">
                                <td class="px-4 py-2">{{ $solicitud->id }}</td>
                                <td class="px-4 py-2">{{ $solicitud->cedula }}</td>
                                <td class="px-4 py-2">{{ isset($solicitud->personal->nombre) ? $solicitud->personal->nombre . " " . $solicitud->personal->apellido:'Desconocido' }}</td>
                                <td class="px-4 py-2">{{ $solicitud->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-2 text-lg">
                                    @php
                                    $clase = match($solicitud->estatus) {
                                    'En espera' => 'secondary',
                                    'Aprobada' => 'success',
                                    'Denegada' => 'danger',
                                    default => 'info'
                                    };
                                    @endphp
                                    <span class="badge bg-{{ $clase }}">{{ ucfirst($solicitud->estatus) }}</span>
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <button class="bg-yellow-500 text-white rounded-md px-3 py-1 hover:bg-yellow-600 transition ver-detalle"
                                        data-id="{{ $solicitud->id }}">
                                        Ver
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $solicitudes->withQueryString()->links() }}
                </div>

            </div>
        </div>
    </div>
    <a href="{{ route('cliente.index') }}"
        class="fixed bottom-5 left-5 bg-red-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg hover:bg-yellow-600 transition-all z-20">
        <i class="fas fa-reply text-3xl"></i>
    </a>
    <a href="{{ route('solicitud.create') }}"
        class="fixed bottom-5 right-5 bg-blue-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg hover:bg-blue-600 transition-all z-20">
        <i class="fas fa-plus text-2xl"></i>
    </a>
</div>

<!-- Modal -->
<div id="solicitudModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Fondo del modal -->
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>

        <!-- Contenido del modal -->
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100 mb-4">
                            Detalles de la Solicitud
                        </h3>
                        <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Información de la solicitud -->
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-300 mb-2"><strong>Cédula:</strong> <span id="modalCedula"></span></p>
                                <p class="text-sm text-gray-500 dark:text-gray-300 mb-2"><strong>Nombre:</strong> <span id="modalNombre"></span></p>
                                <p class="text-sm text-gray-500 dark:text-gray-300 mb-2"><strong>Apellido:</strong> <span id="modalApellido"></span></p>
                                <p class="text-sm text-gray-500 dark:text-gray-300 mb-2"><strong>Género:</strong> <span id="modalGenero"></span></p>
                                <p class="text-sm text-gray-500 dark:text-gray-300 mb-2"><strong>Solicitante:</strong> <span id="modalSolicitante"></span></p>
                                <p class="text-sm text-gray-500 dark:text-gray-300 mb-2"><strong>Fecha de Subida:</strong> <span id="modalFecha"></span></p>
                                <p class="text-sm text-gray-500 dark:text-gray-300 mb-2"><strong>Estado:</strong> <span id="modalEstado"></span></p>
                                <p class="text-sm text-gray-500 dark:text-gray-300 mb-2"><strong>Fecha de Nacimiento:</strong> <span id="modalNacimiento"></span></p>
                            </div>
                            <!-- Imagen -->
                            <div class="flex flex-col items-center">
                                <img id="modalImagen" src="" alt="Documento adjunto" class="max-h-64 rounded-md border border-gray-300 mb-2">
                                <span class="text-xs text-gray-500">Documento de identidad</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row" id="modalActions">
                <!-- Botones para admin/editor -->
                @if(auth()->user()->hasRole('admin') || (auth()->user()->hasRole('editor')))
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm" id="aprobarBtn">
                    Aprobar
                </button>
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm" id="rechazarBtn">
                    Rechazar
                </button>
                @endif
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-600 text-base font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm" id="cerrarModal">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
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
                                    throw new Error();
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
            title: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 3000
        }).then(() => {
            {{session()->forget('error')}}
        });
        @endif

        // Validación de cédula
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

        // Manejar el modal de detalles
        const modal = document.getElementById('solicitudModal');
        const verBtns = document.querySelectorAll('.ver-detalle');
        const cerrarBtn = document.getElementById('cerrarModal');
        const aprobarBtn = document.getElementById('aprobarBtn');
        const rechazarBtn = document.getElementById('rechazarBtn');

        // Verificar si el usuario es admin o editor
        const isAdminOrEditor = {{ auth()->user()->hasAnyRole(['admin', 'editor']) ? 'true' : 'false'}};

        // Mostrar modal al hacer clic en Ver
        verBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const solicitudId = this.getAttribute('data-id');
                cargarDetallesSolicitud(solicitudId);
            });
        });

        // Cerrar modal
        cerrarBtn.addEventListener('click', function() {
            modal.classList.add('hidden');
        });

        // Cerrar modal al hacer clic fuera del contenido
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.classList.add('hidden');
            }
        });

        // Función para cargar los detalles de la solicitud
        function cargarDetallesSolicitud(id) {
            fetch(`/solicitud/${id}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('No se pudo obtener la información de la solicitud');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log(data);
                    // Llenar los campos del modal
                    document.getElementById('modalCedula').textContent = data.nac + "-" + data.cedula;
                    document.getElementById('modalNombre').textContent = data.nombre || 'No especificado';
                    document.getElementById('modalApellido').textContent = data.apellido || 'No especificado';
                    document.getElementById('modalGenero').textContent = data.gender == 'M' ? 'MASCULINO' : 'FEMENINO' || 'No especificado';
                    document.getElementById('modalSolicitante').textContent =
                        data.personal ? `${data.personal.nombre} ${data.personal.apellido}` : 'Desconocido';
                    document.getElementById('modalFecha').textContent = data.fecha || new Date(data.created_at).toLocaleString();
                    document.getElementById('modalEstado').textContent = data.estatus ? data.estatus.charAt(0).toUpperCase() + data.estatus.slice(1) : 'No especificado';
                    document.getElementById('modalNacimiento').textContent = data.fecnac || 'No especificado';

                    // Mostrar la imagen
                    const imgElement = document.getElementById('modalImagen');
                    if (data.imagen_url || data.ruta_imagen) {
                        const imagenUrl = data.imagen_url || `storage/${data.ruta_imagen}`;
                        imgElement.src = imagenUrl;
                        imgElement.classList.remove('hidden');
                    } else {
                        imgElement.classList.add('hidden');
                    }

                    // if (data.estatus != 'En espera') {
                    //     aprobarBtn.classList.add('hidden');
                    //     rechazarBtn.classList.add('hidden');
                    // }
                    // Mostrar botones de acción solo para admin/editor
                    if (isAdminOrEditor && data.estatus === 'En espera') {
                        // Mostrar botones porque el estatus es 'En espera'
                        aprobarBtn.classList.remove('hidden');
                        rechazarBtn.classList.remove('hidden');

                        // Configurar acciones de los botones
                        aprobarBtn.onclick = function() {
                            actualizarEstadoSolicitud(id, 'Aprobada');
                        };

                        rechazarBtn.onclick = function() {
                            actualizarEstadoSolicitud(id, 'Denegada');
                        };
                    } else {
                        // Ocultar botones para cualquier otro caso
                        aprobarBtn.classList.add('hidden');
                        rechazarBtn.classList.add('hidden');
                    }


                    // Mostrar el modal
                    modal.classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudieron cargar los detalles de la solicitud',
                        timer: 3000
                    });
                });
        }

        // Función para actualizar el estado de la solicitud
        function actualizarEstadoSolicitud(id, estado, motivo = null) {
            fetch(`/solicitud/${id}/estado`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        estado: estado,
                        motivo: motivo
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error al actualizar el estado');
                    }
                    return response.json();
                })
                .then(data => {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.reload();
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un problema al actualizar el estado',
                        timer: 3000
                    });
                });
        }
    });
</script>
@endsection