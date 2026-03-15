<?php
$host = "localhost";
$user = "root"; // Cambia si tu base de datos tiene otro usuario
$pass = "";     // Pon tu contraseña si tienes
$db   = "portal_division_perdidas";

$conexion = mysqli_connect($host, $user, $pass, $db);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>	