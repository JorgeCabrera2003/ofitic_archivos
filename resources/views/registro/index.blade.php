@extends('layouts.app')

@section('content')
<style>
    /* Estilos base para el modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.75);
        backdrop-filter: blur(4px);
    }

    .modal-content {
        margin: 5% auto;
        padding: 24px;
        width: 90%;
        max-width: 850px;
        max-height: 85vh;
        overflow-y: auto;
    }

    @media (max-width: 640px) {
        .modal {
            display: none;
            align-items: flex-end;
        }
        .modal-content {
            margin: auto 0 0 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            border-radius: 1.5rem 1.5rem 0 0 !important;
            max-height: 90dvh !important;
            padding: 1.25rem !important;
        }
        .archivos-container {
            grid-template-columns: 1fr !important;
            gap: 12px !important;
        }
    }

    .archivos-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 16px;
        margin-top: 16px;
    }

    .archivo-item {
        border-radius: 8px;
        padding: 12px;
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .archivo-item:hover {
        transform: translateY(-2px);
    }

    .archivo-imagen {
        max-width: 100%;
        max-height: 140px;
        object-fit: contain;
        margin: 0 auto 10px;
        border-radius: 6px;
    }

    .archivo-icono {
        font-size: 42px;
        margin-bottom: 10px;
    }

    .archivo-nombre {
        word-break: break-word;
        font-size: 13px;
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .archivo-acciones {
        display: flex;
        justify-content: center;
        gap: 8px;
    }

    /* Transición de acordeón de filtros */
    .filtros-content {
        display: none;
        animation: fadeIn 0.25s ease-in-out;
    }

    .filtros-content.active {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    #filtros-icon {
        transition: transform 0.2s ease-in-out;
        display: inline-block;
    }

    #filtros-icon.rotated {
        transform: rotate(180deg);
    }

    /* Ajuste del grid de filtros para incluir # (2 + 3 + 4 + 3 = 12 cols) */
    .filtro-item-archivo-id {
        grid-column: span 2 / span 2 !important;
    }

    .filtro-item-descripcion {
        grid-column: span 4 / span 4 !important;
    }

    @media (max-width: 768px) {
        .filtro-item-archivo-id,
        .filtro-item-descripcion {
            grid-column: span 1 / span 1 !important;
        }
    }
</style>

