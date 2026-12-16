<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Recetas - PDO</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Formulario Nueva Receta</legend>

                <form action="create.php" method="post">
                    <!-- título -->
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título:</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" maxlength="120" required>
                    </div>
                    <!-- desripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion">
                    </div>
                    <!-- tiempo en minutos -->
                    <div class="mb-3">
                        <label for="tiempo_minutos" class="form-label">Tiempo (minutos):</label>
                        <input type="number" min="1" step="1" class="form-control" id="tiempo_minutos" name="tiempo_minutos" required>
                    </div>
                    <!-- raciones -->
                    <div class="mb-3">
                        <label for="raciones" class="form-label">Raciones:</label>
                        <input type="number" min="1" step="1" value="1" class="form-control" id="raciones" name="raciones" required>
                    </div>
                    <!-- dificultad -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Dificultad:</label>
                        <button class="form-control combobox-toggle" type="button"
                            data-bs-toggle="combobox"
                            data-bs-name="dificultad"
                            data-bs-placeholder="Seleccione Dificultad …">
                            <span class="combobox-value">Seleccione Dificultad ...</span>
                            <svg class="combobox-caret" width="10" height="16" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.46967 5.46967C0.762563 5.17678 1.23744 5.17678 1.53033 5.46967L5 8.93934L8.46967 5.46967C8.76256 5.17678 9.23744 5.17678 9.53033 5.46967C9.82322 5.76256 9.82322 6.23744 9.53033 6.53033L5.53033 10.5303C5.23744 10.8232 4.76256 10.8232 4.46967 10.5303L0.46967 6.53033C0.176777 6.23744 0.176777 5.76256 0.46967 5.46967Z" fill="currentcolor" />
                            </svg>
                        </button>
                        <div class="menu">
                            <!-- Genera un elemento de menú por cada categoría disponible -->
                            <?php foreach ($dificultades as $valor => $texto) : ?>
                                <button class="menu-item" type="button" data-bs-value="<?= $valor ?>"><?= $texto ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <!-- Selector desplegable dinámico de categorías a partir del array $categorias -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <button class="form-control combobox-toggle" type="button"
                            data-bs-toggle="combobox"
                            data-bs-name="categoria_id"
                            data-bs-placeholder="Seleccione Categoría …">
                            <span class="combobox-value">Seleccione Categoría ...</span>
                            <svg class="combobox-caret" width="10" height="16" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.46967 5.46967C0.762563 5.17678 1.23744 5.17678 1.53033 5.46967L5 8.93934L8.46967 5.46967C8.76256 5.17678 9.23744 5.17678 9.53033 5.46967C9.82322 5.76256 9.82322 6.23744 9.53033 6.53033L5.53033 10.5303C5.23744 10.8232 4.76256 10.8232 4.46967 10.5303L0.46967 6.53033C0.176777 6.23744 0.176777 5.76256 0.46967 5.46967Z" fill="currentcolor" />
                            </svg>
                        </button>
                        <div class="menu">
                            <!-- Genera un elemento de menú por cada categoría disponible -->
                            <?php foreach ($categorias as $id => $categoria) : ?>
                                <button class="menu-item" type="button" data-bs-value="<?= $id ?>"><?= $categoria ?></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <!-- Listado de checkboxes dinámico de ingredientes a partir del array $ingredientes -->
                    <div class="mb-3">
                        <label class="form-label">Ingredientes:</label>
                        <div class="checkbox-group d-flex flex-wrap gap-3">
                            <?php foreach ($ingredientes as $id_ingrediente => $ingrediente) : ?>
                                <div class="form-field">
                                    <input type="checkbox" name="ingredientes[]" id="ingrediente_<?= $id_ingrediente ?>" class="check theme-secondary" value="<?= $id_ingrediente ?>" />
                                    <label for="ingrediente_<?= $id_ingrediente ?>"><?= htmlspecialchars($ingrediente, ENT_QUOTES, 'UTF-8') ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <br>
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>
                        <button type="reset" class="btn-solid theme-warning">Borrar</button>
                        <button type="submit" class="btn-solid theme-primary">Crear Receta</button>
                    </div>
                </form>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>