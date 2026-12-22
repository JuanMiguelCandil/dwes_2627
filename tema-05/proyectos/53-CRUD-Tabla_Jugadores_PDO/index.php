<?php
    // Controlador principal: obtiene todos los jugadores y renderiza el listado.
    require_once('config/configDB.php');
    require_once('class/Conexion.php');
    require_once('class/Jugador.php');
    require_once('models/JugadorModel.php');

    $conexion = new JugadorModel();
    $jugadores =$conexion->get_all();

    require_once('views/index.view.php');
