<?php
include("conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $cliente_id=$_POST['cliente_id'];
    $fecha=$_POST['fecha'];
    $hora=$_POST['hora'];

    // Revisar si el cliente ya tiene clase ese día
    $sql="SELECT * FROM clases WHERE cliente_id=$cliente_id AND fecha='$fecha'";
    $res=mysqli_query($conexion,$sql);
    if(mysqli_num_rows($res)>0){ echo "El cliente ya tiene clase ese día."; exit; }

    // Buscar profesor disponible
    $sql="SELECT * FROM profesores WHERE borrado=0 AND id NOT IN (SELECT profesor_id FROM clases WHERE fecha='$fecha' AND hora='$hora')";
    $res=mysqli_query($conexion,$sql);
    if(mysqli_num_rows($res)==0){ echo "No hay profesores disponibles a esa hora."; exit; }
    $profesor=mysqli_fetch_assoc($res);
    $profesor_id=$profesor['id'];

    // Buscar vehículo disponible
    $sql="SELECT * FROM vehiculos WHERE borrado=0 AND id NOT IN (SELECT vehiculo_id FROM clases WHERE fecha='$fecha' AND hora='$hora')";
    $res=mysqli_query($conexion,$sql);
    if(mysqli_num_rows($res)==0){ echo "No hay vehículos disponibles a esa hora."; exit; }
    $vehiculo=mysqli_fetch_assoc($res);
    $vehiculo_id=$vehiculo['id'];

    // Insertar clase
    $sql="INSERT INTO clases (fecha,hora,cliente_id,profesor_id,vehiculo_id)
          VALUES ('$fecha','$hora',$cliente_id,$profesor_id,$vehiculo_id)";
    mysqli_query($conexion,$sql);
    header("Location: clases_listar.php");
}

// Obtener clientes para el select
$sql="SELECT * FROM clientes WHERE borrado=0";
$clientes=mysqli_query($conexion,$sql);
?>

<form method="POST">
Cliente:
<select name="cliente_id">
<?php while($c=mysqli_fetch_assoc($clientes)){ echo "<option value='".$c['id']."'>".$c['nombre']."</option>"; } ?>
</select><br><br>

Fecha: <input type="date" name="fecha" required><br><br>

Hora:
<select name="hora">
<option value="10:00:00">10:00</option>
<option value="11:00:00">11:00</option>
<option value="12:00:00">12:00</option>
<option value="13:00:00">13:00</option>
<option value="14:00:00">14:00</option>
<option value="15:00:00">15:00</option>
<option value="16:00:00">16:00</option>
</select><br><br>

<input type="submit" value="Guardar Clase">
</form>