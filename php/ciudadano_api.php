<?php
// Conecta con la base COPACI en el puerto 3307 y atiende peticiones del ciudadano
require "conexion.php";
header("Content-Type: application/json; charset=utf-8");

// Guarda un reporte ciudadano en la tabla reportes
function guardar_rep_ciu($conexion) {
    $nom = $conexion->real_escape_string($_POST["nombre"] ?? "");
    $cor = $conexion->real_escape_string($_POST["correo"] ?? "");
    $des = $conexion->real_escape_string($_POST["descripcion"] ?? "");
    $fec = $conexion->real_escape_string($_POST["fecha"] ?? date("Y-m-d"));
    if (!$nom || !$des) return json_encode(["ok" => false, "msg" => "Faltan datos del reporte"]);
    $sql = "INSERT INTO reportes (nombre, correo, descripcion, firma, fecha) VALUES ('$nom', '$cor', '$des', '', '$fec')";
    return json_encode(["ok" => (bool)$conexion->query($sql), "msg" => "Reporte guardado en BD"]);
}

// Guarda una opinión ciudadana en la tabla opiniones
function guardar_op_ciu($conexion) {
    $aut = $conexion->real_escape_string($_POST["autor"] ?? "");
    $txt = $conexion->real_escape_string($_POST["texto"] ?? "");
    if (!$aut || !$txt) return json_encode(["ok" => false, "msg" => "Faltan datos de la opinión"]);
    $sql = "INSERT INTO opiniones (autor, texto, respuesta) VALUES ('$aut', '$txt', '')";
    return json_encode(["ok" => (bool)$conexion->query($sql), "msg" => "Opinión guardada en BD"]);
}

// Guarda un trámite nuevo en la tabla tramites
function guardar_tram_ciu($conexion) {
    $fol = $conexion->real_escape_string($_POST["folio"] ?? "");
    $ciu = $conexion->real_escape_string($_POST["ciudadano"] ?? "");
    $tip = $conexion->real_escape_string($_POST["tipo"] ?? "");
    $fec = $conexion->real_escape_string($_POST["fecha"] ?? date("Y-m-d"));
    if (!$fol || !$ciu || !$tip) return json_encode(["ok" => false, "msg" => "Faltan datos del trámite"]);
    $sql = "INSERT INTO tramites (folio, ciudadano, tipo, firma, fecha) VALUES ('$fol', '$ciu', '$tip', '', '$fec')";
    return json_encode(["ok" => (bool)$conexion->query($sql), "msg" => "Trámite guardado en BD"]);
}

// Guarda una solicitud de membresía en la tabla membresias
function guardar_mem_ciu($conexion) {
    $ciu = $conexion->real_escape_string($_POST["ciudadano"] ?? "");
    $cor = $conexion->real_escape_string($_POST["correo"] ?? "");
    $fol = $conexion->real_escape_string($_POST["folio"] ?? "");
    $fec = $conexion->real_escape_string($_POST["fecha"] ?? date("Y-m-d"));
    if (!$ciu || !$fol) return json_encode(["ok" => false, "msg" => "Faltan datos de membresía"]);
    $sql = "INSERT INTO membresias (ciudadano, correo, folio, fecha) VALUES ('$ciu', '$cor', '$fol', '$fec')";
    return json_encode(["ok" => (bool)$conexion->query($sql), "msg" => "Membresía registrada en BD"]);
}

// Lista registros filtrados o completos de una tabla permitida
function listar_ciu($conexion, $tabla) {
    $per = ["opiniones", "tramites", "membresias", "eventos", "avisos", "cupones"];
    if (!in_array($tabla, $per, true)) return json_encode([]);
    $res = $conexion->query("SELECT * FROM $tabla ORDER BY id DESC");
    $out = [];
    if ($res) while ($f = $res->fetch_assoc()) $out[] = $f;
    return json_encode($out);
}

$acc = $_REQUEST["accion"] ?? "";
if ($acc === "guardar_reporte") echo guardar_rep_ciu($conexion);
elseif ($acc === "guardar_opinion") echo guardar_op_ciu($conexion);
elseif ($acc === "guardar_tramite") echo guardar_tram_ciu($conexion);
elseif ($acc === "guardar_membresia") echo guardar_mem_ciu($conexion);
elseif ($acc === "listar") echo listar_ciu($conexion, $_GET["tabla"] ?? "");
else echo json_encode(["ok" => false, "msg" => "Acción no válida"]);
?>