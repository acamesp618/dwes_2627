<!doctype html>
<html lang="es">

<head>
    <!-- Incluye metadatos y hojas de estilo de Bootstrap -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.1 - Productos - clase mysqli</title>
</head>

<body>
    <div class="container mt-3">

        <!-- Incluye la cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Detalle de Producto</legend>

                <!-- Formulario de solo lectura con los datos del producto -->
                <form>
                    <!-- Campo: Id del producto -->
                    <div class="mb-3">
                        <label for="id" class="form-label">Id:</label>
                        <input type="text" class="form-control" id="id" value="<?= $producto->id ?>" disabled>
                    </div>
                    <!-- Campo: Nombre del producto -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" value="<?= $producto->nombre ?>" disabled>
                    </div>
                    <!-- Campo: Descripción del producto -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" value="<?= $producto->descripcion ?>" disabled>
                    </div>
                    <!-- Campo: Categoría del producto, obtenida buscando su id en el array $categorias -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <select class="form-control" id="categoria" disabled>
                            <?php foreach ($categorias as $categoria) : ?>
                                <option <?= ($producto->categoria_id == $categoria['id']) ? 'selected' : null ?>>
                                    <?= $categoria['categoria'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Campo: Unidades en stock -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" class="form-control" id="stock" value="<?= $producto->stock ?>" disabled>
                    </div>
                    <!-- Campo: Precio del producto -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" step="0.01" class="form-control" id="precio" value="<?= $producto->precio ?>" disabled>
                    </div>
                    <br>
                    <!-- Botón para volver al listado -->
                    <a class="btn-solid theme-primary" href="index.php" role="button">Volver</a>
                </form>
            </div>
        </main>

        <!-- Incluye el pie de página y el script JS de Bootstrap -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>
