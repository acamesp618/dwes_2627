<!-- Muestra una alerta de error si existe la variable $error y luego la elimina -->
<?php if (isset($error)): ?>
        <div class="alert theme-danger my-4" role="alert">
                <p><?= $error; ?></p>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($error); ?>
<?php endif; ?>