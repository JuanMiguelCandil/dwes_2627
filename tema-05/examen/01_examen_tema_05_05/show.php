<?php

/*
    Controlador: show.php
    Descripción: Recibe el ID por GET, obtiene el detalle completo de la receta y carga la vista de consulta
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

// Recoger el ID de la receta por GET
$id = (int) ($_GET['id'] ?? 0);

try {
    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    // Obtener el detalle de la receta; si no existe se lanza Exception
    $receta = $recetaModel->showReceta($id);
    if ($receta === null) {
        throw new Exception("No se encontró la receta con ID {$id}.");
    }

    require_once __DIR__ . '/views/show.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}