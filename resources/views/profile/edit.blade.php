@extends('layouts.app')

@section('content')
<div class="py-10">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700/80 transition-colors p-6 sm:p-8">
            
            <!-- Encabezado del Formulario -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-5 mb-6 border-b border-gray-200 dark:border-gray-700 gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 flex items-center justify-center text-xl shadow-sm">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                            Editar Mi Perfil
                        </h1>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Actualice sus datos de contacto y contraseña personal
                        </p>
                    </div>
                </div>

                <a href="{{ route('profile.index') }}" 
                   class="inline-flex items-center gap-2 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 px-3.5 py-2 rounded-xl transition border border-gray-200 dark:border-gray-600 shadow-sm self-start sm:self-auto">
                    <i class="fas fa-arrow-left"></i> Volver a Mi Perfil
                </a>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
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

                <!-- Usuario y Correo -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-at text-gray-400 mr-1"></i> Usuario <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="username" value="{{ $personal->username }}" required
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-envelope text-gray-400 mr-1"></i> Correo Electrónico
                        </label>
                        <input type="email" name="email" value="{{ $personal->email }}"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>
                </div>

                <!-- Teléfonos -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-phone text-gray-400 mr-1"></i> Teléfono
                        </label>
                        <input type="text" name="telefono" value="{{ $personal->telefono }}"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-phone-alt text-gray-400 mr-1"></i> Contacto de Emergencia
                        </label>
                        <input type="text" name="contacto_emergencia" value="{{ $personal->contacto_emergencia }}"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>
                </div>

                <!-- Contraseña Opcional -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-3 border-t border-gray-100 dark:border-gray-700/60">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-lock text-gray-400 mr-1"></i> Nueva Contraseña (Opcional)
                        </label>
                        <input type="password" name="password" placeholder="Dejar en blanco para conservar actual"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-gray-700 dark:text-gray-300 mb-1.5">
                            <i class="fas fa-lock text-gray-400 mr-1"></i> Confirmar Contraseña
                        </label>
                        <input type="password" name="password_confirmation" placeholder="Repita la nueva contraseña"
                               class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[42px]">
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('profile.index') }}"
                       class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium text-sm transition flex items-center justify-center gap-2 shadow-sm">
                        <i class="fas fa-times text-xs"></i> Cancelar
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm transition flex items-center justify-center gap-2 shadow-sm hover:shadow">
                        <i class="fas fa-save text-xs"></i> Actualizar Perfil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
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
