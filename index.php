<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$rol_actual = trim($_SESSION['rol']); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PruebaT-app - Sistema Bancario</title>
</head>
<body>
    <div style="text-align: right; background-color: #f2f2f2; padding: 10px;">
        Usuario: <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong> |
        Rol: <strong><?php echo htmlspecialchars($rol_actual); ?></strong>
        <br>
        <a href="logout.php"><button>Cerrar Sesión</button></a>
    </div>

    <h1> BBVA MEJORA TU VIDA </h1>

    <?php 
    $rol_check = strtolower($rol_actual);
    if ($rol_check === 'dueño' || $rol_check === 'owner' || $rol_check === 'admin' || $rol_check === 'administrador'): ?>
        <div style="margin-bottom: 20px; padding: 15px; border: 1px solid #ccc;">
            <p><strong>Opciones de Administrador:</strong></p>
            <a href="registro.php"><button>Registrar Nuevo cliente</button></a>
            <a href="registro_cuenta.php"><button>Nueva Cuenta</button></a>
        </div>
    <?php else: ?>
        <div style="padding: 15px; border: 1px solid #ccc;">
            <p><i>Modo Empleado: Acceso de solo lectura.</i></p>
        </div>
    <?php endif; ?>

    <hr>
    <h2>Usuarios del Sistema</h2>
    <?php
    include 'conn.php';
    $resultado = $conn->query("SELECT id, username, rol FROM usuarios");
    if($resultado === false){
        die("Error de Consulta SQL: " . $conn->error);
    }
    if($resultado->num_rows === 0) {
        echo "No se encontraron usuarios.";
    }
    else {
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 50%;'>";
        echo "<tr style='background-color: #f2f2f2;'><th>ID</th><th>Usuario</th><th>Rol</th></tr>";
        while($fila = $resultado->fetch_assoc()){
            echo "<tr>
                    <td style='text-align: center;'>" . $fila["id"] . "</td>
                    <td>" . htmlspecialchars($fila["username"]) . "</td>
                    <td>" . htmlspecialchars($fila["rol"]) . "</td>
                  </tr>";
        }
        echo "</table>";
    }
    ?>

    <hr>
    <h2>Vista de Clientes y Cuentas</h2>
    <?php
    $query_vista = "
        SELECT c.id, c.nombre, c.rfc, c.email, c.telefono, cu.numero_cuenta, cu.tipo_cuenta, cu.saldo
        FROM clientes c
        LEFT JOIN cuentas cu ON c.id = cu.cliente_id
    ";
    
    $resultado_cli = $conn->query($query_vista);
    
    if($resultado_cli === false){
        die("Error de Consulta SQL: " . $conn->error);
    }
    
    if($resultado_cli->num_rows === 0) {
        echo "No se encontraron clientes registrados.";
    }
    else {
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background-color: #f2f2f2;'>
                <th>ID Cliente</th>
                <th>Nombre</th>
                <th>RFC</th>
                <th>Teléfono</th>
                <th>No. Cuenta</th>
                <th>Tipo Cuenta</th>
                <th>Saldo</th>
              </tr>";
              
        while($fila = $resultado_cli->fetch_assoc()){
            $num_cuenta = $fila["numero_cuenta"] ? htmlspecialchars($fila["numero_cuenta"]) : "Sin cuenta asignada";
            $tipo_cuenta = $fila["tipo_cuenta"] ? htmlspecialchars($fila["tipo_cuenta"]) : "-";
            $saldo = $fila["saldo"] !== null ? "$" . number_format($fila["saldo"], 2) : "-";
            
            echo "<tr>
                    <td>" . $fila["id"] . "</td>
                    <td>" . htmlspecialchars($fila["nombre"]) . "</td>
                    <td>" . htmlspecialchars($fila["rfc"]) . "</td>
                    <td>" . htmlspecialchars($fila["telefono"]) . "</td>
                    <td>" . $num_cuenta . "</td>
                    <td>" . $tipo_cuenta . "</td>
                    <td>" . $saldo . "</td>
                  </tr>";
        }
        echo "</table>";
    }
    $conn->close();
    ?>
</body>
</html>