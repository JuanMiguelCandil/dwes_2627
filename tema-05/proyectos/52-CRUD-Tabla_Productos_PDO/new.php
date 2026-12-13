<?php

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

$db = null;

try {
    // Abre la conexión PDO y obtiene categorías, etiquetas y un producto vacío para el formulario
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    $categorias = $productoModel->obtenerCategorias();
    $etiquetas = $productoModel->obtenerEtiquetas();
    $producto = new Producto();

    require_once __DIR__ . '/views/new.view.php';
} catch (Throwable $e) {
    $error = $e->getMessage();
    require_once __DIR__ . '/views/error.view.php';
} finally {
    // Cierra la conexión PDO al terminar el controlador
    $db = null;
}