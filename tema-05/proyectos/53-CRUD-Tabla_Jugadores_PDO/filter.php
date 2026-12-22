<?php
    // Filtra los jugadores que coinciden con la expresión de búsqueda enviada por GET.
    require_once('config/configDB.php');
    require_once('class/Conexion.php');
    require_once('class/Jugador.php');
    require_once('models/JugadorModel.php');

    $expresion = $_GET['expresion'] ?? '';

    $conexion = new JugadorModel();
    $jugadores = $conexion->filter($expresion);

    require_once('views/index.view.php');
