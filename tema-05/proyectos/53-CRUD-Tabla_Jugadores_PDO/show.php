<?php
    // Obtiene un jugador por id y muestra su ficha en modo solo lectura.
    require_once('config/configDB.php');
    require_once('class/Conexion.php');
    require_once('class/Jugador.php');
    require_once('models/JugadorModel.php');

    $id = $_GET['id'] ?? null;

    $conexion = new JugadorModel();
    $jugador = $conexion->read($id);

    require_once('views/show.view.php');
