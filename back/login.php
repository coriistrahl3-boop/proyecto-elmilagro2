<?php
require_once("conexion.php"); // acá tenés tu conexión a la base de datos

$email = $_POST['email'];
$password = $_POST['password'];

// Buscar usuario por email
$sql = "SELECT id, name, email, phone, password FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Verificar la contraseña
    if (password_verify($password, $user['password'])) {
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        echo "✅ Bienvenido " . $user['name'];
        // Podés redirigir a un panel
        // header("Location: ../dashboard.php");
        // exit;
    } else {
        echo "❌ Contraseña incorrecta";
    }
} else {
    echo "❌ Usuario no encontrado";
}

$stmt->close();
$conn->close();
?>