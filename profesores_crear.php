<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $especialidad = $_POST['especialidad'];

    $sql = "INSERT INTO profesores (nombre, telefono, especialidad)
            VALUES ('$nombre', '$telefono', '$especialidad')";
    mysqli_query($conexion, $sql);

    header("Location: profesores_listar.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Profesor</title>
</head>
<body>

<h2>Crear Profesor</h2>

<form method="POST">
    Nombre: <input type="text" name="nombre" required><br><br>
    Teléfono: <input type="text" name="telefono"><br><br>
    Especialidad: <input type="text" name="especialidad"><br><br>
    <input type="submit" value="Guardar">
</form>

</body>
</html>