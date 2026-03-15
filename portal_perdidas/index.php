<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Energía Dejada de Facturar - ElectroHuila</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .view-controls { margin-bottom: 20px; display: flex; gap: 10px; justify-content: flex-end; }
        .btn-view { padding: 8px 15px; cursor: pointer; border: 1px solid #ccc; background: white; border-radius: 5px; }
        .btn-view.active { background: #005eb8; color: white; border-color: #005eb8; }
    </style>
</head>
<body onload="iniciarReloj()">

<div class="container">
    <header style="display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <img src="logo.png" alt="ElectroHuila" style="height: 70px;">
            <div>
                <h1 style="margin: 0; color: #005eb8;">Energía Dejada de Facturar</h1>
                <p style="margin: 0; color: #666; font-size: 0.9rem;">Repositorio Digital</p>
            </div>
        </div>
        <div id="fecha-hora">Cargando...</div>
    </header>

    <div style="display: flex; justify-content: space-between; align-items: center; margin: 20px 0;">
        <div class="view-controls">
            <button class="btn-view active" id="btn-grid" onclick="cambiarVista('grid')">📱 Tarjetas</button>
            <button class="btn-view" id="btn-list" onclick="cambiarVista('list')">📄 Lista</button>
        </div>
        <a href="login.php" style="color: #005eb8; font-weight: bold; text-decoration: none;">⚙️ Admin</a>
    </div>

    <div id="vista-grid" class="grid-documentos">
        <?php
        $res = mysqli_query($conexion, "SELECT * FROM documentos WHERE estado = 'A' ORDER BY fecha_creacion DESC");
        while($row = mysqli_fetch_assoc($res)) {
            $c_res = mysqli_query($conexion, "SELECT COUNT(*) as total FROM logs_descargas WHERE documento_id = ".$row['id']);
            $c_data = mysqli_fetch_assoc($c_res);
        ?>
            <div class="card-doc">
                <div>
                    <h3 class="card-title"><?php echo $row['nombre']; ?></h3>
                    <p class="card-desc"><?php echo $row['explicacion']; ?></p>
                </div>
                <div class="card-footer">
                    <div><span class="badge-tipo"><?php echo $row['tipo']; ?></span><br><small>📥 <?php echo $c_data['total']; ?></small></div>
                    <a href="descargar.php?id=<?php echo $row['id']; ?>" class="btn btn-descargar">Descargar</a>
                </div>
            </div>
        <?php } ?>
    </div>

    <div id="vista-list" class="lista-documentos hidden">
        <?php
        mysqli_data_seek($res, 0); // Reiniciar el puntero de la consulta
        while($row = mysqli_fetch_assoc($res)) {
        ?>
            <div class="item-lista">
                <div class="info-principal">
                    <strong style="color:#005eb8;"><?php echo $row['nombre']; ?></strong><br>
                    <small style="color:#777;"><?php echo substr($row['explicacion'], 0, 80); ?>...</small>
                </div>
                <div class="info-meta">
                    <span class="badge-tipo"><?php echo $row['tipo']; ?></span>
                </div>
                <div class="info-accion">
                    <a href="descargar.php?id=<?php echo $row['id']; ?>" class="btn-descargar" style="padding: 5px 10px; font-size: 0.8rem;">📥</a>
                </div>
            </div>
        <?php } ?>
    </div>

    <footer>Electrificadora del Huila S.A. E.S.P</footer>
</div>

<script>
    function cambiarVista(tipo) {
        const grid = document.getElementById('vista-grid');
        const list = document.getElementById('vista-list');
        const btnGrid = document.getElementById('btn-grid');
        const btnList = document.getElementById('btn-list');

        if (tipo === 'grid') {
            grid.classList.remove('hidden');
            list.classList.add('hidden');
            btnGrid.classList.add('active');
            btnList.classList.remove('active');
        } else {
            grid.classList.add('hidden');
            list.classList.remove('hidden');
            btnGrid.classList.remove('active');
            btnList.classList.add('active');
        }
    }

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