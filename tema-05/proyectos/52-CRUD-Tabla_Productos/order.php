<?php

/**
 * Controlador: order.php
 * Recibe un criterio de ordenación (1 a 6) por GET, ordena los productos mediante
 * ProductoModel y muestra el listado con una notificación o desvía a la vista de error.
 */

// Activa la comprobación estricta de tipos en este archivo
declare(strict_types=1);

// Carga la configuración de la base de datos, las clases de conexión/entidad y el modelo
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// Inicializa la conexión para poder cerrarla de forma segura en finally
$db = null;

// Mapa de criterios válidos (número de columna => nombre legible para la notificación)
$criterios = [
    1 => 'ID',
    2 => 'Nombre',
    3 => 'Descripción',
    4 => 'Categoría',
    5 => 'Stock',
    6 => 'Precio',
];

try {
    // Recoge el criterio por GET y, si no es válido, aplica el valor 1 (ID) por defecto
    $criterio = isset($_GET['criterio']) ? (int) $_GET['criterio'] : 1;
    if (!array_key_exists($criterio, $criterios)) {
        $criterio = 1;
    }

    // Abre la conexión con MySQL e instancia el modelo inyectándole la conexión
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene los productos ordenados de forma ascendente por la columna indicada
    $productos = $productoModel->orderProductos($criterio);

    // Prepara el mensaje informativo con el criterio aplicado
    $notify = "Productos ordenados de forma ascendente por: {$criterios[$criterio]}";

    // Carga la vista principal con el listado ordenado y la notificación
    require_once __DIR__ . '/views/index.view.php';
} catch (Throwable $e) {
    // Captura cualquier excepción o error y desvía a la vista de error
    $error = $e->getMessage();
    require_once __DIR__ . '/views/error.view.php';
} finally {
    // Cierra la conexión si se llegó a instanciar Conexion
    if ($db instanceof Conexion) {
        $db->cerrarConexion();
    }
}