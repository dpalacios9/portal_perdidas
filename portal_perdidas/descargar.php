<?php
include('config.php');

$id = $_GET['id'];
$ip_cliente = $_SERVER['REMOTE_ADDR']; // Captura la IP del usuario

// 1. Obtener la ruta del archivo
$res = mysqli_query($conexion, "SELECT * FROM documentos WHERE id = $id");
$doc = mysqli_fetch_assoc($res);

if ($doc) {
    // 2. Registrar en el Log (Auditoría)
    mysqli_query($conexion, "INSERT INTO logs_descargas (documento_id, identificador_usuario) VALUES ($id, '$ip_cliente')");
    
    // 3. Forzar descarga
    header("Content-Type: application/octet-stream");
    header("Content-Disposition: attachment; filename=" . basename($doc['ruta_archivo']));
    readfile($doc['ruta_archivo']);
    exit;
}
?>