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

    .dark .ts-control {
        background-color: #374151 !important;
        border-color: #4b5563 !important;
        color: #f3f4f6 !important;
    }

    .ts-dropdown {
        border-radius: 0.75rem !important;
        margin-top: 0.25rem !important;
    }
</style>

<div class="py-12 flex justify-center p-3">
    <div class="max-w-2xl w-full bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden p-6">
        <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 text-center">
            <i class="fas fa-user-edit mr-2"></i>Editar Personal
        </h1>

        <form action="{{ route('personal.update', $personal->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group flex justify-center">
                <div style="width: 50%;">

                    <label class="form-label">Foto de Perfil</label>
                    <div class="w-full py-6 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-300 dark:border-gray-600 gap-2 grid border-dashed transition-colors duration-300"
                        id="dropArea">
                        <div id="imagePreviewContainer" class="grid place-items-center cursor-pointer">
                            <div id="imagePreview" class="hidden rounded-lg overflow-hidden w-1/3 mx-auto">
                                <img id="previewImage" src="#" alt="Preview" class="w-full h-auto object-cover">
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
                                    <input type="file" id="fileInput" name="photo" hidden accept="image/*" />
                                    <div id="buttonImage"
                                        class="p-2 flex w-28 h-9 px-2 flex-col bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-xl shadow text-xs font-semibold leading-4 items-center justify-center cursor-pointer focus:outline-none">
                                        Escoge un archivo</div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Grupo Cédula, Nombre y Apellido -->
            <div class="form-group grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Cédula</label>
                    <input type="text" name="cedula" value="{{ $personal->cedula }}" required readonly
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" value="{{ $personal->nombre }}" required
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="form-label">Apellido</label>
                    <input type="text" name="apellido" value="{{ $personal->apellido }}" required
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                </div>
            </div>

            <!-- Grupo Teléfono, Ubicación y Género -->
            <div class="form-group grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Ubicación Física</label>
                    <select id="ubicacion" name="ubicacion_fisica" required>
                        @if($personal->ubicacion_fisica)
                        <option value="{{ $personal->ubicacion_fisica }}" selected>{{ $personal->ubicacion_fisica }}</option>
                        @endif
                        @foreach($jobs as $job)
                        @if(!$personal->ubicacion_fisica || $personal->ubicacion_fisica !== $job->nombre)
                        <option value="{{ $job->nombre }}">{{ $job->nombre }}</option>
                        @endif
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Género</label>
                    <select name="gender" required
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                        <option value="M" {{ $personal->gender == 'M' ? 'selected' : '' }}>Masculino</option>
                        <option value="F" {{ $personal->gender == 'F' ? 'selected' : '' }}>Femenino</option>
                        <option value="O" {{ $personal->gender == 'O' ? 'selected' : '' }}>Otro</option>
                    </select>
                </div>
            </div>

            <div class="form-group grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" value="{{ $personal->telefono }}"
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="form-label">Contacto Emergencia</label>
                    <input type="text" name="contacto_emergencia" value="{{ $personal->contacto_emergencia }}"
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                </div>
            </div>

            <!-- Grupo Usuario, Email y Rol -->
            <div class="form-group grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="form-label">Usuario</label>
                    <input type="text" name="username" value="{{ $personal->username }}" required
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ $personal->email }}" required
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="form-label">Rol</label>
                    <select name="role" class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                        <option value="">
                            Seleccione un rol
                        </option>
                        @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ $personal->hasRole($role->name) ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Grupo Contraseñas y Foto -->
            <div class="form-group grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nueva Contraseña</label>
                    <input type="password" name="password" placeholder="Opcional"
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="form-label">Confirmar Contraseña</label>
                    <input type="password" name="password_confirmation" placeholder="Opcional"
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                </div>
            </div>

            <button type="submit"
                class="w-full bg-gradient-to-r from-blue-500 to-blue-700 text-white py-4 rounded-xl font-bold text-lg hover:from-blue-600 hover:to-blue-800 transition-all">
                Actualizar
            </button>
        </form>
    </div>
</div>

<!-- Botón flotante de regreso -->
<a href="{{ route('personal.index') }}"
    class="fixed bottom-5 inferior right-5 bg-red-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-xl hover:bg-red-600 transition-all">
    <i class="fas fa-reply text-3xl"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
<script>
    // Configuración de Tom Select para ubicación
    new TomSelect('#ubicacion', {
        placeholder: 'Seleccione una ubicación',
        allowEmptyOption: false,
        create: false,
        onInitialize: function() {
            // Aplicamos las clases directamente al elemento de control
            this.control.classList.add(
                'w-full',
                'border',
                'border-gray-300',
                'dark:border-gray-600',
                'rounded-lg',
                'dark:bg-gray-700',
                'dark:text-white',
                'focus:ring-2',
                'focus:ring-blue-500',
                'focus:outline-none',
                'px-3',
                'py-2',
                'text-sm'
            );
        }
    });

    // Lógica para el manejo de imágenes
    const fileInput = document.getElementById('fileInput');
    const imagePreview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const dragDropText = document.getElementById('dragDropText');
    const dropArea = document.getElementById('dropArea');
    const buttonImage = document.getElementById('buttonImage');

    fileInput.addEventListener('change', handleFileSelect);
    dropArea.addEventListener('dragover', handleDragOver);
    dropArea.addEventListener('drop', handleDrop);

    function handleFileSelect(event) {
        const file = event.target.files[0];
        processFile(file);
    }

    function handleDragOver(event) {
        event.preventDefault();
        dropArea.classList.add('bg-blue-100', 'border-blue-500');
    }

    function handleDrop(event) {
        event.preventDefault();
        dropArea.classList.remove('bg-blue-100', 'border-blue-500');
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
            };

            reader.readAsDataURL(file);
        } else if (file) {
            alert('Por favor selecciona una imagen válida (PNG, JPG, JPEG).');
            fileInput.value = '';
        }
    }

    // Mostrar la imagen actual si existe
    @if($personal->profile_photo_path)
    imagePreview.classList.remove('hidden');
    @endif
</script>
@endsection