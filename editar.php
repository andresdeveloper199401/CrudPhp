<?php
include("conexion.php");
$id = $_GET['id'];
$sql = "SELECT * FROM usuarios WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow p-4">
                    <h4 class="text-center mb-4">Editar Usuario</h4>
                    <form method="POST" action="actualizar.php">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Correo</label>
                            <input type="text" name="correo" class="form-control" value="<?php echo $row['correo']; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <input type="text" name="usuario" class="form-control"
                                value="<?php echo $row['nombre_usuario']; ?>">
                        </div>
                        <button class="btn btn-primary w-100">Actualizar</button>
                        <a href="index.php" class="btn btn-secondary w-100 mt-2">Volver al sistema</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>