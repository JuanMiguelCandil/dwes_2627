<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Recetas - Detalle de Receta</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Detalle de la Receta</legend>

                <!-- Controles en modo solo lectura (disabled) -->
                <div class="mb-3">
                    <label for="id" class="form-label">Id:</label>
                    <input type="text" class="form-control" id="id" value="<?= htmlspecialchars((string) $receta->id, ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="titulo" class="form-label">Título:</label>
                    <input type="text" class="form-control" id="titulo" value="<?= htmlspecialchars((string) $receta->titulo, ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <input type="text" class="form-control" id="descripcion" value="<?= htmlspecialchars((string) ($receta->descripcion ?? ''), ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="categoria" class="form-label">Categoría:</label>
                    <input type="text" class="form-control" id="categoria" value="<?= htmlspecialchars((string) $receta->categoria, ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="ingredientes" class="form-label">Ingredientes:</label>
                    <input type="text" class="form-control" id="ingredientes" value="<?= htmlspecialchars((string) ($receta->ingredientes ?? ''), ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="tiempo_minutos" class="form-label">Tiempo (minutos):</label>
                    <input type="text" class="form-control" id="tiempo_minutos" value="<?= htmlspecialchars((string) $receta->tiempo_minutos, ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="raciones" class="form-label">Raciones:</label>
                    <input type="text" class="form-control" id="raciones" value="<?= htmlspecialchars((string) $receta->raciones, ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>

                <div class="mb-3">
                    <label for="dificultad" class="form-label">Dificultad:</label>
                    <?php $dificultadFormateada = RecetaModel::DIFICULTADES[$receta->dificultad] ?? $receta->dificultad; ?>
                    <input type="text" class="form-control" id="dificultad" value="<?= htmlspecialchars((string) $dificultadFormateada, ENT_QUOTES, 'UTF-8') ?>" disabled>
                </div>

                <br>
                <!-- Único botón Volver a index.php -->
                <a class="btn-solid theme-primary" href="index.php" role="button">Volver</a>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>