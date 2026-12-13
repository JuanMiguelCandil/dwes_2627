<?php

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

$db = null;

try {
    $id = (int) ($_GET['id'] ?? 0);

    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    if ($productoModel->deleteProducto($id)) {
        $notify = 'Producto eliminado correctamente.';
    } else {
        $error = 'No se eliminó ningún producto (puede que no exista).';
    }

    $productos = $productoModel->obtenerProductos();
    require_once __DIR__ . '/views/index.view.php';
} catch (Throwable $e) {
    $error = $e->getMessage();
    require_once __DIR__ . '/views/error.view.php';
} finally {
    $db = null;
}