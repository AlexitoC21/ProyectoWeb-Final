<?php
    session_start();
    $sesionIniciada = isset($_SESSION['usuario']);
    require "php/conexion.php";

    $autor = $_GET['autor'] ?? '';
    $zonas = $_GET['zonas'] ?? '';

    $where = [];

    if ($autor !== '') {
        $where[] = "u.nombre LIKE '%" . $conexion->real_escape_string($autor) . "%'";
    }

    if ($zonas !== '') {
        if ($zonas === 'corto') {
            $where[] = "COUNT(z.id) <= 5";
        } elseif ($zonas === 'mediano') {
            $where[] = "COUNT(z.id) BETWEEN 5 AND 12";
        } elseif ($zonas === 'largo') {
            $where[] = "COUNT(z.id) >= 13";
        }
    }

    $whereSQL = '';
    if ($where) {
        $whereSQL = 'HAVING ' . implode(' AND ', $where);
    }

    $sql = "
        SELECT m.id, m.nombre, m.descripcion, m.img, u.nombre AS autor, COUNT(z.id) AS total_zonas
        FROM mapa m
        JOIN usuario u ON u.id = m.id_usuario
        LEFT JOIN zona z ON z.id_mapa = m.id
        GROUP BY m.id
        $whereSQL
        ORDER BY m.id DESC
    ";

    $resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TDAWproyecto</title>
    <link rel="stylesheet" href="styles/filtroBusqueda.css">
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="icon" type="image/png" href="imgs/logo.png">


</head>

<body>

    <!-- Parte de arriba sin sesión pq esta parte se puede ver con o sin xdd -->
    <div id="sin-sesion">
        <div id="arriba">
            <button onclick="paginaCrearCuenta()">Crear cuenta</button>
            <button onclick="volverIndex()">Volver</button>
        </div>
    </div>

    <!-- Parte de arriba con sesión --> 
     <div id="con-sesion">
        <div id="arriba">
            <span>Bienvenido <?php echo $_SESSION['usuario'] ?? ''; ?></span>
            <button onclick="mostrarPanelCerrar()">Cerrar sesión</button>
            <button onclick="volverIndex()">Volver</button>
        </div>
    </div>

    <div id="zona-medio">
        <h1>Mapas de la comunidad</h1>

        <!-- Barra de busqueda -->
        <form method="GET" class="filtros-mapas">
            <input type="text" name="autor" placeholder="Buscar por autor" value="<?php echo htmlspecialchars($autor); ?>">

            <p>Extensión del mapa:</p>
            <select name="zonas">
                <option value="">Todas las zonas</option>
                <option value="corto" <?php if ($zonas==='corto') echo 'selected'; ?>>corto (1–5)</option>
                <option value="mediano" <?php if ($zonas==='mediano') echo 'selected'; ?>>mediano (5–12)</option>
                <option value="largo" <?php if ($zonas==='largo') echo 'selected'; ?>>largo (13+)</option>
            </select>

            <br>
            <button type="submit">Buscar</button>
        </form>

        <!-- Tarjetas con los mapas -->
        <div class="lista-mapas">

        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($mapa = $resultado->fetch_assoc()): ?>
                <a class="card-mapa" href="verMapa.php?id=<?php echo $mapa['id']; ?>">
                    
                    <img src="<?php echo $mapa['img'] ?: 'imgs/mapa_default.png'; ?>" alt="Mapa">

                    <h3><?php echo htmlspecialchars($mapa['nombre']); ?></h3>
                    <p><?php echo htmlspecialchars($mapa['descripcion']); ?></p>
                    <p>Autor: <?php echo htmlspecialchars($mapa['autor']); ?></p>
                    <p class="zonas">Zonas: <?php echo $mapa['total_zonas']; ?></p>

                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No hay mapas disponibles.</p>
        <?php endif; ?>

        </div>

        <!-- Pa cerrar sesión -->
        <div id="panel-cerrar">
            <h2>¿Seguro que deseas cerrar sesión?</h2>
            <button onclick="cerrarSesion()">Cerrar sesión</button>
            <button class="cancelar" onclick="ocultarPanelCerrar()">Cancelar</button>
        </div>
    </div>

    

    <script>
        const sesionIniciada = <?php echo $sesionIniciada ? 'true' : 'false'; ?>;
    </script>
    <script src="js/pagPrincipal.js"></script>
    <script src="js/verMapas.js"></script>
</body>
</html>
