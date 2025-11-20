<?php
$servername = "localhost";
$username = "root";  // usuario default de MySQL
$password = "";      // si no le pusiste contraseña, déjalo vacío
$database = "vidrieria";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>

