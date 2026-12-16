<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Recetas - PDO</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/error.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/menu.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/notify.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Tabla de Recetas</legend>

                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col" class="text-end">Id</th>
                            <th scope="col">Título</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Ingredientes</th>
                            <th scope="col" class="text-end">Tiempo (min)</th>
                            <th scope="col" class="text-end">Raciones</th>
                            <th scope="col">Dificultad</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recetas as $receta): ?>
                            <tr class="align-middle">
                                <th scope="row" class="text-end"><?= $receta->id ?></th>
                                <td><?= htmlspecialchars((string) $receta->titulo, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $receta->descripcion, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $receta->categoria, ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) ($receta->ingredientes ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-end"><?= $receta->tiempo_minutos ?></td>
                                <td class="text-end"><?= $receta->raciones ?></td>
                                <td><?= RecetaModel::DIFICULTADES[$receta->dificultad] ?? $receta->dificultad ?></td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Acciones Receta">
                                        <a href="edit.php?id=<?= $receta->id ?>" class="btn-solid theme-primary" title="Editar"><i class="bi bi-pencil-square"></i></a>
                                        <a href="delete.php?id=<?= $receta->id ?>" class="btn-solid theme-danger" title="Eliminar" onclick="return confirm('¿Confirmar eliminación de la receta?')"><i class="bi bi-trash"></i></a>
                                        <a href="show.php?id=<?= $receta->id ?>" class="btn-solid theme-warning" title="Mostrar"><i class="bi bi-eye"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <td colspan="8"><?= $recetas->rowCount() ?></td>
                        </tr>
                    </tfoot>
                </table>
                <br>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>

    </div>
</body>

</html>
