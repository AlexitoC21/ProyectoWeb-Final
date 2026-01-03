<?php
    include "conexion.php";

    $usuario = $_POST['usuario'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql_verificar = "SELECT id FROM usuario 
                    WHERE nombre = '$usuario' 
                    OR correo = '$correo'";

    $resultado = $conexion->query($sql_verificar);

    if ($resultado->num_rows > 0) {
        echo "existe";
        exit;
    }

    $sql_insertar = "INSERT INTO usuario (nombre, correo, contrasena)
                    VALUES ('$usuario', '$correo', '$password')";

    if ($conexion->query($sql_insertar)) {
        echo "ok";
    } else {
        echo "error";
    }
?>