<?php
require "config/conexion.php";

$nombre = $_POST['nombre'];
$tipo = $_POST['tipo'];
$grosor = $_POST['grosor'];
$alto = $_POST['alto'];
$ancho = $_POST['ancho'];
$precio = $_POST['precio'];

$sql = "INSERT INTO productos (nombre, tipo, grosor, alto, ancho, precio)
VALUES (?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssdddd", $nombre, $tipo, $grosor, $alto, $ancho, $precio);
$stmt->execute();

echo "Producto agregado";
?>
