<?php

/*
    Controlador: delete.php
    Descripción: Recibe el ID por GET, elimina la receta de la base de datos y recarga el listado
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

// Recoger el ID de la receta a eliminar por GET
$id = (int) ($_GET['id'] ?? 0);

try {
    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    // Eliminar la receta y definir mensaje de notificación o error según el resultado
    if ($recetaModel->deleteReceta($id)) {
        $notify = 'Receta eliminada correctamente';
    } else {
        $error = "No se encontró ninguna receta con ID {$id} para eliminar";
    }

    // Recargar el listado y mostrar la vista principal
    $recetas = $recetaModel->obtenerRecetas();

    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}