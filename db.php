<?php
// db.php - conexión a la base de datos
$host = "localhost";
$user = "root";
$pass = "";
$db   = "crud_usuarios";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Set UTF-8
$conn->set_charset('utf8mb4');
?>
