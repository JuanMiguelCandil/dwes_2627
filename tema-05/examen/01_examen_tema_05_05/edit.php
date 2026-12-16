<?php

/*
    Controlador: edit.php
    Descripción: Recibe el ID por GET, recupera la receta, categorías, ingredientes y sus IDs asociados,
                 y carga el formulario de edición
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

// Recoger el ID de la receta a editar por GET
$id = (int) ($_GET['id'] ?? 0);

try {
    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    // Obtener la receta; si no existe se lanza Exception
    $receta = $recetaModel->readReceta($id);
    if ($receta === null) {
        throw new Exception("No se encontró la receta con ID {$id}.");
    }

    // Obtener datos auxiliares para rellenar desplegables y marcar checkboxes
    $categorias = $recetaModel->obtenerCategorias();
    $ingredientes = $recetaModel->obtenerIngredientes();
    $dificultades = RecetaModel::DIFICULTADES;
    $ingredientesReceta = $recetaModel->obtenerIngredientesReceta($id);

    require_once __DIR__ . '/views/edit.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}