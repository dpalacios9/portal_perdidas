<?php
session_start();
include('config.php');

if (!isset($_SESSION['admin_auth'])) { die("Acceso denegado"); }

if (isset($_POST['nueva_clave'])) {
    $nueva = mysqli_real_escape_string($conexion, $_POST['nueva_clave']);
    
    // Actualizamos la clave en texto plano
    $sql = "UPDATE usuarios_admin SET password_hash = '$nueva' WHERE usuario = 'admin'";
    
    if (mysqli_query($conexion, $sql)) {
        header("Location: admin.php?res=clave_ok");
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>