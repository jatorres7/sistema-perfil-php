<?php

session_start();

include("conexion.php");

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION["id"];

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $actual = $_POST["actual"];
    $nueva = $_POST["nueva"];
    $confirmar = $_POST["confirmar"];

    if ($actual == "" || $nueva == "" || $confirmar == "") {

        $mensaje = "Todos los campos son obligatorios.";

    } elseif ($nueva != $confirmar) {

        $mensaje = "Las contraseñas no coinciden.";

    } else {

        $consulta = "SELECT * FROM usuarios WHERE id='$id'";
        $resultado = mysqli_query($conexion, $consulta);

        $usuario = mysqli_fetch_assoc($resultado);

        if (password_verify($actual, $usuario["password"])) {

            $nuevo_hash = password_hash($nueva, PASSWORD_DEFAULT);

            $actualizar = "UPDATE usuarios 
                           SET password='$nuevo_hash'
                           WHERE id='$id'";

            if (mysqli_query($conexion, $actualizar)) {

                $mensaje = "Contraseña actualizada correctamente.";

            } else {

                $mensaje = "Error al actualizar.";

            }

        } else {

            $mensaje = "La contraseña actual es incorrecta.";

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cambiar Contraseña</title>
</head>
<body>

<h2>Cambiar Contraseña</h2>

<form method="POST" action="">

    <label>Contraseña actual:</label><br>
    <input type="password" name="actual"><br><br>

    <label>Nueva contraseña:</label><br>
    <input type="password" name="nueva"><br><br>

    <label>Confirmar contraseña:</label><br>
    <input type="password" name="confirmar"><br><br>

    <button type="submit">
        Cambiar Contraseña
    </button>

</form>

<p><?php echo $mensaje; ?></p>

<br>

<a href="perfil.php">
Volver al perfil
</a>

</body>
</html>