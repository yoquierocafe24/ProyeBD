<?php
require "config/conexion.php";

$sql = "
SELECT p.nombre, i.stockActual, i.stockMinimo
FROM inventario i
JOIN productos p ON p.id = i.idProducto
";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo "<p>{$row['nombre']} — Stock: {$row['stockActual']}</p>";
}
?>
