<?php
include("conexion.php");
if (isset($_POST['correo'])) {
    $correo = $_POST['correo'];
    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        echo "existe";
    } else {
        echo "ok";
    }
}
if (isset($_POST['usuario'])) {
    $usuario = $_POST['usuario'];
    $sql = "SELECT * FROM usuarios WHERE nombre_usuario='$usuario'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        echo "existe";
    } else {
        echo "ok";
    }

}

?>