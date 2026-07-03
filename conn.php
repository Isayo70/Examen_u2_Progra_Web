<?php

// Database connection settings|Configuración de la conexión a la base de datos
$host = "localhost";        // Host name|Nombre del Servidor de la base de datos
$user = "Isayo";     // Database username|Nombre de usuario de la base de datos
$password = "AOMH0401";  // Database password|Contraseña de la base de datos
$database = "sistema_bancario";       // Database name|Nombre de la base de datos

// Create connection|Crear conexión
$conn = new mysqli($host, $user, $password, $database);

// Check connection|Verificar conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set database connection|Establecer conexion con la base de datos
$conn->set_charset("utf8mb4"); // Set character set to UTF-8|Establecer conjunto de caractere

// echo "Connected successfully to the database.|La conexion se ha establecido correctamente"; // Co
?>
