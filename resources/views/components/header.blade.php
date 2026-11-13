<header class="bg-gray-900 text-gray-300 py-4 shadow-lg px-4">
    <nav class="container mx-auto flex justify-between items-center">
        <div class="text-base font-bold nav-text">
            <a href="#" class="text-gray-300 hover:text-gray-100 mr-2">ADMON.</a>
        </div>
        <ul class="w-auto flex space-x-6 justify-center">
            <li>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center hover:text-gray-200 transition duration-300">
                    <i class="fas fa-users mr-2"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('registro.index') }}"
                    class="flex items-center hover:text-gray-200 transition duration-300">
                    <i class="fas fa-file mr-2"></i>
                    <span class="nav-text">Archivos</span>
                </a>
            </li>
            <li>
                <a href="{{ route('reportes.index') }}"
                    class="flex items-center hover:text-gray-200 transition duration-300">
                    <i class="fas fa-print mr-2"></i>
                    <span class="nav-text">Reportes</span>
                </a>
            </li>

            @if(auth()->user()->hasRole('admin') || (auth()->user()->hasRole('editor')))
            <li>
                <a href="{{ route('tipos.index') }}"
                    class="flex items-center hover:text-gray-200 transition duration-300">
                    <i class="fas fa-file-image mr-2"></i>
                    <span class="nav-text">Tipo</span>
                </a>
            </li>
            <li>
                <a href="{{ route('jobs.index') }}"
                    class="flex items-center hover:text-gray-200 transition duration-300">
                    <i class="fas fa-building mr-2"></i>
                    <span class="nav-text">Oficina</span>
                </a>
            </li>
            @endif
            @if(auth()->user()->hasRole('admin'))
            <li>
                <a href="{{ route('personal.index') }}"
                    class="flex items-center hover:text-gray-200 transition duration-300">
                    <i class="fas fa-user-tie mr-2"></i>
                    <span class="nav-text">Personal</span>
                </a>
            </li>
            @endif

            <li>
                <a href="{{ route('profile.index') }}"
                    class="flex items-center hover:text-gray-200 transition duration-300">
                    <i class="fas fa-user mr-2"></i>
                    <span class="nav-text">Perfil</span>
                </a>
            </li>
        </ul>

        <div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="ml-4 bg-red-600 hover:bg-red-500 text-white px-2 py-1 rounded-md transition duration-300">
                    <i class="fas fa-times"></i>
                    <span class="nav-text">Cerrar sesión</span>
                </button>
            </form>
        </div>
    </nav>
</header>