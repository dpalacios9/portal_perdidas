<?php
include('config.php');
session_start();

// Seguridad: Solo el admin logueado puede cambiar estados
if (!isset($_SESSION['admin_auth']) || $_SESSION['admin_auth'] !== true) {
    die("Acceso denegado");
}

if (isset($_GET['id']) && isset($_GET['nuevo_estado'])) {
    $id = intval($_GET['id']);
    $estado = mysqli_real_escape_string($conexion, $_GET['nuevo_estado']);

    $query = "UPDATE documentos SET estado = '$estado' WHERE id = $id";
    
    if (mysqli_query($conexion, $query)) {
        header("Location: admin.php?msg=estado_actualizado");
    } else {
        echo "Error al actualizar: " . mysqli_error($conexion);
    }
}
?>