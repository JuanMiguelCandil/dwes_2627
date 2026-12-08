<!doctype html>
<html lang="es">

<head>
    <!-- Carga de estilos y cabecera común -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.1 - Detalle de Producto</title>
</head>

<body>
    <!-- Contenedor principal -->
    <div class="container mt-3">

        <!-- Cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <!-- Contenido principal en modo solo lectura -->
        <main>
            <div class="content">
                <legend>Detalle de Producto</legend>

                <!-- nombre (solo lectura) -->
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre:</label>
                    <input type="text"
                        class="form-control"
                        id="nombre"
                        name="nombre"
                        value="<?= htmlspecialchars((string) ($producto->nombre ?? '')) ?>"
                        readonly>
                </div>

                <!-- descripción (solo lectura) -->
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <input type="text"
                        class="form-control"
                        id="descripcion"
                        name="descripcion"
                        value="<?= htmlspecialchars((string) ($producto->descripcion ?? '')) ?>"
                        readonly>
                </div>

                <!-- categoría (deshabilitada para evitar cambios) -->
                <div class="mb-3">
                    <label for="categoria_id" class="form-label">Categoría:</label>
                    <select class="form-select" id="categoria_id" name="categoria_id" disabled>
                        <?php foreach ($categorias as $categoria) : ?>
                            <option value="<?= htmlspecialchars((string) $categoria['id']) ?>"
                                <?= ((int) ($producto->categoria_id ?? 0) === (int) $categoria['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars((string) ($categoria['categoria'] ?? $categoria['nombre'] ?? '')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- stock (solo lectura) -->
                <div class="mb-3">
                    <label for="stock" class="form-label">Stock:</label>
                    <input type="number"
                        min="0"
                        step="1"
                        class="form-control"
                        id="stock"
                        name="stock"
                        value="<?= htmlspecialchars((string) ($producto->stock ?? '')) ?>"
                        readonly>
                </div>

                <!-- precio (solo lectura) -->
                <div class="mb-3">
                    <label for="precio" class="form-label">Precio:</label>
                    <input type="number"
                        min="0"
                        step="0.01"
                        class="form-control"
                        id="precio"
                        name="precio"
                        value="<?= htmlspecialchars((string) ($producto->precio ?? '')) ?>"
                        readonly>
                </div>

                <br>
                <!-- Botón para volver al listado principal -->
                <div class="btn-group" role="group">
                    <a class="btn-solid theme-info" href="index.php" role="button">Volver</a>
                </div>
            </div>
        </main>

        <!-- Pie de página y scripts de Bootstrap -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>