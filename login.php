<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    
    <?php
    if (isset($_GET['error'])) {
        echo '<p style="color: red;">Usuario o contraseña incorrectos.</p>';
    }
    ?>
    
    <form action="contLogin.php" method="POST">
        <input type="text" name="usuario" id="usuario" required placeholder="Username"><br><br>
        <input type="password" name="contrasena" id="contrasena" required placeholder="Password"><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>