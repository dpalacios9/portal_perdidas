<?php
$zip = new ZipArchive();
$nombre_zip = "Copia_Documentos_" . date("Y-m-d_H-i-s") . ".zip";
$ruta_carpeta = 'documentos/';

if ($zip->open($nombre_zip, ZipArchive::CREATE) === TRUE) {
    $archivos = scandir($ruta_carpeta);
    foreach ($archivos as $archivo) {
        if ($archivo != '.' && $archivo != '..') {
            $zip->addFile($ruta_carpeta . $archivo, $archivo);
        }
    }
    $zip->close();

    // Enviar el ZIP al navegador
    header('Content-Type: application/zip');
    header('Content-disposition: attachment; filename=' . $nombre_zip);
    header('Content-Length: ' . filesize($nombre_zip));
    readfile($nombre_zip);

    // Borrar el archivo temporal del servidor
    unlink($nombre_zip);
} else {
    echo "Error al crear el archivo ZIP.";
}
?>