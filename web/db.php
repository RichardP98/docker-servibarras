<?php
$host = "mysql_db";
$user = "root";
$pass = "root123";
$db   = "inventario_red";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexion fallida: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>