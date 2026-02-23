<?php
include("conexion.php");

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $especialidad = $_POST['especialidad'];

    $sql = "UPDATE profesores 
            SET nombre='$nombre', telefono='$telefono', especialidad='$especialidad'
            WHERE id=$id";

    mysqli_query($conexion, $sql);

    header("Location: profesores_listar.php");
}

$sql = "SELECT * FROM profesores WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$profesor = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html>
<body>

<h2>Editar Profesor</h2>

<form method="POST">
    Nombre: <input type="text" name="nombre" value="<?php echo $profesor['nombre']; ?>"><br><br>
    Teléfono: <input type="text" name="telefono" value="<?php echo $profesor['telefono']; ?>"><br><br>
    Especialidad: <input type="text" name="especialidad" value="<?php echo $profesor['especialidad']; ?>"><br><br>
    <input type="submit" value="Actualizar">
</form>

</body>
</html>