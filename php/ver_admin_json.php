<?php
// Conecta a copaci en el puerto 3307 y devuelve avisos o cupones en JSON
require "conexion.php";
header("Content-Type: application/json; charset=utf-8");

// Obtiene los registros de la tabla solicitada ordenados por id descendente
function listar_tabla($conexion, $tabla) {
    $permitidas = ["avisos", "cupones"];
    if (!in_array($tabla, $permitidas, true)) return json_encode([]);

    $datos = [];
    $res = $conexion->query("SELECT * FROM $tabla ORDER BY id DESC");
    if ($res) while ($f = $res->fetch_assoc()) $datos[] = $f;
    return json_encode($datos);
}

$t = $_GET["tabla"] ?? "";
echo listar_tabla($conexion, $t);
?>