<?php

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

$db = null;

try {
    // Recoge los campos del formulario y normaliza el array de etiquetas seleccionadas
    $nombre = trim((string) ($_POST['nombre'] ?? ''));
    $descripcion = trim((string) ($_POST['descripcion'] ?? ''));
    $precio = isset($_POST['precio']) && $_POST['precio'] !== '' ? (float) $_POST['precio'] : 0.0;
    $stock = isset($_POST['stock']) && $_POST['stock'] !== '' ? (int) $_POST['stock'] : 0;
    $categoria_id = isset($_POST['categoria_id']) && $_POST['categoria_id'] !== '' ? (int) $_POST['categoria_id'] : 0;
    $etiquetas = isset($_POST['etiquetas']) && is_array($_POST['etiquetas'])
        ? array_map('intval', $_POST['etiquetas'])
        : [];

    $producto = new Producto(null, $nombre, $descripcion, $precio, $stock, $categoria_id);

    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    if ($productoModel->createProducto($producto, $etiquetas)) {
        $notify = 'Producto añadido correctamente.';
    } else {
        $error = 'No se pudo añadir el nuevo producto.';
    }

    // Recarga el listado para mostrar la tabla actualizada con el mensaje correspondiente
    $productos = $productoModel->obtenerProductos();
    require_once __DIR__ . '/views/index.view.php';
} catch (Throwable $e) {
    $error = $e->getMessage();
    require_once __DIR__ . '/views/error.view.php';
} finally {
    $db = null;
}