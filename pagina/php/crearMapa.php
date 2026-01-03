<?php
    session_start();
    require "conexion.php";

    if (!isset($_SESSION['id_usuario'])) {
        echo "no_sesion";
        exit;
    }

    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $zonas = json_decode($_POST['zonas'], true);

    $idUsuario = $_SESSION['id_usuario'];


    /* Verificar nombre repetido */
    $sqlCheck = "SELECT id FROM mapa WHERE nombre = ?";
    $stmtCheck = $conexion->prepare($sqlCheck);
    $stmtCheck->bind_param("s", $nombre);
    $stmtCheck->execute();
    $stmtCheck->store_result();

    if ($stmtCheck->num_rows > 0) {
        echo "mapa_existe";
        exit;
    }

    /* Crear mapa */
    $sqlMapa = "
        INSERT INTO mapa (nombre, descripcion, id_usuario)
        VALUES (?, ?, ?)
    ";
    $stmtMapa = $conexion->prepare($sqlMapa);
    $stmtMapa->bind_param("ssi", $nombre, $descripcion, $idUsuario);

    if (!$stmtMapa->execute()) {
        echo "error_mapa";
        exit;
    }

    $idMapa = $conexion->insert_id;

    /* Insertar zonas */
    $sqlZona = "
        INSERT INTO zona (nombre, objetivo, descripcion, no_zona, id_mapa)
        VALUES (?, ?, ?, ?, ?)
    ";
    $stmtZona = $conexion->prepare($sqlZona);

    $numeroZona = 1;

    foreach ($zonas as $zona) {
        $nombreZona = $zona['nombre'] ?? '';
        $objetivo = $zona['objetivo'] ?? '';
        $descripcionZona = $zona['descripcion'] ?? '';

        if ($nombreZona === '' || $objetivo === '') {
            continue;
        }

        $stmtZona->bind_param(
            "sssii",
            $nombreZona,
            $objetivo,
            $descripcionZona,
            $numeroZona,
            $idMapa
        );

        $stmtZona->execute();
        $numeroZona++;
    }

    echo "ok";
?>