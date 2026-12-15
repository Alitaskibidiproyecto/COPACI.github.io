<?php
// Conecta con la base COPACI en XAMPP usando el puerto 3307
require "conexion.php";

// Guarda un reporte con su firma en la tabla reportes
function guardar_rep($conexion) {
    $nom = $conexion->real_escape_string($_POST["nombre"] ?? "");
    $cor = $conexion->real_escape_string($_POST["correo"] ?? "");
    $des = $conexion->real_escape_string($_POST["descripcion"] ?? "");
    $fir = $conexion->real_escape_string($_POST["firma"] ?? "");
    $fec = $conexion->real_escape_string($_POST["fecha"] ?? "");

    if (!$nom || !$cor || !$des || !$fec) return "Faltan datos del reporte";
    $sql = "INSERT INTO reportes (nombre, correo, descripcion, firma, fecha) VALUES ('$nom', '$cor', '$des', '$fir', '$fec')";
    return $conexion->query($sql) ? "Reporte guardado" : "Error al guardar reporte";
}

// Guarda un aviso nuevo en la tabla avisos
function guardar_aviso($conexion) {
    $tit = $conexion->real_escape_string($_POST["titulo"] ?? "");
    $txt = $conexion->real_escape_string($_POST["contenido"] ?? "");
    $aut = $conexion->real_escape_string($_POST["autor"] ?? "Admin");
    $fec = date("Y-m-d");

    if (!$tit || !$txt) return "Faltan datos del aviso";
    $sql = "INSERT INTO avisos (titulo, contenido, autor, fecha) VALUES ('$tit', '$txt', '$aut', '$fec')";
    return $conexion->query($sql) ? "Aviso guardado" : "Error al guardar aviso";
}

// Guarda un cupón nuevo en la tabla cupones
function guardar_cupon($conexion) {
    $fol = $conexion->real_escape_string($_POST["folio"] ?? "");
    $tit = $conexion->real_escape_string($_POST["titulo"] ?? "");
    $tie = $conexion->real_escape_string($_POST["tienda"] ?? "");

    if (!$tit || !$tie) return "Faltan datos del cupón";
    $sql = "INSERT INTO cupones (folio, titulo, tienda) VALUES ('$fol', '$tit', '$tie')";
    return $conexion->query($sql) ? "Cupón guardado" : "Error al guardar cupón";
}

// Elige qué acción ejecutar según el tipo recibido
function procesar_admin($conexion) {
    $tipo = $_POST["tipo"] ?? "";
    if ($tipo === "reporte") return guardar_rep($conexion);
    if ($tipo === "aviso") return guardar_aviso($conexion);
    if ($tipo === "cupon") return guardar_cupon($conexion);
    return "Acción no válida";
}

echo procesar_admin($conexion);
?>