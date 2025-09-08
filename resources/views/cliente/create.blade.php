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
    
    /* Estilos para validación */
    .error-message {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 0.25rem;
        display: none;
    }
    
    .input-error {
        border-color: #ef4444 !important;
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
            <i class="fas fa-user-plus mr-2"></i>Crear Cliente
        </h1>

        <form action="{{ route('cliente.store') }}" method="POST" enctype="multipart/form-data" id="form">
            @csrf
            <!-- Grupo Cédula con botones -->
            <div class="form-group grid grid-cols-1 md:grid-cols-2 gap-4 mb-2">
                <div>
                    <label class="form-label">Nacionalidad</label>
                    <select name="nac" id="nac" required
                        class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm">
                        <option value="V">Venezolano (V)</option>
                        <option value="E">Extranjero (E)</option>
                    </select>
                    <div id="nacError" class="error-message">Por favor seleccione una nacionalidad</div>
                    <div class="help-text">Seleccione su nacionalidad</div>
                </div>
                <div>
                    <label class="form-label">Cédula</label>
                    <div class="flex items-stretch rounded-lg overflow-hidden border border-gray-300 dark:border-gray-600 focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-blue-500">
                        <input type="text" name="cedula" id="cedula" required
                            class="flex-1 bg-white dark:bg-gray-700 dark:text-white focus:outline-none px-3 py-2 text-sm border-none"
                            placeholder="Ej: 12345678"
                            maxlength="8">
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
                        <div class="help-text">Ingrese su nombre (solo letras)</div>
                    </div>
                </div>
                <div>
                    <label class="form-label">Apellido</label>
                    <div class="relative">
                        <input type="text" name="apellido" id="apellido" required
                            class="w-full border border-gray-300 rounded-lg dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none px-3 py-2 text-sm"
                            placeholder="Ej: Pérez">
                        <div id="apellidoError" class="error-message">El apellido solo puede contener letras y espacios</div>
                        <div class="help-text">Ingrese su apellido (solo letras)</div>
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
<a href="{{ route('cliente.index') }}"
    class="fixed bottom-5 inferior right-5 bg-red-500 text-white rounded-full w-16 h-16 flex items-center justify-center shadow-xl hover:bg-red-600 transition-all">
    <i class="fas fa-reply text-3xl"></i>
</a>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Expresiones regulares para validación
        const regex = {
            cedula: /^[0-9]{1,8}$/,
            nombre: /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s']+$/,
            apellido: /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s']+$/,
        };

        // Elementos del formulario
        const form = document.getElementById('form');
        const nacInput = document.getElementById('nac');
        const cedulaInput = document.getElementById('cedula');
        const nombreInput = document.getElementById('nombre');
        const apellidoInput = document.getElementById('apellido');
        const genderInput = document.getElementById('gender');
        const fecnacInput = document.getElementById('fecnac');
        const submitBtn = document.getElementById('submitBtn');

        // Elementos de error
        const nacError = document.getElementById('nacError');
        const cedulaError = document.getElementById('cedulaError');
        const nombreError = document.getElementById('nombreError');
        const apellidoError = document.getElementById('apellidoError');
        const genderError = document.getElementById('genderError');
        const fecnacError = document.getElementById('fecnacError');

        // Validación de nacionalidad (selección requerida)
        if (nacInput) {
            nacInput.addEventListener('change', function(e) {
                if (!e.target.value) {
                    nacInput.classList.add('input-error');
                    nacError.style.display = 'block';
                } else {
                    nacInput.classList.remove('input-error');
                    nacError.style.display = 'none';
                }
            });
        }

        // Validación de cédula (solo números, máximo 8 dígitos)
        if (cedulaInput) {
            cedulaInput.addEventListener('input', function(e) {
                const value = e.target.value;
                
                // Validar solo números
                if (!regex.cedula.test(value)) {
                    cedulaInput.classList.add('input-error');
                    cedulaError.style.display = 'block';
                } else {
                    cedulaInput.classList.remove('input-error');
                    cedulaError.style.display = 'none';
                }
                
                // Limitar a 8 caracteres
                if (value.length > 8) {
                    e.target.value = value.slice(0, 8);
                }
            });
            
            // Prevenir pegar texto no numérico
            cedulaInput.addEventListener('paste', function(e) {
                const pasteData = e.clipboardData.getData('text');
                if (!/^\d+$/.test(pasteData)) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Solo puede pegar números en el campo de cédula',
                        timer: 2000
                    });
                }
            });
        }

        // Validación de nombre (solo letras, espacios y apóstrofes)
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
            
            // Capitalizar primera letra al salir del campo
            nombreInput.addEventListener('blur', function(e) {
                if (e.target.value) {
                    e.target.value = e.target.value.split(' ').map(word => 
                        word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()
                    ).join(' ');
                }
            });
        }

        // Validación de apellido (solo letras, espacios y apóstrofes)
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
            
            // Capitalizar primera letra al salir del campo
            apellidoInput.addEventListener('blur', function(e) {
                if (e.target.value) {
                    e.target.value = e.target.value.split(' ').map(word => 
                        word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()
                    ).join(' ');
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

        // Validación antes de enviar el formulario
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validar nacionalidad
            if (!nacInput.value) {
                nacInput.classList.add('input-error');
                nacError.style.display = 'block';
                isValid = false;
            }
            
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

        // Validación de solo números para la cédula (teclado)
        if (cedulaInput) {
            cedulaInput.addEventListener("keypress", function(e) {
                const key = e.keyCode;
                const tecla = String.fromCharCode(key);
                const isNumber = /^[0-9\b]*$/.test(tecla);
                
                if (!isNumber || cedulaInput.value.length >= 8) {
                    e.preventDefault();
                }
            });
        }
    });

    // Lógica para el botón de buscar (si lo necesitas)
    document.getElementById('btnBuscar')?.addEventListener('click', function() {
        let nac = document.getElementById('nac').value;
        let cedula = document.getElementById('cedula').value;
        
        if (cedula) {
            fetch(`/buscar-persona/${nac}-${cedula}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('No se encontró la persona');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data) {
                        document.getElementById('nombre').value = data.nombre || '';
                        document.getElementById('apellido').value = data.apellido || '';
                        document.getElementById('gender').value = data.gender || 'Masculino';
                        
                        if (data.fecnac) {
                            const fecha = new Date(data.fecnac);
                            const formattedDate = fecha.toISOString().split('T')[0];
                            document.getElementById('fecnac').value = formattedDate;
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Persona no encontrada',
                            text: 'La cédula ingresada no corresponde a ninguna persona registrada.',
                            timer: 3000,
                            confirmButtonText: 'Aceptar'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.message,
                        timer: 3000,
                        confirmButtonText: 'Aceptar'
                    });
                });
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

    // Lógica para el botón de reiniciar (si lo necesitas)
    document.getElementById('btnReiniciar')?.addEventListener('click', function() {
        document.getElementById('cedula').value = '';
        document.getElementById('nombre').value = '';
        document.getElementById('apellido').value = '';
        document.getElementById('gender').value = '';
        document.getElementById('fecnac').value = '';
    });
</script>
@endsection