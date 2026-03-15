<?php
include("conexion.php");
$correo = $_POST['correo'];
$usuario = $_POST['usuario'];
$pass = $_POST['pass'];
$sql = "INSERT INTO usuarios (correo,nombre_usuario,contraseña)
VALUES ('$correo','$usuario','$pass')";
$conn->query($sql);
header("Location:index.php?agregar");
?>