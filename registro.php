<?php
include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cedula = $_POST["cedula"];
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $password = $_POST["password"];

    if ($cedula == "" || $nombre == "" || $correo == "" || $password == "") {
        $mensaje = "Todos los campos son obligatorios.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo no tiene un formato válido.";
    } else {
        $consulta = "SELECT * FROM usuarios WHERE correo = '$correo'";
        $resultado = mysqli_query($conexion, $consulta);

        if (mysqli_num_rows($resultado) > 0) {
            $mensaje = "El correo ya está registrado.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $insertar = "INSERT INTO usuarios (cedula, nombre, correo, password)
                         VALUES ('$cedula', '$nombre', '$correo', '$password_hash')";

            if (mysqli_query($conexion, $insertar)) {
                $mensaje = "Usuario registrado correctamente.";
            } else {
                $mensaje = "Error al registrar usuario.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro de Usuario</title>
</head>
<body>

<h2>Registro de Usuario</h2>

<form method="POST" action="">
    <label>Cédula:</label><br>
    <input type="text" name="cedula"><br><br>

    <label>Nombre:</label><br>
    <input type="text" name="nombre"><br><br>

    <label>Correo:</label><br>
    <input type="email" name="correo"><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Registrar</button>
</form>

<p><?php echo $mensaje; ?></p>

<a href="login.php">Ir al login</a>

</body>
</html>