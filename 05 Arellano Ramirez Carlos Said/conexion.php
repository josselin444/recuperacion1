<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$bd = "recuperacion";

$conexion = mysqli_connect($servidor, $usuario, $contrasena, $bd);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>