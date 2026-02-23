<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$bbdd = "autoescuela";

$conexion = mysqli_connect($servidor, $usuario, $password, $bbdd);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

?>