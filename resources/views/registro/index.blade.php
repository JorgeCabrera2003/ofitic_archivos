@extends('layouts.app')

@section('content')
<style>
    /* Estilos base para los campos del formulario */
    .registro-input-field {
        padding: 0.5rem;
        border: 1px solid #ccc;
        border-radius: 0.25rem;
        width: 100%;
        font-size: 0.875rem;
    }

    .registro-select-field {
        padding: 0.5rem;
        border: 1px solid #ccc;
        border-radius: 0.25rem;
        width: 100%;
        font-size: 0.875rem;
    }

    .registro-input-large {
        flex-grow: 2;
    }

    .registro-input-small {
        flex-grow: 1;
    }

    .left-5 {
        left: 1.25rem;
    }

    /* Estilos para el modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.8);
    }

    .modal-content {
        background-color: #fefefe;
        margin: 5% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 90%;
        max-width: 800px;
        border-radius: 8px;
        max-height: 80vh;
        overflow-y: auto;
    }

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
    }

    .archivos-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }

    .archivo-item {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 10px;
        text-align: center;
        background-color: #f9f9f9;
    }

    .archivo-imagen {
        max-width: 100%;
        max-height: 150px;
        object-fit: contain;
    }

    .archivo-icono {
        font-size: 48px;
        color: #666;
        margin-bottom: 10px;
    }

    .archivo-nombre {
        word-break: break-word;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .archivo-acciones {
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    /* Estilos para el campo de observación */
    .observacion-container {
        margin: 15px 0;
        padding: 10px;
        background-color: #f8f9fa;
        border-radius: 5px;
        border-left: 4px solid #007bff;
    }

    .observacion-label {
        font-weight: bold;
        margin-bottom: 5px;
        color: #495057;
    }

    .observacion-text {
        color: #6c757d;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    /* Estilos para los filtros */
    .filtros-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 12px;
        margin-bottom: 1rem;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .filtro-group {
        display: flex;
        flex-direction: column;
    }

    .filtro-label {
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #495057;
    }

    .fecha-input {
        padding: 0.5rem;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        font-size: 0.875rem;
    }

    .btn-buscar {
        background-color: #007bff;
        color: white;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 0.25rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        align-self: end;
        height: fit-content;
    }

    .btn-buscar:hover {
        background-color: #0056b3;
    }

    .btn-limpiar {
        background-color: #6c757d;
        color: white;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 0.25rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        align-self: end;
        height: fit-content;
    }

    .btn-limpiar:hover {
        background-color: #545b62;
    }

    .filtros-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        cursor: pointer;
        padding: 0.5rem;
        background-color: #e9ecef;
        border-radius: 0.25rem;
    }

    .filtros-header h3 {
        margin: 0;
        font-size: 1rem;
        color: #495057;
    }

    .filtros-content {
        display: none;
    }

    .filtros-content.active {
        display: block;
    }

    /* Estilos para pantallas pequeñas (hasta 767px) */
    @media (max-width: 767px) {
        .filtros-container {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .btn-buscar,
        .btn-limpiar {
            width: 100%;
            margin-top: 0.5rem;
        }

        .archivos-container {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }
    }

    tbody tr {
        height: 1rem;
    }

    tbody td {
        padding: 0.25rem 0.2rem;
    }

    tbody tr:not(:last-child) {
        margin-bottom: 0.2rem;
    }

    tbody tr {
        height: 1rem;
        margin-bottom: 0.2rem;
    }

    tbody td {
        padding: 0.4rem 0.5rem;
    }

    /* Estilos para pantallas grandes (768px en adelante) */
    @media (min-width: 768px) {
        .filtros-container {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }
    }
</style>
<div class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <h1 class="text-xl sm:text-3xl font-semibold mb-4">Lista de Registros</h1>

                <!-- Header de filtros con acordeón -->
                <div class="filtros-header" onclick="toggleFiltros()">
                    <h3>🔍 Filtros de Búsqueda</h3>
                    <span id="filtros-icon">▼</span>
                </div>

                <!-- Formulario de filtros -->
                <form method="GET" action="{{ route('registro.index') }}" id="filtrosForm" class="filtros-content">
                    <div class="filtros-container">
                        <!-- Búsqueda por número de registro -->
                        <div class="filtro-group">
                            <label class="filtro-label">Número de Registro</label>
                            <input type="text" name="nro_registro" placeholder="Ej: REG-001"
                                value="{{ request('nro_registro') }}" class="registro-input-field">
                        </div>

                        <!-- Búsqueda por descripción -->
                        <div class="filtro-group">
                            <label class="filtro-label">Descripción</label>
                            <input type="text" name="descripcion" id="filtroDescripcionInput" placeholder="Buscar en descripción..."
                                value="{{ request('descripcion') }}" class="registro-input-field">
                        </div>

                        <!-- Filtro por tipo -->
                        <div class="filtro-group">
                            <label class="filtro-label">Tipo</label>
                            <select name="tipo" class="registro-select-field">
                                <option value="">Todos los tipos</option>
                                @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}" {{ request('tipo') == $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filtro por oficina -->
                        <div class="filtro-group">
                            <label class="filtro-label">Oficina</label>
                            <select name="oficina" class="registro-select-field">
                                <option value="">Todas las oficinas</option>
                                @foreach($oficinas as $oficina)
                                <option value="{{ $oficina->id }}" {{ request('oficina') == $oficina->id ? 'selected' : '' }}>
                                    {{ $oficina->nombre }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filtro por fecha desde -->
                        <div class="filtro-group">
                            <label class="filtro-label">Fecha Desde</label>
                            <input type="date" name="fecha_desde"
                                value="{{ request('fecha_desde') }}" class="fecha-input">
                        </div>

                        <!-- Filtro por fecha hasta -->
                        <div class="filtro-group">
                            <label class="filtro-label">Fecha Hasta</label>
                            <input type="date" name="fecha_hasta"
                                value="{{ request('fecha_hasta') }}" class="fecha-input">
                        </div>

                        <!-- Botones de acción -->
                        <div class="filtro-group" style="display: flex; gap: 10px;">
                            <button type="submit" class="btn-buscar">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                            <button type="button" onclick="limpiarFiltros()" class="btn-limpiar">
                                <i class="fas fa-times"></i> Limpiar
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Información de filtros aplicados -->
                @if(request()->anyFilled(['nro_registro', 'descripcion', 'tipo', 'oficina', 'fecha_desde', 'fecha_hasta']))
                <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                    <h4 class="font-semibold text-blue-800 mb-2">Filtros aplicados:</h4>
                    <div class="flex flex-wrap gap-2">
                        @if(request('nro_registro'))
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                            N° Registro: {{ request('nro_registro') }}
                        </span>
                        @endif
                        @if(request('descripcion'))
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                            Descripción: {{ request('descripcion') }}
                        </span>
                        @endif
                        @if(request('tipo'))
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                            Tipo: {{ $tipos->firstWhere('id', request('tipo'))->nombre ?? 'N/A' }}
                        </span>
                        @endif
                        @if(request('oficina'))
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                            Oficina: {{ $oficinas->firstWhere('id', request('oficina'))->nombre ?? 'N/A' }}
                        </span>
                        @endif
                        @if(request('fecha_desde'))
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                            Desde: {{ \Carbon\Carbon::parse(request('fecha_desde'))->format('d/m/Y') }}
                        </span>
                        @endif
                        @if(request('fecha_hasta'))
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                            Hasta: {{ \Carbon\Carbon::parse(request('fecha_hasta'))->format('d/m/Y') }}
                        </span>
                        @endif
                    </div>
                </div>
                @endif

                <div class="overflow-x-auto mt-4">
                    <table class="min-w-full border border-gray-300 dark:border-gray-700 text-sm">
                        <thead class="bg-gray-200 dark:bg-gray-700 text-base">
                            <tr>
                                <th>N° Registro</th>
                                <th class="relative py-2 px-2">
                                    <div class="flex flex-col items-center gap-1">
                                        <span>Descripción</span>
                                        <div class="relative w-full max-w-xs">
                                            <input type="text"
                                                id="excelDescripcionFilter"
                                                value="{{ request('descripcion') }}"
                                                placeholder="Filtrar descripción (Enter para todo)..."
                                                class="w-full px-2 py-1 pr-6 text-xs font-normal text-gray-800 bg-white border border-gray-300 rounded focus:outline-none focus:ring-1 focus:ring-blue-500"
                                                oninput="filtrarTablaDescripcion(this.value)"
                                                onkeydown="if(event.key === 'Enter'){ event.preventDefault(); aplicarFiltroDescripcionServidor(this.value); }">
                                            @if(request('descripcion'))
                                            <button type="button"
                                                onclick="aplicarFiltroDescripcionServidor('')"
                                                title="Limpiar filtro de descripción"
                                                class="absolute right-1.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 text-xs">
                                                &times;
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                </th>
                                <th>Archivista</th>
                                <th>Oficina</th>
                                <th>Tipo</th>
                                <th>Fecha</th>
                                <th>Archivos</th>
                                @if (!auth()->user()->hasAnyRole('user'))
                                <th>Acciones</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody id="registrosTableBody" class="text-base text-center">
                            @foreach($registros as $registro)
                            <tr class="registro-row border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                                data-descripcion="{{ strtolower($registro->descripcion) }}">
                                <td>{{ $registro->nro_registro }}</td>
                                <td title="{{ $registro->descripcion }}">{{ Str::limit($registro->descripcion, 50) }}</td>
                                <td>{{ $registro->personal->nombre ?? 'N/A' }} {{ $registro->personal->apellido ?? '' }}</td>
                                <td>{{ $registro->ubicacion->nombre ?? 'N/A' }}</td>
                                <td>{{ $registro->tipo_archivo->nombre ?? 'N/A' }}</td>
                                <td>{{ $registro->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @if($registro->archivos->count() > 0)
                                    <span class="text-gray-600">({{ $registro->archivos->count() }})</span>
                                    @else
                                    <span class="text-gray-400">(0)</span>
                                    @endif
                                </td>
                                @if (!auth()->user()->hasAnyRole('user'))
                                <td class="px-4 py-2 flex justify-center items-center space-x-1">
                                    <!-- Botón para ver archivos (más pequeño) -->
                                    @if($registro->archivos->count() > 0)
                                    <button onclick="mostrarArchivos({{ $registro->id }})"
                                        class="bg-green-500 text-white p-1 rounded hover:bg-green-600 transition text-xs"
                                        title="Ver archivos">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @else
                                    <button class="bg-gray-300 text-gray-500 p-1 rounded cursor-default text-xs" disabled
                                        title="Sin archivos">
                                        <i class="fas fa-eye-slash"></i>
                                    </button>
                                    @endif

                                    @if(auth()->user()->hasRole('admin') || (auth()->user()->hasRole('editor')))
                                    <!-- Botones de editar y eliminar -->
                                    <a href="{{ route('registro.edit', $registro->id) }}"
                                        class="bg-blue-500 text-white p-1 rounded hover:bg-blue-600 transition text-xs"
                                        title="Editar registro">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('registro.destroy', $registro->id) }}" method="POST"
                                        class="delete-form">
                                        @csrf

                                        {{-- CAMBIO: Vuelve a usar PATCH, ya que es el método que tu ruta soporta --}}
                                        @method('PATCH')

                                        <button type="submit"
                                            class="bg-red-500 text-white p-1 rounded hover:bg-red-600 transition text-xs"
                                            title="Eliminar registro">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $registros->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>
    @if (auth()->user()->hasAnyRole(['admin', 'editor']))
    <a href="{{ route('registro.create') }}"
        class="fixed bottom-5 inferior right-5 bg-blue-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-lg hover:bg-blue-600 transition-all">
        <i class="fas fa-plus text-2xl"></i>
    </a>
    @endif
</div>

<!-- Modal para mostrar archivos -->
<div id="archivosModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 class="text-xl font-semibold mb-4">Archivos del Registro</h2>

        <!-- Sección de observación -->
        <div id="observacionContainer" class="observacion-container">
            <div class="observacion-label">Observación:</div>
            <div id="observacionText" class="observacion-text">Cargando...</div>
        </div>

        <div id="archivosContainer" class="archivos-container">
            <!-- Los archivos se cargarán aquí dinámicamente -->
        </div>
    </div>
</div>

<!-- Incluir SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Función para mostrar/ocultar filtros
    function toggleFiltros() {
        const filtrosContent = document.getElementById('filtrosForm');
        const filtrosIcon = document.getElementById('filtros-icon');

        filtrosContent.classList.toggle('active');
        filtrosIcon.textContent = filtrosContent.classList.contains('active') ? '▲' : '▼';
    }

    // Función para limpiar todos los filtros
    function limpiarFiltros() {
        // Resetear el formulario
        document.getElementById('filtrosForm').reset();

        // Redirigir a la página sin parámetros de búsqueda
        window.location.href = "{{ route('registro.index') }}";
    }

    // Mostrar filtros si hay alguno aplicado
    document.addEventListener('DOMContentLoaded', function() {
        @if(request() - > anyFilled(['nro_registro', 'descripcion', 'tipo', 'oficina', 'fecha_desde', 'fecha_hasta']))
        toggleFiltros();
        @endif
    });

    // Filtrado rápido tipo tabla de Excel en la columna Descripción
    function filtrarTablaDescripcion(valor) {
        const termino = (valor || '').toLowerCase().trim();
        const formInput = document.getElementById('filtroDescripcionInput');
        if (formInput) {
            formInput.value = valor;
        }

        document.querySelectorAll('#registrosTableBody .registro-row').forEach(fila => {
            const desc = fila.getAttribute('data-descripcion') || '';
            fila.style.display = desc.includes(termino) ? '' : 'none';
        });
    }

    // Aplicar el filtro de descripción en el servidor (conservando otros filtros y paginación)
    function aplicarFiltroDescripcionServidor(valor) {
        const form = document.getElementById('filtrosForm');
        const formInput = document.getElementById('filtroDescripcionInput');
        if (form && formInput) {
            formInput.value = valor;
            form.submit();
        }
    }

    // Obtener el modal
    var modal = document.getElementById("archivosModal");

    // Obtener el elemento <span> que cierra el modal
    var span = document.getElementsByClassName("close")[0];

    // Cuando el usuario hace clic en <span> (x), cerrar el modal
    span.onclick = function() {
        modal.style.display = "none";
    }

    // Cuando el usuario hace clic en cualquier lugar fuera del modal, cerrarlo
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    // Función para mostrar los archivos de un registro
    function mostrarArchivos(registroId) {
        document.getElementById('loading').style.display = 'flex';

        // Hacer una solicitud AJAX para obtener los archivos
        fetch(`/registro/${registroId}/archivos`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error al cargar los archivos');
                }
                return response.json();
            })
            .then(data => {
                document.getElementById('loading').style.display = 'none';
                console.log(data);

                const container = document.getElementById('archivosContainer');
                const observacionContainer = document.getElementById('observacionText');
                container.innerHTML = '';

                // Mostrar la observación
                if (data.observacion) {
                    observacionContainer.textContent = data.observacion;
                } else {
                    observacionContainer.textContent = 'No hay observaciones para este registro.';
                }

                if (data.archivos.length === 0) {
                    container.innerHTML = '<p class="text-center w-full">No hay archivos para este registro.</p>';
                } else {
                    data.archivos.forEach(archivo => {
                        const archivoItem = document.createElement('div');
                        archivoItem.className = 'archivo-item';

                        // Determinar el tipo de archivo para mostrar la vista previa adecuada
                        const extension = archivo.nombre_original.split('.').pop().toLowerCase();
                        let contenido = '';

                        if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {
                            // Es una imagen
                            contenido = `
                                <img src="/storage/${archivo.archivo_id}" alt="${archivo.nombre_original}" 
                                     class="archivo-imagen" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                                <div class="archivo-icono" style="display: none;">
                                    <i class="fas fa-file-image"></i>
                                </div>
                            `;
                        } else if (extension === 'pdf') {
                            // Es un PDF
                            contenido = `
                                <div class="archivo-icono">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                            `;
                        } else if (['xls', 'xlsx'].includes(extension)) {
                            // Es un Excel
                            contenido = `
                                <div class="archivo-icono">
                                    <i class="fas fa-file-excel"></i>
                                </div>
                            `;
                        } else {
                            // Otro tipo de archivo
                            contenido = `
                                <div class="archivo-icono">
                                    <i class="fas fa-file"></i>
                                </div>
                            `;
                        }

                        contenido += `
                            <div class="archivo-nombre">${archivo.nombre_original}</div>
                            <div class="archivo-acciones">
                                <a href="/registro/archivo/${archivo.id}/descargar" 
                                   class="bg-blue-500 text-white px-2 py-1 rounded text-sm hover:bg-blue-600">
                                    Descargar
                                </a>
                                <button onclick="verArchivo('/storage/${archivo.archivo_id}', '${archivo.nombre_original}')" 
                                        class="bg-green-500 text-white px-2 py-1 rounded text-sm hover:bg-green-600 ml-1">
                                    Ver
                                </button>
                            </div>
                        `;

                        archivoItem.innerHTML = contenido;
                        container.appendChild(archivoItem);
                    });
                }

                // Mostrar el modal
                modal.style.display = "block";
            })
            .catch(error => {
                document.getElementById('loading').style.display = 'none';
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudieron cargar los archivos: ' + error.message,
                    timer: 3000
                });
            });
    }

    // Función para ver archivos en una nueva pestaña
    function verArchivo(ruta, nombre) {
        window.open(ruta, '_blank');
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Manejar el evento de envío del formulario de eliminación
        // Reemplaza el script de eliminación existente por este
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // Previene el envío normal del formulario

                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "¡El registro y sus archivos serán eliminados permanentemente!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, ¡eliminar!',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Muestra el spinner de carga
                        document.getElementById('loading').style.display = 'flex';

                        // Crea un objeto FormData a partir del formulario
                        const formData = new FormData(form);

                        fetch(form.action, {
                                method: 'POST', // Siempre es POST para el navegador, el _method lo maneja Laravel
                                headers: {
                                    // No se necesita 'Content-Type', el navegador lo establece con FormData
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json' // Importante: Le decimos a Laravel que esperamos una respuesta JSON
                                },
                                body: formData // Enviamos los datos del formulario (incluye _method y _token)
                            })
                            .then(response => {
                                // Oculta el spinner de carga
                                document.getElementById('loading').style.display = 'none';
                                if (!response.ok) {
                                    // Si hay un error, lo lanzamos para que lo capture el .catch()
                                    return response.json().then(err => {
                                        throw new Error(err.message)
                                    });
                                }
                                return response.json();
                            })
                            .then(data => {
                                // Si todo va bien, mostramos la alerta de éxito
                                Swal.fire({
                                    icon: 'success',
                                    title: '¡Eliminado!',
                                    text: data.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                });

                                // CAMBIO CLAVE: Eliminamos la fila de la tabla sin recargar la página
                                form.closest('tr').remove();
                            })
                            .catch(error => {
                                // Oculta el spinner de carga si hubo un error
                                document.getElementById('loading').style.display = 'none';
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: error.message || 'Hubo un problema al eliminar el registro.'
                                });
                            });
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
            {
                {
                    session() - > forget('error')
                }
            }
        });
        @endif
    });
</script>
@endsection