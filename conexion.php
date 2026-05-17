<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "sistema_perfil";

$conexion = mysqli_connect($servidor, $usuario, $password, $base_datos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

?>