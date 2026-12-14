<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.2 - Detalle de Producto</title>
</head>

<body>
    <div class="container mt-3">
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Detalle del Producto #<?= htmlspecialchars((string) $producto->id) ?></legend>

                <!-- Campos en modo solo lectura -->
                <div class="mb-3">
                    <label class="form-label">Nombre:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) $producto->nombre) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) ($producto->descripcion ?? '')) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Categoría:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) $producto->categoria) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Etiquetas:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) ($producto->etiquetas ?? 'Sin etiquetas')) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) $producto->stock) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio:</label>
                    <input type="text" class="form-control" value="<?= number_format((float) $producto->precio, 2, ',', '.') ?> €" disabled>
                </div>

                <br>
                <a class="btn-solid theme-primary" href="index.php" role="button">Volver</a>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>