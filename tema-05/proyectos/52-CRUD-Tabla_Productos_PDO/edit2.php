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

    $producto = $productoModel->readProducto($id);
    if ($producto === null) {
        throw new RuntimeException("No se encontró el producto con ID {$id}.");
    }

    // Datos auxiliares para precargar categoría y marcar las etiquetas del producto
    $categorias = $productoModel->obtenerCategorias();
    $etiquetas = $productoModel->obtenerEtiquetas();
    $etiquetasProducto = $productoModel->obtenerEtiquetasProducto($id);

    require_once __DIR__ . '/views/edit.view.php';
} catch (Throwable $e) {
    $error = $e->getMessage();
    require_once __DIR__ . '/views/error.view.php';
} finally {
    $db = null;
}