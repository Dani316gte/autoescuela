<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $dni = $_POST['dni'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    $sql = "INSERT INTO clientes (nombre, dni, telefono, email)
            VALUES ('$nombre', '$dni', '$telefono', '$email')";

    mysqli_query($conexion, $sql);

    header("Location: clientes_listar.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Cliente</title>
</head>
<body>

<h2>Crear Cliente</h2>

<form method="POST">
    Nombre: <input type="text" name="nombre" required><br><br>
    DNI: <input type="text" name="dni" required><br><br>
    Teléfono: <input type="text" name="telefono"><br><br>
    Email: <input type="email" name="email"><br><br>

    <input type="submit" value="Guardar">
</form>

</body>
</html>