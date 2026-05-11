<?php

$host = "localhost";
$usuario = "root";
$password = "";
$bd = "RRHH_SST";

$conexion = mysqli_connect("localhost", "root", "", "RRHH_SST");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

mysqli_set_charset($conexion, "utf8");

?>