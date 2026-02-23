<?php
include("conexion.php");

$id = $_GET['id'];

$sql = "UPDATE profesores SET borrado = 1 WHERE id = $id";
mysqli_query($conexion, $sql);

header("Location: profesores_listar.php");
?>