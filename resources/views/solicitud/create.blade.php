@extends('layouts.app')

@section('content')
<style>
    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #374151;
        font-size: 0.875rem;
    }

    .dark .form-label {
        color: #e5e7eb;
    }

    .border-none {
        border: none
    }

    .btn-cedula {
        background-color: #3b82f6;
        color: white;
        padding: 0.5rem 1rem;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .btn-cedula:hover {
        background-color: #2563eb;
    }

    .btn-reset {
        background-color: #ef4444;
        color: white;
        padding: 0.5rem 1rem;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .btn-reset:hover {
        background-color: #dc2626;
    }

    #imagePreview {
        position: relative;
        max-width: 100%;
        max-height: 200px;
    }

    #previewImage {
        display: block;
        max-width: 100%;
        max-height: 200px;
        object-fit: contain;
    }
    
    .error-message {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 0.25rem;
        display: none;
    }
    
    .input-error {
        border-color: #ef4444 !important;
    }
    
    .btn-remove-image {
        position: absolute;
        top: 5px;
        right: 5px;
        background-color: rgba(239, 68, 68, 0.8);
        color: white;
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    
    .btn-remove-image:hover {
        background-color: rgba(220, 38, 38, 0.9);
    }
    
    .help-text {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }
    
    .dark .help-text {
        color: #9ca3af;
    }
</style>

<div class="py-12 flex justify-center p-3">
    <div class="max-w-2xl w-full bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-visible p-6 relative">
        <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 text-center">
            <i class="fas fa-folder-plus mr-2"></i>Hacer solicitud
        </h1>

        <form action="{{ route('solicitud.store') }}" method="POST" enctype="multipart/form-data" id="form">
            @csrf
            <div class="form-group flex justify-center">
                <div style="width: 50%;">
                    <label class="form-label">Foto de la cédula de identidad</label>
                    <div class="w-full py-6 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-300 dark:border-gray-600 gap-2 grid border-dashed transition-colors duration-300"
                        id="dropArea">
                        <div id="imagePreviewContainer" class="grid place-items-center cursor-pointer">
                            <div id="imagePreview" class="hidden rounded-lg overflow-hidden w-1/3 mx-auto relative">
                                <img id="previewImage" src="#" alt="Preview" class="w-full h-auto object-cover">
                                <button type="button" id="btnRemoveImage" class="btn-remove-image">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div id="uploadPlaceholder" class="grid gap-1 mt-4">
                                <i class="fas fa-file-upload mx-auto text-3xl text-gray-400"></i>
                                <h2 class="text-center text-gray-400 text-xs">PNG, JPG O JPEG</h2>
                            </div>
                        </div>
                        <div class="grid gap-1">
                            <h4 id="dragDropText" class="text-center text-gray-900 dark:text-gray-200 text-sm">Arrastra y suelta o</h4>
                            <div class="flex items-center justify-center">
                                <label>
                                    <input type="file" id="fileInput" name="photo" hidden accept="image/*" required />
                                    <div id="buttonImage"
                                        class="p-2 flex w-38 h-9 px-4 flex-col bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-xl shadow text-xs font-semibold leading-4 items-center justify-center cursor-pointer focus:outline-none">
                                        Escoge un archivo</div>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div id="photoError" class="error-message">Por favor seleccione una imagen válida (PNG, JPG, JPEG)</div>
                    <div class="help-text">Suba una foto clara de su cédula de identidad</div>
                </div>
            </div>
            
            <!-- Grupo Cédula con botones -->
            <div class="form-group grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                <div>
                    <label class="form-label">Nacionalidad</label>
                    <select name="nac" id="nac" required
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                        <option value="V">Venezolano (V)</option>
                        <option value="E">Extranjero (E)</option>
                    </select>
                    <div class="help-text">Seleccione su nacionalidad</div>
                </div>
                <div>
                    <label class="form-label">Cédula</label>
                    <div class="flex items-stretch rounded-lg overflow-hidden border border-gray-300 dark:border-gray-600 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-blue-500">
                        <input type="text" name="cedula" id="cedula" required
                            class="flex-1 bg-white dark:bg-gray-700 dark:text-white focus:outline-none px-3 py-2 text-sm border-none"
                            placeholder="Ej: 12345678"
                            maxlength="8">
                        <button type="button" id="btnSearchCedula" class="hidden btn-cedula px-4">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                    <div id="cedulaError" class="error-message">La cédula debe contener solo números (máximo 8 dígitos)</div>
                    <div class="help-text">Ingrese su número de cédula sin puntos ni comas</div>
                </div>
            </div>

            <!-- Grupo Nombre y Apellido -->
            <div class="form-group grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nombre</label>
                    <div class="relative">
                        <input type="text" name="nombre" id="nombre" required
                            class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm"
                            placeholder="Ej: María">
                        <div id="nombreError" class="error-message">El nombre solo puede contener letras y espacios</div>
                        <div class="help-text">Ingrese su nombre completo</div>
                    </div>
                </div>
                <div>
                    <label class="form-label">Apellido</label>
                    <div class="relative">
                        <input type="text" name="apellido" id="apellido" required
                            class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm"
                            placeholder="Ej: Pérez">
                        <div id="apellidoError" class="error-message">El apellido solo puede contener letras y espacios</div>
                        <div class="help-text">Ingrese su apellido completo</div>
                    </div>
                </div>
            </div>

            <!-- Grupo Género y Fecha de Nacimiento -->
            <div class="form-group grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Género</label>
                    <select name="gender" id="gender" required
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                        <option value="">Seleccione...</option>
                        <option value="M">Masculino</option>
                        <option value="F">Femenino</option>
                        <option value="Otro">Otro</option>
                    </select>
                    <div id="genderError" class="error-message">Por favor seleccione su género</div>
                    <div class="help-text">Seleccione su género</div>
                </div>
                <div>
                    <label class="form-label">Fecha de Nacimiento</label>
                    <input type="date" name="fecnac" id="fecnac" required
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm"
                        max="{{ date('Y-m-d') }}">
                    <div id="fecnacError" class="error-message">La fecha de nacimiento no puede ser mayor a hoy</div>
                    <div class="help-text">Seleccione su fecha de nacimiento</div>
                </div>
            </div>

            <button type="submit" id="submitBtn"
                class="w-full bg-gradient-to-r from-blue-500 to-blue-700 text-white py-4 rounded-xl font-bold text-lg hover:from-blue-600 hover:to-blue-800 transition-all">
                Crear Cliente
            </button>
        </form>
    </div>
</div>

<!-- Botón flotante de regreso -->
<a href="{{ route('solicitud.index') }}"
    class="fixed bottom-5 inferior right-5 bg-red-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-xl hover:bg-red-600 transition-all">
    <i class="fas fa-reply text-3xl"></i>
</a>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Expresiones regulares para validación
        const regex = {
            cedula: /^[123456789]{1,8}$/,
            nombre: /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/,
            apellido: /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/,
        };

        // Elementos del formulario
        const form = document.getElementById('form');
        const cedulaInput = document.getElementById('cedula');
        const nombreInput = document.getElementById('nombre');
        const apellidoInput = document.getElementById('apellido');
        const genderInput = document.getElementById('gender');
        const fecnacInput = document.getElementById('fecnac');
        const fileInput = document.getElementById('fileInput');
        const submitBtn = document.getElementById('submitBtn');

        // Elementos de error
        const cedulaError = document.getElementById('cedulaError');
        const nombreError = document.getElementById('nombreError');
        const apellidoError = document.getElementById('apellidoError');
        const genderError = document.getElementById('genderError');
        const fecnacError = document.getElementById('fecnacError');
        const photoError = document.getElementById('photoError');

        // Validación de cédula (solo números, máximo 8 dígitos)
        if (cedulaInput) {
            // Validar antes de que se inserte el carácter
            cedulaInput.addEventListener('beforeinput', function(e) {
                // Si es una inserción (no borrado, ni pegado, etc.)
                if (e.inputType === 'insertText') {
                    const newChar = e.data; // Carácter que se intenta insertar
                    const currentValue = e.target.value;
                    const newValue = currentValue.slice(0, e.target.selectionStart) + newChar + currentValue.slice(e.target.selectionEnd);
                    
                    // Si el nuevo valor no cumple la regex, cancelar la acción
                    if (!regex.cedula.test(newValue)) {
                        e.preventDefault();
                        cedulaInput.classList.add('input-error');
                        cedulaError.style.display = 'block';
                    } else {
                        cedulaInput.classList.remove('input-error');
                        cedulaError.style.display = 'none';
                    }
                }
            });

            // Limitar a 8 caracteres (usando 'input')
            cedulaInput.addEventListener('input', function(e) {
                if (e.target.value.length > 8) {
                    e.target.value = e.target.value.slice(0, 8);
                }
            });

            // Prevenir pegar texto no válido
            cedulaInput.addEventListener('paste', function(e) {
                const pasteData = e.clipboardData.getData('text');
                if (!regex.cedula.test(e.target.value + pasteData)) {
                    e.preventDefault();
                    cedulaInput.classList.add('input-error');
                    cedulaError.style.display = 'block';
                }
            });
        }

        // Validación de nombre (solo letras y espacios)
        if (nombreInput) {
            nombreInput.addEventListener('input', function(e) {
                if (!regex.nombre.test(e.target.value)) {
                    nombreInput.classList.add('input-error');
                    nombreError.style.display = 'block';
                } else {
                    nombreInput.classList.remove('input-error');
                    nombreError.style.display = 'none';
                }
            });
        }

        // Validación de apellido (solo letras y espacios)
        if (apellidoInput) {
            apellidoInput.addEventListener('input', function(e) {
                if (!regex.apellido.test(e.target.value)) {
                    apellidoInput.classList.add('input-error');
                    apellidoError.style.display = 'block';
                } else {
                    apellidoInput.classList.remove('input-error');
                    apellidoError.style.display = 'none';
                }
            });
        }

        // Validación de género (selección requerida)
        if (genderInput) {
            genderInput.addEventListener('change', function(e) {
                if (!e.target.value) {
                    genderInput.classList.add('input-error');
                    genderError.style.display = 'block';
                } else {
                    genderInput.classList.remove('input-error');
                    genderError.style.display = 'none';
                }
            });
        }

        // Validación de fecha de nacimiento (no mayor a hoy)
        if (fecnacInput) {
            fecnacInput.addEventListener('change', function(e) {
                const selectedDate = new Date(e.target.value);
                const today = new Date();
                
                if (selectedDate > today) {
                    fecnacInput.classList.add('input-error');
                    fecnacError.style.display = 'block';
                } else {
                    fecnacInput.classList.remove('input-error');
                    fecnacError.style.display = 'none';
                }
            });
        }

        // input file imágenes
        const imagePreview = document.getElementById('imagePreview');
        const previewImage = document.getElementById('previewImage');
        const uploadPlaceholder = document.getElementById('uploadPlaceholder');
        const dragDropText = document.getElementById('dragDropText');
        const dropArea = document.getElementById('dropArea');
        const buttonImage = document.getElementById('buttonImage');
        const btnRemoveImage = document.getElementById('btnRemoveImage');

        // Verifica que los elementos existan antes de agregar event listeners
        if (fileInput && imagePreview && previewImage && uploadPlaceholder && dragDropText && dropArea && buttonImage && btnRemoveImage) {
            fileInput.addEventListener('change', handleFileSelect);

            dropArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropArea.classList.add('border-blue-500', 'bg-blue-50');
            });

            dropArea.addEventListener('dragleave', () => {
                dropArea.classList.remove('border-blue-500', 'bg-blue-50');
            });

            dropArea.addEventListener('drop', (e) => {
                e.preventDefault();
                dropArea.classList.remove('border-blue-500', 'bg-blue-50');
                
                if (e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    handleFileSelect({ target: fileInput });
                }
            });

            btnRemoveImage.addEventListener('click', resetPreview);

            function handleFileSelect(event) {
                const file = event.target.files[0];
                
                if (file && file.type.match('image.*')) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        imagePreview.classList.remove('hidden');
                        uploadPlaceholder.classList.add('hidden');
                        dragDropText.classList.add('hidden');
                        buttonImage.classList.add('hidden');
                        photoError.style.display = 'none';
                    };
                    
                    reader.readAsDataURL(file);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Archivo no válido',
                        text: 'Por favor selecciona una imagen (PNG, JPG, JPEG)',
                        timer: 3000
                    });
                    resetPreview();
                }
            }

            function resetPreview() {
                fileInput.value = '';
                previewImage.src = '#';
                imagePreview.classList.add('hidden');
                uploadPlaceholder.classList.remove('hidden');
                dragDropText.classList.remove('hidden');
                buttonImage.classList.remove('hidden');
            }
        }

        // Validación antes de enviar el formulario
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validar cédula
            if (!regex.cedula.test(cedulaInput.value)) {
                cedulaInput.classList.add('input-error');
                cedulaError.style.display = 'block';
                isValid = false;
            }
            
            // Validar nombre
            if (!regex.nombre.test(nombreInput.value)) {
                nombreInput.classList.add('input-error');
                nombreError.style.display = 'block';
                isValid = false;
            }
            
            // Validar apellido
            if (!regex.apellido.test(apellidoInput.value)) {
                apellidoInput.classList.add('input-error');
                apellidoError.style.display = 'block';
                isValid = false;
            }
            
            // Validar género
            if (!genderInput.value) {
                genderInput.classList.add('input-error');
                genderError.style.display = 'block';
                isValid = false;
            }
            
            // Validar fecha de nacimiento
            const selectedDate = new Date(fecnacInput.value);
            const today = new Date();
            if (selectedDate > today) {
                fecnacInput.classList.add('input-error');
                fecnacError.style.display = 'block';
                isValid = false;
            }
            
            // Validar foto
            if (!fileInput.files || !fileInput.files[0]) {
                photoError.style.display = 'block';
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Error en el formulario',
                    text: 'Por favor complete todos los campos correctamente',
                    timer: 3000
                });
                
                // Desplazarse al primer error
                const firstError = form.querySelector('.input-error');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    });
</script>
@endsection