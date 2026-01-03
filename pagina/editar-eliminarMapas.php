<?php
    session_start();
    require "php/conexion.php";

    $idUsuario = $_SESSION['id_usuario'];
    $idMapa = intval($_GET['id']);

    $sqlMapa = "
        SELECT id, nombre, descripcion, img
        FROM mapa
        WHERE id = ? AND id_usuario = ?
    ";
    $stmtMapa = $conexion->prepare($sqlMapa);
    $stmtMapa->bind_param("ii", $idMapa, $idUsuario);
    $stmtMapa->execute();
    $resultMapa = $stmtMapa->get_result();

    $mapa = $resultMapa->fetch_assoc();
    $sqlZonas = "
        SELECT id, nombre, objetivo, descripcion, no_zona
        FROM zona
        WHERE id_mapa = ?
        ORDER BY no_zona ASC
    ";
    $stmtZonas = $conexion->prepare($sqlZonas);
    $stmtZonas->bind_param("i", $idMapa);
    $stmtZonas->execute();
    $zonas = $stmtZonas->get_result();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TDAWproyecto</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/editar-eliminarMapa.css">
    <link rel="icon" type="image/png" href="imgs/logo.png">

    <script>
        const ID_MAPA = <?= $idMapa ?>;
    </script>

</head>

<body>
    <div id="barra-acciones">
    <button onclick="confirmarCancelar()">Cancelar</button>
    <button class="guardar" onclick="confirmarGuardar()">Guardar cambios</button>
    <button class="eliminar" onclick="confirmarEliminarMapa()">Eliminar mapa</button>
    </div>

    <div id="zona-medio">

        <h1>Editar mapa</h1>
        <section class="bloque">
            <label>Nombre del mapa</label>
            <input type="text" id="nombre-mapa" value="<?= htmlspecialchars($mapa['nombre']) ?>">

            <label>Descripción</label>
            <textarea id="descripcion-mapa"><?= htmlspecialchars($mapa['descripcion']) ?></textarea>

            <label class="label-file">
                Imagen del mapa
                <input type="file" id="img-mapa" class="input-file" accept="image/*">
            </label>


        </section>

        <h2>Zonas</h2>
        <div id="lista-zonas">
            <?php while ($zona = $zonas->fetch_assoc()): ?>
                <div class="zona-item" draggable="true" data-id="<?= $zona['id'] ?>">

                    <div class="zona-header">
                        <span class="drag">☰</span>
                        <strong>Zona</strong>
                        <button class="btn-eliminar-zona" onclick="confirmarEliminarZona(this)">✖</button>
                    </div>

                    <input type="text" value="<?= htmlspecialchars($zona['nombre']) ?>" placeholder="Nombre de la zona">
                    <input type="text" class="input-objetivo" placeholder="Objetivo (minecraft:...)" value="<?= htmlspecialchars($zona['objetivo']) ?>">
                    <textarea placeholder="Descripción"><?= htmlspecialchars($zona['descripcion']) ?></textarea>

                    <label class="label-file">
                        Imagen de la zona
                        <input type="file" class="input-file input-img-zona" accept="image/*">
                    </label>


                </div>
            <?php endwhile; ?>
        </div>

        <button id="btn-agregar-zona">Agregar zona</button>
    </div>


    
    <script src="js/editar-eliminarMapa.js"></script>
    <script src="js/pagPrincipal.js"></script>
    <script src="js/minecraftApi.js"></script>
</body>
</html>