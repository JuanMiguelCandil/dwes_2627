<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Tabla de Productos - PDO</title>
</head>

<body>
    <div class="container mt-3">
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/error.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/notify.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/menu.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Tabla de Productos</legend>

                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col" class="text-end">Id</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Etiquetas</th>
                            <th scope="col" class="text-end">Stock</th>
                            <th scope="col" class="text-end">Precio</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Recorre el PDOStatement en modo FETCH_OBJ -->
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <th scope="row" class="text-end"><?= htmlspecialchars((string) $producto->id) ?></th>
                                <td><?= htmlspecialchars((string) $producto->nombre) ?></td>
                                <td><?= htmlspecialchars((string) ($producto->descripcion ?? '')) ?></td>
                                <td><?= htmlspecialchars((string) $producto->categoria) ?></td>
                                <td><?= htmlspecialchars((string) ($producto->etiquetas ?? '')) ?></td>
                                <td class="text-end"><?= htmlspecialchars((string) $producto->stock) ?></td>
                                <td class="text-end"><?= number_format((float) $producto->precio, 2, ',', '.') ?> €</td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Acciones Producto">
                                        <a href="edit.php?id=<?= (int) $producto->id ?>" class="btn-outline theme-primary" title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="delete.php?id=<?= (int) $producto->id ?>"
                                            class="btn-outline theme-danger"
                                            title="Eliminar"
                                            onclick="return confirm('¿Confirmar eliminación del producto?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                        <a href="show.php?id=<?= (int) $producto->id ?>" class="btn-outline theme-warning" title="Mostrar">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <td colspan="7"><?= $productos->rowCount() ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>