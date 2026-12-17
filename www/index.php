<?php
$conn = new mysqli("db", "123", "eathan", "db_examen");
if ($conn->connect_error) {
    die ("Error de conexión:" . $conn->connect_error);
}
echo "<h1>Conectado correctamente a MySQL desde PHP</h1>";
?>