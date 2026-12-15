<?php
// Registra un usuario nuevo en la tabla usuarios de COPACI (puerto 3307)
require "conexion.php";
header("Content-Type: application/json; charset=utf-8");

// Inserta el registro si no existe previamente ese correo
function registrar_usuario($conexion) {
    $rol = $conexion->real_escape_string($_POST["rol"] ?? "");
    $nom = $conexion->real_escape_string($_POST["nombre"] ?? "");
    $cor = $conexion->real_escape_string($_POST["correo"] ?? "");
    $cla = $conexion->real_escape_string($_POST["clave"] ?? "");

    if (!$rol || !$nom || !$cor || !$cla) {
        return json_encode(["ok" => false, "msg" => "Faltan datos."]);
    }

    $chk = $conexion->query("SELECT id FROM usuarios WHERE correo = '$cor' LIMIT 1");
    if ($chk && $chk->num_rows > 0) {
        return json_encode(["ok" => false, "msg" => "Ese correo ya está registrado."]);
    }

    $sql = "INSERT INTO usuarios (rol, nombre, correo, clave) VALUES ('$rol', '$nom', '$cor', '$cla')";
    return $conexion->query($sql)
        ? json_encode(["ok" => true, "msg" => "Usuario registrado correctamente."])
        : json_encode(["ok" => false, "msg" => "Error al registrar en BD."]);
}

echo registrar_usuario($conexion);
?>