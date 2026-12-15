<?php
// Conecta con COPACI en el puerto 3307 y gestiona acciones del panel COPACI
require "conexion.php";
header("Content-Type: application/json; charset=utf-8");

// Actualiza la respuesta de una opinión en la tabla opiniones
function resp_op($conexion) {
    $id = (int)($_POST["id"] ?? 0);
    $res = $conexion->real_escape_string($_POST["respuesta"] ?? "");
    if ($id <= 0 || !$res) return json_encode(["ok" => false, "msg" => "Datos inválidos"]);
    $ok = $conexion->query("UPDATE opiniones SET respuesta = '$res' WHERE id = $id");
    return json_encode(["ok" => (bool)$ok, "msg" => "Respuesta guardada en BD"]);
}

// Guarda una solicitud de evento en la tabla eventos
function guard_ev($conexion) {
    $nom = $conexion->real_escape_string($_POST["nombre"] ?? "");
    $fec = $conexion->real_escape_string($_POST["fecha"] ?? date("Y-m-d"));
    $des = $conexion->real_escape_string($_POST["descripcion"] ?? "");
    if (!$nom || !$des) return json_encode(["ok" => false, "msg" => "Completa los datos del evento"]);
    $sql = "INSERT INTO eventos (nombre, solicitante, descripcion, firma, fecha) VALUES ('$nom', 'COPACI', '$des', '', '$fec')";
    return json_encode(["ok" => (bool)$conexion->query($sql), "msg" => "Evento guardado en BD"]);
}

// Guarda un informe firmado en Base64 en la tabla informes
function guard_inf($conexion) {
    $tit = $conexion->real_escape_string($_POST["titulo"] ?? "");
    $con = $conexion->real_escape_string($_POST["contenido"] ?? "");
    $fir = $conexion->real_escape_string($_POST["firma"] ?? "");
    $fec = $conexion->real_escape_string($_POST["fecha"] ?? date("Y-m-d"));
    if (!$tit || !$con || !$fir) return json_encode(["ok" => false, "msg" => "Falta título, contenido o firma"]);
    $sql = "INSERT INTO informes (titulo, contenido, firma, fecha) VALUES ('$tit', '$con', '$fir', '$fec')";
    return json_encode(["ok" => (bool)$conexion->query($sql), "msg" => "Informe guardado en BD"]);
}

// Lista registros de una tabla permitida en COPACI
function list_cop($conexion, $tabla) {
    $per = ["opiniones", "eventos", "informes", "tramites", "membresias", "cupones"];
    if (!in_array($tabla, $per, true)) return json_encode([]);
    $res = $conexion->query("SELECT * FROM $tabla ORDER BY id DESC");
    $out = [];
    if ($res) while ($f = $res->fetch_assoc()) $out[] = $f;
    return json_encode($out);
}

$acc = $_REQUEST["accion"] ?? "";
if ($acc === "responder_opinion") echo resp_op($conexion);
elseif ($acc === "guardar_evento") echo guard_ev($conexion);
elseif ($acc === "guardar_informe") echo guard_inf($conexion);
elseif ($acc === "listar") echo list_cop($conexion, $_GET["tabla"] ?? "");
else echo json_encode(["ok" => false, "msg" => "Acción no válida"]);
?>