<?php
include("conexion.php");

// Selecciona los vehículos que no están borrados
$sql = "SELECT * FROM vehiculos WHERE borrado = 0";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vehículos</title>
</head>
<body>

<h2>Lista de Vehículos</h2>

<a href="vehiculos_crear.php">Nuevo Vehículo</a>

<br><br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Matrícula</th>
    <th>Marca</th>
    <th>Modelo</th>
    <th>Acciones</th>
</tr>

<?php
while ($fila = mysqli_fetch_assoc($resultado)) {
    echo "<tr>";
    echo "<td>" . $fila['id'] . "</td>";
    echo "<td>" . $fila['matricula'] . "</td>";
    echo "<td>" . $fila['marca'] . "</td>";
    echo "<td>" . $fila['modelo'] . "</td>";
    echo "<td>
            <a href='vehiculos_editar.php?id=".$fila['id']."'>Editar</a> |
            <a href='vehiculos_borrar.php?id=".$fila['id']."'>Borrar</a>
          </td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>