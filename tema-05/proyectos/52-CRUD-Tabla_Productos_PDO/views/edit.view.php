<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.2 - Editar Producto</title>
</head>

<body>
    <div class="container mt-3">
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Editar Producto #<?= htmlspecialchars((string) $producto->id) ?></legend>

                <form action="update.php?id=<?= (int) $producto->id ?>" method="post">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input
                            type="text"
                            class="form-control"
                            id="nombre"
                            name="nombre"
                            value="<?= htmlspecialchars((string) $producto->nombre) ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input
                            type="text"
                            class="form-control"
                            id="descripcion"
                            name="descripcion"
                            value="<?= htmlspecialchars((string) ($producto->descripcion ?? '')) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría:</label>
                        <select class="form-control combobox-toggle" id="categoria_id" name="categoria_id" required>
                            <?php foreach ($categorias as $catId => $catNombre): ?>
                                <option
                                    value="<?= (int) $catId ?>"
                                    <?= (int) $producto->categoria_id === (int) $catId ? 'selected' : '' ?>>
                                    <?= htmlspecialchars((string) $catNombre) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Checkboxes de etiquetas marcando las ya asociadas al producto -->
                    <div class="mb-3">
                        <label class="form-label d-block">Etiquetas:</label>
                        <?php foreach ($etiquetas as $etiId => $etiNombre): ?>
                            <div class="form-check form-check-inline">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="etiqueta_<?= (int) $etiId ?>"
                                    name="etiquetas[]"
                                    value="<?= (int) $etiId ?>"
                                    <?= in_array((int) $etiId, $etiquetasProducto, true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="etiqueta_<?= (int) $etiId ?>">
                                    <?= htmlspecialchars((string) $etiNombre) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input
                            type="number"
                            min="0"
                            step="1"
                            class="form-control"
                            id="stock"
                            name="stock"
                            value="<?= htmlspecialchars((string) $producto->stock) ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input
                            type="number"
                            min="0"
                            step="0.01"
                            class="form-control"
                            id="precio"
                            name="precio"
                            value="<?= htmlspecialchars((string) $producto->precio) ?>"
                            required>
                    </div>

                    <br>
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>
                        <button type="submit" class="btn-solid theme-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>