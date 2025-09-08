import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', function() {
    var sidebar = document.getElementById('sidebar');

    // Siempre comenzar con la barra lateral contraída
    sidebar.classList.add('collapsed');

    // Luego, verificar si el estado está guardado en localStorage
    if (localStorage.getItem('sidebarCollapsed') === 'false') {
        sidebar.classList.remove('collapsed');
    }

    // Manejar el evento de clic para alternar la barra lateral
    document.getElementById('toggle-btn').addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');

        // Guardar el estado actual en localStorage
        if (sidebar.classList.contains('collapsed')) {
            localStorage.setItem('sidebarCollapsed', 'true');
        } else {
            localStorage.setItem('sidebarCollapsed', 'false');
        }
    });
});
