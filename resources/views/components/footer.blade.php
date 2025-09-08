<style>
    /* Estilos para el footer */
    .footer {
        background-color: rgb(17, 24, 39);
        color: rgb(209, 213, 219);
        padding: 1rem 0;
        box-shadow: 0 -4px 6px -1px rgba(0, 0, 0, 0.1), 0 -2px 4px -1px rgba(0, 0, 0, 0.06);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Contenedor principal del contenido del footer */
    .footer-content {
        display: flex;
        justify-content: space-evenly;
        align-items: center;
        width: 100%;
        max-width: 1200px;
        padding: 0 20px;
    }

    /* Estilos para los grupos de logos */
    .logo-group {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .logo-group img {
        max-width: 120px;
        width: 20vw;
        min-width: 60px;
        height: auto;
        opacity: 0.95;
        pointer-events: auto;
        border-radius: 16px;
        filter: drop-shadow(2px 4px 6px rgba(0, 0, 0, 0.5));
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .logo-group img:hover {
        transform: scale(1.08);
        filter: drop-shadow(2px 4px 6px rgba(0, 0, 0, 0.25));
        opacity: 1;
    }

    /* Estilos para modificar el tamaño individual */
    .logo-group img.logo1 {
        width: 100px; /* Tamaño personalizado para logo1 */
    }
    
    .logo-group img.logo2 {
        width: 130px; /* Tamaño personalizado para logo2 */
    }
    
    .logo-group img.logo3 {
        width: 90px; /* Tamaño personalizado para logo3 */
    }
    
    .logo-group img.logo4 {
        width: 110px; /* Tamaño personalizado para logo4 */
    }
    
    /* Estilos para el texto del footer */
    .footer-text {
        margin: 0 30px;
        flex-shrink: 0;
    }

    .footer-text p {
        text-sm md:text-xs opacity-90;
    }
    
    @media (max-width: 768px) {
        .footer-content {
            flex-direction: column;
            gap: 20px;
        }
        
        .logo-group {
            order: -1;
            margin-bottom: 15px;
        }
        
        .logo-group img {
            max-width: 80px;
            width: 30vw;
            min-width: 40px;
        }
    }
</style>

<!-- Footer con el texto entre las imágenes -->
<footer class="footer">
    <div class="footer-content">
        <!-- Grupo de logos izquierdo -->
        <div class="logo-group">
            <img src="{{ asset('setting/logo/logo2.png') }}" alt="Logo M" class="logo1">
            <img src="{{ asset('setting/logo/logo.png') }}" alt="Logo G" class="logo2">
        </div>
        
        <!-- Texto del footer -->
        <div class="footer-text">
            <p>&copy; 2025. Todos los derechos reservados.</p>
        </div>
        
        <!-- Grupo de logos derecho -->
        <div class="logo-group">
            <img src="{{ asset('setting/logo/logo3.png') }}" alt="Logo L" class="logo3">
            <img src="{{ asset('setting/logo/logo4.png') }}" alt="Logo L" class="logo4">
        </div>
    </div>
</footer>