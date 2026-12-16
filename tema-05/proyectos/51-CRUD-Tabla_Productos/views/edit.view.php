<!doctype html>
<html lang="es">

<head>
    <!-- Carga de estilos y cabecera común -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.1 - Editar Producto</title>
</head>

<body>
    <!-- Contenedor principal -->
    <div class="container mt-3">

        <!-- Cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Formulario Edición de Producto</legend>

                <!-- Formulario de edición enviado a update.php por POST -->
                <form action="update.php?id=<?= htmlspecialchars((string) $id) ?>" method="post">

                    <!-- Campo nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text"
                            class="form-control"
                            id="nombre"
                            name="nombre"
                            value="<?= htmlspecialchars((string) ($producto->nombre ?? '')) ?>"
                            required>
                    </div>

                    <!-- Campo descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text"
                            class="form-control"
                            id="descripcion"
                            name="descripcion"
                            value="<?= htmlspecialchars((string) ($producto->descripcion ?? '')) ?>"
                            required>
                    </div>

                    <!-- Desplegable de categorías con la categoría actual seleccionada -->
                    <div class="mb-3">
                        <label for="categoria_id" class="form-label">Categoría:</label>
                        <select class="form-control combobox-toggle" id="categoria_id" name="categoria_id" required>
                            <?php foreach ($categorias as $categoria) : ?>
                                <option value="<?= htmlspecialchars((string) $categoria['id']) ?>"
                                    <?= ((int) ($producto->categoria_id ?? 0) === (int) $categoria['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars((string) ($categoria['categoria'] ?? $categoria['nombre'] ?? '')) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Campo stock -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number"
                            min="0"
                            step="1"
                            class="form-control"
                            id="stock"
                            name="stock"
                            value="<?= htmlspecialchars((string) ($producto->stock ?? '')) ?>"
                            required>
                    </div>

                    <!-- Campo precio -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number"
                            min="0"
                            step="0.01"
                            class="form-control"
                            id="precio"
                            name="precio"
                            value="<?= htmlspecialchars((string) ($producto->precio ?? '')) ?>"
                            required>
                    </div>

                    <br>
                    <!-- Botones de cancelar y actualizar -->
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>
                        <button type="submit" class="btn-solid theme-primary">Actualizar Producto</button>
                    </div>
                </form>
            </div>
        </main>

        <!-- Pie de página y scripts de Bootstrap -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>