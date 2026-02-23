<?php
include("conexion.php");

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matricula = $_POST['matricula'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];

    $sql = "UPDATE vehiculos 
            SET matricula='$matricula', marca='$marca', modelo='$modelo'
            WHERE id=$id";
    mysqli_query($conexion, $sql);

    header("Location: vehiculos_listar.php");
}

$sql = "SELECT * FROM vehiculos WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$vehiculo = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html>
<body>

<h2>Editar Vehículo</h2>

<form method="POST">
    Matrícula: <input type="text" name="matricula" value="<?php echo $vehiculo['matricula']; ?>"><br><br>
    Marca: <input type="text" name="marca" value="<?php echo $vehiculo['marca']; ?>"><br><br>
    Modelo: <input type="text" name="modelo" value="<?php echo $vehiculo['modelo']; ?>"><br><br>
    <input type="submit" value="Actualizar">
</form>

</body>
</html>