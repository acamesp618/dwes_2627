<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Recetas - Editar Receta</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Formulario Editar Receta</legend>

                <form action="update.php?id=<?= htmlspecialchars((string) $receta->id, ENT_QUOTES, 'UTF-8') ?>" method="post">
                    <!-- id (solo lectura) -->
                    <div class="mb-3">
                        <label for="id" class="form-label">Id:</label>
                        <input type="text" class="form-control" id="id" name="id" value="<?= htmlspecialchars((string) $receta->id, ENT_QUOTES, 'UTF-8') ?>" readonly disabled>
                    </div>
                    <!-- título -->
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título:</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" maxlength="120" value="<?= htmlspecialchars((string) $receta->titulo, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <!-- descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion" value="<?= htmlspecialchars((string) ($receta->descripcion ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <!-- tiempo en minutos -->
                    <div class="mb-3">
                        <label for="tiempo_minutos" class="form-label">Tiempo (minutos):</label>
                        <input type="number" min="1" step="1" class="form-control" id="tiempo_minutos" name="tiempo_minutos" value="<?= htmlspecialchars((string) $receta->tiempo_minutos, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <!-- raciones -->
                    <div class="mb-3">
                        <label for="raciones" class="form-label">Raciones:</label>
                        <input type="number" min="1" step="1" class="form-control" id="raciones" name="raciones" value="<?= htmlspecialchars((string) $receta->raciones, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <!-- dificultad -->
                    <div class="mb-3">
                        <label for="dificultad" class="form-label">Dificultad:</label>
                        <button class="form-control combobox-toggle" type="button"
                            data-bs-toggle="combobox"
                            data-bs-name="dificultad"
                            data-bs-value="<?= htmlspecialchars((string) $receta->dificultad, ENT_QUOTES, 'UTF-8') ?>"
                            data-bs-placeholder="Seleccione Dificultad …">
                            <span class="combobox-value"><?= htmlspecialchars($dificultades[$receta->dificultad] ?? 'Seleccione Dificultad ...', ENT_QUOTES, 'UTF-8') ?></span>
                            <svg class="combobox-caret" width="10" height="16" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.46967 5.46967C0.762563 5.17678 1.23744 5.17678 1.53033 5.46967L5 8.93934L8.46967 5.46967C8.76256 5.17678 9.23744 5.17678 9.53033 5.46967C9.82322 5.76256 9.82322 6.23744 9.53033 6.53033L5.53033 10.5303C5.23744 10.8232 4.76256 10.8232 4.46967 10.5303L0.46967 6.53033C0.176777 6.23744 0.176777 5.76256 0.46967 5.46967Z" fill="currentcolor" />
                            </svg>
                        </button>
                        <div class="menu">
                            <?php foreach ($dificultades as $valor => $texto) : ?>
                                <button class="menu-item <?= ($valor === $receta->dificultad) ? 'active' : '' ?>" type="button" data-bs-value="<?= htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <!-- Selector desplegable dinámico de categorías -->
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría:</label>
                        <button class="form-control combobox-toggle" type="button"
                            data-bs-toggle="combobox"
                            data-bs-name="categoria_id"
                            data-bs-value="<?= htmlspecialchars((string) $receta->categoria_id, ENT_QUOTES, 'UTF-8') ?>"
                            data-bs-placeholder="Seleccione Categoría …">
                            <span class="combobox-value"><?= htmlspecialchars($categorias[$receta->categoria_id] ?? 'Seleccione Categoría ...', ENT_QUOTES, 'UTF-8') ?></span>
                            <svg class="combobox-caret" width="10" height="16" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.46967 5.46967C0.762563 5.17678 1.23744 5.17678 1.53033 5.46967L5 8.93934L8.46967 5.46967C8.76256 5.17678 9.23744 5.17678 9.53033 5.46967C9.82322 5.76256 9.82322 6.23744 9.53033 6.53033L5.53033 10.5303C5.23744 10.8232 4.76256 10.8232 4.46967 10.5303L0.46967 6.53033C0.176777 6.23744 0.176777 5.76256 0.46967 5.46967Z" fill="currentcolor" />
                            </svg>
                        </button>
                        <div class="menu">
                            <?php foreach ($categorias as $id_cat => $categoria) : ?>
                                <button class="menu-item <?= ((int) $id_cat === (int) $receta->categoria_id) ? 'active' : '' ?>" type="button" data-bs-value="<?= htmlspecialchars((string) $id_cat, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <!-- Listado de checkboxes dinámico de ingredientes -->
                    <div class="mb-3">
                        <label class="form-label">Ingredientes:</label>
                        <div class="checkbox-group d-flex flex-wrap gap-3">
                            <?php foreach ($ingredientes as $id_ingrediente => $ingrediente) : ?>
                                <div class="form-field">
                                    <input type="checkbox" name="ingredientes[]" id="ingrediente_<?= $id_ingrediente ?>" class="check theme-secondary" value="<?= $id_ingrediente ?>" <?= in_array($id_ingrediente, $ingredientes_receta) ? 'checked' : '' ?> />
                                    <label for="ingrediente_<?= $id_ingrediente ?>"><?= htmlspecialchars($ingrediente, ENT_QUOTES, 'UTF-8') ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <br>
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>
                        <button type="reset" class="btn-solid theme-warning">Restablecer</button>
                        <button type="submit" class="btn-solid theme-primary">Actualizar Receta</button>
                    </div>
                </form>
                <br><br><br>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>
