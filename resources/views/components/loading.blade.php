<!-- resources/views/components/loading.blade.php -->
<div id="loading" style="display: none;">
    <div class="loading-spinner">
        <i class="fas fa-spinner fa-spin"></i> Cargando...
    </div>
</div>

<style>
    #loading {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.8);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    .loading-spinner {
        font-size: 24px;
        color: #000;
    }
</style>