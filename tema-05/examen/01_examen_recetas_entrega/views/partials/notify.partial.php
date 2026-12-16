<!-- Muestra una alerta de notificación si existe la variable $notify y luego la elimina -->
<?php if (isset($notify)): ?>
        <div class="alert theme-warning my-4" role="alert">
                <p><?= $notify; ?></p>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($notify); ?>
<?php endif; ?>