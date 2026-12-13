<?php

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

$db = null;

try {
    // Abre la conexión PDO y carga el listado completo de productos
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());
    $productos = $productoModel->obtenerProductos();

    require_once __DIR__ . '/views/index.view.php';
} catch (Throwable $e) {
    $error = $e->getMessage();
    require_once __DIR__ . '/views/error.view.php';
} finally {
    // Libera la conexión PDO al finalizar la ejecución del controlador
    $db = null;
}