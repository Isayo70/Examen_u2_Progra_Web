<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
include 'conn.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Nueva Cuenta</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        .container { width: 50%; padding: 20px; border: 1px solid #ccc; background-color: #f9f9f9; }
        button { padding: 10px 15px; background-color: #004481; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #003366; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registrar Nueva Cuenta</h2>
        <form action="guardar_cuenta.php" method="POST">
            <div class="form-group">
                <label for="cliente_id">Seleccionar Cliente:</label>
                <select id="cliente_id" name="cliente_id" required>
                    <option value="">-- Elige un cliente --</option>
                    <?php
                    $resultado = $conn->query("SELECT id, nombre FROM clientes");
                    while($fila = $resultado->fetch_assoc()) {
                        echo "<option value='" . $fila['id'] . "'>" . $fila['id'] . " - " . htmlspecialchars($fila['nombre']) . "</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="numero_cuenta">Número de Cuenta:</label>
                <input type="text" id="numero_cuenta" name="numero_cuenta" required>
            </div>
            
            <div class="form-group">
                <label for="tipo_cuenta">Tipo de Cuenta:</label>
                <select id="tipo_cuenta" name="tipo_cuenta" required>
                    <option value="Ahorro">Ahorro</option>
                    <option value="Corriente">Corriente</option>
                    <option value="Nomina">Nómina</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="saldo">Saldo Inicial ($):</label>
                <input type="number" id="saldo" name="saldo" step="0.01" min="0" value="0.00" required>
            </div>
            
            <button type="submit">Guardar Cuenta</button>
        </form>
        <br>
        <a href="index.php">Volver al inicio</a>
    </div>
</body>
</html>