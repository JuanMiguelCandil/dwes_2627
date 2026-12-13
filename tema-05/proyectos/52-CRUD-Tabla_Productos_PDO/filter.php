<?php

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

$db = null;

try {
    $expresion = trim((string) ($_GET['expresion'] ?? ''));

    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    $productos = $productoModel->filterProductos($expresion);
    $notify = $expresion !== ''
        ? 'Filtro aplicado: "' . $expresion . '".'
        : 'Mostrando todos los productos.';

    require_once __DIR__ . '/views/index.view.php';
} catch (Throwable $e) {
    $error = $e->getMessage();
    require_once __DIR__ . '/views/error.view.php';
} finally {
    $db = null;
}