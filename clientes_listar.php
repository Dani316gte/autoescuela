<?php
include("conexion.php");

$sql = "SELECT * FROM clientes WHERE borrado = 0";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Clientes</title>
</head>
<body>

<h2>Lista de Clientes</h2>

<a href="clientes_crear.php">Nuevo Cliente</a>

<br><br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>DNI</th>
    <th>Teléfono</th>
    <th>Email</th>
    <th>Acciones</th>
</tr>

<?php
while ($fila = mysqli_fetch_assoc($resultado)) {
    echo "<tr>";
    echo "<td>" . $fila['id'] . "</td>";
    echo "<td>" . $fila['nombre'] . "</td>";
    echo "<td>" . $fila['dni'] . "</td>";
    echo "<td>" . $fila['telefono'] . "</td>";
    echo "<td>" . $fila['email'] . "</td>";
    echo "<td>
            <a href='clientes_editar.php?id=".$fila['id']."'>Editar</a> |
            <a href='clientes_borrar.php?id=".$fila['id']."'>Borrar</a>
          </td>";
    echo "</tr>";
}
?>

</table>

</body>
</html>