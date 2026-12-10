<?php

/**
 * Controlador: delete.php
 * Recibe el ID de un producto por GET, solicita su eliminación a ProductoModel
 * y muestra el listado actualizado con una notificación o desvía a la vista de error.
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
    // Recoge y convierte a entero el parámetro 'id' recibido por GET
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    // Valida que el ID sea un entero positivo
    if ($id <= 0) {
        throw new Exception('ID de producto no válido para eliminar.');
    }

    // Abre la conexión con MySQL e instancia el modelo inyectándole la conexión
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // Ejecuta el borrado y prepara el mensaje correspondiente para la vista
    if ($productoModel->deleteProducto($id)) {
        $notify = 'Producto eliminado correctamente';
    } else {
        $error = 'Error al eliminar el producto';
    }

    // Recarga el listado de productos y muestra index.view.php
    $productos = $productoModel->obtenerProductos();
    require_once __DIR__ . '/views/index.view.php';
} catch (Throwable $e) {
    // Captura cualquier excepción o error y muestra views/error.view.php
    $error = $e->getMessage();
    require_once __DIR__ . '/views/error.view.php';
} finally {
    // Cierra la conexión si se llegó a instanciar Conexion
    if ($db instanceof Conexion) {
        $db->cerrarConexion();
    }
}