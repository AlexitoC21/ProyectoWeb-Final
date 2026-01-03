<?php
    session_start();
    $sesionIniciada = isset($_SESSION['usuario']);
    require "php/conexion.php";

    $idMapa = $_GET['id'] ?? null;

    /* Obtener mapa */
    $sqlMapa = "
        SELECT nombre, descripcion, img
        FROM mapa
        WHERE id = $idMapa
    ";

    $resMapa = $conexion->query($sqlMapa);
    $mapa = $resMapa->fetch_assoc();

    /* Obtener zonas */
    $sqlZonas = "
        SELECT nombre, objetivo, descripcion, no_zona, img
        FROM zona
        WHERE id_mapa = $idMapa
        ORDER BY no_zona ASC
    ";

    $resZonas = $conexion->query($sqlZonas);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TDAWproyecto</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/tarjetasMapas.css">
    <link rel="icon" type="image/png" href="imgs/logo.png">


</head>

<body>

    <!-- Parte de arriba sin sesión pq esta parte se puede ver con o sin xdd -->
    <div id="sin-sesion">
            <div id="arriba">
            <button onclick="paginaCrearCuenta()">Crear cuenta</button>
            <button onclick="volverMapasComunidad()">Volver</button>
        </div>
    </div>

    <!-- Parte de arriba con sesión --> 
     <div id="con-sesion">
        <div id="arriba">
            <span>Bienvenido <?php echo $_SESSION['usuario'] ?? ''; ?></span>
            <button onclick="mostrarPanelCerrar()">Cerrar sesión</button>
            <button onclick="volverMapasComunidad()">Volver</button>
        </div>
    </div>

    <div id="zona-medio">
        <h1><?php echo htmlspecialchars($mapa['nombre']); ?></h1>

        <img 
            src="<?php echo $mapa['img'] ?: 'imgs/mapa_default.png'; ?>" 
            alt="Mapa principal"
            class="img-mapa">

        <p><?php echo htmlspecialchars($mapa['descripcion']); ?></p>
        <hr>
        <h2>Zonas del mapa:</h2>

        <?php if ($resZonas && $resZonas->num_rows > 0): ?>
            <?php while ($zona = $resZonas->fetch_assoc()): ?>
                <?php
                    $objetivoRaw = str_replace("minecraft:", "", $zona['objetivo']);

                    /* Esto nomas borra el guión bajo pa poner el texto acá bien acá*/
                    $objetivo = ucwords(str_replace("_", " ", $objetivoRaw));

                    // Nombre del archivo del icono
                    $iconoBloque = ucwords(str_replace("_", " ", $objetivoRaw));
                    $iconoBloque = str_replace(" ", "_", $iconoBloque);

                    $iconoUrl = "https://minecraft.wiki/Special:FilePath/$iconoBloque.png";
                ?>

                <div class="zona">

                    <div class="zona-img">
                        <img src="<?php echo $zona['img'] ?: 'imgs/zona_default.jpg'; ?>" alt="Zona <?php echo $zona['no_zona']; ?>">
                    </div>

                    <div class="zona-contenido">
                        <h3>Zona <?php echo $zona['no_zona']; ?> – <?php echo htmlspecialchars($zona['nombre']); ?></h3>
                        <p class="zona-objetivo"><strong>Objetivo:</strong>
                        <img src="<?php echo $iconoUrl; ?>"  alt="<?php echo $objetivo; ?>" style="width:32px; height:32px; vertical-align:middle;" onerror="this.src='imgs/bloque_default.webp'">
                        <?php echo $objetivo; ?></p>
                        <p class="zona-descripcion"><?php echo htmlspecialchars($zona['descripcion']); ?></p>
                    </div>
                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <p>Este mapa no tiene zonas registradas.</p>
        <?php endif; ?>
    </div>

    <script>
        const sesionIniciada = <?php echo $sesionIniciada ? 'true' : 'false'; ?>;
    </script>
    <script src="js/pagPrincipal.js"></script>
    <script src="js/verMapas.js"></script>
</body>
</html>
