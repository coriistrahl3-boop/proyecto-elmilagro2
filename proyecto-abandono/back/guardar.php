<?php
$conn = new mysqli("localhost", "usuario", "clave", "nombre_base");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Escapar datos (seguridad básica)
$type = $conn->real_escape_string($_POST['type']);
$animal = $conn->real_escape_string($_POST['animal']);
$name = $conn->real_escape_string($_POST['name']);
$description = $conn->real_escape_string($_POST['description']);
$photo_url = $conn->real_escape_string($_POST['photo_url']);
$location = $conn->real_escape_string($_POST['location']);
$contact_name = $conn->real_escape_string($_POST['contact_name']);
$contact_phone = $conn->real_escape_string($_POST['contact_phone']);

// Insertar en la tabla
$sql = "INSERT INTO pets_reports (type, animal, name, description, photo_url, location, contact_name, contact_phone)
        VALUES ('$type', '$animal', '$name', '$description', '$photo_url', '$location', '$contact_name', '$contact_phone')";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}