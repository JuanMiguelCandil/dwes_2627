<?php

/**
 * Controlador: edit.php
 * Recibe el ID de un producto por GET, carga sus datos y el listado de categorías
 * para mostrar el formulario de edición en views/edit.view.php.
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

    // Comprueba que el ID sea un número entero positivo válido
    if ($id <= 0) {
        throw new Exception('ID de producto no válido.');
    }

    // Abre la conexión con MySQL e instancia el modelo inyectándole la conexión
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // Busca el producto por su ID
    $producto = $productoModel->readProducto($id);

    // Si no existe ningún producto con ese ID, lanza una excepción
    if (!$producto) {
        throw new Exception("No se ha encontrado el producto con ID {$id}.");
    }

    // Obtiene las categorías para rellenar el desplegable del formulario
    $categorias = $productoModel->obtenerCategorias();

    // Carga la vista de edición con los datos del producto y las categorías
    require_once __DIR__ . '/views/edit.view.php';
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