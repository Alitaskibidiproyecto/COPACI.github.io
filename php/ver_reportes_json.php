<?php
// Conecta a copaci en puerto 3307 y devuelve los reportes en JSON
require "conexion.php";
header("Content-Type: application/json; charset=utf-8");

// Obtiene los reportes con su firma base64
function obtener_reportes($conexion) {
    $datos = [];
    $res = $conexion->query("SELECT id, nombre, correo, descripcion, firma, fecha FROM reportes ORDER BY id DESC");
    if ($res) while ($f = $res->fetch_assoc()) $datos[] = $f;
    return json_encode($datos);
}

echo obtener_reportes($conexion);
?>