<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.1 - Productos - clase mysqli</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Detalles del Producto</legend>

                <form>
                    <!-- id -->
                    <div class="mb-3">
                        <label for="id" class="form-label">Id:</label>
                        <input type="text" class="form-control" id="id" value="<?= $producto->id ?>" disabled>
                    </div>
                    <!-- nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" value="<?= $producto->nombre ?>" disabled>
                    </div>
                    <!-- descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" value="<?= $producto->descripcion ?>" disabled>
                    </div>
                    <!-- categoria -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <?php
                        $nombreCategoria = '';
                        foreach ($categorias as $categoria) {
                            if ($categoria['id'] == $producto->categoria_id) {
                                $nombreCategoria = $categoria['categoria'];
                                break;
                            }
                        }
                        ?>
                        <input type="text" class="form-control" id="categoria" value="<?= $nombreCategoria ?>" disabled>
                    </div>
                    <!-- stock -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" class="form-control" id="stock" value="<?= $producto->stock ?>" disabled>
                    </div>
                    <!-- precio -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" class="form-control" id="precio" value="<?= $producto->precio ?>" disabled>
                    </div>
                    <br>
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-primary" href="index.php" role="button">Volver</a>
                    </div>
                </form>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>