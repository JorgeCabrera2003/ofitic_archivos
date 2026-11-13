@extends('layouts.app')

@section('content')
{{-- Los estilos CSS son los mismos que en la vista de crear, no se necesita cambio --}}
<style>
    .form-group {
        margin-bottom: 0.6rem;
    }
    .form-label {
        display: block;
        margin-bottom: 0.2rem;
        font-weight: 600;
        color: #374151;
        font-size: 0.7rem;
    }
    .dark .form-label {
        color: #e5e7eb;
    }
    .error-message {
        color: #ef4444;
        font-size: 0.6rem;
        margin-top: 0.1rem;
        display: none;
    }
    .input-error {
        border-color: #ef4444 !important;
    }
    .help-text {
        font-size: 0.6rem;
        color: #6b7280;
        margin-top: 0.1rem;
    }
    .dark .help-text {
        color: #9ca3af;
    }
    .small-input {
        padding: 0.25rem 0.4rem !important;
        font-size: 0.7rem !important;
        height: 28px !important;
        border-radius: 0.2rem !important;
    }
    .small-btn {
        padding: 0.3rem 0.5rem !important;
        font-size: 0.7rem !important;
    }
    .select2-container .select2-selection--single {
        height: 28px !important;
        padding: 0.1rem 0.2rem !important;
        font-size: 0.7rem !important;
        border-radius: 0.2rem !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        font-size: 0.7rem !important;
        line-height: 26px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 26px !important;
    }
    .file-upload-container {
        border: 1px dashed #d1d5db;
        border-radius: 0.25rem;
        padding: 0.5rem;
        text-align: center;
        transition: border-color 0.3s;
        background-color: #f9fafb;
        font-size: 0.7rem;
    }
    .file-upload-container:hover {
        border-color: #3b82f6;
    }
    .file-upload-container.drag-over {
        border-color: #3b82f6;
        background-color: #eff6ff;
    }
    .file-input-hidden {
        display: none;
    }
    .file-list {
        margin-top: 0.4rem;
        max-height: 100px;
        overflow-y: auto;
        font-size: 0.7rem;
    }
    .file-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.2rem;
        margin-bottom: 0.2rem;
        background-color: #f3f4f6;
        border-radius: 0.15rem;
        border: 1px solid #e5e7eb;
        font-size: 0.7rem;
    }
    .file-name {
        flex: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 0.7rem;
    }
    .file-size {
        font-size: 0.6rem;
        color: #6b7280;
        margin-left: 0.2rem;
    }
    .file-remove {
        color: #ef4444;
        cursor: pointer;
        margin-left: 0.2rem;
        padding: 0.1rem;
        font-size: 0.7rem;
    }
    .file-remove:hover {
        color: #dc2626;
    }
    .upload-icon {
        font-size: 1rem;
        color: #3b82f6;
        margin-bottom: 0.2rem;
    }
    .btn-primary {
        background-color: #3b82f6;
        color: white;
        padding: 0.25rem 0.5rem;
        border: none;
        border-radius: 0.15rem;
        cursor: pointer;
        transition: background-color 0.3s;
        font-size: 0.7rem;
    }
    .btn-primary:hover {
        background-color: #2563eb;
    }
    .file-count {
        position: absolute;
        top: -6px;
        right: -6px;
        background-color: #3b82f6;
        color: white;
        border-radius: 50%;
        width: 16px;
        height: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.6rem;
        font-weight: bold;
    }
    .small-textarea {
        min-height: 60px !important;
        resize: vertical;
    }
</style>