<div class="py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl overflow-hidden border border-gray-100 dark:border-gray-700/80 transition-colors">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 pb-4 border-b border-gray-200 dark:border-gray-700 gap-3">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-gray-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-folder-open text-blue-600 dark:text-blue-400"></i>
                        Lista de Registros
                    </h1>

                    <div class="flex items-center gap-2">
                        @if(request()->anyFilled(['archivo_id', 'nro_registro', 'descripcion', 'tipo', 'oficina', 'fecha_doc_desde', 'fecha_doc_hasta', 'fecha_desde', 'fecha_hasta']))
                            <button onclick="limpiarFiltros()" class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 dark:text-red-400 hover:underline mr-1">
                                <i class="fas fa-times-circle"></i> Quitar filtros
                            </button>
                        @endif

                        @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor'))
                            <a href="{{ route('registro.create') }}" 
                               class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 px-3.5 py-2 rounded-xl transition shadow-sm hover:shadow btn-tactile">
                                <i class="fas fa-plus"></i>
                                <span>Nuevo Registro</span>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- SECCIÓN DE FILTROS REDISEÑADA -->
                <div class="mb-6 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden bg-gray-50/50 dark:bg-gray-800/60 shadow-sm">
                    <!-- Header de filtros clickeable con acordeón -->
                    <button type="button" 
                            onclick="toggleFiltros()" 
                            class="w-full flex items-center justify-between px-5 py-3.5 bg-gray-100 hover:bg-gray-200/80 dark:bg-gray-700/60 dark:hover:bg-gray-700 transition text-left focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <div class="flex items-center gap-2.5">
                            <span class="p-1.5 rounded-lg bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400">
                                <i class="fas fa-filter text-sm"></i>
                            </span>
                            <span class="font-semibold text-sm sm:text-base text-gray-800 dark:text-gray-200">
                                Filtros de Búsqueda
                            </span>
                            @if(request()->anyFilled(['archivo_id', 'nro_registro', 'descripcion', 'tipo', 'oficina', 'fecha_doc_desde', 'fecha_doc_hasta', 'fecha_desde', 'fecha_hasta']))
                                <span class="bg-blue-600 text-white text-xs font-semibold px-2 py-0.5 rounded-full ml-1">
                                    Filtros activos
                                </span>
                            @endif
                        </div>
                        <span id="filtros-icon" class="text-gray-500 dark:text-gray-400 text-sm">
                            <i class="fas fa-chevron-down"></i>
                        </span>
                    </button>

                    <!-- Formulario de filtros -->
                    <form method="GET" action="{{ route('registro.index') }}" id="filtrosForm" class="filtros-content p-5 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800/90">
                        <div class="filtros-grid">
                            <!-- FILA 1: DATOS PRINCIPALES (12 COLS: 2 + 3 + 4 + 3) -->
                            <!-- 0. Búsqueda por ID / Correlativo de archivo (2 columnas) -->
                            <div class="filtro-item-archivo-id">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-list-ol text-blue-500 mr-1"></i> #
                                </label>
                                <input type="text" inputmode="numeric" name="archivo_id" placeholder="Ej: 152" 
                                       value="{{ request('archivo_id') }}" 
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                            </div>

                            <!-- 1. Búsqueda por número de registro (3 columnas) -->
                            <div class="filtro-item-registro">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-hashtag text-gray-400 mr-1"></i> N° de Registro
                                </label>
                                <input type="text" name="nro_registro" placeholder="Ej: REG-001" 
                                       value="{{ request('nro_registro') }}" 
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                            </div>

                            <!-- 2. Búsqueda por descripción (6 columnas: Espaciosa) -->
                            <div class="filtro-item-descripcion">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-align-left text-gray-400 mr-1"></i> Descripción
                                </label>
                                <input type="text" name="descripcion" placeholder="Buscar en la descripción del registro..." 
                                       value="{{ request('descripcion') }}" 
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                            </div>

                            <!-- 3. Filtro por oficina (3 columnas) -->
                            <div class="filtro-item-oficina">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-building text-gray-400 mr-1"></i> Oficina
                                </label>
                                <select name="oficina" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                                    <option value="">Todas las oficinas</option>
                                    @foreach($oficinas as $oficina)
                                        <option value="{{ $oficina->id }}" {{ request('oficina') == $oficina->id ? 'selected' : '' }}>
                                             {{ $oficina->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- FILA 2: TIPO Y FECHA DE CREACIÓN DEL DOCUMENTO (12 COLS: 4 + 4 + 4) -->
                            <!-- 4. Filtro por tipo (4 columnas) -->
                            <div class="filtro-item-tipo">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-tag text-gray-400 mr-1"></i> Tipo
                                </label>
                                <select name="tipo" class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                                    <option value="">Todos los tipos</option>
                                    @foreach($tipos as $tipo)
                                        <option value="{{ $tipo->id }}" {{ request('tipo') == $tipo->id ? 'selected' : '' }}>
                                            {{ $tipo->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- 5. Filtro por fecha del documento desde (4 columnas) -->
                            <div class="filtro-item-doc-desde">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-calendar-day text-blue-500 mr-1"></i> Fecha Doc. Desde
                                </label>
                                <input type="date" name="fecha_doc_desde" 
                                       value="{{ request('fecha_doc_desde') }}" 
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                            </div>

                            <!-- 6. Filtro por fecha del documento hasta (4 columnas) -->
                            <div class="filtro-item-doc-hasta">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-calendar-check text-blue-500 mr-1"></i> Fecha Doc. Hasta
                                </label>
                                <input type="date" name="fecha_doc_hasta" 
                                       value="{{ request('fecha_doc_hasta') }}" 
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                            </div>

                            <!-- FILA 3: FECHA DE REGISTRO EN SISTEMA Y ACCIONES (12 COLS: 4 + 4 + 4) -->
                            <!-- 7. Filtro por fecha de registro desde (4 columnas) -->
                            <div class="filtro-item-reg-desde">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-calendar-alt text-gray-400 mr-1"></i> Fecha Reg. Desde
                                </label>
                                <input type="date" name="fecha_desde" 
                                       value="{{ request('fecha_desde') }}" 
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                            </div>

                            <!-- 8. Filtro por fecha de registro hasta (4 columnas) -->
                            <div class="filtro-item-reg-hasta">
                                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 dark:text-gray-300 mb-1.5">
                                    <i class="fas fa-calendar-check text-gray-400 mr-1"></i> Fecha Reg. Hasta
                                </label>
                                <input type="date" name="fecha_hasta" 
                                       value="{{ request('fecha_hasta') }}" 
                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm h-[38px]">
                            </div>

                            <!-- 9. Botones de acción alineados (4 columnas: Buscar y Limpiar) -->
                            <div class="filtro-item-acciones">
                                <button type="submit" 
                                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg shadow-sm hover:shadow transition flex items-center justify-center gap-1.5 text-sm h-[38px] whitespace-nowrap">
                                    <i class="fas fa-search text-xs"></i> Buscar
                                </button>
                                <button type="button" 
                                        onclick="limpiarFiltros()" 
                                        class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 border border-gray-300 dark:border-gray-600 font-medium px-3.5 py-2 rounded-lg transition flex items-center justify-center gap-1.5 text-sm h-[38px] whitespace-nowrap"
                                        title="Limpiar filtros">
                                    <i class="fas fa-undo text-xs"></i> Limpiar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Información de filtros aplicados en modo oscuro/claro -->
                @if(request()->anyFilled(['archivo_id', 'nro_registro', 'descripcion', 'tipo', 'oficina', 'fecha_doc_desde', 'fecha_doc_hasta', 'fecha_desde', 'fecha_hasta']))
                <div class="mb-5 p-3.5 bg-blue-50 dark:bg-blue-950/40 border border-blue-200 dark:border-blue-800/80 rounded-xl shadow-sm">
                    <div class="flex items-center gap-2 mb-2 text-xs font-bold text-blue-900 dark:text-blue-300 uppercase tracking-wider">
                        <i class="fas fa-info-circle"></i> Filtros aplicados actualmente:
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @if(request('archivo_id'))
                        <span class="inline-flex items-center gap-1.5 bg-indigo-100 dark:bg-indigo-900/60 text-indigo-800 dark:text-indigo-200 text-xs font-semibold px-3 py-1 rounded-full border border-indigo-200 dark:border-indigo-700">
                            <strong>#:</strong> #{{ ltrim(trim(request('archivo_id')), '#') }}
                        </span>
                        @endif
                        @if(request('nro_registro'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>N°:</strong> {{ request('nro_registro') }}
                        </span>
                        @endif
                        @if(request('descripcion'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>Descripción:</strong> {{ request('descripcion') }}
                        </span>
                        @endif
                        @if(request('tipo'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>Tipo:</strong> {{ $tipos->firstWhere('id', request('tipo'))->nombre ?? 'N/A' }}
                        </span>
                        @endif
                        @if(request('oficina'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>Oficina:</strong> {{ $oficinas->firstWhere('id', request('oficina'))->nombre ?? 'N/A' }}
                        </span>
                        @endif
                        @if(request('fecha_doc_desde'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>Doc. Desde:</strong> {{ \Carbon\Carbon::parse(request('fecha_doc_desde'))->format('d/m/Y') }}
                        </span>
                        @endif
                        @if(request('fecha_doc_hasta'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>Doc. Hasta:</strong> {{ \Carbon\Carbon::parse(request('fecha_doc_hasta'))->format('d/m/Y') }}
                        </span>
                        @endif
                        @if(request('fecha_desde'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>Reg. Desde:</strong> {{ \Carbon\Carbon::parse(request('fecha_desde'))->format('d/m/Y') }}
                        </span>
                        @endif
                        @if(request('fecha_hasta'))
                        <span class="inline-flex items-center gap-1.5 bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-200 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200 dark:border-blue-700">
                            <strong>Reg. Hasta:</strong> {{ \Carbon\Carbon::parse(request('fecha_hasta'))->format('d/m/Y') }}
                        </span>
                        @endif
                    </div>
                </div>
                @endif

                <!-- CONTENEDOR DE DATOS: RESPONSIVE DUAL (TABLA EN DESKTOP / TARJETAS EN MÓVIL) -->
                
                <!-- 1. VISTA TABULAR PARA ESCRITORIO Y TABLET (md en adelante) -->
                <div class="hidden md:block overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <table class="w-full min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-100/95 dark:bg-gray-700/95 backdrop-blur-sm sticky top-0 z-10 text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-300">
                            <tr>
                                <th scope="col" class="px-2.5 py-3.5 text-center w-24 whitespace-nowrap">#</th>
                                <th scope="col" class="px-3 py-3.5 text-center w-28 whitespace-nowrap">N° Registro</th>
                                <th scope="col" class="px-3 py-3.5 text-left min-w-[180px]">Descripción</th>
                                <th scope="col" class="px-2.5 py-3.5 text-center w-36 whitespace-nowrap">Archivista</th>
                                <th scope="col" class="px-3 py-3.5 text-center min-w-[140px] max-w-[200px]">Oficina</th>
                                <th scope="col" class="px-2.5 py-3.5 text-center w-28 whitespace-nowrap">Tipo</th>
                                <th scope="col" class="px-2.5 py-3.5 text-center w-24 whitespace-nowrap">Fecha</th>
                                <th scope="col" class="px-2 py-3.5 text-center w-20 whitespace-nowrap">Archivos</th>
                                @if (!auth()->user()->hasAnyRole('user'))
                                <th scope="col" class="px-3 py-3.5 text-center w-28 whitespace-nowrap min-w-[105px]">Acciones</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800 text-center text-sm">
                            @forelse($registros as $registro)
                            @php
                                $busquedaArchivoId = request()->filled('archivo_id')
                                    ? ltrim(trim((string) request('archivo_id')), '#')
                                    : null;
                            @endphp
                            <tr class="hover:bg-blue-50/40 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-2.5 py-2.5 text-center whitespace-nowrap">
                                    @if($registro->archivos->isNotEmpty())
                                        <div class="flex flex-wrap items-center justify-center gap-1">
                                            @foreach($registro->archivos as $archivoItem)
                                                @php
                                                    $esCoincidenciaId = $busquedaArchivoId !== null && (string) $archivoItem->id === $busquedaArchivoId;
                                                @endphp
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md font-mono text-xs font-bold border {{ $esCoincidenciaId ? 'bg-blue-600 text-white border-blue-700 shadow-sm' : 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-200 border-indigo-200 dark:border-indigo-700' }}"
                                                      title="Correlativo de archivo #{{ $archivoItem->id }} — {{ $archivoItem->nombre_original }}">
                                                    #{{ $archivoItem->id }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-400 dark:text-gray-500 text-xs">—</span>
                                    @endif
                                </td>

                                <td class="px-3 py-2.5 font-semibold text-gray-900 dark:text-gray-100 whitespace-nowrap font-mono text-xs">
                                    {{ $registro->nro_registro }}
                                </td>

                                <!-- COLUMNA DESCRIPCIÓN CON MÁXIMO 2 LÍNEAS VISIBLES Y TOOLTIP FLOTANTE INTELIGENTE -->
                                <td class="px-3 py-2.5 text-left">
                                    <div class="desc-cell-trigger group cursor-pointer inline-block w-full"
                                         data-desc="{{ $registro->descripcion }}"
                                         data-reg="{{ $registro->nro_registro }}">
                                        <!-- Texto restringido a un máximo de 2 líneas -->
                                        <p class="line-clamp-2-custom text-gray-800 dark:text-gray-200 leading-snug group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                            {{ $registro->descripcion }}
                                        </p>
                                    </div>
                                </td>

                                <td class="px-2.5 py-2.5 text-gray-700 dark:text-gray-300 whitespace-nowrap" 
                                    title="{{ $registro->personal ? ($registro->personal->nombre . ' ' . $registro->personal->apellido) : 'N/A' }}">
                                    @if($registro->personal)
                                        <div class="leading-tight flex flex-col items-center">
                                            <span class="font-medium text-gray-800 dark:text-gray-200 text-xs">{{ $registro->personal->primer_nombre }}</span>
                                            <span class="text-gray-500 dark:text-gray-400 text-[11px]">{{ $registro->personal->primer_apellido }}</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs">N/A</span>
                                    @endif
                                </td>

                                <td class="px-3 py-2.5 text-gray-700 dark:text-gray-300 text-xs leading-snug">
                                    {{ $registro->ubicacion->nombre ?? 'N/A' }}
                                </td>

                                <td class="px-2.5 py-2.5 text-center">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 border border-gray-300 dark:border-gray-600">
                                        {{ $registro->tipo_archivo->nombre ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="px-2.5 py-2.5 text-gray-600 dark:text-gray-300 whitespace-nowrap font-mono text-xs">
                                    {{ $registro->created_at->format('d/m/Y') }}
                                </td>

                                <td class="px-2 py-2.5 whitespace-nowrap text-center">
                                    @if($registro->archivos->count() > 0)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700">
                                            <i class="fas fa-paperclip text-[10px]"></i> {{ $registro->archivos->count() }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 dark:text-gray-500 text-xs">(0)</span>
                                    @endif
                                </td>

                                @if (!auth()->user()->hasAnyRole('user'))
                                <td class="px-3 py-2.5 whitespace-nowrap text-center">
                                    <div class="flex justify-center items-center gap-1.5">
                                        <!-- Botón para ver archivos -->
                                        @if($registro->archivos->count() > 0)
                                            <button onclick="mostrarArchivos({{ $registro->id }})" 
                                                    class="bg-emerald-600 hover:bg-emerald-700 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                                    title="Ver archivos">
                                                <i class="fas fa-eye text-xs"></i>
                                            </button>
                                        @else
                                            <button class="bg-gray-200 dark:bg-gray-700 text-gray-400 dark:text-gray-500 w-8 h-8 rounded-xl flex items-center justify-center cursor-not-allowed" disabled
                                                    title="Sin archivos">
                                                <i class="fas fa-eye-slash text-xs"></i>
                                            </button>
                                        @endif
                                        
                                        @if(auth()->user()->hasRole('admin') || (auth()->user()->hasRole('editor')))
                                        <!-- Botón Editar -->
                                        <a href="{{ route('registro.edit', $registro->id) }}"
                                            class="bg-blue-600 hover:bg-blue-700 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                            title="Editar registro">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>

                                        <!-- Botón Eliminar -->
                                        <form action="{{ route('registro.destroy', $registro->id) }}" method="POST"
                                            class="delete-form inline">
                                            @csrf
                                            @method('PATCH') 
                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                                    title="Eliminar registro">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                        @endif  
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-inbox text-4xl text-gray-300 dark:text-gray-600 mb-1"></i>
                                        <span class="font-medium text-sm">No se encontraron registros que coincidan con la búsqueda.</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 2. VISTA EN TARJETAS ADAPTATIVAS PARA SMARTPHONES (md:hidden) -->
                <div class="md:hidden space-y-3.5">
                    @forelse($registros as $registro)
                    <div class="bg-white dark:bg-gray-800/90 rounded-2xl p-4 border border-gray-200/90 dark:border-gray-700/80 shadow-sm hover:shadow-md transition-all space-y-3">
                        <!-- Cabecera de la tarjeta móvil: N° y Badges -->
                        <div class="flex items-start justify-between gap-2 pb-2.5 border-b border-gray-100 dark:border-gray-700/60">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="p-1.5 rounded-lg bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 text-xs">
                                    <i class="fas fa-hashtag"></i>
                                </span>
                                <span class="font-bold text-gray-900 dark:text-gray-100 font-mono text-sm tracking-tight">
                                    {{ $registro->nro_registro }}
                                </span>
                                @if($registro->archivos->isNotEmpty())
                                    <div class="flex items-center gap-1 flex-wrap">
                                        @foreach($registro->archivos as $archivoItem)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md font-mono text-[11px] font-bold bg-indigo-50 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-200 border border-indigo-200 dark:border-indigo-700">
                                                ID #{{ $archivoItem->id }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="flex items-center gap-1.5 flex-wrap justify-end">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-600">
                                    {{ $registro->tipo_archivo->nombre ?? 'N/A' }}
                                </span>
                                @if($registro->archivos->count() > 0)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-700">
                                        <i class="fas fa-paperclip text-[10px]"></i> {{ $registro->archivos->count() }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Cuerpo: Descripción -->
                        <div>
                            <p class="text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1 flex items-center gap-1">
                                <i class="fas fa-align-left text-blue-500 text-[10px]"></i> Descripción
                            </p>
                            <p class="text-sm text-gray-800 dark:text-gray-200 leading-relaxed break-words">
                                {{ $registro->descripcion }}
                            </p>
                        </div>

                        <!-- Cuadrícula de metadatos (2 columnas) -->
                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-gray-100 dark:border-gray-700/60 text-xs">
                            <!-- Archivista -->
                            <div class="bg-gray-50/80 dark:bg-gray-700/40 p-2.5 rounded-xl border border-gray-100 dark:border-gray-700/50">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 block mb-0.5">
                                    <i class="fas fa-user-edit text-blue-500 mr-1"></i> Archivista
                                </span>
                                @if($registro->personal)
                                    <span class="font-semibold text-gray-800 dark:text-gray-200 block truncate" title="{{ $registro->personal->nombre }} {{ $registro->personal->apellido }}">
                                        {{ $registro->personal->primer_nombre }} {{ $registro->personal->primer_apellido }}
                                    </span>
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </div>

                            <!-- Oficina -->
                            <div class="bg-gray-50/80 dark:bg-gray-700/40 p-2.5 rounded-xl border border-gray-100 dark:border-gray-700/50">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 block mb-0.5">
                                    <i class="fas fa-building text-blue-500 mr-1"></i> Oficina
                                </span>
                                <span class="font-semibold text-gray-800 dark:text-gray-200 block truncate" title="{{ $registro->ubicacion->nombre ?? 'N/A' }}">
                                    {{ $registro->ubicacion->nombre ?? 'N/A' }}
                                </span>
                            </div>
                        </div>

                        <!-- Pie de tarjeta: Fecha y Acciones touch-friendly -->
                        <div class="flex items-center justify-between pt-2.5 border-t border-gray-100 dark:border-gray-700/60 gap-2">
                            <div class="text-[11px] text-gray-500 dark:text-gray-400 flex items-center gap-1 font-mono">
                                <i class="fas fa-calendar-alt text-gray-400"></i>
                                <span>{{ $registro->created_at->format('d/m/Y') }}</span>
                            </div>

                            <div class="flex items-center gap-2">
                                @if($registro->archivos->count() > 0)
                                    <button onclick="mostrarArchivos({{ $registro->id }})" 
                                            class="bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white px-3 py-1.5 rounded-xl text-xs font-semibold flex items-center gap-1.5 shadow-sm btn-tactile">
                                        <i class="fas fa-eye text-xs"></i> <span>Ver ({{ $registro->archivos->count() }})</span>
                                    </button>
                                @else
                                    <button class="bg-gray-100 dark:bg-gray-700/60 text-gray-400 dark:text-gray-500 px-2.5 py-1.5 rounded-xl text-xs font-medium cursor-not-allowed" disabled>
                                        <i class="fas fa-eye-slash text-xs"></i> <span>Sin archivos</span>
                                    </button>
                                @endif

                                @if (!auth()->user()->hasAnyRole('user'))
                                    @if(auth()->user()->hasRole('admin') || (auth()->user()->hasRole('editor')))
                                        <a href="{{ route('registro.edit', $registro->id) }}"
                                           class="bg-blue-600 hover:bg-blue-700 active:scale-95 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                           title="Editar">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                        <form action="{{ route('registro.destroy', $registro->id) }}" method="POST" class="delete-form inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 active:scale-95 text-white w-8 h-8 rounded-xl flex items-center justify-center transition shadow-sm btn-tactile"
                                                    title="Eliminar">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 border border-gray-200 dark:border-gray-700 text-center text-gray-500 dark:text-gray-400">
                        <i class="fas fa-inbox text-4xl text-gray-300 dark:text-gray-600 mb-2"></i>
                        <p class="font-medium text-sm">No se encontraron registros que coincidan con la búsqueda.</p>
                    </div>
                    @endforelse
                </div>

                <!-- Paginación -->
                <div class="mt-6">
                    {{ $registros->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>

    @if (auth()->user()->hasAnyRole(['admin', 'editor']))
    <a href="{{ route('registro.create') }}"
        class="fixed bottom-6 right-6 fab-btn z-40 bg-blue-600 text-white rounded-full w-12 h-12 flex items-center justify-center shadow-2xl hover:bg-blue-500 hover:scale-105 active:scale-95 transition-all focus:outline-none focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800 btn-tactile sm:hidden"
        title="Crear Nuevo Registro">
        <i class="fas fa-plus text-lg"></i>
    </a>
    @endif
</div>

<!-- Modal para mostrar archivos con modo oscuro optimizado -->
<div id="archivosModal" class="modal">
    <div class="modal-content bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between pb-3 mb-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold flex items-center gap-2 text-gray-900 dark:text-white">
                <i class="fas fa-folder-open text-blue-500"></i> Archivos del Registro
            </h2>
            <button type="button" class="close text-gray-400 hover:text-gray-700 dark:hover:text-white text-2xl font-bold transition focus:outline-none">&times;</button>
        </div>

        <!-- Banner de datos del Registro (N° y Fecha de Registro en Sistema) -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 rounded-xl mb-4 border border-gray-200 dark:border-gray-600/70 text-xs text-gray-600 dark:text-gray-300">
            <div class="flex items-center gap-1.5 font-semibold text-gray-800 dark:text-gray-200">
                <i class="fas fa-hashtag text-blue-500"></i>
                <span>N° Registro:</span>
                <span id="modalNroRegistro" class="font-bold text-blue-600 dark:text-blue-400 font-mono text-sm ml-1"></span>
            </div>
            <div class="flex items-center gap-1.5">
                <i class="fas fa-calendar-alt text-blue-500"></i>
                <span>Fecha registro en sistema:</span>
                <strong id="modalFechaRegistro" class="text-gray-800 dark:text-gray-100 font-semibold ml-1"></strong>
            </div>
        </div>
        
        <!-- Sección de observación -->
        <div id="observacionContainer" class="observacion-container bg-blue-50 dark:bg-gray-700/60 border-l-4 border-blue-500 p-3.5 rounded-r-lg mb-4">
            <div class="observacion-label font-bold text-xs uppercase tracking-wider text-blue-800 dark:text-blue-300 mb-1 flex items-center gap-1.5">
                <i class="fas fa-sticky-note"></i> Observación:
            </div>
            <div id="observacionText" class="observacion-text text-gray-700 dark:text-gray-200 text-sm leading-relaxed">Cargando...</div>
        </div>
        
        <div id="archivosContainer" class="archivos-container">
            <!-- Los archivos se cargarán aquí dinámicamente -->
        </div>
    </div>
</div>

<!-- Tooltip Flotante Global (evita cortes por overflow de la tabla y se auto-posiciona arriba o abajo inteligentemente) -->
<div id="dynamic-desc-tooltip" 
     class="fixed hidden z-[99999] pointer-events-none transition-all duration-150 opacity-0 bg-gray-900/95 dark:bg-slate-900/95 backdrop-blur-md text-gray-100 rounded-xl shadow-2xl border border-gray-700/80 p-3.5 w-[340px] max-w-[90vw] text-left text-xs leading-relaxed">
    <div class="flex items-center justify-between border-b border-gray-700/70 pb-1.5 mb-2">
        <div class="flex items-center gap-1.5 font-bold text-blue-400 text-xs">
            <i class="fas fa-align-left"></i>
            <span>Descripción Completa</span>
        </div>
        <span id="dynamic-desc-tooltip-reg" class="text-[10px] text-gray-300 font-mono font-semibold bg-gray-800 dark:bg-slate-800 px-1.5 py-0.5 rounded border border-gray-700"></span>
    </div>
    <div id="dynamic-desc-tooltip-content" class="text-gray-200 text-xs max-h-48 overflow-y-auto pr-1 whitespace-normal break-words leading-relaxed font-normal"></div>
    <div id="dynamic-desc-tooltip-arrow" class="absolute w-2.5 h-2.5 bg-gray-900 dark:bg-slate-900 border-gray-700/80 rotate-45"></div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Función para mostrar/ocultar filtros con animación
    function toggleFiltros() {
        const filtrosContent = document.getElementById('filtrosForm');
        const filtrosIcon = document.getElementById('filtros-icon');
        
        filtrosContent.classList.toggle('active');
        filtrosIcon.classList.toggle('rotated');
    }

    // Función para limpiar todos los filtros
    function limpiarFiltros() {
        document.getElementById('filtrosForm').reset();
        window.location.href = "{{ route('registro.index') }}";
    }

    // Mostrar filtros si hay alguno aplicado por defecto
    document.addEventListener('DOMContentLoaded', function() {
        @if(request()->anyFilled(['archivo_id', 'nro_registro', 'descripcion', 'tipo', 'oficina', 'fecha_doc_desde', 'fecha_doc_hasta', 'fecha_desde', 'fecha_hasta']))
        toggleFiltros();
        @endif
    });

    // Modal logic
    var modal = document.getElementById("archivosModal");
    var span = document.getElementsByClassName("close")[0];
    
    span.onclick = function() {
        modal.style.display = "none";
    }
    
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    // Función para mostrar los archivos de un registro
    function mostrarArchivos(registroId) {
        document.getElementById('loading').style.display = 'flex';
        
        fetch(`/registro/${registroId}/archivos`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error al cargar los archivos');
                }
                return response.json();
            })
            .then(data => {
                document.getElementById('loading').style.display = 'none';
                
                const container = document.getElementById('archivosContainer');
                const observacionText = document.getElementById('observacionText');
                const modalNroRegistro = document.getElementById('modalNroRegistro');
                const modalFechaRegistro = document.getElementById('modalFechaRegistro');
                
                container.innerHTML = '';
                
                // Mostrar datos principales del registro
                if (modalNroRegistro) {
                    modalNroRegistro.textContent = data.nro_registro ? data.nro_registro : ('#' + registroId);
                }
                if (modalFechaRegistro) {
                    modalFechaRegistro.textContent = data.fecha_creacion_registro ? data.fecha_creacion_registro : 'N/A';
                }

                // Mostrar la observación
                if (data.observacion && data.observacion.trim() !== '') {
                    observacionText.textContent = data.observacion;
                } else {
                    observacionText.textContent = 'No hay observaciones para este registro.';
                }
                
                if (!data.archivos || data.archivos.length === 0) {
                    container.innerHTML = '<p class="text-center w-full col-span-full py-4 text-gray-500 dark:text-gray-400">No hay archivos adjuntos en este registro.</p>';
                } else {
                    data.archivos.forEach(archivo => {
                        const archivoItem = document.createElement('div');
                        archivoItem.className = 'archivo-item bg-gray-50 dark:bg-gray-700/70 border border-gray-200 dark:border-gray-600 shadow-sm flex flex-col justify-between';
                        
                        const extension = archivo.nombre_original.split('.').pop().toLowerCase();
                        let contenido = `
                            <div class="flex items-center justify-center mb-2">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold font-mono bg-indigo-100 dark:bg-indigo-900/60 text-indigo-800 dark:text-indigo-200 border border-indigo-200 dark:border-indigo-700">
                                    ID #${archivo.id}
                                </span>
                            </div>
                        `;
                        
                        if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(extension)) {
                            contenido += `
                                <img src="/storage/${archivo.archivo_id}" alt="${archivo.nombre_original}" 
                                     class="archivo-imagen" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                                <div class="archivo-icono text-blue-500" style="display: none;">
                                    <i class="fas fa-file-image"></i>
                                </div>
                            `;
                        } else if (extension === 'pdf') {
                            contenido += `
                                <div class="archivo-icono text-red-500">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                            `;
                        } else if (['xls', 'xlsx'].includes(extension)) {
                            contenido += `
                                <div class="archivo-icono text-emerald-500">
                                    <i class="fas fa-file-excel"></i>
                                </div>
                            `;
                        } else if (['doc', 'docx'].includes(extension)) {
                            contenido += `
                                <div class="archivo-icono text-blue-600">
                                    <i class="fas fa-file-word"></i>
                                </div>
                            `;
                        } else {
                            contenido += `
                                <div class="archivo-icono text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                            `;
                        }
                        
                        contenido += `
                            <div class="archivo-nombre text-gray-800 dark:text-gray-200 font-medium mb-1.5" title="${archivo.nombre_original}">
                                ${archivo.nombre_original}
                            </div>
                            <div class="mb-3 px-2 py-1 bg-blue-50/80 dark:bg-blue-950/40 rounded-lg border border-blue-100 dark:border-blue-900/50 text-[11px] text-gray-600 dark:text-gray-300 flex items-center justify-center gap-1.5">
                                <i class="fas fa-calendar-day text-blue-500"></i>
                                <span>Fecha doc: <strong class="text-gray-800 dark:text-gray-100">${archivo.fecha_documento_formateada ? archivo.fecha_documento_formateada : 'No especificada'}</strong></span>
                            </div>
                            <div class="archivo-acciones mt-auto">
                                <a href="/registro/archivo/${archivo.id}/descargar" 
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium transition inline-flex items-center gap-1 shadow-sm">
                                    <i class="fas fa-download"></i> Descargar
                                </a>
                                <button onclick="verArchivo('/storage/${archivo.archivo_id}', '${archivo.nombre_original}')" 
                                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium transition inline-flex items-center gap-1 shadow-sm">
                                    <i class="fas fa-external-link-alt"></i> Ver
                                </button>
                            </div>
                        `;
                        
                        archivoItem.innerHTML = contenido;
                        container.appendChild(archivoItem);
                    });
                }
                
                modal.style.display = "block";
            })
            .catch(error => {
                document.getElementById('loading').style.display = 'none';
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudieron cargar los archivos: ' + error.message,
                    timer: 3000
                });
            });
    }

    function verArchivo(ruta, nombre) {
        window.open(ruta, '_blank');
    }

    // Eliminación asíncrona con confirmación SweetAlert2
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "¡El registro y sus archivos serán eliminados permanentemente!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, ¡eliminar!',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('loading').style.display = 'flex';
                        const formData = new FormData(form);

                        fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        })
                        .then(response => {
                            document.getElementById('loading').style.display = 'none';
                            if (!response.ok) {
                                return response.json().then(err => { throw new Error(err.message) });
                            }
                            return response.json();
                        })
                        .then(data => {
                            Swal.fire({
                                icon: 'success',
                                title: '¡Eliminado!',
                                text: data.message,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            form.closest('tr').remove();
                        })
                        .catch(error => {
                            document.getElementById('loading').style.display = 'none';
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: error.message || 'Hubo un problema al eliminar el registro.'
                            });
                        });
                    }
                });
            });
        });

        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 3000
        }).then(() => {
            {{ session()->forget('error') }}
        });
        @endif

        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000
        });
        @endif

        // Tooltip Flotante Inteligente con detección de bordes y auto-flip (arriba / abajo)
        const tooltipEl = document.getElementById('dynamic-desc-tooltip');
        const tooltipContent = document.getElementById('dynamic-desc-tooltip-content');
        const tooltipReg = document.getElementById('dynamic-desc-tooltip-reg');
        const tooltipArrow = document.getElementById('dynamic-desc-tooltip-arrow');
        let tooltipHideTimeout = null;

        if (tooltipEl && tooltipContent && tooltipArrow) {
            document.querySelectorAll('.desc-cell-trigger').forEach(trigger => {
                trigger.addEventListener('mouseenter', function() {
                    clearTimeout(tooltipHideTimeout);
                    const fullDesc = this.getAttribute('data-desc');
                    const regNumber = this.getAttribute('data-reg');
                    if (!fullDesc) return;

                    tooltipContent.textContent = fullDesc;
                    if (tooltipReg) {
                        tooltipReg.textContent = regNumber ? `N° ${regNumber}` : '';
                    }

                    // Mostrar como bloque invisible para calcular su tamaño real
                    tooltipEl.classList.remove('hidden');
                    tooltipEl.style.opacity = '0';
                    tooltipEl.style.display = 'block';

                    const triggerRect = this.getBoundingClientRect();
                    const tooltipRect = tooltipEl.getBoundingClientRect();

                    // Detectar si cabe arriba o si debe mostrarse abajo (ej. primera fila)
                    const spaceAbove = triggerRect.top;
                    const requiredSpace = tooltipRect.height + 16;
                    const placeBelow = spaceAbove < requiredSpace;

                    let top, left;

                    if (placeBelow) {
                        // Posicionar abajo (apuntando hacia arriba)
                        top = triggerRect.bottom + 10;
                        tooltipArrow.style.top = '-5px';
                        tooltipArrow.style.bottom = 'auto';
                        tooltipArrow.style.borderTop = '1px solid #4b5563';
                        tooltipArrow.style.borderLeft = '1px solid #4b5563';
                        tooltipArrow.style.borderBottom = 'none';
                        tooltipArrow.style.borderRight = 'none';
                    } else {
                        // Posicionar arriba (apuntando hacia abajo)
                        top = triggerRect.top - tooltipRect.height - 10;
                        tooltipArrow.style.top = 'auto';
                        tooltipArrow.style.bottom = '-5px';
                        tooltipArrow.style.borderBottom = '1px solid #4b5563';
                        tooltipArrow.style.borderRight = '1px solid #4b5563';
                        tooltipArrow.style.borderTop = 'none';
                        tooltipArrow.style.borderLeft = 'none';
                    }

                    // Centrar horizontalmente respecto al elemento
                    const triggerCenter = triggerRect.left + (triggerRect.width / 2);
                    left = triggerCenter - (tooltipRect.width / 2);

                    // Restringir a los márgenes visibles de la pantalla
                    const margin = 14;
                    const maxLeft = window.innerWidth - tooltipRect.width - margin;
                    left = Math.max(margin, Math.min(left, maxLeft));

                    // Ajustar posición de la flecha respecto al centro del elemento
                    const arrowLeft = triggerCenter - left;
                    const clampedArrowLeft = Math.max(16, Math.min(arrowLeft, tooltipRect.width - 16));
                    tooltipArrow.style.left = `${clampedArrowLeft}px`;
                    tooltipArrow.style.transform = 'translateX(-50%) rotate(45deg)';

                    tooltipEl.style.top = `${top}px`;
                    tooltipEl.style.left = `${left}px`;
                    tooltipEl.style.opacity = '1';
                });

                trigger.addEventListener('mouseleave', function() {
                    tooltipEl.style.opacity = '0';
                    tooltipHideTimeout = setTimeout(() => {
                        if (tooltipEl.style.opacity === '0') {
                            tooltipEl.classList.add('hidden');
                            tooltipEl.style.display = 'none';
                        }
                    }, 120);
                });
            });

            // Ocultar suavemente al hacer scroll
            window.addEventListener('scroll', () => {
                if (!tooltipEl.classList.contains('hidden')) {
                    tooltipEl.style.opacity = '0';
                    tooltipEl.classList.add('hidden');
                }
            }, { passive: true });

            document.querySelectorAll('.overflow-x-auto').forEach(container => {
                container.addEventListener('scroll', () => {
                    if (!tooltipEl.classList.contains('hidden')) {
                        tooltipEl.style.opacity = '0';
                        tooltipEl.classList.add('hidden');
                    }
                }, { passive: true });
            });
        }
    });
</script>
@endsection
