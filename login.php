<?php
session_start();
require "config/conexion.php";

$usuario = $_POST['usuario'];
$pass = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $row = $result->fetch_assoc();

    if ($pass === $row['contrasena']) {
        $_SESSION['usuario'] = $usuario;
        header("Location: dashboard.php");
        exit;
    }
}

echo "Usuario o contraseña incorrectos";
?>



