<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.3 - Detalle de Jugador</title>
</head>

<body style="padding-bottom: 5rem;">
    <div class="container mt-3">
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Detalle del Jugador #<?= htmlspecialchars((string) $jugador->id) ?></legend>

                <!-- Campos en modo solo lectura -->
                <div class="mb-3">
                    <label class="form-label">ID:</label>
                    <input type="text" class="form-control" value="<?= (int) $jugador->id ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nombre:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) $jugador->nombre) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">País:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) $jugador->pais) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha de nacimiento:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) $jugador->fecha_nacimiento) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Valoración:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) $jugador->valoracion) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Equipo:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) $jugador->equipo) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Posiciones:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) ($jugador->posiciones ?? 'Sin posiciones')) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Internacional:</label>
                    <input type="text" class="form-control" value="<?= $jugador->internacional ? 'Sí' : 'No' ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dorsal:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) ($jugador->dorsal ?? '')) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Altura (cm):</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) ($jugador->altura_cm ?? '')) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pie hábil:</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars((string) $jugador->pie_habil) ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Valor de mercado:</label>
                    <input type="text" class="form-control" value="<?= number_format((float) $jugador->valor_mercado_millones, 2, ',', '.') ?> €" disabled>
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