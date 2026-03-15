<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "sistema_usuarios_loarte";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexion: " . $conn->connect_error);
}
?>