<?php
include("conexion.php");

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    mysqli_query($conexion, "DELETE FROM registros WHERE id=$id");
}

header("Location: index.php");
exit;
?>