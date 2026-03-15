<?php
session_start();
include('config.php');

// 1. SEGURIDAD: Verificar sesión activa
if (!isset($_SESSION['admin_auth']) || $_SESSION['admin_auth'] !== true) {
    header("Location: login.php");
    exit;
}

// 2. LÓGICA: Cerrar Sesión
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

// 3. LÓGICA: Cambiar Estado (Activo/Inactivo)
if (isset($_GET['cambiar_id']) && isset($_GET['nuevo_estado'])) {
    $id_est = intval($_GET['cambiar_id']);
    $est = mysqli_real_escape_string($conexion, $_GET['nuevo_estado']);
    mysqli_query($conexion, "UPDATE documentos SET estado = '$est' WHERE id = $id_est");
    header("Location: admin.php?res=estado_ok");
    exit;
}

// 4. LÓGICA: Borrar Documento y Archivo Físico
if (isset($_GET['borrar'])) {
    $id_borrar = intval($_GET['borrar']);
    $res_path = mysqli_query($conexion, "SELECT ruta_archivo FROM documentos WHERE id = $id_borrar");
    $data_file = mysqli_fetch_assoc($res_path);
    if ($data_file) {
        // Eliminar el archivo del servidor si existe
        if (file_exists($data_file['ruta_archivo'])) {
            unlink($data_file['ruta_archivo']);
        }
        mysqli_query($conexion, "DELETE FROM documentos WHERE id = $id_borrar");
        header("Location: admin.php?res=borrado_ok");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Energía Dejada de Facturar</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .grid-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .card { background: #fff; padding: 25px; border-radius: 12px; border: 1px solid #eee; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        input, select, textarea { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-principal { background: #005eb8; color: white; border: none; width: 100%; cursor: pointer; padding: 15px; border-radius: 6px; font-weight: bold; }
        .btn-danger { background: #ff4d4d; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 0.85rem; }
        .btn-backup { display: block; text-align: center; background: #fbbc05; color: #000; padding: 12px; margin: 10px 0; border-radius: 6px; text-decoration: none; font-weight: bold; border: 1px solid #e2a900; }
        .status-tag { padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; }
        .bg-inactivo { background-color: #f8f9fa; color: #adb5bd; }
        .btn-cambio { padding: 5px 10px; background: #6c757d; color: white; border-radius: 4px; text-decoration: none; font-size: 0.8rem; margin-right: 5px; }
        
        /* Footer estilo ElectroHuila */
        footer { background: #005eb8; color: white; text-align: center; padding: 15px; margin-top: 30px; border-radius: 8px; font-size: 0.9rem; }
    </style>
</head>
<body onload="iniciarReloj()">

<div class="container">
    <header style="display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <img src="logo.png" alt="ElectroHuila Logo" style="height: 60px;">
            <div>
                <h1 style="margin:0; font-size: 1.4rem; color: #005eb8;">Gestión Energía Dejada de Facturar</h1>
                <a href="admin.php?logout=1" style="color: #dc3545; text-decoration: none; font-weight: bold; font-size: 0.8rem;">❌ Cerrar Sesión Segura</a>
            </div>
        </div>
        <div id="fecha-hora" style="background: #fff3cd; border: 1px solid #ffeeba; padding: 10px 15px; border-radius: 8px; font-size: 0.85rem;">Cargando...</div>
    </header>

    <div class="grid-layout">
        <div class="card">
            <h3>✚ Publicar Nuevo Reporte</h3>
            <p style="font-size: 0.8rem; color: #888;">Formatos permitidos: PDF, Excel, Word.</p>
            <form action="guardar.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="nombre" placeholder="Nombre del reporte" required>
                <textarea name="explicacion" rows="3" placeholder="Descripción clara del contenido"></textarea>
                <div style="display:flex; gap:10px;">
                    <select name="tipo">
                        <option value="PDF">PDF</option>
                        <option value="Excel">Excel</option>
                        <option value="Word">Word</option>
                    </select>
                    <select name="estado">
                        <option value="A">Activo (Visible)</option>
                        <option value="I">Inactivo (Oculto)</option>
                    </select>
                </div>
                <input type="file" name="archivo" required>
                <button type="submit" class="btn-principal">🚀 Guardar y Proteger Archivo</button>
            </form>
        </div>

        <div class="card">
            <h3>💾 Copias de Seguridad</h3>
            <p style="color: #666; font-size: 0.9rem;">Descargue respaldos ante cualquier contingencia:</p>
            <a href="backup_db.php" class="btn-backup">📥 Descargar Base de Datos (.SQL)</a>
            <a href="backup_files.php" class="btn-backup">📥 Descargar Documentos (.ZIP)</a>
        </div>
    </div>

    <div class="card">
        <h3>Control de Documentos y Estadísticas de Uso</h3>
        <table>
            <thead>
                <tr>
                    <th style="width: 30%;">Documento</th>
                    <th style="width: 10%;">Estado</th>
                    <th style="width: 10%;">Descargas</th>
                    <th style="width: 25%;">Rastreo (Última IP)</th>
                    <th style="width: 25%;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Consulta con conteo de descargas y última IP registrada
                $sql = "SELECT d.*, 
                        (SELECT COUNT(*) FROM logs_descargas WHERE documento_id = d.id) as total_descargas,
                        (SELECT identificador_usuario FROM logs_descargas WHERE documento_id = d.id ORDER BY fecha_hora_descarga DESC LIMIT 1) as ultima_ip 
                        FROM documentos d ORDER BY id DESC";
                $docs = mysqli_query($conexion, $sql);
                
                while($d = mysqli_fetch_assoc($docs)){
                    $es_activo = ($d['estado'] == 'A');
                    $clase_fila = $es_activo ? '' : 'bg-inactivo';
                    $nuevo_estado = $es_activo ? 'I' : 'A';
                    $texto_boton = $es_activo ? 'Ocultar' : 'Publicar';

                    echo "<tr class='$clase_fila'>
                        <td><strong>{$d['nombre']}</strong><br><small style='color:#777;'>Subido: {$d['fecha_creacion']}</small></td>
                        <td>
                            <span class='status-tag' style='background:".($es_activo?'#e8f5e9':'#ffebee')."; color:".($es_activo?'#28a745':'#dc3545').";'>
                                ".($es_activo?'VISIBLE':'OCULTO')."
                            </span>
                        </td>
                        <td style='text-align:center;'><strong>{$d['total_descargas']}</strong></td>
                        <td><code>".($d['ultima_ip'] ?? 'Sin actividad')."</code></td>
                        <td>
                            <a href='admin.php?cambiar_id={$d['id']}&nuevo_estado=$nuevo_estado' class='btn-cambio'>$texto_boton</a>
                            <a href='admin.php?borrar={$d['id']}' class='btn-danger' onclick='return confirm(\"¿Eliminar este reporte permanentemente?\")'>🗑</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="card" style="margin-top: 30px; border-top: 4px solid #005eb8;">
        <h3>🛡️ Seguridad: Actualizar Clave de Administrador</h3>
        <p style="font-size: 0.85rem; color: #666;">La clave se actualizará en la base de datos de forma segura.</p>
        <form action="cambiar_clave_pro.php" method="POST" style="display: flex; gap: 10px;">
            <input type="password" name="nueva_clave" placeholder="Escriba la nueva clave" required>
            <button type="submit" class="btn-principal" style="width: auto; white-space: nowrap;">Actualizar Ahora</button>
        </form>
    </div>

    <footer>
        Electrificadora del Huila S.A. E.S.P
    </footer>
</div>

<script>
    function iniciarReloj() {
        const display = document.getElementById('fecha-hora');
        setInterval(() => {
            const ahora = new Date();
            display.innerHTML = ahora.toLocaleString('es-CO', { 
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
                hour: '2-digit', minute: '2-digit', second: '2-digit' 
            });
        }, 1000);
    }
</script>
</body>
</html>