<?php
include("conexion.php");

$sql = "SELECT * FROM profesores WHERE borrado = 0";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profesores</title>
</head>
<body>

<h2>Lista de Profesores</h2>

<a href="profesores_crear.php">Nuevo Profesor</a>

<br><br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Teléfono</th>
    <th>Especialidad</th>
    <th>Acciones</th>
</tr>

<?php
while ($fila = mysqli_fetch_assoc($resultado)) {
    echo "<tr>";
    echo "<td>" . $fila['id'] . "</td>";
    echo "<td>" . $fila['nombre'] . "</td>";
    echo "<td>" . $fila['telefono'] . "</td>";
    echo "<td>" . $fila['especialidad'] . "</td>";
    echo "<td>
            <a href='profesores_editar.php?id=".$fila['id']."'>Editar</a> |
            <a href='profesores_borrar.php?id=".$fila['id']."'>Borrar</a>
          </td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>