<?php

session_start();

include("conexion.php");

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION["id"];

$consulta = "SELECT * FROM usuarios WHERE id = '$id'";
$resultado = mysqli_query($conexion, $consulta);

$usuario = mysqli_fetch_assoc($resultado);

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];

    if ($nombre == "" || $correo == "") {

        $mensaje = "Todos los campos son obligatorios.";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "Correo inválido.";

    } else {

        $actualizar = "UPDATE usuarios 
                       SET nombre='$nombre', correo='$correo'
                       WHERE id='$id'";

        if (mysqli_query($conexion, $actualizar)) {

            $_SESSION["nombre"] = $nombre;
            $_SESSION["correo"] = $correo;

            $mensaje = "Perfil actualizado correctamente.";

            $consulta = "SELECT * FROM usuarios WHERE id = '$id'";
            $resultado = mysqli_query($conexion, $consulta);

            $usuario = mysqli_fetch_assoc($resultado);

        } else {

            $mensaje = "Error al actualizar.";

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Perfil</title>
</head>
<body>

<h2>Perfil de Usuario</h2>

<p>Bienvenido:
<b><?php echo $_SESSION["nombre"]; ?></b>
</p>

<form method="POST" action="">

    <label>Nombre:</label><br>
    <input type="text" name="nombre"
    value="<?php echo $usuario["nombre"]; ?>">
    <br><br>

    <label>Correo:</label><br>
    <input type="email" name="correo"
    value="<?php echo $usuario["correo"]; ?>">
    <br><br>

    <button type="submit">
        Actualizar Perfil
    </button>

</form>

<p><?php echo $mensaje; ?></p>

<br>

<a href="cambiar_password.php">
Cambiar contraseña
</a>

<br><br>

<a href="logout.php">
Cerrar sesión
</a>

</body>
</html>