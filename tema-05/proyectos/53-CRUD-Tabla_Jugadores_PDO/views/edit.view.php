<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.3 - Editar Jugador</title>
</head>

<body style="padding-bottom: 5rem;">
    <div class="container mt-3">
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Editar Jugador #<?= htmlspecialchars((string) $jugador->id) ?></legend>

                <form action="update.php?id=<?= (int) $jugador->id ?>" method="post">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input
                            type="text"
                            class="form-control"
                            id="nombre"
                            name="nombre"
                            value="<?= htmlspecialchars((string) $jugador->nombre) ?>"
                            maxlength="100"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="pais" class="form-label">País:</label>
                        <input
                            type="text"
                            class="form-control"
                            id="pais"
                            name="pais"
                            value="<?= htmlspecialchars((string) $jugador->pais) ?>"
                            maxlength="60"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento:</label>
                        <input
                            type="date"
                            class="form-control"
                            id="fecha_nacimiento"
                            name="fecha_nacimiento"
                            value="<?= htmlspecialchars((string) $jugador->fecha_nacimiento) ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="valoracion" class="form-label">Valoración (0 - 10):</label>
                        <input
                            type="number"
                            min="0"
                            max="10"
                            step="0.1"
                            class="form-control"
                            id="valoracion"
                            name="valoracion"
                            value="<?= htmlspecialchars((string) $jugador->valoracion) ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="equipo_id" class="form-label">Equipo:</label>
                        <select class="form-control combobox-toggle" id="equipo_id" name="equipo_id" required>
                            <?php foreach ($equipos as $equipo): ?>
                                <option
                                    value="<?= (int) $equipo->id ?>"
                                    <?= (int) $jugador->equipo_id === (int) $equipo->id ? 'selected' : '' ?>>
                                    <?= htmlspecialchars((string) $equipo->nombre) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Checkboxes de posiciones marcando las ya asociadas al jugador -->
                    <div class="mb-3">
                        <label class="form-label d-block">Posiciones:</label>
                        <?php foreach ($posiciones as $pos): ?>
                            <div class="form-check form-check-inline">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="pos_<?= (int) $pos->id ?>"
                                    name="posiciones[]"
                                    value="<?= (int) $pos->id ?>"
                                    <?= in_array((int) $pos->id, array_map('intval', $posiciones_jugador), true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="pos_<?= (int) $pos->id ?>">
                                    <?= htmlspecialchars((string) $pos->nombre) ?>
                                </label>
                            </div>
                            <div class="form-check form-check-inline me-3">
                                <input
                                    class="form-check-input"
                                    type="radio"
                                    id="prin_<?= (int) $pos->id ?>"
                                    name="posicion_principal"
                                    value="<?= (int) $pos->id ?>"
                                    <?= (int) ($posicion_principal ?? 0) === (int) $pos->id ? 'checked' : '' ?>>
                                <label class="form-check-label" for="prin_<?= (int) $pos->id ?>">
                                    Principal
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mb-3">
                        <label for="dorsal" class="form-label">Dorsal:</label>
                        <input
                            type="number"
                            min="1"
                            max="99"
                            step="1"
                            class="form-control"
                            id="dorsal"
                            name="dorsal"
                            value="<?= htmlspecialchars((string) ($jugador->dorsal ?? '')) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="altura_cm" class="form-label">Altura (cm):</label>
                        <input
                            type="number"
                            min="140"
                            max="220"
                            step="1"
                            class="form-control"
                            id="altura_cm"
                            name="altura_cm"
                            value="<?= htmlspecialchars((string) ($jugador->altura_cm ?? '')) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="pie_habil" class="form-label">Pie hábil:</label>
                        <select class="form-control" id="pie_habil" name="pie_habil" required>
                            <option value="derecho" <?= $jugador->pie_habil === 'derecho' ? 'selected' : '' ?>>Derecho</option>
                            <option value="izquierdo" <?= $jugador->pie_habil === 'izquierdo' ? 'selected' : '' ?>>Izquierdo</option>
                            <option value="ambos" <?= $jugador->pie_habil === 'ambos' ? 'selected' : '' ?>>Ambos</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="valor_mercado_millones" class="form-label">Valor de mercado (M€):</label>
                        <input
                            type="number"
                            min="0"
                            step="0.01"
                            class="form-control"
                            id="valor_mercado_millones"
                            name="valor_mercado_millones"
                            value="<?= htmlspecialchars((string) $jugador->valor_mercado_millones) ?>"
                            required>
                    </div>

                    <div class="mb-3 form-check">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="internacional"
                            name="internacional"
                            value="1"
                            <?= $jugador->internacional ? 'checked' : '' ?>>
                        <label class="form-check-label" for="internacional">Internacional</label>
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