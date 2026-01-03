<?php
session_start();
require "conexion.php";

$idUsuario = $_SESSION['id_usuario'] ?? 0;

$idMapa = intval($_POST['id_mapa'] ?? 0);
$nombre = trim($_POST['nombre'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$zonas = json_decode($_POST['zonas'] ?? '[]', true);

if ($idUsuario <= 0 || $idMapa <= 0 || $nombre === '') {
    echo "datos_invalidos";
    exit;
}

$stmt = $conexion->prepare(
    "SELECT img FROM mapa WHERE id = ? AND id_usuario = ?"
);
$stmt->bind_param("ii", $idMapa, $idUsuario);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

$rutaImgMapa = $res['img'] ?? null;


if (isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK) {

    $permitidos = ['image/jpeg', 'image/png', 'image/webp'];
    $tamMax = 2 * 1024 * 1024;

    if (!in_array($_FILES['img']['type'], $permitidos)) {
        echo "formato_imagen_mapa_invalido";
        exit;
    }

    if ($_FILES['img']['size'] > $tamMax) {
        echo "imagen_mapa_demasiado_grande";
        exit;
    }

    $ext = pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION);
    $nombreArchivo = "mapa_{$idMapa}_" . time() . ".$ext";
    $rutaFisica = "../imgs/mapas/" . $nombreArchivo;

    if (!move_uploaded_file($_FILES['img']['tmp_name'], $rutaFisica)) {
        echo "error_guardar_imagen_mapa";
        exit;
    }

    $rutaImgMapa = "imgs/mapas/" . $nombreArchivo;
}

$conexion->begin_transaction();

try {

    $stmt = $conexion->prepare(
        "UPDATE mapa
         SET nombre = ?, descripcion = ?, img = ?
         WHERE id = ? AND id_usuario = ?"
    );
    $stmt->bind_param(
        "sssii",
        $nombre,
        $descripcion,
        $rutaImgMapa,
        $idMapa,
        $idUsuario
    );
    $stmt->execute();

    if ($stmt->error) {
        throw new Exception("Error update mapa");
    }

    $stmt = $conexion->prepare(
        "UPDATE zona SET no_zona = no_zona + 1000 WHERE id_mapa = ?"
    );
    $stmt->bind_param("i", $idMapa);
    $stmt->execute();

    $idsBD = [];
    $stmt = $conexion->prepare(
        "SELECT id FROM zona WHERE id_mapa = ?"
    );
    $stmt->bind_param("i", $idMapa);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($fila = $res->fetch_assoc()) {
        $idsBD[] = $fila['id'];
    }

    $idsRecibidos = [];
    foreach ($zonas as $index => $z) {

        $idZona = isset($z['id']) && is_numeric($z['id'])
            ? intval($z['id'])
            : null;

        $nombreZona = trim($z['nombre'] ?? '');
        $objetivo = trim($z['objetivo'] ?? '');
        $descripcionZona = trim($z['descripcion'] ?? '');
        $noZona = intval($z['no_zona']);

        if ($nombreZona === '') {
            throw new Exception("zona_sin_nombre");
        }


        /* Coso de las imagenes */
        /* Las imagenes de las zonas se guardan "zona_idMapa_NoZona" */
        $rutaImgZona = null;

        $claveImg = $idZona !== null
            ? "img_zona_" . $idZona
            : "img_zona_nueva_" . $index;

        if (isset($_FILES[$claveImg]) && $_FILES[$claveImg]['error'] === UPLOAD_ERR_OK) {

            $permitidos = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array($_FILES[$claveImg]['type'], $permitidos)) {
                throw new Exception("formato_imagen_zona_invalido");
            }

            $ext = pathinfo($_FILES[$claveImg]['name'], PATHINFO_EXTENSION);
            $nombreArchivo = "zona_{$idMapa}_{$noZona}_" . time() . ".$ext";
            $rutaFisica = "../imgs/zonas/" . $nombreArchivo;

            if (!move_uploaded_file($_FILES[$claveImg]['tmp_name'], $rutaFisica)) {
                throw new Exception("error_guardar_imagen_zona");
            }

            $rutaImgZona = "imgs/zonas/" . $nombreArchivo;
        }

        if ($idZona !== null) {

            $idsRecibidos[] = $idZona;

            $stmt = $conexion->prepare(
                "UPDATE zona
                 SET nombre = ?, objetivo = ?, descripcion = ?, no_zona = ?,
                     img = COALESCE(?, img)
                 WHERE id = ? AND id_mapa = ?"
            );
            $stmt->bind_param(
                "sssissi",
                $nombreZona,
                $objetivo,
                $descripcionZona,
                $noZona,
                $rutaImgZona,
                $idZona,
                $idMapa
            );
            $stmt->execute();

            if ($stmt->error) {
                throw new Exception("error_update_zona");
            }

        } else {
            $stmt = $conexion->prepare(
                "INSERT INTO zona (nombre, objetivo, descripcion, no_zona, img, id_mapa)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "sssisi",
                $nombreZona,
                $objetivo,
                $descripcionZona,
                $noZona,
                $rutaImgZona,
                $idMapa
            );
            $stmt->execute();

            if ($stmt->error) {
                throw new Exception("error_insert_zona");
            }
        }
    }
    $stmt = $conexion->prepare(
        "DELETE FROM zona WHERE id = ? AND id_mapa = ?"
    );

    foreach ($idsBD as $idZonaBD) {
        if (!in_array($idZonaBD, $idsRecibidos)) {
            $stmt->bind_param("ii", $idZonaBD, $idMapa);
            $stmt->execute();
        }
    }

    $conexion->commit();
    echo "ok";

} catch (Throwable $e) {

    $conexion->rollback();
    echo "ERROR_PHP: " . $e->getMessage();
}
