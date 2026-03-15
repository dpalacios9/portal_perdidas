<?php
session_start();
include('config.php');

if (!isset($_SESSION['admin_auth'])) { die("Acceso denegado"); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $explicacion = mysqli_real_escape_string($conexion, $_POST['explicacion']);
    $tipo_doc = mysqli_real_escape_string($conexion, $_POST['tipo']);
    $estado = mysqli_real_escape_string($conexion, $_POST['estado']);

    // LISTA BLANCA DE EXTENSIONES PERMITIDAS
    $permitidos = array('pdf', 'xlsx', 'xls', 'docx', 'doc');
    $nombre_archivo = $_FILES['archivo']['name'];
    $ext = strtolower(pathinfo($nombre_archivo, PATHINFO_EXTENSION));

    if (!in_array($ext, $permitidos)) {
        die("Error: Tipo de archivo no permitido por seguridad de ElectroHuila.");
    }

    $carpeta = "documentos/";
    // Nombre de archivo único y aleatorio para que no sea predecible
    $nombre_final = bin2hex(random_bytes(10)) . "_" . time() . "." . $ext;
    $ruta_destino = $carpeta . $nombre_final;

    if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_destino)) {
        $sql = "INSERT INTO documentos (nombre, explicacion, tipo, ruta_archivo, estado) 
                VALUES ('$nombre', '$explicacion', '$tipo_doc', '$ruta_destino', '$estado')";
        mysqli_query($conexion, $sql);
        header("Location: admin.php?res=subido_ok");
    } else {
        die("Error al subir el archivo.");
    }
}