<div class="py-4 flex justify-center p-1">
    <div class="max-w-2xl w-full bg-white dark:bg-gray-800 shadow-sm rounded-md overflow-visible p-2 relative">
        {{-- CAMBIO: Título de la vista --}}
        <h1 class="text-base font-bold mb-2 text-gray-800 dark:text-gray-100 text-center">
            <i class="fas fa-edit mr-1"></i>Editar Registro
        </h1>

        {{-- CAMBIO: Ruta del formulario y método --}}
        <form action="{{ route('registro.update', $registro->id) }}" method="POST" enctype="multipart/form-data" id="form">
            @method('PUT')
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mb-2">
                <div class="form-group">
                    <label class="form-label">Número de Registro *</label>
                    {{-- CAMBIO: Se llena el valor con los datos del registro --}}
                    <input type="text" name="nro_registro" id="nro_registro" required
                        class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input"
                        placeholder="Ej: REG-2024-001"
                        value="{{ old('nro_registro', $registro->nro_registro) }}"
                        maxlength="20">
                    <div id="nro_registroError" class="error-message">El número de registro es requerido y debe tener entre 6 y 20 caracteres</div>
                    <div class="help-text">Mínimo 6 caracteres, máximo 20 caracteres</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Archivista *</label>
                    <select name="archivista" id="archivista" required
                        class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input">
                        <option value="">Seleccione un archivista...</option>
                        @foreach($archivistas as $archivista)
                            {{-- CAMBIO: Se preselecciona el valor del registro --}}
                            <option value="{{ $archivista->cedula }}" 
                                {{ (old('archivista', $registro->archivista) == $archivista->cedula) ? 'selected' : '' }}>
                                {{ $archivista->nombre }} {{ $archivista->apellido }} ({{ $archivista->cedula }})
                            </option>
                        @endforeach
                    </select>
                    <div id="archivistaError" class="error-message">Por favor seleccione un archivista</div>
                    <div class="help-text">Seleccione el archivista responsable</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mb-2">
                <div class="form-group">
                    <label class="form-label">Oficina *</label>
                    <select name="oficina" id="oficina" required
                        class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input select2-office">
                        <option value="">Seleccione una oficina...</option>
                        @foreach($oficinas as $oficina)
                             {{-- CAMBIO: Se preselecciona el valor del registro --}}
                            <option value="{{ $oficina->id }}" {{ old('oficina', $registro->oficina) == $oficina->id ? 'selected' : '' }}>
                                {{ $oficina->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <div id="oficinaError" class="error-message">Por favor seleccione una oficina</div>
                    <div class="help-text">Seleccione la oficina correspondiente</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Tipo *</label>
                    <select name="tipo" id="tipo" required
                        class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input">
                        <option value="">Seleccione un tipo...</option>
                        @foreach($tipos as $tipo)
                            {{-- CAMBIO: Se preselecciona el valor del registro --}}
                            <option value="{{ $tipo->id }}" {{ old('tipo', $registro->tipo) == $tipo->id ? 'selected' : '' }}>
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <div id="tipoError" class="error-message">Por favor seleccione un tipo</div>
                    <div class="help-text">Seleccione el tipo de registro</div>
                </div>
            </div>

            <div class="form-group mb-2">
                <label class="form-label">Descripción *</label>
                {{-- CAMBIO: Se llena el valor con los datos del registro --}}
                <textarea name="descripcion" id="descripcion" required rows="2"
                    class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input small-textarea"
                    placeholder="Ingrese una descripción detallada del registro...">{{ old('descripcion', $registro->descripcion) }}</textarea>
                <div id="descripcionError" class="error-message">La descripción es requerida</div>
                <div class="help-text">Describa el contenido del registro</div>
            </div>

            <!-- observacion -->
            <div class="form-group mb-2">
                <label class="form-label">Observación *</label>
                <textarea name="observacion" id="observacion" required rows="2"
                    class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input small-textarea"
                    placeholder="Ingrese una Observación detallada del registro...">{{ old('observacion', $registro->observacion) }}</textarea>
                <div id="observacionError" class="error-message">La Observación es requerida</div>
                <div class="help-text">Describa el contenido del registro</div>
            </div>
            
            {{-- NUEVO: Sección para mostrar archivos existentes y permitir su eliminación --}}
            @if($registro->archivos->isNotEmpty())
                <div class="form-group mb-2">
                    <label class="form-label">Archivos Actuales</label>
                    <div class="file-list" id="existingFileList">
                        @foreach($registro->archivos as $archivo)
                            <div class="file-item" id="existing-file-{{ $archivo->id }}">
                                <span class="file-name" title="{{ $archivo->nombre_original }}">
                                    <i class="fas fa-file-alt mr-2 text-gray-500"></i>
                                    <a href="{{ route('registro.downloadArchivo', $archivo->id) }}" class="text-blue-500 hover:underline" target="_blank">{{ $archivo->nombre_original }}</a>
                                </span>
                                <div class="file-remove" onclick="removeExistingFile(this, {{ $archivo->id }})">
                                    <i class="fas fa-times"></i>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="form-group mb-2">
                <label class="form-label">Añadir Nuevos Archivos</label>
                <div class="file-upload-container relative" id="dropZone">
                    <div class="upload-icon">
                        <i class="fas fa-cloud-upload-alt"></i>
                    </div>
                    <h3 class="text-xs font-semibold text-gray-700 dark:text-gray-300">Arrastra y suelta archivos aquí</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">o</p>
                    <input type="file" name="archivos[]" id="archivos" class="file-input-hidden" multiple accept="*/*">
                    <button type="button" id="selectFilesBtn" class="btn-primary small-btn relative">
                        <i class="fas fa-folder-open mr-1"></i>Seleccionar Archivos
                        <span id="fileCount" class="file-count" style="display: none;">0</span>
                    </button>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Puede seleccionar múltiples archivos de cualquier tipo
                    </p>
                </div>
                <div class="file-list" id="fileList">
                    </div>
                <div id="archivosError" class="error-message"></div>
                <div class="help-text">Formatos permitidos: cualquier tipo de archivo. No hay límite de tamaño.</div>
            </div>

            {{-- NUEVO: Contenedor para los IDs de archivos a eliminar --}}
            <div id="deletedFilesContainer"></div>

            <div class="flex gap-1">
                 {{-- CAMBIO: Texto del botón de envío --}}
                <button type="submit" id="submitBtn"
                    class="flex-1 bg-gradient-to-r from-blue-500 to-blue-700 text-white py-1 rounded-md font-bold text-xs hover:from-blue-600 hover:to-blue-800 transition-all small-btn">
                    <i class="fas fa-save mr-1"></i>Actualizar Registro
                </button>
                <a href="{{ route('registro.index') }}"
                    class="flex items-center justify-center bg-gradient-to-r from-gray-500 to-gray-700 text-white py-1 px-2 rounded-md font-bold text-xs hover:from-gray-600 hover:to-gray-800 transition-all small-btn">
                    <i class="fas fa-times mr-1"></i>Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Variables globales
let selectedFiles = []; // Para nuevos archivos
let filesToDelete = []; // NUEVO: Para IDs de archivos existentes a eliminar

// Función para validar número de registro (sin cambios)
function validarNroRegistro(input) {
    const errorElement = document.getElementById('nro_registroError');
    const value = input.value.trim();
    if (value.length > 0 && (value.length < 6 || value.length > 20)) {
        input.classList.add('input-error');
        errorElement.style.display = 'block';
        errorElement.textContent = 'El número de registro debe tener entre 6 y 20 caracteres';
        return false;
    } else {
        input.classList.remove('input-error');
        errorElement.style.display = 'none';
        return true;
    }
}

// NUEVA: Función para marcar un archivo existente para su eliminación
function removeExistingFile(button, fileId) {
    if (!filesToDelete.includes(fileId)) {
        filesToDelete.push(fileId);
    }
    const fileItem = button.closest('.file-item');
    fileItem.style.display = 'none'; // Oculta el archivo de la lista
    
    // Opcional: mostrar una alerta de confirmación
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'warning',
        title: 'El archivo se eliminará al guardar',
        showConfirmButton: false,
        timer: 2000
    });
}

