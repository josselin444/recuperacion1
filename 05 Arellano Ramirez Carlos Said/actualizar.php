<?php
include("conexion.php");

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])){
    $id = intval($_POST['id']);
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $semestre = mysqli_real_escape_string($conexion, $_POST['semestre']);
    $experiencia = mysqli_real_escape_string($conexion, $_POST['experiencia']);
    $proximo = mysqli_real_escape_string($conexion, $_POST['proximo_anio']);

    $sql = "UPDATE registros SET nombre='$nombre', semestre='$semestre', experiencia='$experiencia', proximo_anio='$proximo' WHERE id=$id";
    mysqli_query($conexion, $sql);
    header("Location: index.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$result = mysqli_query($conexion, "SELECT * FROM registros WHERE id=$id");
$fila = mysqli_fetch_assoc($result);
if(!$fila){
    echo "Registro no encontrado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Editar</title><link rel="stylesheet" href="estilos.css"></head>
<body>
<div class="formulario">
    <h2>Editar Registro</h2>
    <form method="POST" action="actualizar.php">
        <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
        <label>Nombre</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($fila['nombre']); ?>" required>

        <label>Semestre</label>
        <input type="text" name="semestre" value="<?php echo htmlspecialchars($fila['semestre']); ?>" required>

        <label>Experiencia</label>
        <textarea name="experiencia" rows="3"><?php echo htmlspecialchars($fila['experiencia']); ?></textarea>

        <label>Próximo año / Plan</label>
        <input type="text" name="proximo_anio" value="<?php echo htmlspecialchars($fila['proximo_anio']); ?>">

        <button class="primary" type="submit">Guardar Cambios</button>
    </form>
</div>
</body>
</html>