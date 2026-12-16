@extends('layouts.app')

@section('content')
<style>
    /* Estilos para validación */
    .error-message {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 0.25rem;
        display: none;
    }
    
    .input-error {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 1px #ef4444 !important;
    }

    /* Estilos para la zona de drop */
    .file-upload-dropzone {
        border: 2px dashed #cbd5e1;
        transition: all 0.2s ease-in-out;
    }

    .dark .file-upload-dropzone {
        border-color: #4b5563;
    }

    .file-upload-dropzone:hover {
        border-color: #3b82f6;
    }

    .file-upload-dropzone.drag-over {
        border-color: #2563eb;
        background-color: rgba(59, 130, 246, 0.08);
    }

    .dark .file-upload-dropzone.drag-over {
        border-color: #60a5fa;
        background-color: rgba(59, 130, 246, 0.15);
    }

    .file-input-hidden {
        display: none;
    }

    /* Estilos para Select2 dentro de este formulario */
    .select2-container .select2-selection--single {
        height: 42px !important;
        padding: 0.4rem 0.75rem !important;
        font-size: 0.875rem !important;
        border-radius: 0.75rem !important;
        border: 1px solid #d1d5db !important;
        display: flex !important;
        align-items: center !important;
    }

    .dark .select2-container .select2-selection--single {
        border-color: #4b5563 !important;
        background-color: #374151 !important;
        color: #f3f4f6 !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        font-size: 0.875rem !important;
        line-height: 40px !important;
        padding-left: 0 !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 8px !important;
    }
</style>

