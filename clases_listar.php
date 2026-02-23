<?php
include("conexion.php");
$sql="SELECT c.id,c.fecha,c.hora,cl.nombre AS cliente,p.nombre AS profesor,v.matricula AS vehiculo
      FROM clases c
      JOIN clientes cl ON c.cliente_id=cl.id
      JOIN profesores p ON c.profesor_id=p.id
      JOIN vehiculos v ON c.vehiculo_id=v.id
      ORDER BY c.fecha,c.hora";
$resultado=mysqli_query($conexion,$sql);
?>

<h2>Clases Agendadas</h2>
<a href="clases_crear.php">Nueva Clase</a><br><br>

<table border="1">
<tr><th>ID</th><th>Fecha</th><th>Hora</th><th>Cliente</th><th>Profesor</th><th>Vehículo</th></tr>

<?php
while($fila=mysqli_fetch_assoc($resultado)){
    echo "<tr>";
    echo "<td>".$fila['id']."</td>";
    echo "<td>".$fila['fecha']."</td>";
    echo "<td>".$fila['hora']."</td>";
    echo "<td>".$fila['cliente']."</td>";
    echo "<td>".$fila['profesor']."</td>";
    echo "<td>".$fila['vehiculo']."</td>";
    echo "</tr>";
}
?>
</table>