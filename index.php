<?php

include('conexion.php');
?>
<?php
if (isset($_GET['agregar'])) {
    echo "<div id='mensaje' class='alert alert-success text-center'>
Usuario creado correctamente
</div>";
}
if (isset($_GET['update'])) {
    echo "<div id='mensaje' class='alert alert-info text-center'>
Usuario actualizado correctamente
</div>";
}
if (isset($_GET['delete'])) {
    echo "<div id='mensaje' class='alert alert-danger text-center'>
Usuario eliminado correctamente
</div>";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Usuarios</title>
    <script>
        function validarFormulario() {
            let correoError = document.getElementById("error_correo").innerHTML
            let usuarioError = document.getElementById("error_usuario").innerHTML
            let passError = document.getElementById("error_pass").innerHTML
            let pass2Error = document.getElementById("error_pass2").innerHTML
            let correo = document.getElementById("correo").value
            let usuario = document.getElementById("usuario").value
            let pass = document.getElementById("pass").value
            let pass2 = document.getElementById("pass2").value
            let boton = document.getElementById("guardar")
            if (
                correo != "" &&
                usuario != "" &&
                pass != "" &&
                pass2 != "" &&
                correoError == "" &&
                usuarioError == "" &&
                passError == "" &&
                pass2Error == ""
            ) {
                boton.disabled = false
            } else {
                boton.disabled = true
            }
        }

        function validarCorreo() {
            let correo = document.getElementById("correo").value
            if (!correo.includes("@")) {
                document.getElementById("error_correo").innerHTML = "correo invalido"
                return
            }
            fetch("validar.php", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: "correo=" + correo
            })
                .then(res => res.text())
                .then(data => {
                    if (data == "existe") {
                        document.getElementById("error_correo").innerHTML = "correo ya existe"
                    } else {
                        document.getElementById("error_correo").innerHTML = ""
                    }
                    validarFormulario()
                })
        }

        function validarUsuario() {
            let usuario = document.getElementById("usuario").value
            fetch("validar.php", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: "usuario=" + usuario
            })
                .then(res => res.text())
                .then(data => {
                    if (data == "existe") {
                        document.getElementById("error_usuario").innerHTML = "usuario ya existe"
                    } else {
                        document.getElementById("error_usuario").innerHTML = ""
                    }
                    validarFormulario()
                })
        }

        function validarPass() {
            let pass = document.getElementById("pass").value
            if (pass.length <= 4) {
                document.getElementById("error_pass").innerHTML = "contraseña debe ser mayor a 4"
            } else {
                document.getElementById("error_pass").innerHTML = ""
            }
            validarFormulario()
        }

        function validarPass2() {
            let pass = document.getElementById("pass").value
            let pass2 = document.getElementById("pass2").value
            if (pass != pass2) {
                document.getElementById("error_pass2").innerHTML = "no coinciden las contraseñas"
            } else {
                document.getElementById("error_pass2").innerHTML = ""
            }
            validarFormulario()
        }
    </script>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center mb-4">Sistema de Usuarios</h2>
        <div class="row">
            <!-- FORMULARIO -->
            <div class="col-md-4">
                <div class="card p-3 shadow">
                    <form method="POST" action="guardar.php">
                        <div class="mb-3">
                            <label class="form-label">Correo</label>
                            <input type="text" id="correo" name="correo" class="form-control" onkeyup="validarCorreo()">
                            <div id="error_correo" class="text-danger"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <input type="text" id="usuario" name="usuario" class="form-control"
                                onkeyup="validarUsuario()">
                            <div id="error_usuario" class="text-danger"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <div class="input-group">
                                <input type="password" id="pass" name="pass" class="form-control"
                                    onkeyup="validarPass()">
                                <button type="button" class="btn btn-outline-secondary" onclick="verPass()">👁</button>
                            </div>
                            <div id="error_pass" class="text-danger"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Repetir contraseña</label>
                            <div class="input-group">
                                <input type="password" id="pass2" name="pass2" class="form-control"
                                    onkeyup="validarPass2()">
                                <button type="button" class="btn btn-outline-secondary" onclick="verPass2()">👁</button>
                            </div>
                            <div id="error_pass2" class="text-danger"></div>
                        </div>
                        <button id="guardar" class="btn btn-primary w-100" disabled>Guardar</button>
                    </form>
                </div>
            </div>
            <!-- TABLA -->
            <div class="col-md-8">
                <div class="card p-3 shadow">
                    <h5>Usuarios registrados</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Correo</th>
                                    <th>Usuario</th>
                                    <th>Contraseña</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT * FROM usuarios";
                                $result = $conn->query($sql);
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
<td>" . $row['correo'] . "</td>
<td>" . $row['nombre_usuario'] . "</td>
<td>" . $row['contraseña'] . "</td>
<td>" . $row['fecha_creacion'] . "</td>
<td class='d-flex gap-2'>
<a href='editar.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm'>Editar</a>
<a href='eliminar.php?id=" . $row['id'] . "' 
class='btn btn-danger btn-sm'
onclick='return confirmarEliminar()'>Eliminar</a>
</td>
</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function verPass() {
            let input = document.getElementById("pass");
            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password"
            }
        }

        function verPass2() {
            let input = document.getElementById("pass2");

            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password";
            }
        }
    </script>

    <script>
        function confirmarEliminar() {
            return confirm("¿Seguro que deseas eliminar este usuario?")
        }
    </script>
    <script>
        setTimeout(function () {
            let mensaje = document.getElementById("mensaje");
            if (mensaje) {
                mensaje.style.display = "none";
            }
        }, 3000);
    </script>
</body>

</html>