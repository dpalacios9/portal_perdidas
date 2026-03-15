<?php
include('config.php');

// Nombre del archivo de respaldo
$nombre_archivo = "Respaldo_BD_Perdidas_" . date("Y-m-d_H-i-s") . ".sql";

// Encabezados para forzar la descarga
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename=' . $nombre_archivo);

// Consultar todas las tablas (Documentos, Usuarios, Logs)
$tablas = ['documentos', 'usuarios_admin', 'logs_descargas'];
$salida = "-- Respaldo Portal División de Pérdidas \n";
$salida .= "-- Generado el: " . date("Y-m-d H:i:s") . "\n\n";

foreach ($tablas as $tabla) {
    // Estructura de la tabla
    $res = mysqli_query($conexion, "SHOW CREATE TABLE $tabla");
    $row = mysqli_fetch_row($res);
    $salida .= "\n\n" . $row[1] . ";\n\n";

    // Datos de la tabla
    $resultado = mysqli_query($conexion, "SELECT * FROM $tabla");
    while ($fila = mysqli_fetch_row($resultado)) {
        $salida .= "INSERT INTO $tabla VALUES(";
        for ($j=0; $j < count($fila); $j++) {
            $salida .= "'" . mysqli_real_escape_string($conexion, $fila[$j]) . "'";
            if ($j < (count($fila)-1)) { $salida .= ","; }
        }
        $salida .= ");\n";
    }
}

echo $salida;
exit;
?>