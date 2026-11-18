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
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                            Editar Personal <span class="text-blue-600 dark:text-blue-400">({{ $personal->nombre }} {{ $personal->apellido }})</span>
                        </h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Modifique los datos de contacto, rol o credenciales del usuario
                        </p>
                    </div>
                </div>

                <a href="{{ route('personal.index') }}" 
                   class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 px-3.5 py-2 rounded-xl transition border border-gray-200 dark:border-gray-600 shadow-sm self-start sm:self-auto">
                    <i class="fas fa-arrow-left"></i> Volver a Personal
                </a>
            </div>

            <form action="{{ route('personal.update', $personal->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Foto de Perfil Uploader -->
                <div class="flex flex-col items-center justify-center pb-4 border-b border-gray-100 dark:border-gray-700/60">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-2">
                        Foto de Perfil
                    </label>
                    
                    <div class="w-full max-w-xs py-5 px-4 bg-gray-50 dark:bg-gray-700/40 rounded-2xl border-2 border-dashed border-gray-300 dark:border-gray-600 hover:border-blue-500 dark:hover:border-blue-400 transition text-center cursor-pointer"
                         id="dropArea">
                        <div id="imagePreviewContainer" class="grid place-items-center cursor-pointer">
                            <div id="imagePreview" class="rounded-full overflow-hidden w-24 h-24 mx-auto border-2 border-blue-500 shadow-md mb-2">
                                <img id="previewImage" 
                                     src="{{ $personal->photo ? asset('storage/' . $personal->photo) : asset('storage/photos/default.png') }}" 
                                     onerror="this.onerror=null; this.src='{{ asset('storage/photos/default.png') }}';"
                                     alt="Preview" class="w-full h-full object-cover">
                            </div>
                        </div>

                        <div class="flex flex-col items-center gap-2">
                            <p id="dragDropText" class="text-xs text-gray-600 dark:text-gray-300">
                                Arrastra y suelta para cambiar la foto o
                            </p>
                            <label class="cursor-pointer">
                                <input type="file" id="fileInput" name="photo" hidden accept="image/*" />
                                <span id="buttonImage" class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-semibold shadow-sm transition">
                                    <i class="fas fa-camera text-xs"></i> Cambiar Foto
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Grupo Cédula, Nombre y Apellido -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label for="cedula" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-id-card text-gray-400 mr-1"></i> Cédula
                        </label>
                        <input type="text" name="cedula" id="cedula" value="{{ $personal->cedula }}" required readonly
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700/60 text-gray-600 dark:text-gray-300 cursor-not-allowed h-[42px]">
                    </div>

                    <div>
                        <label for="nombre" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-user text-gray-400 mr-1"></i> Nombre <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nombre" id="nombre" value="{{ $personal->nombre }}" required
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>

                    <div>
                        <label for="apellido" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-user text-gray-400 mr-1"></i> Apellido <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="apellido" id="apellido" value="{{ $personal->apellido }}" required
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>
                </div>

                <!-- Grupo Ubicación Física y Género -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="ubicacion" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-building text-gray-400 mr-1"></i> Ubicación Física / Oficina <span class="text-red-500">*</span>
                        </label>
                        <select id="ubicacion" name="ubicacion_fisica" required class="w-full">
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
                        <label for="gender" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-venus-mars text-gray-400 mr-1"></i> Género <span class="text-red-500">*</span>
                        </label>
                        <select name="gender" id="gender" required
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                            <option value="M" {{ $personal->gender == 'M' ? 'selected' : '' }}>Masculino</option>
                            <option value="F" {{ $personal->gender == 'F' ? 'selected' : '' }}>Femenino</option>
                            <option value="O" {{ $personal->gender == 'O' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>
                </div>

                <!-- Grupo Teléfono y Contacto de Emergencia -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="telefono" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-phone text-gray-400 mr-1"></i> Teléfono
                        </label>
                        <input type="text" name="telefono" id="telefono" value="{{ $personal->telefono }}"
                               placeholder="Ej: 0412-1234567"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>

                    <div>
                        <label for="contacto_emergencia" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-phone-alt text-gray-400 mr-1"></i> Contacto de Emergencia
                        </label>
                        <input type="text" name="contacto_emergencia" id="contacto_emergencia" value="{{ $personal->contacto_emergencia }}"
                               placeholder="Ej: 0414-7654321 (Familiar)"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>
                </div>

                <!-- Grupo Usuario, Email y Rol -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-at text-gray-400 mr-1"></i> Nombre de Usuario <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="username" id="username" value="{{ $personal->username }}" required
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-envelope text-gray-400 mr-1"></i> Correo Electrónico <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{ $personal->email }}" required
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-user-shield text-gray-400 mr-1"></i> Rol del Usuario <span class="text-red-500">*</span>
                        </label>
                        <select name="role" id="role"
                                class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ $personal->hasRole($role->name) ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Grupo Contraseña Opcional -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-3 border-t border-gray-100 dark:border-gray-700/60">
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-lock text-gray-400 mr-1"></i> Nueva Contraseña (Opcional)
                        </label>
                        <input type="password" name="password" id="password" placeholder="Dejar en blanco para mantener la actual"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-lock text-gray-400 mr-1"></i> Confirmar Nueva Contraseña
                        </label>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirmar nueva contraseña"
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
                        <i class="fas fa-save text-xs"></i> Actualizar Personal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- TomSelect -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
<script>
    new TomSelect('#ubicacion', {
        placeholder: 'Seleccione una ubicación...',
        allowEmptyOption: false,
        create: false,
        onInitialize: function() {
            if (this.dropdown) this.dropdown.style.zIndex = '9999';
            if (this.wrapper) this.wrapper.style.zIndex = '9999';
        },
    });

    const fileInput = document.getElementById('fileInput');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const previewImage = document.getElementById('previewImage');
    const dragDropText = document.getElementById('dragDropText');
    const dropArea = document.getElementById('dropArea');

    fileInput.addEventListener('change', (e) => processFile(e.target.files[0]));
    imagePreviewContainer.addEventListener('click', () => fileInput.click());

    dropArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropArea.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-950/20');
    });

    dropArea.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dropArea.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-950/20');
    });

    dropArea.addEventListener('drop', (e) => {
        e.preventDefault();
        dropArea.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-950/20');
        processFile(e.dataTransfer.files[0]);
    });

    function processFile(file) {
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                if (dragDropText) dragDropText.textContent = 'Foto lista para actualizar';
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
