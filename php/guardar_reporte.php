<?php
// Incluye la conexión a la base COPACI en el puerto 3307
require "conexion.php";

// Guarda un reporte con su firma en base64 dentro de la tabla reportes
function guardar_reporte($conexion) {
    $nombre = $conexion->real_escape_string($_POST["nombre"] ?? "");
    $correo = $conexion->real_escape_string($_POST["correo"] ?? "");
    $descripcion = $conexion->real_escape_string($_POST["descripcion"] ?? "");
    $firma = $conexion->real_escape_string($_POST["firma"] ?? "");
    $fecha = $conexion->real_escape_string($_POST["fecha"] ?? "");

    if (!$nombre || !$correo || !$descripcion || !$fecha) {
        return "Faltan datos del reporte";
    }

    $sql = "INSERT INTO reportes (nombre, correo, descripcion, firma, fecha) VALUES ('$nombre', '$correo', '$descripcion', '$firma', '$fecha')";
    return $conexion->query($sql) ? "Reporte guardado correctamente" : "Error al guardar reporte";
}

echo guardar_reporte($conexion);
?>