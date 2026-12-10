<?php

/**
 * Controlador: filter.php
 * Recibe una expresión de búsqueda por GET, filtra los productos mediante ProductoModel
 * y muestra el listado resultante con una notificación o desvía a la vista de error.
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

try {
    // Recoge la expresión de búsqueda enviada por GET y elimina espacios en los extremos
    $expresion = isset($_GET['expresion']) ? trim((string) $_GET['expresion']) : '';

    // Abre la conexión con MySQL e instancia el modelo inyectándole la conexión
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // Ejecuta el filtrado de productos según la expresión introducida
    $productos = $productoModel->filterProductos($expresion);

    // Prepara el mensaje informativo indicando si se aplicó algún filtro o no
    $notify = $expresion !== ''
        ? "Productos filtrados por la expresión: \"{$expresion}\""
        : 'Mostrando todos los productos (sin filtro)';

    // Carga la vista principal con los productos filtrados y la notificación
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