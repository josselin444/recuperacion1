<?php
include("conexion.php");
$q = isset($_GET['q']) ? mysqli_real_escape_string($conexion, $_GET['q']) : '';
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Buscar</title><link rel="stylesheet" href="estilos.css"></head>
<body>
<div class="tabla-wrap">
    <h2>Resultados de búsqueda: "<?php echo htmlspecialchars($q); ?>"</h2>

    <?php
    if($q === ''){
        echo "<p>Escribe algo para buscar.</p>";
    } else {
        $sql = "SELECT * FROM registros WHERE nombre LIKE '%$q%' OR semestre LIKE '%$q%' ORDER BY creado_at DESC";
        $res = mysqli_query($conexion, $sql);

        if(mysqli_num_rows($res) == 0){
            echo "<p>No se encontraron registros.</p>";
        } else {
            echo "<table class='table'><thead><tr><th>ID</th><th>Nombre</th><th>Semestre</th><th>Acciones</th></tr></thead><tbody>";
            while($r = mysqli_fetch_assoc($res)){
                echo "<tr>";
                echo "<td>".htmlspecialchars($r['id'])."</td>";
                echo "<td>".htmlspecialchars($r['nombre'])."</td>";
                echo "<td>".htmlspecialchars($r['semestre'])."</td>";
                echo "<td><a href='actualizar.php?id=".$r['id']."'>Editar</a> <a href='eliminar.php?id=".$r['id']."' onclick=\"return confirm('Eliminar?')\">Eliminar</a></td>";
                echo "</tr>";
            }
            echo "</tbody></table>";
        }
    }
    ?>

    <br><a href="index.php">Volver</a>
</div>
</body>
</html>