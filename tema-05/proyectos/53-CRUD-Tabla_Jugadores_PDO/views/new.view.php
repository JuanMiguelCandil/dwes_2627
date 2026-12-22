<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.3 - Nuevo Jugador</title>
</head>

<body style="padding-bottom: 5rem;">
    <div class="container mt-3">
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Formulario Nuevo Jugador</legend>

                <form action="create.php" method="post">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="pais" class="form-label">País:</label>
                        <input type="text" class="form-control" id="pais" name="pais" maxlength="60" required>
                    </div>

                    <div class="mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento:</label>
                        <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                    </div>

                    <div class="mb-3">
                        <label for="valoracion" class="form-label">Valoración (0 - 10):</label>
                        <input type="number" min="0" max="10" step="0.1" class="form-control" id="valoracion" name="valoracion" required>
                    </div>

                    <!-- Desplegable de equipos -->
                    <div class="mb-3">
                        <label for="equipo_id" class="form-label">Equipo:</label>
                        <select class="form-control combobox-toggle" id="equipo_id" name="equipo_id" required>
                            <option value="" selected disabled>Seleccione Equipo...</option>
                            <?php foreach ($equipos as $equipo): ?>
                                <option value="<?= (int) $equipo->id ?>"><?= htmlspecialchars((string) $equipo->nombre) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Checkboxes de posiciones y selección de principal -->
                    <div class="mb-3">
                        <label class="form-label d-block">Posiciones:</label>
                        <?php foreach ($posiciones as $pos): ?>
                            <div class="form-check form-check-inline">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="pos_<?= (int) $pos->id ?>"
                                    name="posiciones[]"
                                    value="<?= (int) $pos->id ?>">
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
                                    value="<?= (int) $pos->id ?>">
                                <label class="form-check-label" for="prin_<?= (int) $pos->id ?>">
                                    Principal
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mb-3">
                        <label for="dorsal" class="form-label">Dorsal:</label>
                        <input type="number" min="1" max="99" step="1" class="form-control" id="dorsal" name="dorsal">
                    </div>

                    <div class="mb-3">
                        <label for="altura_cm" class="form-label">Altura (cm):</label>
                        <input type="number" min="140" max="220" step="1" class="form-control" id="altura_cm" name="altura_cm">
                    </div>

                    <div class="mb-3">
                        <label for="pie_habil" class="form-label">Pie hábil:</label>
                        <select class="form-control" id="pie_habil" name="pie_habil" required>
                            <option value="derecho" selected>Derecho</option>
                            <option value="izquierdo">Izquierdo</option>
                            <option value="ambos">Ambos</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="valor_mercado_millones" class="form-label">Valor de mercado (M€):</label>
                        <input type="number" min="0" step="0.01" class="form-control" id="valor_mercado_millones" name="valor_mercado_millones" value="0.00" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="internacional" name="internacional" value="1">
                        <label class="form-check-label" for="internacional">Internacional</label>
                    </div>

                    <br>
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>
                        <button type="reset" class="btn-solid theme-warning">Borrar</button>
                        <button type="submit" class="btn-solid theme-primary">Crear Jugador</button>
                    </div>
                </form>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>