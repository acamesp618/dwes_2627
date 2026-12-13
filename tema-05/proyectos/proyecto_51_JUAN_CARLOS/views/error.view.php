<!doctype html>
<html lang="es">

<head>
    <!-- Incluye metadatos y hojas de estilo de Bootstrap -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.1 - Productos - Página de Error</title>
</head>

<body>
    <div class="container mt-3">

        <!-- Incluye la cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content my-4">

                <!-- Cabecera de aviso de error -->
                <div class="alert theme-danger d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-3 me-3"></i>
                    <div>
                        <h4 class="alert-heading mb-1">Se ha producido un error en la aplicación</h4>
                        <p class="mb-0">No se ha podido completar la operación solicitada con la base de datos.</p>
                    </div>
                </div>

                <!-- Tabla con los detalles técnicos de la excepción -->
                <legend class="mb-3"><i class="bi bi-bug me-2"></i>Detalles del Error</legend>

                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th scope="col" class="w-25">Propiedad</th>
                            <th scope="col">Detalle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row"><i class="bi bi-chat-left-text me-2"></i>Mensaje</th>
                            <td class="text-danger fw-semibold"><?= $e->getMessage() ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><i class="bi bi-hash me-2"></i>Código de error</th>
                            <td><span class="badge bg-danger"><?= $e->getCode() ?></span></td>
                        </tr>
                        <tr>
                            <th scope="row"><i class="bi bi-file-earmark-code me-2"></i>Fichero</th>
                            <td><code><?= $e->getFile() ?></code></td>
                        </tr>
                        <tr>
                            <th scope="row"><i class="bi bi-list-ol me-2"></i>Línea</th>
                            <td><?= $e->getLine() ?></td>
                        </tr>
                        <tr>
                            <th scope="row"><i class="bi bi-diagram-3 me-2"></i>Traza</th>
                            <td><pre class="mb-0 small"><?= $e->getTraceAsString() ?></pre></td>
                        </tr>
                    </tbody>
                </table>

                <!-- Botón para regresar a la página principal -->
                <div class="mt-4">
                    <a href="index.php" class="btn-solid theme-primary" role="button">
                        <i class="bi bi-arrow-left me-1"></i> Volver al listado
                    </a>
                </div>

            </div>
        </main>

        <!-- Incluye el pie de página y el script JS de Bootstrap -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>

    </div>
</body>

</html>