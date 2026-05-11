<?php
require_once("conexion.php");
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? 0;

// poner estado RETIRADO (ej: id = 2)
mysqli_query($conexion, "
    UPDATE datos_laborales 
    SET id_estado_trabajador = 2
    WHERE id_trabajador = $id
");

header("Location: listar.php");
exit;