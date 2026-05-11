<?php
require_once("../conexion.php");
/** @var mysqli $conexion */

$id = $_GET['id'] ?? 0;

// 🔹 obtener trabajador antes de borrar
$sql = "SELECT id_trabajador FROM vacaciones WHERE id = $id";
$res = mysqli_query($conexion, $sql);
$data = mysqli_fetch_assoc($res);

if (!$data) {
    die("Registro no encontrado");
}

$id_trabajador = $data['id_trabajador'];

// 🔹 eliminar
mysqli_query($conexion, "DELETE FROM vacaciones WHERE id = $id");

// 🔹 volver
header("Location: historial.php?id=$id_trabajador");
exit;
