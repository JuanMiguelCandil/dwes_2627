<?php
    // Recupera el jugador, catálogos y sus posiciones actuales para el formulario de edición.
    require_once('config/configDB.php');
    require_once('class/Conexion.php');
    require_once('class/Jugador.php');
    require_once('models/JugadorModel.php');

    $id = $_GET['id'] ?? null;

    $conexion = new JugadorModel();
    $jugador = $conexion->read($id);
    $equipos = $conexion->get_equipos();
    $posiciones = $conexion->get_posiciones();

    $pos_actuales = $conexion->get_posiciones_by_jugador($id);
    $posiciones_jugador = [];
    $posicion_principal = null;

    // Separa los ids asignados y cuál de ellos es la posición principal.
    foreach ($pos_actuales as $pa) {
        $posiciones_jugador[] = $pa->posicion_id;
        if ($pa->es_principal) {
            $posicion_principal = $pa->posicion_id;
        }
    }

    require_once('views/edit.view.php');
