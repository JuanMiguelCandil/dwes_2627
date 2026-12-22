<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Tabla de Jugadores - PDO</title>
</head>

<body style="padding-bottom: 5rem;">
    <div class="container mt-3">
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/error.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/notify.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/menu.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Tabla de Jugadores</legend>

                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col" class="text-end">Id</th>
                            <th scope="col">Nombre</th>
                            <th scope="col">Equipo</th>
                            <th scope="col">País</th>
                            <th scope="col">F. Nac.</th>
                            <th scope="col">Val.</th>
                            <th scope="col">Int.</th>
                            <th scope="col">Dorsal</th>
                            <th scope="col">Altura</th>
                            <th scope="col">Pie</th>
                            <th scope="col" class="text-end">Valor (€M)</th>
                            <th scope="col">Posiciones</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Recorre el PDOStatement en modo FETCH_OBJ -->
                        <?php foreach ($jugadores as $jugador): ?>
                            <tr>
                                <th scope="row" class="text-end"><?= htmlspecialchars((string) $jugador->id) ?></th>
                                <td><?= htmlspecialchars((string) $jugador->nombre) ?></td>
                                <td><?= htmlspecialchars((string) $jugador->equipo) ?></td>
                                <td><?= htmlspecialchars((string) $jugador->pais) ?></td>
                                <td><?= htmlspecialchars((string) $jugador->fecha_nacimiento) ?></td>
                                <td class="text-end"><?= htmlspecialchars((string) $jugador->valoracion) ?></td>
                                <td><?= $jugador->internacional ? 'Sí' : 'No' ?></td>
                                <td class="text-end"><?= htmlspecialchars((string) ($jugador->dorsal ?? '')) ?></td>
                                <td class="text-end"><?= htmlspecialchars((string) ($jugador->altura_cm ?? '')) ?></td>
                                <td><?= htmlspecialchars((string) $jugador->pie_habil) ?></td>
                                <td class="text-end"><?= number_format((float) $jugador->valor_mercado_millones, 2, ',', '.') ?> €</td>
                                <td><?= htmlspecialchars((string) ($jugador->posiciones ?? '')) ?></td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Acciones Jugador">
                                        <a href="edit.php?id=<?= (int) $jugador->id ?>" class="btn-outline theme-primary" title="Editar">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="delete.php?id=<?= (int) $jugador->id ?>"
                                            class="btn-outline theme-danger"
                                            title="Eliminar"
                                            onclick="return confirm('¿Confirmar eliminación del jugador?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                        <a href="show.php?id=<?= (int) $jugador->id ?>" class="btn-outline theme-warning" title="Mostrar">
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
                            <td colspan="12"><?= $jugadores->rowCount() ?></td>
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