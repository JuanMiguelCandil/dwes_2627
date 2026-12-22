<?php
    // Carga equipos y posiciones para mostrar el formulario de alta de jugador.
    require_once('config/configDB.php');
    require_once('class/Conexion.php');
    require_once('class/Jugador.php');
    require_once('models/JugadorModel.php');

    $conexion = new JugadorModel();
    $equipos = $conexion->get_equipos();
    $posiciones = $conexion->get_posiciones();

    require_once('views/new.view.php');
