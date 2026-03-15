<?php
session_start();
include('config.php');

if (isset($_POST['password'])) {
    $pass_ingresada = $_POST['password'];
    
    // Consultamos la base de datos
    $res = mysqli_query($conexion, "SELECT * FROM usuarios_admin WHERE usuario = 'admin' AND password_hash = '$pass_ingresada'");
    
    if (mysqli_num_rows($res) > 0) {
        $_SESSION['admin_auth'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Clave incorrecta";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Acceso EDF - ElectroHuila</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container login-box">
        <img src="logo.png" style="height: 60px; margin-bottom: 20px;">
        <h2>🔒 Acceso Restringido</h2>
        <form method="POST">
            <input type="password" name="password" placeholder="Clave de Administrador" required 
                   style="font-size: 1.2rem; text-align: center; margin-bottom: 20px; width:100%; padding:10px;">
            <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
            <button type="submit" class="btn btn-descargar" style="width: 100%; border:none; cursor:pointer; background:#005eb8;">Entrar al Panel</button>
        </form>
        <br>
        <a href="index.php">Regresar al portal público</a>
    </div>
</body>
</html>