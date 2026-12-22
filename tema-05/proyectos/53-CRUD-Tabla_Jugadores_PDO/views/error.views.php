<!doctype html>
<html lang="es">

<head>
    <!-- Carga de estilos y cabecera común -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.3 - Error</title>
</head>

<body style="padding-bottom: 5rem;">
    <!-- Contenedor principal -->
    <div class="container mt-3">
        <!-- Cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <!-- Mensaje principal de error -->
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Error en la aplicación</h4>
                    <p><?= htmlspecialchars((string) ($error ?? (isset($e) && $e instanceof Throwable ? $e->getMessage() : 'Ha ocurrido un error inesperado.'))) ?></p>
                </div>

                <!-- Tabla con los detalles técnicos de la excepción si está disponible -->
                <?php if (isset($e) && $e instanceof Throwable) : ?>
                    <table class="table table-bordered table-sm">
                        <tbody>
                            <tr>
                                <th scope="row">Excepción</th>
                                <td><?= htmlspecialchars(get_class($e)) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Mensaje</th>
                                <td><?= htmlspecialchars($e->getMessage()) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Código</th>
                                <td><?= htmlspecialchars((string) $e->getCode()) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Archivo</th>
                                <td><?= htmlspecialchars($e->getFile()) ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Línea</th>
                                <td><?= htmlspecialchars((string) $e->getLine()) ?></td>
                            </tr>
                        </tbody>
                    </table>
                <?php endif; ?>

                <!-- Botón para regresar al listado principal -->
                <a class="btn-solid theme-secondary" href="index.php" role="button">Volver al inicio</a>
            </div>
        </main>

        <!-- Pie de página y scripts de Bootstrap -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>