// Función para remover archivos NUEVOS de la selección (sin cambios)
function removeFile(removeButton) {
    const fileItem = removeButton.closest('.file-item');
    const fileName = fileItem.dataset.name;
    const fileSize = parseInt(fileItem.dataset.size);
    const fileLastModified = parseInt(fileItem.dataset.lastModified);
    selectedFiles = selectedFiles.filter(file => 
        !(file.name === fileName && file.size === fileSize && file.lastModified === fileLastModified)
    );
    fileItem.remove();
    updateFileInput();
    updateFileCount();
}

// Formatear el tamaño del archivo (sin cambios)
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Actualizar el input de archivos con los NUEVOS archivos seleccionados (sin cambios)
function updateFileInput() {
    const dataTransfer = new DataTransfer();
    selectedFiles.forEach(file => {
        dataTransfer.items.add(file);
    });
    document.getElementById('archivos').files = dataTransfer.files;
    const fileList = document.getElementById('fileList');
    fileList.style.display = selectedFiles.length > 0 ? 'block' : 'none';
}

// Actualizar el contador de NUEVOS archivos (sin cambios)
function updateFileCount() {
    const fileCount = document.getElementById('fileCount');
    if (selectedFiles.length > 0) {
        fileCount.textContent = selectedFiles.length;
        fileCount.style.display = 'flex';
    } else {
        fileCount.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar Select2 (sin cambios)
    $('.select2-office').select2({
        placeholder: "Seleccione una oficina...",
        allowClear: false,
        width: '100%',
        dropdownParent: $('.max-w-2xl'),
        language: {
            noResults: () => "No se encontraron resultados",
            searching: () => "Buscando..."
        }
    });
    
    const form = document.getElementById('form');
    const fileInput = document.getElementById('archivos');
    const fileList = document.getElementById('fileList');
    const dropZone = document.getElementById('dropZone');
    const submitBtn = document.getElementById('submitBtn');
    const selectFilesBtn = document.getElementById('selectFilesBtn');

    selectFilesBtn.addEventListener('click', () => fileInput.click());

    document.getElementById('nro_registro').addEventListener('input', (e) => validarNroRegistro(e.target));
    
    // Configuración de Drag & Drop (sin cambios)
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.add('drag-over'), false);
    });
    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.remove('drag-over'), false);
    });
    dropZone.addEventListener('drop', handleDrop, false);
    function handleDrop(e) {
        handleFiles(e.dataTransfer.files);
    }
    fileInput.addEventListener('change', function() {
        handleFiles(this.files);
    });

    // Función para manejar los archivos seleccionados (sin cambios)
    function handleFiles(files) {
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            if (!selectedFiles.some(f => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified)) {
                selectedFiles.push(file);
                addFileToList(file);
            }
        }
        updateFileInput();
        updateFileCount();
    }

    // Añadir archivo a la lista visual (sin cambios)
    function addFileToList(file) {
        const fileItem = document.createElement('div');
        fileItem.className = 'file-item';
        fileItem.dataset.name = file.name;
        fileItem.dataset.size = file.size;
        fileItem.dataset.lastModified = file.lastModified;
        const fileSize = formatFileSize(file.size);
        fileItem.innerHTML = `
            <div class="file-name" title="${file.name}">${file.name}</div>
            <div class="file-size">${fileSize}</div>
            <div class="file-remove" onclick="removeFile(this)"><i class="fas fa-times"></i></div>
        `;
        fileList.appendChild(fileItem);
    }

    // Validación antes de enviar el formulario (con cambios)
    form.addEventListener('submit', function(e) {
        let isValid = true;
        const requiredFields = ['nro_registro', 'archivista', 'oficina', 'tipo', 'descripcion'];
        
        requiredFields.forEach(field => {
            const input = document.getElementById(field);
            const error = document.getElementById(field + 'Error');
            if (!input.value.trim()) {
                input.classList.add('input-error');
                error.style.display = 'block';
                error.textContent = 'Este campo es requerido';
                isValid = false;
            } else {
                input.classList.remove('input-error');
                error.style.display = 'none';
            }
        });
        
        if (!validarNroRegistro(document.getElementById('nro_registro'))) {
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Error en el formulario',
                text: 'Por favor complete todos los campos requeridos correctamente',
                timer: 3000
            });
            const firstError = form.querySelector('.input-error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } else {
            // CAMBIO: Añadir los inputs ocultos para los archivos a eliminar
            const deletedContainer = document.getElementById('deletedFilesContainer');
            deletedContainer.innerHTML = ''; // Limpiar por si acaso
            filesToDelete.forEach(id => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'archivos_eliminados[]';
                hiddenInput.value = id;
                deletedContainer.appendChild(hiddenInput);
            });

            submitBtn.disabled = true;
             // CAMBIO: Texto de loading
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Actualizando registro...';
            updateFileInput();
        }
    });

    // Mostrar errores del servidor si existen (sin cambios)
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Errores de validación',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            timer: 5000
        });
    @endif
    
    // Inicializar ocultando la lista de NUEVOS archivos
    fileList.style.display = 'none';
    updateFileCount();
});

// Prevenir envío con Enter (sin cambios)
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
        e.preventDefault();
    }
});
</script>
@endsection