<div class="py-6 sm:py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="formCard" class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700/80 transition-colors p-5 sm:p-7">
            
            <!-- Encabezado del Formulario -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-5 mb-6 border-b border-gray-200 dark:border-gray-700 gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                            Editar Registro <span class="text-blue-600 dark:text-blue-400">#{{ $registro->nro_registro }}</span>
                        </h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Modifique los datos del documento o gestione los archivos adjuntos
                        </p>
                    </div>
                </div>

                <a href="{{ route('registro.index') }}" 
                   class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 px-3.5 py-2 rounded-xl transition border border-gray-200 dark:border-gray-600 shadow-sm self-start sm:self-auto">
                    <i class="fas fa-arrow-left"></i> Volver a Lista
                </a>
            </div>

            <form action="{{ route('registro.update', $registro->id) }}" method="POST" enctype="multipart/form-data" id="form" class="space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Fila 1: Número de Registro y Archivista -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Número de Registro -->
                    <div>
                        <label for="nro_registro" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-hashtag text-gray-400 mr-1"></i> Número de Registro <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nro_registro" id="nro_registro" required
                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]"
                            placeholder="Ej: REG-2024-001"
                            value="{{ old('nro_registro', $registro->nro_registro) }}"
                            maxlength="20">
                        <div id="nro_registroError" class="error-message">El número de registro es requerido y debe tener entre 6 y 20 caracteres</div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Mínimo 6 caracteres, máximo 20 caracteres</p>
                    </div>

                    <!-- Archivista -->
                    <div>
                        <label for="archivista" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-user-shield text-gray-400 mr-1"></i> Archivista Responsable <span class="text-red-500">*</span>
                        </label>
                        <select name="archivista" id="archivista" required
                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]
                            {{ !(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor')) ? 'bg-gray-100 cursor-not-allowed opacity-80' : '' }}"
                            {{ !(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor')) ? 'disabled' : '' }}>
                            <option value="">Seleccione un archivista...</option>
                            @foreach($archivistas as $archivista)
                                <option value="{{ $archivista->cedula }}" 
                                    {{ (old('archivista', $registro->personal->cedula ?? '') == $archivista->cedula) ? 'selected' : '' }}>
                                    {{ $archivista->nombre }} {{ $archivista->apellido }} ({{ $archivista->cedula }})
                                </option>
                            @endforeach
                        </select>
                        <div id="archivistaError" class="error-message">Por favor seleccione un archivista</div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Seleccione el archivista responsable</p>
                    </div>
                </div>

                <!-- Fila 2: Oficina y Tipo -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Oficina con Select2 -->
                    <div>
                        <label for="oficina" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-building text-gray-400 mr-1"></i> Oficina Correspondiente <span class="text-red-500">*</span>
                        </label>
                        <select name="oficina" id="oficina" required
                            class="w-full text-sm rounded-xl select2-office">
                            <option value="">Seleccione una oficina...</option>
                            @foreach($oficinas as $oficina)
                                <option value="{{ $oficina->id }}" {{ old('oficina', $registro->oficina_id) == $oficina->id ? 'selected' : '' }}>
                                    {{ $oficina->nombre }}
                                </option>
                            @endforeach
                        </select>
                        <div id="oficinaError" class="error-message">Por favor seleccione una oficina</div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Oficina remitente o destinataria del documento</p>
                    </div>

                    <!-- Tipo -->
                    <div>
                        <label for="tipo" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-tag text-gray-400 mr-1"></i> Tipo de Archivo <span class="text-red-500">*</span>
                        </label>
                        <select name="tipo" id="tipo" required
                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                            <option value="">Seleccione un tipo...</option>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}" {{ old('tipo', $registro->tipo_id) == $tipo->id ? 'selected' : '' }}>
                                    {{ $tipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        <div id="tipoError" class="error-message">Por favor seleccione un tipo</div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Clasificación temática del documento</p>
                    </div>
                </div>

                <!-- Fila 3: Descripción y Observación lado a lado -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Descripción -->
                    <div>
                        <label for="descripcion" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-align-left text-gray-400 mr-1"></i> Descripción del Registro <span class="text-red-500">*</span>
                        </label>
                        <textarea name="descripcion" id="descripcion" required rows="3"
                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm"
                            placeholder="Ingrese una descripción detallada del registro...">{{ old('descripcion', $registro->descripcion) }}</textarea>
                        <div id="descripcionError" class="error-message">La descripción es requerida</div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Describa brevemente el asunto o contenido</p>
                    </div>

                    <!-- Observación -->
                    <div>
                        <label for="observacion" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-sticky-note text-gray-400 mr-1"></i> Observación <span class="text-red-500">*</span>
                        </label>
                        <textarea name="observacion" id="observacion" required rows="3"
                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm"
                            placeholder="Ingrese una observación detallada del registro...">{{ old('observacion', $registro->observacion) }}</textarea>
                        <div id="observacionError" class="error-message">La observación es requerida</div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Detalles adicionales, número de folios, etc.</p>
                    </div>
                </div>

                <!-- Archivos Actuales Existentes -->
                @if($registro->archivos->isNotEmpty())
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-folder text-blue-500 mr-1"></i> Archivos Actuales Adjuntos ({{ $registro->archivos->count() }})
                    </label>
                    <div class="space-y-2 max-h-48 overflow-y-auto" id="existingFileList">
                        @foreach($registro->archivos as $archivo)
                            <div class="file-item-card flex items-center justify-between p-2.5 rounded-xl bg-gray-50 dark:bg-gray-700/60 border border-gray-200 dark:border-gray-600 shadow-sm transition" id="existing-file-{{ $archivo->id }}">
                                <div class="flex items-center gap-2.5 min-w-0 flex-1 pr-3">
                                    <span class="text-lg flex-shrink-0">
                                        @php
                                            $ext = strtolower(pathinfo($archivo->nombre_original, PATHINFO_EXTENSION));
                                        @endphp
                                        @if(in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                                            <i class="fas fa-file-image text-blue-500"></i>
                                        @elseif($ext === 'pdf')
                                            <i class="fas fa-file-pdf text-red-500"></i>
                                        @elseif(in_array($ext, ['xls', 'xlsx', 'csv']))
                                            <i class="fas fa-file-excel text-emerald-500"></i>
                                        @elseif(in_array($ext, ['doc', 'docx']))
                                            <i class="fas fa-file-word text-blue-600"></i>
                                        @else
                                            <i class="fas fa-file text-gray-500"></i>
                                        @endif
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md font-mono text-[11px] font-bold bg-indigo-100 dark:bg-indigo-900/60 text-indigo-800 dark:text-indigo-200 border border-indigo-200 dark:border-indigo-700 flex-shrink-0">
                                                ID #{{ $archivo->id }}
                                            </span>
                                            <a href="{{ route('registro.downloadArchivo', $archivo->id) }}" 
                                               class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline truncate block" 
                                               target="_blank" 
                                               title="{{ $archivo->nombre_original }}">
                                                {{ $archivo->nombre_original }}
                                            </a>
                                        </div>
                                        <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                                            Subido el: {{ $archivo->fecha_registro_formateada }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 self-end sm:self-auto">
                                    <div class="flex items-center gap-1.5 bg-white dark:bg-gray-800 px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-600 shadow-sm">
                                        <label class="text-[10px] uppercase font-bold text-gray-500 dark:text-gray-400 whitespace-nowrap">
                                            <i class="fas fa-calendar-alt text-blue-500 mr-0.5"></i> Fecha Doc:
                                        </label>
                                        <input type="date" name="fechas_existentes[{{ $archivo->id }}]" 
                                               value="{{ $archivo->fecha_documento ? $archivo->fecha_documento->format('Y-m-d') : ($archivo->created_at ? $archivo->created_at->format('Y-m-d') : '') }}" 
                                               class="text-xs bg-transparent text-gray-800 dark:text-gray-200 focus:outline-none cursor-pointer"
                                               title="Fecha de creación o emisión de este documento específico">
                                    </div>
                                    <button type="button" 
                                            class="text-gray-400 hover:text-red-500 dark:hover:text-red-400 p-1.5 rounded-lg hover:bg-red-50 dark:hover:bg-red-950/40 transition" 
                                            onclick="removeExistingFile(this, {{ $archivo->id }})" 
                                            title="Eliminar este archivo">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Añadir Nuevos Archivos / Dropzone Moderna -->
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-plus-circle text-gray-400 mr-1"></i> Añadir Nuevos Archivos
                    </label>
                    
                    <div class="file-upload-dropzone bg-gray-50/70 dark:bg-gray-700/30 rounded-2xl p-4 sm:p-5 text-center cursor-pointer relative" id="dropZone">
                        <div class="w-10 h-10 mx-auto mb-2 rounded-full bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 flex items-center justify-center text-lg shadow-sm">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        
                        <h3 class="text-xs sm:text-sm font-semibold text-gray-800 dark:text-gray-200">
                            Arrastra y suelta tus archivos aquí
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 mb-2.5">
                            o haz clic en el botón para explorar en tu equipo
                        </p>
                        
                        <input type="file" name="archivos[]" id="archivos" 
                            class="file-input-hidden" multiple 
                            accept="*/*">
                        
                        <button type="button" id="selectFilesBtn" 
                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-semibold shadow-sm hover:shadow transition">
                            <i class="fas fa-folder-open"></i> Explorar Archivos
                            <span id="fileCount" class="bg-blue-800 text-white rounded-full px-2 py-0.5 text-xs font-bold" style="display: none;">0</span>
                        </button>
                        
                        <p class="text-[11px] text-gray-400 dark:text-gray-500 mt-2">
                            Puede adjuntar archivos adicionales de cualquier tipo
                        </p>
                    </div>

                    <!-- Lista de NUEVOS archivos seleccionados -->
                    <div class="mt-3 space-y-2 max-h-48 overflow-y-auto" id="fileList"></div>

                    <div id="archivosError" class="error-message"></div>
                </div>

                <!-- Contenedor para IDs de archivos existentes a eliminar -->
                <div id="deletedFilesContainer"></div>

                <!-- Botones de Acción -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('registro.index') }}"
                       class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium text-sm transition flex items-center justify-center gap-2 shadow-sm">
                        <i class="fas fa-times text-xs"></i> Cancelar
                    </a>
                    <button type="submit" id="submitBtn"
                            class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm transition flex items-center justify-center gap-2 shadow-sm hover:shadow">
                        <i class="fas fa-save text-xs"></i> Actualizar Registro
                    </button>
                </div>
            </form>
        </div>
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
let filesToDelete = [];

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

function removeExistingFile(button, fileId) {
    if (!filesToDelete.includes(fileId)) {
        filesToDelete.push(fileId);
    }
    const fileItem = button.closest('.file-item-card');
    fileItem.style.display = 'none';
}

function removeFile(removeButton) {
    const fileItem = removeButton.closest('.file-item-card');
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

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function getFileIcon(fileName) {
    const ext = fileName.split('.').pop().toLowerCase();
    if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
        return '<i class="fas fa-file-image text-blue-500"></i>';
    } else if (ext === 'pdf') {
        return '<i class="fas fa-file-pdf text-red-500"></i>';
    } else if (['xls', 'xlsx', 'csv'].includes(ext)) {
        return '<i class="fas fa-file-excel text-emerald-500"></i>';
    } else if (['doc', 'docx'].includes(ext)) {
        return '<i class="fas fa-file-word text-blue-600"></i>';
    }
    return '<i class="fas fa-file text-gray-500"></i>';
}

function updateFileInput() {
    const dataTransfer = new DataTransfer();
    selectedFiles.forEach(file => {
        dataTransfer.items.add(file);
    });
    document.getElementById('archivos').files = dataTransfer.files;
    const fileList = document.getElementById('fileList');
    fileList.style.display = selectedFiles.length > 0 ? 'block' : 'none';
}

function updateFileCount() {
    const fileCount = document.getElementById('fileCount');
    if (selectedFiles.length > 0) {
        fileCount.textContent = selectedFiles.length;
        fileCount.style.display = 'inline-block';
    } else {
        fileCount.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    $('.select2-office').select2({
        placeholder: "Seleccione una oficina...",
        allowClear: false,
        width: '100%',
        dropdownParent: $('#formCard'),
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

    selectFilesBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        fileInput.click();
    });

    dropZone.addEventListener('click', function(e) {
        if (e.target !== selectFilesBtn && !selectFilesBtn.contains(e.target)) {
            fileInput.click();
        }
    });

    document.getElementById('nro_registro').addEventListener('input', (e) => validarNroRegistro(e.target));
    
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
    dropZone.addEventListener('drop', function(e) {
        handleFiles(e.dataTransfer.files);
    }, false);
    fileInput.addEventListener('change', function() {
        handleFiles(this.files);
    });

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

    function addFileToList(file) {
        const fileItem = document.createElement('div');
        fileItem.className = 'file-item-card flex flex-col sm:flex-row sm:items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-gray-700/60 border border-gray-200 dark:border-gray-600 shadow-sm gap-2';
        fileItem.dataset.name = file.name;
        fileItem.dataset.size = file.size;
        fileItem.dataset.lastModified = file.lastModified;
        const fileSize = formatFileSize(file.size);
        const icon = getFileIcon(file.name);
        const hoy = new Date().toISOString().split('T')[0];
        
        fileItem.innerHTML = `
            <div class="flex items-center gap-2.5 min-w-0 flex-1 pr-2">
                <span class="text-xl flex-shrink-0">${icon}</span>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-gray-800 dark:text-gray-200 truncate" title="${file.name}">
                        ${file.name}
                    </p>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400">
                        ${fileSize} (Nuevo archivo)
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2 self-end sm:self-auto">
                <div class="flex items-center gap-1.5 bg-white dark:bg-gray-800 px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-600 shadow-sm">
                    <label class="text-[10px] uppercase font-bold text-gray-500 dark:text-gray-400 whitespace-nowrap">
                        <i class="fas fa-calendar-alt text-blue-500 mr-0.5"></i> Fecha Doc:
                    </label>
                    <input type="date" name="fechas_archivos[]" value="${hoy}" 
                           class="text-xs bg-transparent text-gray-800 dark:text-gray-200 focus:outline-none cursor-pointer"
                           title="Fecha de creación o emisión de este documento específico">
                </div>
                <button type="button" class="text-gray-400 hover:text-red-500 dark:hover:text-red-400 p-1.5 rounded-lg hover:bg-red-50 dark:hover:bg-red-950/40 transition" onclick="removeFile(this)" title="Quitar archivo">
                    <i class="fas fa-trash-alt text-xs"></i>
                </button>
            </div>
        `;
        fileList.appendChild(fileItem);
    }

    form.addEventListener('submit', function(e) {
        let isValid = true;
        const requiredFields = ['nro_registro', 'archivista', 'oficina', 'tipo', 'descripcion', 'observacion'];
        
        requiredFields.forEach(field => {
            const input = document.getElementById(field);
            const error = document.getElementById(field + 'Error');
            if (!input || !input.value.trim()) {
                if (input) input.classList.add('input-error');
                if (error) {
                    error.style.display = 'block';
                    error.textContent = 'Este campo es requerido';
                }
                isValid = false;
            } else {
                input.classList.remove('input-error');
                if (error) error.style.display = 'none';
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
            const deletedContainer = document.getElementById('deletedFilesContainer');
            deletedContainer.innerHTML = '';
            filesToDelete.forEach(id => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'archivos_eliminados[]';
                hiddenInput.value = id;
                deletedContainer.appendChild(hiddenInput);
            });

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Actualizando registro...';
            updateFileInput();
        }
    });

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Errores de validación',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            timer: 5000
        });
    @endif
    
    fileList.style.display = 'none';
    updateFileCount();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
        e.preventDefault();
    }
});
</script>
@endsection
