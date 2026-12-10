<?php

/**
 * Controlador: new.php
 * Carga el listado de categorías y un objeto Producto vacío para mostrar
 * el formulario de alta de un nuevo producto en views/new.view.php.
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
    // Abre la conexión con MySQL e instancia el modelo inyectándole la conexión
    $db = new Conexion();
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene las categorías disponibles para rellenar el selector del formulario
    $categorias = $productoModel->obtenerCategorias();

    // Instancia un producto vacío para la vista del formulario
    $producto = new Producto();

    // Carga la vista del formulario de nuevo producto
    require_once __DIR__ . '/views/new.view.php';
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