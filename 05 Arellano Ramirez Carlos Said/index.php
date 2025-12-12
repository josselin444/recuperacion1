<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Sistema Recuperación</title>
    <link rel="stylesheet" href="estilos.css" />
</head>
<body>

<div class="formulario">
    <h2>Registrar Información</h2>

    <form method="POST" action="agregar.php">
        <label>Nombre</label>
        <input type="text" name="nombre" required>

        <label>Semestre</label>
        <input type="text" name="semestre" required>

        <label>Experiencia</label>
        <textarea name="experiencia" rows="3"></textarea>

        <label>Próximo año / Plan</label>
        <input type="text" name="proximo_anio">

        <button class="primary" type="submit">Guardar</button>
    </form>
</div>

<div class="tabla-wrap">
    <h2>Registros Guardados</h2>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Semestre</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $consulta = "SELECT * FROM registros ORDER BY creado_at DESC";
        $resultado = mysqli_query($conexion, $consulta);
        while($fila = mysqli_fetch_assoc($resultado)){
            echo "<tr>";
            echo "<td>".htmlspecialchars($fila['id'])."</td>";
            echo "<td>".htmlspecialchars($fila['nombre'])."</td>";
            echo "<td>".htmlspecialchars($fila['semestre'])."</td>";
            echo "<td>".htmlspecialchars($fila['creado_at'])."</td>";
            echo "<td class='actions'>
                    <a href='actualizar.php?id=".$fila['id']."'>Editar</a>
                    <a href='eliminar.php?id=".$fila['id']."' onclick=\"return confirm('Eliminar registro?')\">Eliminar</a>
                  </td>";
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>

    <br>
    <form action="buscar.php" method="GET">
        <input type="text" name="q" placeholder="Buscar por nombre o semestre...">
        <button type="submit" class="primary">Buscar</button>
    </form>
</div>

</body>
</html>