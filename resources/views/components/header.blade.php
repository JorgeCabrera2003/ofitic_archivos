<header class="bg-gray-900 text-gray-300 py-3.5 shadow-lg px-4 sticky top-0 z-50 border-b border-gray-800">
    <nav class="container mx-auto flex justify-between items-center">
        <!-- Logo / Brand -->
        <div class="text-lg font-bold tracking-wider">
            <a href="{{ route('dashboard') }}" class="text-white hover:text-blue-400 transition flex items-center gap-2">
                <i class="fas fa-archive text-blue-500"></i>
                <span>ADMON.</span>
            </a>
        </div>

        <!-- Menú de Navegación para Escritorio (lg en adelante) -->
        <ul class="hidden lg:flex items-center space-x-1 xl:space-x-3">
            <li>
                <a href="{{ route('dashboard') }}"
                    class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 flex items-center gap-1.5 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:text-white hover:bg-gray-800' }}">
                    <i class="fas fa-users text-xs"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('registro.index') }}"
                    class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 flex items-center gap-1.5 {{ request()->routeIs('registro.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:text-white hover:bg-gray-800' }}">
                    <i class="fas fa-file text-xs"></i>
                    <span>Archivos</span>
                </a>
            </li>

            <li>
                <a href="{{ route('reportes.index') }}"
                    class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 flex items-center gap-1.5 {{ request()->routeIs('reportes.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:text-white hover:bg-gray-800' }}">
                    <i class="fas fa-print text-xs"></i>
                    <span>Reportes</span>
                </a>
            </li>

            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor'))
            <li>
                <a href="{{ route('tipos.index') }}"
                    class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 flex items-center gap-1.5 {{ request()->routeIs('tipos.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:text-white hover:bg-gray-800' }}">
                    <i class="fas fa-file-image text-xs"></i>
                    <span>Tipo</span>
                </a>
            </li>
            <li>
                <a href="{{ route('jobs.index') }}"
                    class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 flex items-center gap-1.5 {{ request()->routeIs('jobs.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:text-white hover:bg-gray-800' }}">
                    <i class="fas fa-building text-xs"></i>
                    <span>Oficina</span>
                </a>
            </li>
            @endif

            @if(auth()->user()->hasRole('admin'))
            <li>
                <a href="{{ route('personal.index') }}"
                    class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 flex items-center gap-1.5 {{ request()->routeIs('personal.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:text-white hover:bg-gray-800' }}">
                    <i class="fas fa-user-tie text-xs"></i>
                    <span>Personal</span>
                </a>
            </li>
            @endif

            <li>
                <a href="{{ route('profile.index') }}"
                    class="px-3 py-2 rounded-lg text-sm font-medium transition duration-200 flex items-center gap-1.5 {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white shadow-sm' : 'text-gray-300 hover:text-white hover:bg-gray-800' }}">
                    <i class="fas fa-user text-xs"></i>
                    <span>Perfil</span>
                </a>
            </li>
        </ul>

        <!-- Acciones Derechas (Tema + Cerrar Sesión + Botón Hamburguesa) -->
        <div class="flex items-center space-x-2">
            <!-- Botón de Modo Oscuro / Claro -->
            <button type="button" onclick="toggleTheme()" 
                id="theme-toggle"
                class="p-2 rounded-lg text-gray-300 hover:text-white hover:bg-gray-800 transition focus:outline-none focus:ring-2 focus:ring-blue-500"
                title="Cambiar Modo Oscuro / Claro">
                <i class="fas fa-moon dark:hidden text-blue-300 text-base"></i>
                <i class="fas fa-sun hidden dark:inline text-yellow-400 text-base"></i>
            </button>

            <!-- Botón Cerrar Sesión (Escritorio) -->
            <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                @csrf
                <button type="submit"
                    class="bg-red-600 hover:bg-red-500 text-white px-3 py-1.5 rounded-lg transition duration-200 text-sm font-medium flex items-center shadow-sm">
                    <i class="fas fa-sign-out-alt mr-1.5 text-xs"></i>
                    <span>Cerrar sesión</span>
                </button>
            </form>

            <!-- Botón Hamburguesa Móvil (Visible < lg) -->
            <button type="button" id="mobile-menu-btn" onclick="toggleMobileMenu()"
                class="lg:hidden p-2 rounded-lg text-gray-300 hover:text-white hover:bg-gray-800 transition focus:outline-none focus:ring-2 focus:ring-blue-500"
                aria-label="Menú principal">
                <i id="hamburger-icon" class="fas fa-bars text-lg"></i>
            </button>
        </div>
    </nav>

    <!-- Menú Desplegable Móvil -->
    <div id="mobile-nav-menu" class="hidden lg:hidden border-t border-gray-800 mt-3 pt-3 pb-2 transition-all">
        <ul class="flex flex-col space-y-1.5">
            <li>
                <a href="{{ route('dashboard') }}"
                    class="px-3.5 py-2.5 rounded-lg text-sm font-medium flex items-center gap-3 transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-users w-5 text-center text-blue-400"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('registro.index') }}"
                    class="px-3.5 py-2.5 rounded-lg text-sm font-medium flex items-center gap-3 transition {{ request()->routeIs('registro.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-file w-5 text-center text-emerald-400"></i>
                    <span>Archivos</span>
                </a>
            </li>
            <li>
                <a href="{{ route('reportes.index') }}"
                    class="px-3.5 py-2.5 rounded-lg text-sm font-medium flex items-center gap-3 transition {{ request()->routeIs('reportes.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-print w-5 text-center text-purple-400"></i>
                    <span>Reportes</span>
                </a>
            </li>

            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('editor'))
            <li>
                <a href="{{ route('tipos.index') }}"
                    class="px-3.5 py-2.5 rounded-lg text-sm font-medium flex items-center gap-3 transition {{ request()->routeIs('tipos.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-file-image w-5 text-center text-amber-400"></i>
                    <span>Tipo</span>
                </a>
            </li>
            <li>
                <a href="{{ route('jobs.index') }}"
                    class="px-3.5 py-2.5 rounded-lg text-sm font-medium flex items-center gap-3 transition {{ request()->routeIs('jobs.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-building w-5 text-center text-cyan-400"></i>
                    <span>Oficina</span>
                </a>
            </li>
            @endif

            @if(auth()->user()->hasRole('admin'))
            <li>
                <a href="{{ route('personal.index') }}"
                    class="px-3.5 py-2.5 rounded-lg text-sm font-medium flex items-center gap-3 transition {{ request()->routeIs('personal.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-user-tie w-5 text-center text-rose-400"></i>
                    <span>Personal</span>
                </a>
            </li>
            @endif

            <li>
                <a href="{{ route('profile.index') }}"
                    class="px-3.5 py-2.5 rounded-lg text-sm font-medium flex items-center gap-3 transition {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    <i class="fas fa-user w-5 text-center text-gray-400"></i>
                    <span>Perfil</span>
                </a>
            </li>

            <li class="pt-2 border-t border-gray-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-red-600/90 hover:bg-red-600 text-white px-3.5 py-2.5 rounded-lg transition duration-200 text-sm font-medium flex items-center justify-center gap-2">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Cerrar sesión</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</header>

<script>
    function toggleTheme() {
        if (document.documentElement.classList.contains('dark')) {
            document.documentElement.classList.remove('dark');
            localStorage.theme = 'light';
        } else {
            document.documentElement.classList.add('dark');
            localStorage.theme = 'dark';
        }
    }

    function toggleMobileMenu() {
        const menu = document.getElementById('mobile-nav-menu');
        const icon = document.getElementById('hamburger-icon');
        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        } else {
            menu.classList.add('hidden');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    }
</script>
