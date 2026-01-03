<?php
    session_start();
    require "conexion.php";

    $idUsuario = $_SESSION['id_usuario'];
    $idMapa = isset($_POST['id_mapa']) ? intval($_POST['id_mapa']) : 0;

    try {
        $stmtDel = $conexion->prepare(
            "DELETE FROM mapa WHERE id = ? AND id_usuario = ?"
        );
        $stmtDel->bind_param("ii", $idMapa, $idUsuario);
        $stmtDel->execute();

        if ($stmtDel->error) {
            throw new Exception($stmtDel->error);
        }

        echo "ok";

    } catch (Throwable $e) {
        echo "ERROR_PHP: " . $e->getMessage();
    }
?>