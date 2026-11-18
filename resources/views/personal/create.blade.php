@extends('layouts.app')

@section('content')
<!-- TomSelect CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
<style>
    .dark .ts-control {
        background-color: #374151 !important;
        border-color: #4b5563 !important;
        color: #f9fafb !important;
        border-radius: 0.75rem !important;
        min-height: 42px !important;
        padding: 0.5rem 0.75rem !important;
    }
    .ts-control {
        border-radius: 0.75rem !important;
        min-height: 42px !important;
        padding: 0.5rem 0.75rem !important;
        border-color: #d1d5db !important;
    }
    .dark .ts-dropdown {
        background-color: #1f2937 !important;
        border-color: #4b5563 !important;
        color: #f3f4f6 !important;
        border-radius: 0.75rem !important;
    }
    .dark .ts-dropdown .option {
        color: #e5e7eb !important;
    }
    .dark .ts-dropdown .active {
        background-color: #2563eb !important;
        color: #ffffff !important;
    }
</style>

<div class="py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700/80 transition-colors p-6 sm:p-8">
            
            <!-- Encabezado del Formulario -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-5 mb-6 border-b border-gray-200 dark:border-gray-700 gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                            Crear Nuevo Personal
                        </h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Registre los datos del personal o funcionario del sistema
                        </p>
                    </div>
                </div>

                <a href="{{ route('personal.index') }}" 
                   class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 px-3.5 py-2 rounded-xl transition border border-gray-200 dark:border-gray-600 shadow-sm self-start sm:self-auto">
                    <i class="fas fa-arrow-left"></i> Volver a Personal
                </a>
            </div>

            <form action="{{ route('personal.store') }}" method="POST" enctype="multipart/form-data" id="form" class="space-y-6">
                @csrf

                <!-- Foto de Perfil Uploader -->
                <div class="flex flex-col items-center justify-center pb-4 border-b border-gray-100 dark:border-gray-700/60">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        Foto de Perfil
                    </label>
                    
                    <div class="w-full max-w-xs py-5 px-4 bg-gray-50 dark:bg-gray-700/40 rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-600 hover:border-blue-500 dark:hover:border-blue-400 transition text-center cursor-pointer"
                         id="dropArea">
                        <div id="imagePreviewContainer" class="grid place-items-center cursor-pointer">
                            <div id="imagePreview" class="hidden rounded-full overflow-hidden w-24 h-24 mx-auto border-2 border-blue-500 shadow-md mb-2">
                                <img id="previewImage" src="#" alt="Preview" class="w-full h-full object-cover">
                            </div>
                            <div id="uploadPlaceholder" class="flex flex-col items-center gap-1.5 mb-2">
                                <div class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl">
                                    <i class="fas fa-camera"></i>
                                </div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Formatos: PNG, JPG, JPEG</span>
                            </div>
                        </div>

                        <div class="flex flex-col items-center gap-2">
                            <p id="dragDropText" class="text-xs text-gray-600 dark:text-gray-300">
                                Arrastra y suelta o
                            </p>
                            <label class="cursor-pointer">
                                <input type="file" id="fileInput" name="photo" hidden accept="image/*" />
                                <span id="buttonImage" class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-semibold shadow-sm transition">
                                    <i class="fas fa-image text-xs"></i> Seleccionar Foto
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Grupo Cédula y Rol -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Cédula con búsqueda -->
                    <div>
                        <label for="cedula" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-id-card text-gray-400 mr-1"></i> Cédula de Identidad <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center rounded-xl border border-gray-300 dark:border-gray-600 overflow-hidden shadow-sm focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-blue-500 bg-white dark:bg-gray-700">
                            <input type="text" name="cedula" id="cedula" required
                                   placeholder="Ingrese número de cédula..."
                                   class="flex-1 px-3.5 py-2.5 text-sm bg-transparent text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:outline-none h-[42px]">
                            
                            <button type="button" id="btnBuscar"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3.5 h-[42px] flex items-center justify-center transition"
                                    title="Buscar datos del ciudadano">
                                <i class="fas fa-search text-xs"></i>
                            </button>
                            <button type="button" id="btnReiniciar"
                                    class="bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 text-gray-700 dark:text-gray-200 px-3.5 h-[42px] flex items-center justify-center transition border-l border-gray-300 dark:border-gray-500"
                                    title="Limpiar y desbloquear campos">
                                <i class="fas fa-redo text-xs"></i>
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Haga clic en la lupa para autocompletar nombres</p>
                    </div>

                    <!-- Rol -->
                    <div>
                        <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-user-shield text-gray-400 mr-1"></i> Rol del Usuario <span class="text-red-500">*</span>
                        </label>
                        <select name="role" id="role"
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                            @foreach($roles as $role)
                                <option {{ $role->name == 'user'? 'selected' : '' }} value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Nivel de privilegios y accesos en el sistema</p>
                    </div>
                </div>

                <!-- Grupo Nombre y Apellido -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="nombre" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-user text-gray-400 mr-1"></i> Nombre <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nombre" id="nombre" required
                               placeholder="Nombre..."
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]"
                               readonly>
                    </div>
                    <div>
                        <label for="apellido" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-user text-gray-400 mr-1"></i> Apellido <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="apellido" id="apellido" required
                               placeholder="Apellido..."
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]"
                               readonly>
                    </div>
                </div>

                <!-- Grupo Género y Ubicación Física -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="gender" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-venus-mars text-gray-400 mr-1"></i> Género <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="gender" id="gender" required
                               placeholder="Género..."
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]"
                               readonly>
                    </div>

                    <div>
                        <label for="ubicacion" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-building text-gray-400 mr-1"></i> Ubicación Física / Oficina <span class="text-red-500">*</span>
                        </label>
                        <select id="ubicacion" name="ubicacion_fisica" required class="w-full">
                            <option value="">Seleccione una oficina</option>
                            @foreach($jobs as $job)
                                <option value="{{ $job->nombre }}">{{ $job->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Grupo Teléfono y Contacto de Emergencia -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="telefono" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-phone text-gray-400 mr-1"></i> Teléfono Principal
                        </label>
                        <input type="text" name="telefono" id="telefono"
                               placeholder="Ej: 0412-1234567"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>

                    <div>
                        <label for="contacto_emergencia" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-phone-alt text-gray-400 mr-1"></i> Contacto de Emergencia
                        </label>
                        <input type="text" name="contacto_emergencia" id="contacto_emergencia"
                               placeholder="Ej: 0414-7654321 (Familiar)"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('personal.index') }}"
                       class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium text-sm transition flex items-center justify-center gap-2 shadow-sm">
                        <i class="fas fa-times text-xs"></i> Cancelar
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm transition flex items-center justify-center gap-2 shadow-sm hover:shadow">
                        <i class="fas fa-save text-xs"></i> Guardar Personal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- TomSelect -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<script>
    // Lógica para el botón de buscar
    document.getElementById('btnBuscar').addEventListener('click', function() {
        let cedula = document.getElementById('cedula').value.trim();
        if (cedula) {
            fetch(`/buscar-cliente/${cedula}`)
                .then(response => response.json())
                .then(data => {
                    if (data) {
                        document.getElementById('nombre').value = data.nombre ?? "No encontrado";
                        document.getElementById('apellido').value = data.apellido ?? "No encontrado";
                        document.getElementById('gender').value = data.gender ?? "No encontrado";

                        document.getElementById('nombre').readOnly = true;
                        document.getElementById('apellido').readOnly = true;
                        document.getElementById('gender').readOnly = true;
                        document.getElementById('cedula').readOnly = true;
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Usuario no encontrado',
                            text: 'La cédula ingresada no corresponde a ningún usuario registrado en la base de datos.',
                            timer: 3000,
                            confirmButtonText: 'Aceptar'
                        });
                    }
                })
                .catch(error => console.error('Error:', error));
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Campo vacío',
                text: 'Por favor, ingrese un número de cédula para buscar.',
                timer: 3000,
                confirmButtonText: 'Aceptar'
            });
        }
    });

    // Lógica para el botón de reiniciar
    document.getElementById('btnReiniciar').addEventListener('click', function() {
        document.getElementById('cedula').value = '';
        document.getElementById('nombre').value = '';
        document.getElementById('apellido').value = '';
        document.getElementById('gender').value = '';
        document.getElementById('cedula').readOnly = false;
        document.getElementById('nombre').readOnly = false;
        document.getElementById('apellido').readOnly = false;
        document.getElementById('gender').readOnly = false;
    });

    // Configuración de Tom Select
    new TomSelect('#ubicacion', {
        placeholder: 'Seleccione una ubicación...',
        allowEmptyOption: false,
        create: false,
        onInitialize: function() {
            if (this.dropdown) this.dropdown.style.zIndex = '9999';
            if (this.wrapper) this.wrapper.style.zIndex = '9999';
        },
    });

    // Subida y vista previa de imagen
    const fileInput = document.getElementById('fileInput');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const dragDropText = document.getElementById('dragDropText');
    const dropArea = document.getElementById('dropArea');
    const buttonImage = document.getElementById('buttonImage');

    fileInput.addEventListener('change', handleFileSelect);
    imagePreviewContainer.addEventListener('click', () => fileInput.click());

    dropArea.addEventListener('dragover', handleDragOver);
    dropArea.addEventListener('dragleave', handleDragLeave);
    dropArea.addEventListener('drop', handleDrop);

    function handleFileSelect(event) {
        const file = event.target.files[0];
        processFile(file);
    }

    function handleDragOver(event) {
        event.preventDefault();
        dropArea.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-950/20');
    }

    function handleDragLeave(event) {
        event.preventDefault();
        dropArea.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-950/20');
    }

    function handleDrop(event) {
        event.preventDefault();
        dropArea.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-950/20');
        const file = event.dataTransfer.files[0];
        processFile(file);
    }

    function processFile(file) {
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                imagePreview.classList.remove('hidden');
                uploadPlaceholder.classList.add('hidden');
                dragDropText.classList.add('hidden');
                buttonImage.innerHTML = '<i class="fas fa-sync-alt text-xs"></i> Cambiar Foto';
            };
            reader.readAsDataURL(file);
        } else if (file) {
            Swal.fire({
                icon: 'warning',
                title: 'Formato no soportado',
                text: 'Por favor selecciona un archivo de imagen (PNG, JPG o JPEG).'
            });
            fileInput.value = '';
            resetPreview();
        }
    }

    function resetPreview() {
        previewImage.src = '#';
        imagePreview.classList.add('hidden');
        uploadPlaceholder.classList.remove('hidden');
        dragDropText.classList.remove('hidden');
    }

    const cedulaInput = document.getElementById('cedula');
    cedulaInput.addEventListener("keypress", function(e) {
        validarKeyPress(/^[0-9\b]*$/, e, this, 8);
    });

    function validarKeyPress(er, e, input, max = null) {
        const key = e.keyCode || e.which;
        const tecla = String.fromCharCode(key);
        const a = er.test(tecla);
        if (!a || (max !== null && input.value.length >= max)) {
            e.preventDefault();
        }
    }
</script>
@endsection
