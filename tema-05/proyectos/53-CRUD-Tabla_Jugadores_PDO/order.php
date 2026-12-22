<?php
    // Ordena el listado de jugadores según el criterio recibido por GET.
    require_once('config/configDB.php');
    require_once('class/Conexion.php');
    require_once('class/Jugador.php');
    require_once('models/JugadorModel.php');

    $criterio = $_GET['criterio'] ?? 1;

    $conexion = new JugadorModel();
    $jugadores = $conexion->order($criterio);

    require_once('views/index.view.php');
