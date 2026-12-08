<?php

/**
 * Controlador: create.php
 * Recibe los datos de un nuevo producto por POST, lo guarda en la base de datos
 * mediante ProductoModel y muestra el listado actualizado o la vista de error.
 */

// Activa la comprobación estricta de tipos en este archivo
declare(strict_types=1);

// Carga la configuración de la base de datos, las clases de conexión/entidad y el modelo
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// Inicializa la variable de conexión para poder cerrarla de forma segura en finally
$db = null;

try {
    // Recoge los datos enviados desde el formulario (new.view.php)
    $nombre = $_POST['nombre'] ?? null;
    $descripcion = $_POST['descripcion'] ?? null;

    // Convierte precio a float y stock a int si vienen informados; si no, deja null
    $precio = isset($_POST['precio']) && $_POST['precio'] !== '' ? (float) $_POST['precio'] : null;
    $stock = isset($_POST['stock']) && $_POST['stock'] !== '' ? (int) $_POST['stock'] : null;

    // Admite tanto 'categoria_id' como 'categoria' por compatibilidad con el formulario
    $categoria_id = isset($_POST['categoria_id']) && $_POST['categoria_id'] !== ''
        ? (int) $_POST['categoria_id']
        : (isset($_POST['categoria']) && $_POST['categoria'] !== '' ? (int) $_POST['categoria'] : null);

    // Crea la instancia de Producto (id = null porque la base de datos lo asigna automáticamente)
    $producto = new Producto(
        null,
        $nombre,
        $descripcion,
        $precio,
        $stock,
        $categoria_id
    );

    // Abre la conexión con MySQL e instancia el modelo inyectándole la conexión
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // Inserta el producto y prepara el mensaje de notificación o error para la vista
    if ($productoModel->createProducto($producto)) {
        $notify = 'Producto añadido correctamente';
    } else {
        $error = 'Error al añadir el nuevo producto';
    }

    // Obtiene el listado actualizado de productos para renderizar index.view.php
    $productos = $productoModel->obtenerProductos();
    require_once __DIR__ . '/views/index.view.php';
} catch (Throwable $e) {
    // Captura cualquier excepción o error y desvía a la vista de error
    $error = $e->getMessage();
    require_once __DIR__ . '/views/error.view.php';
} finally {
    // Cierra la conexión si se llegó a abrir, tanto si hubo éxito como si hubo error
    if ($db instanceof Conexion) {
        $db->cerrarConexion();
    }
}