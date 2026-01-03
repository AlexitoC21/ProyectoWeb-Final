<?php
    session_start();
    $sesionIniciada = isset($_SESSION['usuario']);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TDAWproyecto</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="icon" type="image/png" href="imgs/logo.png">


</head>

<body>

    <div class="pag-principal">

        <!-- sin sesión -->
        <div id="sin-sesion">
            <div id="arriba">
                <button onclick="mostrarLogin()">Iniciar sesión</button>
                <button onclick="paginaCrearCuenta()">Crear cuenta</button>
            </div>

            <div id="zona-medio">
                <h1 id="Titulo-principal">Bienvenido a tu organizador de mapas</h1>
                <p>Inicia sesión para ver tus mapas.</p>
            </div>
            <div id="opciones-usuario">
                <button onclick="verMapasComunidad()">Mapas de la comunidad</button>
            </div>
        </div>
        <!-- con sesión -->
        <div id="con-sesion">
            <div id="arriba">
                <span>Bienvenido <?php echo $_SESSION['usuario'] ?? ''; ?></span>
                <button onclick="mostrarPanelCerrar()">Cerrar sesión</button>
            </div>

            <div id="zona-medio">
                <h1 id="Titulo-principal">Bienvenido a tu organizador de mapas</h1>
                <p></p>
            </div>

            <!-- Pa cerrar sesión -->
            <div id="panel-cerrar">
                <h2>¿Seguro que deseas cerrar sesión?</h2>
                <button onclick="cerrarSesion()">Cerrar sesión</button>
                <button class="cancelar" onclick="ocultarPanelCerrar()">Cancelar</button>
            </div>

            <!-- Opciones de usuario -->
            <div id="opciones-usuario">
                <button onclick="verMisMapas()">Mis mapas</button>
                <button onclick="verMapasComunidad()">Mapas de la comunidad</button>
            </div>


        </div>

        <!-- Para iniciar sesión -->
        <div id="panel-login">
            <h2>Iniciar sesión</h2>

            <input type="text" id="correo" placeholder="Correo">
            <input type="password" id="password" placeholder="Contraseña">
            <p id="incorrecto">Correo o contraseña incorrecto</p>

            <button onclick="login()">Entrar</button>
            <button class="cancelar" onclick="cerrarLogin()">Cancelar</button>
        </div>

    </div>
    
    <script>
        const sesionIniciada = <?php echo $sesionIniciada ? 'true' : 'false'; ?>;
    </script>
    <script src="js/pagPrincipal.js"></script>
</body>


</html>