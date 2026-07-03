<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$rol_actual = strtolower(trim($_SESSION['rol']));
if ($rol_actual !== 'dueño' && $rol_actual !== 'owner' && $rol_actual !== 'admin' && $rol_actual !== 'administrador') {
    die("Acceso denegado. Solo los administradores pueden registrar clientes. <a href='index.php'>Volver</a>");
}

include 'conn.php';
$username = $_SESSION['usuario'];
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$resultado = $stmt->get_result();
$user_data = $resultado->fetch_assoc();
$usuario_id = $user_data['id'];
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Nuevo Cliente</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; }
        input[type="text"], input[type="email"], input[type="number"] { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        .container { width: 50%; padding: 20px; border: 1px solid #ccc; background-color: #f9f9f9; }
        button { padding: 10px 15px; background-color: #004481; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #003366; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registrar Nuevo Cliente</h2>
        <form action="guardar_cliente.php" method="POST">
            <div class="form-group">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="rfc">RFC:</label>
                <input type="text" id="rfc" name="rfc" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono" name="telefono">
            </div>

            <div class="form-group">
                <label for="usuario_id">Registrado por (ID Usuario):</label>
                <input type="number" id="usuario_id" name="usuario_id" value="<?php echo $usuario_id; ?>" readonly style="background-color: #e9ecef;">
                <small>Se asigna automáticamente a tu usuario (<?php echo htmlspecialchars($_SESSION['usuario']); ?>).</small>
            </div>

            <button type="submit">Guardar Cliente</button>
        </form>
        <br>
        <a href="index.php">Volver al inicio</a>
    </div>
</body>
</html>