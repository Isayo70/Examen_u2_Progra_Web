<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nombre = trim($_POST['nombre']);
    $rfc = trim($_POST['rfc']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $usuario_id = $_POST['usuario_id'];

    $sql = "INSERT INTO clientes (nombre, rfc, email, telefono, usuario_id) VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $nombre, $rfc, $email, $telefono, $usuario_id);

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