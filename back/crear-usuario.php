<?php
require_once("conexion.php");

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Verificar si ya existe el email
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "❌ El email ya está registrado";
} else {
    // Insertar usuario
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $email, $password);
    if ($stmt->execute()) {
        echo "✅ Usuario creado correctamente";
    } else {
        echo "❌ Error al crear usuario: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>