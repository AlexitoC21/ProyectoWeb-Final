<?php
    session_start();
    require "php/conexion.php";

    if (!isset($_SESSION['usuario'])) {
        header("Location: index.php");
        exit;
    }

    $idUsuario = $_SESSION['id_usuario'];
    $usuario = $_SESSION['usuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TDAWproyecto</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/crearMapa.css">
    <link rel="icon" type="image/png" href="imgs/logo.png">


</head>
<body>
    <div id="arriba">
        <button onclick="verMisMapas()">Volver</button>
    </div>

    <div id="zona-medio">
        <div id="formulario-nueva-zona">
            <h1>Ingresa los datos para el mapa</h1>

            <form id="form-crearMapa">
                <div id="acciones-mapa">
                    <button type="button" id="btn-agregar-zona">Agregar zona</button>
                    <button type="submit" id="btn-crear-mapa">Crear mapa</button>
                </div>

                <p>Nombre del mapa:</p>
                <input type="text" id="nombre" name="nombre" placeholder="Nombre del mapa" required>

                <p>Descripcion:</p>
                <textarea id="descripcion" placeholder="" name="descripcion" required></textarea>

                <p id="mapa-repetido">Ya existe un mapa con ese nombre</p>

                <br>
                <h2>Zonas del mapa:</h2>
                <div id="contenedor-zonas"></div>

                <p id="error-zonas">Debes agregar al menos una zona al mapa</p>
            </form>
        </div>
    </div>


    <script src="js/pagPrincipal.js"></script>
    <script src="js/crearMapa.js"></script>
    <script src="js/verMapas.js"></script>
    <script src="js/minecraftApi.js"></script>
</body>
</html>