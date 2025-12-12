<?php
include("conexion.php");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $semestre = mysqli_real_escape_string($conexion, $_POST['semestre']);
    $experiencia = mysqli_real_escape_string($conexion, $_POST['experiencia']);
    $proximo = mysqli_real_escape_string($conexion, $_POST['proximo_anio']);

    $sql = "INSERT INTO registros (nombre, semestre, experiencia, proximo_anio) 
            VALUES ('$nombre','$semestre','$experiencia','$proximo')";
    mysqli_query($conexion, $sql);
}

header("Location: index.php");
exit;
?>