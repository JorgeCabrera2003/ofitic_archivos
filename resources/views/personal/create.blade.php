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
    <div class="max-w-2xl w-full bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-visible p-6 relative">
        <h1 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-100 text-center">
            <i class="fas fa-user-plus mr-2"></i>Crear Personal
        </h1>

        <form action="{{ route('personal.store') }}" method="POST" enctype="multipart/form-data" id="form">
            @csrf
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
            <!-- Grupo Cédula con botones -->
            <div class="form-group grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                <div>
                    <label class="form-label">Cédula</label>
                    <div class="flex items-stretch rounded-lg overflow-hidden border border-gray-300 dark:border-gray-600 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-blue-500">
                        <input type="text" name="cedula" id="cedula" required
                            class="flex-1 bg-white dark:bg-gray-700 dark:text-white focus:outline-none px-3 py-2 text-sm border-none">

                        <div class="flex border-l border-gray-300 dark:border-gray-600">
                            <button type="button" id="btnBuscar"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 text-sm flex items-center justify-center border-none focus:outline-none">
                                <i class="fas fa-search"></i>
                            </button>

                            <button type="button" id="btnReiniciar"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-2 text-sm flex items-center justify-center border-none border-l border-gray-400 dark:border-gray-500 focus:outline-none">
                                <i class="fas fa-redo"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="form-label">Rol</label>
                    <div class="relative">
                        <select name="role" class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                            @foreach($roles as $role)
                            <option {{ $role->name == 'user'? 'selected' : '' }} value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <!-- Grupo Nombre y Apellido -->
            <div class="form-group grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nombre</label>
                    <div class="relative">
                        <input type="text" name="nombre" id="nombre" required
                            class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm"
                            readonly>
                    </div>
                </div>
                <div>
                    <label class="form-label">Apellido</label>
                    <div class="relative">
                        <input type="text" name="apellido" id="apellido" required
                            class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm"
                            readonly>
                    </div>
                </div>
            </div>

            <!-- Grupo Ubicación y Rol -->
            <div class="form-group grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Género</label>
                    <div class="relative">
                        <input type="text" name="gender" id="gender" required
                            class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm"
                            readonly>
                    </div>
                </div>
                <div>
                    <label class="form-label">Ubicación Física</label>
                    <select id="ubicacion" name="ubicacion_fisica" required class="w-full">
                        <option value=""></option>
                        @foreach($jobs as $job)
                        <option value="{{ $job->nombre }}">{{ $job->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Grupo Ubicación y Rol -->
            <div class="form-group grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Teléfono</label>
                    <div class="relative">
                        <input type="text" name="telefono" id="telefono"
                            class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="form-label">Contacto emergencia</label>
                    <div class="relative">
                        <input type="text" name="contacto_emergencia" id="contacto_emergencia"
                            class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                    </div>
                </div>
            </div></script>

            <button type="submit"
                class="w-full bg-gradient-to-r from-blue-500 to-blue-700 text-white py-4 rounded-xl font-bold text-lg hover:from-blue-600 hover:to-blue-800 transition-all">
                Crear
            </button>
        </form>
    </div>
</div>

<!-- Botón flotante de regreso -->
<a href="{{ route('personal.index') }}"
    class="fixed bottom-5 inferior right-5 bg-red-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-xl hover:bg-red-600 transition-all">
    <i class="fas fa-reply text-3xl"></i>
</a>

<!-- tom Select cdn js -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

<script>
    // Lógica para el botón de buscar
    document.getElementById('btnBuscar').addEventListener('click', function() {
        let cedula = document.getElementById('cedula').value;
        if (cedula) {
            fetch(`/buscar-cliente/${cedula}`)
                .then(response => response.json())
                .then(data => {
                    console.log(data);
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
                            text: 'La cédula ingresada no corresponde a ningún usuario.',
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
                text: 'Por favor, ingrese una cédula.',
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
    });

    // Configuración de Tom Select
    new TomSelect('#ubicacion', {
        placeholder: 'Seleccione una ubicación',
        allowEmptyOption: false,
        create: false,
        onInitialize: function() {
            this.control.classList.add(
                'border', 'border-gray-300', 'rounded-lg',
                'dark:bg-gray-700', 'dark:border-gray-600',
                'dark:text-white', 'focus:ring-2', 'focus:ring-blue-500',
                'focus:outline-none', 'px-3', 'py-2', 'text-sm'
            );

            // Aumentar el z-index del contenedor del dropdown y del input
            if (this.dropdown) this.dropdown.style.zIndex = '9999';
            if (this.wrapper) this.wrapper.style.zIndex = '9999';
        },
    });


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

    cedula.addEventListener("keypress", function(e) {
        validarKeyPress(/^[0-9\b]*$/, e, this, max = 8);
    });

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