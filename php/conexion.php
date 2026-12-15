<?php
// Conecta PHP con la base de datos COPACI en XAMPP usando el puerto 3307
$conexion = new mysqli("localhost", "root", "", "COPACI", 3307);

// Verifica si ocurre un error al conectar y detiene la ejecución
if ($conexion->connect_error) {
    die("Error de conexión");
}
?>