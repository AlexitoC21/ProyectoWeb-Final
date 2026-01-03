<?php
    session_start();
    require "conexion.php";

    $correo = $_POST['correo'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT id, nombre FROM usuario
            WHERE correo = '$correo'
            AND contrasena = '$password'";

    $resultado = $conexion->query($sql);

    if ($resultado && $resultado->num_rows === 1) {
        $fila = $resultado->fetch_assoc();
        $_SESSION['id_usuario'] = $fila['id'];
        $_SESSION['usuario'] = $fila['nombre'];
        
        echo "ok";
    } else {
        echo "error";
    }

?>