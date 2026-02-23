<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matricula = $_POST['matricula'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];

    $sql = "INSERT INTO vehiculos (matricula, marca, modelo)
            VALUES ('$matricula', '$marca', '$modelo')";
    mysqli_query($conexion, $sql);

    header("Location: vehiculos_listar.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Vehículo</title>
</head>
<body>

<h2>Crear Vehículo</h2>

<form method="POST">
    Matrícula: <input type="text" name="matricula" required><br><br>
    Marca: <input type="text" name="marca"><br><br>
    Modelo: <input type="text" name="modelo"><br><br>
    <input type="submit" value="Guardar">
</form>

</body>
</html>