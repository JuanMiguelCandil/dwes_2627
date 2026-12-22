<?php
    // Elimina el jugador indicado por id y vuelve al listado con notificación.
    require_once('config/configDB.php');
    require_once('class/Conexion.php');
    require_once('class/Jugador.php');
    require_once('models/JugadorModel.php');

    $id = $_GET['id'] ?? null;

    $conexion = new JugadorModel();
    $conexion->delete($id);

    $jugadores = $conexion->get_all();
    $notify = "Jugador eliminado correctamente.";

    require_once('views/index.view.php');
