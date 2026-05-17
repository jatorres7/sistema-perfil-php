<?php
session_start();

include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = $_POST["correo"];
    $password = $_POST["password"];

    if ($correo == "" || $password == "") {

        $mensaje = "Todos los campos son obligatorios.";

    } else {

        $consulta = "SELECT * FROM usuarios WHERE correo = '$correo'";
        $resultado = mysqli_query($conexion, $consulta);

        if (mysqli_num_rows($resultado) == 1) {

            $usuario = mysqli_fetch_assoc($resultado);

            if (password_verify($password, $usuario["password"])) {

                $_SESSION["id"] = $usuario["id"];
                $_SESSION["nombre"] = $usuario["nombre"];
                $_SESSION["correo"] = $usuario["correo"];

                header("Location: perfil.php");
                exit();

            } else {

                $mensaje = "Contraseña incorrecta.";

            }

        } else {

            $mensaje = "Correo no encontrado.";

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Inicio de Sesión</h2>

<form method="POST" action="">

    <label>Correo:</label><br>
    <input type="email" name="correo"><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Ingresar</button>

</form>

<p><?php echo $mensaje; ?></p>

<a href="registro.php">Crear cuenta</a>

</body>
</html>