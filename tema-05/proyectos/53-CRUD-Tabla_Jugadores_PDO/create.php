<?php
    // Recoge los datos del formulario POST, crea el objeto Jugador y lo guarda en BD.
    require_once('config/configDB.php');
    require_once('class/Conexion.php');
    require_once('class/Jugador.php');
    require_once('models/JugadorModel.php');

    $nombre = $_POST['nombre'] ?? '';
    $pais = $_POST['pais'] ?? '';
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
    $valoracion = $_POST['valoracion'] ?? 0;
    $internacional = isset($_POST['internacional']) ? 1 : 0;
    $dorsal = $_POST['dorsal'] ?? '';
    $altura_cm = $_POST['altura_cm'] ?? '';
    $pie_habil = $_POST['pie_habil'] ?? 'derecho';
    $valor_mercado_millones = $_POST['valor_mercado_millones'] ?? 0;
    $equipo_id = $_POST['equipo_id'] ?? null;
    $posiciones_id = $_POST['posiciones'] ?? [];
    $posicion_principal = $_POST['posicion_principal'] ?? null;

    $jugador = new Jugador(
        null,
        $nombre,
        $pais,
        $fecha_nacimiento,
        $valoracion,
        $internacional,
        $dorsal,
        $altura_cm,
        $pie_habil,
        $valor_mercado_millones,
        $equipo_id,
        $posiciones_id,
        $posicion_principal
    );

    $conexion = new JugadorModel();
    $conexion->create($jugador);

    // Recarga el listado con aviso de confirmación.
    $jugadores = $conexion->get_all();
    $notify = "Jugador añadido correctamente.";

    require_once('views/index.view.php');
