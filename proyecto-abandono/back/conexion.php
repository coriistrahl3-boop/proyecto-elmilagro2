<?php
$host = "localhost";
$user = "root";       // tu usuario de MySQL
$password = "admin";       // tu contraseña de MySQL
$dbname = "abandono";   // nombre de la base de datos
$puerto = 3307;

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
