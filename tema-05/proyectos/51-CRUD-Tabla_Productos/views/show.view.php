<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.1 - Detalle de Producto</title>
</head>

<body>
    <div class="container mt-3">
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Detalle del Producto #<?= htmlspecialchars((string) ($producto->id ?? '')) ?></legend>

                <?php
                // Resolver el nombre de la categoría a partir de $categorias (array de arrays) o de $producto->categoria
                $nombreCategoria = (string) ($producto->categoria ?? '');
                if ($nombreCategoria === '' && !empty($categorias) && is_array($categorias)) {
                    foreach ($categorias as $categoria) {
                        if ((int) ($categoria['id'] ?? 0) === (int) ($producto->categoria_id ?? 0)) {
                            $nombreCategoria = (string) ($categoria['categoria'] ?? $categoria['nombre'] ?? '');
                            break;
                        }
                    }
                }
                ?>

                <!-- Campos en modo solo lectura -->
                <div class="mb-3">
                    <label for="id" class="form-label">ID:</label>
                    <input type="text" id="id" class="form-control" value="<?= htmlspecialchars((string) ($producto->id ?? '')) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nombre:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) ($producto->nombre ?? '')) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) ($producto->descripcion ?? '')) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Categoría:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($nombreCategoria) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) ($producto->stock ?? '')) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio:</label>
                    <input type="text" class="form-control" value="<?= number_format((float) ($producto->precio ?? 0), 2, ',', '.') ?> €" disabled>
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