@extends('layouts.app')

@section('content')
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
    
    /* Estilos para validación */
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

    /* Inputs más pequeños */
    .small-input {
        padding: 0.25rem 0.4rem !important;
        font-size: 0.7rem !important;
        height: 28px !important;
        border-radius: 0.2rem !important;
    }
    
    /* Botones más pequeños */
    .small-btn {
        padding: 0.3rem 0.5rem !important;
        font-size: 0.7rem !important;
    }
    
    /* Select2 más pequeño */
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

    /* Estilos para la subida de archivos */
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
        justify-content: between;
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

    /* Contador de archivos */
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
    
    /* Textarea más pequeña */
    .small-textarea {
        min-height: 60px !important;
        resize: vertical;
    }
</style>

<div class="py-4 flex justify-center p-1">
    <div class="max-w-2xl w-full bg-white dark:bg-gray-800 shadow-sm rounded-md overflow-visible p-2 relative">
        <h1 class="text-base font-bold mb-2 text-gray-800 dark:text-gray-100 text-center">
            <i class="fas fa-file-upload mr-1"></i>Crear Nuevo Registro
        </h1>

        <form action="{{ route('registro.store') }}" method="POST" enctype="multipart/form-data" id="form">
            @csrf
            
            <!-- Información básica del registro -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mb-2">
                <!-- Número de Registro -->
                <div class="form-group">
                    <label class="form-label">Número de Registro *</label>
                    <input type="text" name="nro_registro" id="nro_registro" required
                        class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input"
                        placeholder="Ej: REG-2024-001"
                        value="{{ old('nro_registro') }}"
                        maxlength="20">
                    <div id="nro_registroError" class="error-message">El número de registro es requerido y debe tener entre 6 y 20 caracteres</div>
                    <div class="help-text">Mínimo 6 caracteres, máximo 20 caracteres</div>
                </div>

                <!-- Archivista (pre-seleccionado como usuario actual) -->
                <div class="form-group">
                    <label class="form-label">Archivista *</label>
                    <select name="archivista" id="archivista" required
                        class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input
                        {{ !(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor')) ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                        {{ !(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor')) ? 'disabled' : '' }}>
                        <option value="">Seleccione un archivista...</option>
                        @foreach($archivistas as $archivista)
                            <option value="{{ $archivista->cedula }}" 
                                {{ (old('archivista', auth()->user()->cedula ?? '') == $archivista->cedula) ? 'selected' : '' }}>
                                {{ $archivista->nombre }} {{ $archivista->apellido }} ({{ $archivista->cedula }})
                            </option>
                        @endforeach
                    </select>
                    <div id="archivistaError" class="error-message">Por favor seleccione un archivista</div>
                    <div class="help-text">Seleccione el archivista responsable</div>
                    
                    <!-- Mensaje informativo para usuarios no admin/editor -->
                    @if(!(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor')))
                        <div class="mt-1 text-sm text-blue-600 dark:text-blue-400">
                            <i class="fas fa-info-circle mr-1"></i>
                            Usted será asignado como el archivista responsable de este registro.
                        </div>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mb-2">
                <!-- Oficina con Select2 -->
                <div class="form-group">
                    <label class="form-label">Oficina *</label>
                    <select name="oficina" id="oficina" required
                        class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input select2-office">
                        <option value="">Seleccione una oficina...</option>
                        @foreach($oficinas as $oficina)
                            <option value="{{ $oficina->id }}" {{ old('oficina') == $oficina->id ? 'selected' : '' }}>
                                {{ $oficina->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <div id="oficinaError" class="error-message">Por favor seleccione una oficina</div>
                    <div class="help-text">Seleccione la oficina correspondiente</div>
                </div>

                <!-- Tipo -->
                <div class="form-group">
                    <label class="form-label">Tipo *</label>
                    <select name="tipo" id="tipo" required
                        class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input">
                        <option value="">Seleccione un tipo...</option>
                        @foreach($tipos as $tipo)
                            <option value="{{ $tipo->id }}" {{ old('tipo') == $tipo->id ? 'selected' : '' }}>
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                    <div id="tipoError" class="error-message">Por favor seleccione un tipo</div>
                    <div class="help-text">Seleccione el tipo de registro</div>
                </div>
            </div>

            <!-- Descripción -->
            <div class="form-group mb-2">
                <label class="form-label">Descripción *</label>
                <textarea name="descripcion" id="descripcion" required rows="2"
                    class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input small-textarea"
                    placeholder="Ingrese una descripción detallada del registro...">{{ old('descripcion') }}</textarea>
                <div id="descripcionError" class="error-message">La descripción es requerida</div>
                <div class="help-text">Describa el contenido del registro</div>
            </div>

            <!-- observacion -->
            <div class="form-group mb-2">
                <label class="form-label">Observación *</label>
                <textarea name="observacion" id="observacion" required rows="2"
                    class="w-full border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-1 focus:ring-blue-500 focus:outline-none px-1 py-0.5 small-input small-textarea"
                    placeholder="Ingrese una Observación detallada del registro...">{{ old('observacion') }}</textarea>
                <div id="observacionError" class="error-message">La Observación es requerida</div>
                <div class="help-text">Describa el contenido del registro</div>
            </div>

            <!-- Subida de archivos -->
            <div class="form-group mb-2">
                <label class="form-label">Archivos Adjuntos</label>
                
                <div class="file-upload-container relative" id="dropZone">
                    <div class="upload-icon">
                        <i class="fas fa-cloud-upload-alt"></i>
                    </div>
                    <h3 class="text-xs font-semibold text-gray-700 dark:text-gray-300">Arrastra y suelta archivos aquí</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">o</p>
                    
                    <input type="file" name="archivos[]" id="archivos" 
                        class="file-input-hidden" multiple 
                        accept="*/*">
                    
                    <button type="button" id="selectFilesBtn" 
                        class="btn-primary small-btn relative">
                        <i class="fas fa-folder-open mr-1"></i>Seleccionar Archivos
                        <span id="fileCount" class="file-count" style="display: none;">0</span>
                    </button>
                    
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        Puede seleccionar múltiples archivos de cualquier tipo
                    </p>
                </div>

                <div class="file-list" id="fileList">
                    <!-- Los archivos seleccionados se mostrarán aquí -->
                </div>

                <div id="archivosError" class="error-message"></div>
                <div class="help-text">Formatos permitidos: cualquier tipo de archivo. No hay límite de tamaño.</div>
            </div>

            <div class="flex gap-1">
                <button type="submit" id="submitBtn"
                    class="flex-1 bg-gradient-to-r from-blue-500 to-blue-700 text-white py-1 rounded-md font-bold text-xs hover:from-blue-600 hover:to-blue-800 transition-all small-btn">
                    <i class="fas fa-save mr-1"></i>Crear Registro
                </button>
                
                <a href="{{ route('registro.index') }}"
                    class="flex items-center justify-center bg-gradient-to-r from-gray-500 to-gray-700 text-white py-1 px-2 rounded-md font-bold text-xs hover:from-gray-600 hover:to-gray-800 transition-all small-btn">
                    <i class="fas fa-times mr-1"></i>Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Incluir jQuery primero -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Luego Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Incluir SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Variables globales
let selectedFiles = [];

// Función para validar número de registro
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

// Función para remover archivos
function removeFile(removeButton) {
    const fileItem = removeButton.closest('.file-item');
    const fileName = fileItem.dataset.name;
    const fileSize = parseInt(fileItem.dataset.size);
    const fileLastModified = parseInt(fileItem.dataset.lastModified);
    
    // Remover el archivo del array
    selectedFiles = selectedFiles.filter(file => 
        !(file.name === fileName && file.size === fileSize && file.lastModified === fileLastModified)
    );
    
    // Remover el elemento de la lista visual
    fileItem.remove();
    
    // Actualizar el input y contador
    updateFileInput();
    updateFileCount();
}

// Formatear el tamaño del archivo
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Actualizar el input de archivos con los archivos seleccionados
function updateFileInput() {
    // Crear un nuevo DataTransfer
    const dataTransfer = new DataTransfer();
    
    // Añadir todos los archivos seleccionados
    selectedFiles.forEach(file => {
        dataTransfer.items.add(file);
    });
    
    // Asignar los archivos al input
    document.getElementById('archivos').files = dataTransfer.files;
    
    // Mostrar u ocultar la lista según si hay archivos
    const fileList = document.getElementById('fileList');
    if (selectedFiles.length > 0) {
        fileList.style.display = 'block';
    } else {
        fileList.style.display = 'none';
    }
}

// Actualizar el contador de archivos
function updateFileCount() {
    const fileCount = document.getElementById('fileCount');
    if (selectedFiles.length > 0) {
        fileCount.textContent = selectedFiles.length;
        fileCount.style.display = 'flex';
    } else {
        fileCount.style.display = 'none';
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar Select2 para el campo de oficina
    $('.select2-office').select2({
        placeholder: "Seleccione una oficina...",
        allowClear: false,
        width: '100%',
        dropdownParent: $('.max-w-2xl'),
        language: {
            noResults: function() {
                return "No se encontraron resultados";
            },
            searching: function() {
                return "Buscando...";
            }
        }
    });
    
    const form = document.getElementById('form');
    const fileInput = document.getElementById('archivos');
    const fileList = document.getElementById('fileList');
    const dropZone = document.getElementById('dropZone');
    const submitBtn = document.getElementById('submitBtn');
    const selectFilesBtn = document.getElementById('selectFilesBtn');

    // Configurar evento para el botón de selección de archivos
    selectFilesBtn.addEventListener('click', function() {
        fileInput.click();
    });

    // Validación en tiempo real del número de registro
    document.getElementById('nro_registro').addEventListener('input', function(e) {
        validarNroRegistro(e.target);
    });

    // Configurar la zona de drop
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });

    function highlight() {
        dropZone.classList.add('drag-over');
    }

    function unhighlight() {
        dropZone.classList.remove('drag-over');
    }

    // Manejar el drop de archivos
    dropZone.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        handleFiles(files);
    }

    // Manejar la selección de archivos a través del input
    fileInput.addEventListener('change', function() {
        handleFiles(this.files);
    });

    // Función para manejar los archivos seleccionados
    function handleFiles(files) {
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            
            // Verificar si el archivo ya fue seleccionado
            if (!selectedFiles.some(f => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified)) {
                selectedFiles.push(file);
                addFileToList(file);
            }
        }
        updateFileInput();
        updateFileCount();
    }

    // Añadir archivo a la lista visual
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
            <div class="file-remove" onclick="removeFile(this)">
                <i class="fas fa-times"></i>
            </div>
        `;
        
        fileList.appendChild(fileItem);
    }

    // Validación antes de enviar el formulario
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Validar campos requeridos
        const requiredFields = [
            'nro_registro', 'archivista', 'oficina', 'tipo', 'descripcion'
        ];
        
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
        
        // Validación específica para número de registro
        const nroRegistroInput = document.getElementById('nro_registro');
        const nroRegistroValue = nroRegistroInput.value.trim();
        if (nroRegistroValue.length < 6 || nroRegistroValue.length > 20) {
            nroRegistroInput.classList.add('input-error');
            document.getElementById('nro_registroError').style.display = 'block';
            document.getElementById('nro_registroError').textContent = 'El número de registro debe tener entre 6 y 20 caracteres';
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
            
            // Desplazarse al primer error
            const firstError = form.querySelector('.input-error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } else {
            // Mostrar loading al enviar
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Creando registro...';
            
            // Asegurarse de que los archivos estén actualizados
            updateFileInput();
        }
    });

    // Mostrar errores del servidor si existen
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Errores de validación',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            timer: 5000
        });
    @endif
    
    // Inicializar ocultando la lista de archivos
    fileList.style.display = 'none';
    updateFileCount();
});

// Prevenir que el formulario se envíe con Enter en campos de texto
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
        e.preventDefault();
    }
});
</script>
@endsection