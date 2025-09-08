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
</style>
<div class="py-12 flex justify-center p-3">
    <div class="max-w-2xl w-full bg-white dark:bg-gray-800 shadow-xl rounded-xl overflow-hidden p-5 mx-3">
        <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 text-center">
            <i class="fas fa-user-edit mr-2"></i>Editar Perfil
        </h1>
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-sm">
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

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="form-label">Usuario</label>
                    <input type="text" name="username" value="{{ $personal->username }}" placeholder="Usuario" required
                        class="w-full border border-gray-300 rounded-xl dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="form-label">Correo</label>
                    <input type="email" name="email" value="{{ $personal->email }}"
                        class="w-full border border-gray-300 rounded-xl dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="form-label">Teléfono</label>
                    <input type="telefono" name="telefono" value="{{ $personal->telefono }}"
                        class="w-full p-2 px-4 border border-gray-300 rounded-xl dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="form-label">Contacto emergencia</label>
                    <input type="contacto_emergencia" name="contacto_emergencia" value="{{ $personal->contacto_emergencia }}"
                        class="w-full p-2 px-4 border border-gray-300 rounded-xl dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="form-label">Nueva Contraseña</label>
                    <input type="password" name="password" placeholder="Nueva Contraseña (opcional)"
                        class="w-full border border-gray-300 rounded-xl dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="form-label">Confirmar</label>
                    <input type="password" name="password_confirmation" placeholder="Confirmar Nueva Contraseña"
                        class="w-full border border-gray-300 rounded-xl dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>



            <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-blue-700 text-white py-4 rounded-xl font-bold text-lg hover:from-blue-600 hover:to-blue-800 transition-all">
                Actualizar
            </button>
        </form>
    </div>
</div>

<!-- Botón flotante de regreso -->
<a href="{{ route('profile.index') }}"
    class="fixed bottom-5 inferior right-5 bg-red-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-xl hover:bg-red-600 transition-all">
    <i class="fas fa-reply text-3xl"></i>
</a>

<script>
    //input file imágenes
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
    dropArea.addEventListener('drop', handleDrop);

    function handleFileSelect(event) {
        const file = event.target.files[0];
        processFile(file);
    }

    function handleDragOver(event) {
        event.preventDefault();
        dropArea.classList.add('bg-blue-100', 'border-blue-500'); // Clases de Tailwind para dragover
    }

    function handleDrop(event) {
        event.preventDefault();
        dropArea.classList.remove('bg-blue-100', 'border-blue-500'); // Remueve las clases de dragover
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
                buttonImage.classList.add('hidden');
            };

            reader.readAsDataURL(file);
        } else if (file) {
            alert('Por favor selecciona una imagen.');
            fileInput.value = '';
            resetPreview();
        }
    }

    function resetPreview() {
        previewImage.src = '#'; // Limpia la URL de la imagen
        imagePreview.classList.add('hidden'); // Oculta la vista previa
        uploadPlaceholder.classList.remove('hidden'); // Muestra el placeholder
        dragDropText.classList.remove('hidden'); // Muestra el texto de drag and drop
    }

    function validarKeyPress(er, e, input, max = null) {
        const key = e.keyCode;
        const tecla = String.fromCharCode(key);
        const a = er.test(tecla);

        if (!a || (max !== null && input.value.length >= max)) {
            e.preventDefault();
        }
    }
</script>
@endsection