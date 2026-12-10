<?php

/**
 * Controlador: update.php
 * Recibe el ID por GET y los campos modificados por POST, actualiza el producto
 * mediante ProductoModel y muestra el listado con una notificación o desvía a error.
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
    // Recoge y valida que el ID recibido por GET sea un entero positivo
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        throw new Exception('ID de producto no válido para actualizar.');
    }

    // Recoge los datos enviados por POST desde el formulario de edición
    $nombre = $_POST['nombre'] ?? null;
    $descripcion = $_POST['descripcion'] ?? null;

    // Convierte precio a float y stock a int si vienen informados; si no, deja null
    $precio = isset($_POST['precio']) && $_POST['precio'] !== '' ? (float) $_POST['precio'] : null;
    $stock = isset($_POST['stock']) && $_POST['stock'] !== '' ? (int) $_POST['stock'] : null;

    // Admite tanto 'categoria_id' como 'categoria' por compatibilidad con el formulario
    $categoria_id = isset($_POST['categoria_id']) && $_POST['categoria_id'] !== ''
        ? (int) $_POST['categoria_id']
        : (isset($_POST['categoria']) && $_POST['categoria'] !== '' ? (int) $_POST['categoria'] : null);

    // Construye el objeto Producto con los datos actualizados
    $producto = new Producto(
        $id,
        $nombre,
        $descripcion,
        $precio,
        $stock,
        $categoria_id
    );

    // Abre la conexión con MySQL e instancia el modelo inyectándole la conexión
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // Actualiza el registro en la base de datos y prepara el mensaje de notificación o error
    if ($productoModel->updateProducto($producto, $id)) {
        $notify = 'Producto actualizado correctamente';
    } else {
        $error = 'Error al actualizar el producto';
    }

    // Recarga el listado de productos y muestra index.view.php
    $productos = $productoModel->obtenerProductos();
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