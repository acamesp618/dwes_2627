<!doctype html>
<html lang="es">

<head>
    <!-- Incluye metadatos y hojas de estilo de Bootstrap -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Tabla de Productos - clase conexion y clase producto</title>
</head>

<body>
    <div class="container mt-3">

        <!-- Incluye la cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <!-- Muestra la alerta de error si la variable $error está definida -->
        <?php require_once __DIR__ . '/partials/error.partial.php'; ?>

        

        <!-- Incluye el menú de navegación principal -->
        <?php require_once __DIR__ . '/partials/menu.partial.php'; ?>

        <!-- Muestra la alerta de notificación si la variable $notify está definida -->
        <?php require_once __DIR__ . '/partials/notify.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Tabla de Productos</legend>

                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col" class="text-end">Id</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Categoria</th>
                            <th scope="col">Etiquetas</th>
                            <th scope="col" class="text-end">Stock</th>
                            <th scope="col" class="text-end">Precio</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Recorre el conjunto de resultados ($productos) extrayendo cada fila como objeto stdClass -->
                        <?php foreach ($productos as $producto): ?>
                            <tr class="align-middle">
                                <th scope="row" class="text-end"><?= $producto->id ?></th>
                                <td><?= $producto->nombre ?></td>
                                <td><?= $producto->descripcion ?></td>
                                <td><?= $producto->categoria ?></td>
                                <td><?= htmlspecialchars((string) ($producto->etiquetas ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-end"><?= $producto->stock ?></td>
                                <td class="text-end"><?= number_format($producto->precio, 2, ',', '.') ?> €</td>
                                <td>
                                    <!-- Botones de acción para cada registro -->
                                    <div class="btn-group" role="group" aria-label="Acciones Producto">
                                    <!-- Enlace al formulario de edición pasando el id por GET -->
                                    <a href="edit.php?id=<?= $producto->id ?>" class="btn-solid theme-primary" title="Editar"><i class="bi bi-pencil-square"></i></a>
                                    <!-- Enlace para eliminar el producto pasando el id por GET -->
                                    <a href="delete.php?id=<?= $producto->id ?>" class="btn-solid theme-danger" title="Eliminar" onclick="return confirm('¿Confirmar eliminación del producto?')"><i class="bi bi-trash"></i></a>
                                    <!-- Enlace para consultar el detalle del producto pasando el id por GET -->
                                    <a href="show.php?id=<?= $producto->id ?>" class="btn-solid theme-warning" title="Mostrar"><i class="bi bi-eye"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <!-- Muestra el número total de registros obtenidos en la consulta -->
                            <td colspan="9"><?= $productos->rowCount() ?></td>
                        </tr>
                    </tfoot>
                </table>
                <br>
            </div>
        </main>

        <!-- Incluye el pie de página y el script JS de Bootstrap -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>

    </div>
</body>

</html>
