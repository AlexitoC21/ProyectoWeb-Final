<?php
    $servidor = "localhost";
    $usuario = "root";
    $password = "";
    $base_datos = "ppproyecto";

    $conexion = new mysqli($servidor, $usuario, $password, $base_datos);

    if ($conexion->connect_error) {
        die("Error en la conexión: " . $conexion->connect_error);
    }
?>
