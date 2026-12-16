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

                <form action="update.php?id=<?= (int) $receta->id ?>" method="post">
                    <!-- Campo ID en solo lectura -->
                    <div class="mb-3">
                        <label for="id" class="form-label">Id:</label>
                        <input
                            type="text"
                            class="form-control"
                            id="id"
                            name="id"
                            value="<?= htmlspecialchars((string) $receta->id, ENT_QUOTES, 'UTF-8') ?>"
                            readonly>
                    </div>

                    <!-- Campo Título -->
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título:</label>
                        <input
                            type="text"
                            class="form-control"
                            id="titulo"
                            name="titulo"
                            maxlength="120"
                            value="<?= htmlspecialchars((string) $receta->titulo, ENT_QUOTES, 'UTF-8') ?>"
                            required>
                    </div>

                    <!-- Campo Descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input
                            type="text"
                            class="form-control"
                            id="descripcion"
                            name="descripcion"
                            value="<?= htmlspecialchars((string) ($receta->descripcion ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>

                    <!-- Campo Tiempo en minutos -->
                    <div class="mb-3">
                        <label for="tiempo_minutos" class="form-label">Tiempo (minutos):</label>
                        <input
                            type="number"
                            min="1"
                            step="1"
                            class="form-control"
                            id="tiempo_minutos"
                            name="tiempo_minutos"
                            value="<?= (int) $receta->tiempo_minutos ?>"
                            required>
                    </div>

                    <!-- Campo Raciones -->
                    <div class="mb-3">
                        <label for="raciones" class="form-label">Raciones:</label>
                        <input
                            type="number"
                            min="1"
                            step="1"
                            class="form-control"
                            id="raciones"
                            name="raciones"
                            value="<?= (int) $receta->raciones ?>"
                            required>
                    </div>

                    <!-- Desplegable de Dificultad con opción preseleccionada -->
                    <div class="mb-3">
                        <label for="dificultad" class="form-label">Dificultad:</label>
                        <select class="form-control" id="dificultad" name="dificultad" required>
                            <?php foreach ($dificultades as $valor => $texto): ?>
                                <option
                                    value="<?= htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= (string) $receta->dificultad === (string) $valor ? 'selected' : '' ?>>
                                    <?= htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Desplegable de Categoría con opción preseleccionada -->
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría:</label>
                        <select class="form-control" id="categoria_id" name="categoria_id" required>
                            <?php foreach ($categorias as $idCat => $categoria): ?>
                                <option
                                    value="<?= (int) $idCat ?>"
                                    <?= (int) $receta->categoria_id === (int) $idCat ? 'selected' : '' ?>>
                                    <?= htmlspecialchars((string) $categoria, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Checkboxes de Ingredientes marcando los ya asignados a la receta -->
                    <div class="mb-3">
                        <label class="form-label">Ingredientes:</label>
                        <div class="checkbox-group d-flex flex-wrap gap-3">
                            <?php foreach ($ingredientes as $id_ingrediente => $ingrediente) : ?>
                                <div class="form-field">
                                    <input
                                        type="checkbox"
                                        name="ingredientes[]"
                                        id="ingrediente_<?= (int) $id_ingrediente ?>"
                                        class="check theme-secondary"
                                        value="<?= (int) $id_ingrediente ?>"
                                        <?= in_array((int) $id_ingrediente, $ingredientesReceta, true) ? 'checked' : '' ?> />
                                    <label for="ingrediente_<?= (int) $id_ingrediente ?>">
                                        <?= htmlspecialchars($ingrediente, ENT_QUOTES, 'UTF-8') ?>
                                    </label>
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
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>