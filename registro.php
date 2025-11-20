<?php
require "config/conexion.php";

$nombre = $_POST['nombre'];
$usuario = $_POST['usuario'];
$pass = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, usuario, contrasena) VALUES (?,?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nombre, $usuario, $pass);
$stmt->execute();

echo "Usuario creado correctamente";
?>
