<?php

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

$db = null;

try {
    $criterio = (int) ($_GET['criterio'] ?? 1);
    if ($criterio < 1 || $criterio > 7) {
        $criterio = 1;
    }

    // Mapa de criterios para mostrar en el mensaje de notificación
    $nombresCriterio = [
        1 => 'ID',
        2 => 'Nombre',
        3 => 'Descripción',
        4 => 'Categoría',
        5 => 'Etiquetas',
        6 => 'Stock',
        7 => 'Precio',
    ];

    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    $productos = $productoModel->orderProductos($criterio);
    $notify = 'Productos ordenados por: ' . $nombresCriterio[$criterio] . ' (ASC).';

    require_once __DIR__ . '/views/index.view.php';
} catch (Throwable $e) {
    $error = $e->getMessage();
    require_once __DIR__ . '/views/error.view.php';
} finally {
    $db = null;
}