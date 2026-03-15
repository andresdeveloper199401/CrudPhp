<?php
include("conexion.php");
$id = $_POST['id'];
$correo = $_POST['correo'];
$usuario = $_POST['usuario'];
$sql = "UPDATE usuarios 
SET correo='$correo', nombre_usuario='$usuario'
WHERE id=$id";
$conn->query($sql);
header("Location:index.php?update");
?>