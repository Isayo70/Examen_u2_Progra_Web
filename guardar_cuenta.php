<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $cliente_id = $_POST['cliente_id'];
    $numero_cuenta = trim($_POST['numero_cuenta']);
    $tipo_cuenta = trim($_POST['tipo_cuenta']);
    $saldo = $_POST['saldo'];

    $sql = "INSERT INTO cuentas (numero_cuenta, tipo_cuenta, saldo, cliente_id) VALUES (?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdi", $numero_cuenta, $tipo_cuenta, $saldo, $cliente_id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error al guardar: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>