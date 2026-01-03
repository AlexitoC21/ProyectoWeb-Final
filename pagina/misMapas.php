<?php
    session_start();
    require "php/conexion.php";

    if (!isset($_SESSION['usuario'])) {
        header("Location: index.php");
        exit;
    }

    $idUsuario = $_SESSION['id_usuario'];
    $usuario = $_SESSION['usuario'];

    $sql = "
        SELECT id, nombre, descripcion, img
        FROM mapa
        WHERE id_usuario = $idUsuario
        ORDER BY id DESC
    ";

    $resultado = $conexion->query($sql);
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
    <div id="arriba">
        <button onclick="volverIndex()">Volver</button>
    </div>

    <div id="zona-medio">
        <h1>Mis mapas</h1>
        <p>Aquí puedes crear, editar y ver el avance de tus mapas.</p>
        <p>[Haz click sobre un mapa para editarlo]

        <div class="lista-mapas">

        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($mapa = $resultado->fetch_assoc()): ?>
                <a class="card-mapa" href="editar-eliminarMapas.php?id=<?php echo $mapa['id']; ?>">
                    
                    <img src="<?php echo $mapa['img'] ?: 'imgs/mapa_default.png'; ?>" alt="Mapa">

                    <h3><?php echo htmlspecialchars($mapa['nombre']); ?></h3>
                    <p><?php echo htmlspecialchars($mapa['descripcion']); ?></p>

                </a>
            <?php endwhile; ?>
            <?php else: ?>
                <p>El usuario no ha creado mapas aún.</p>
            <?php endif; ?>

            <a class="card-mapa crear-mapa" href="crearMapa.php">
                <img src="imgs/simbolo-suma.png" alt="">
                <p>Crear nuevo mapa</p>
            </a>

        </div>

        <!-- Pa cerrar sesión -->
        <div id="panel-cerrar">
            <h2>¿Seguro que deseas cerrar sesión?</h2>
            <button onclick="cerrarSesion()">Cerrar sesión</button>
            <button class="cancelar" onclick="ocultarPanelCerrar()">Cancelar</button>
        </div>
    </div>

    <script src="js/pagPrincipal.js"></script>
    <script src="js/verMapas.js"></script>
</body>
</html>