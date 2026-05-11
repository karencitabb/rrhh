<?php
require_once("../conexion.php");
/** @var mysqli $conexion */

$id = $_POST['id_trabajador'];

$tipo = $_POST['tipo'];

// valores iniciales
$inicio = $_POST['fecha_inicio'] ?? null;
$fin = $_POST['fecha_fin'] ?? null;
$dias = $_POST['dias'] ?? 0;
$obs = $_POST['observaciones'] ?? null;


// 🔥 VALIDAR SEGÚN TIPO
if ($tipo == 'PAGADAS') {

    // ❌ NO HAY FECHAS
    $inicio = null;
    $fin = null;

    // ✔ días obligatorios
    if (empty($dias) || $dias <= 0) {
        die("Debes ingresar los días pagados");
    }
} else {

    // ✔ DISFRUTADAS → requiere fechas
    if (empty($inicio) || empty($fin)) {
        die("Debes ingresar fecha inicio y fin");
    }

    // 🔥 calcular días automáticamente
    $fechaInicio = new DateTime($inicio);
    $fechaFin = new DateTime($fin);

    $dias = $fechaInicio->diff($fechaFin)->days + 1;
}


// 🔥 ARMAR SQL CORRECTO (manejo de NULL)
$sql = "INSERT INTO vacaciones 
(id_trabajador, fecha_inicio, fecha_fin, dias, tipo, observaciones)
VALUES (
    '$id',
    " . ($inicio ? "'$inicio'" : "NULL") . ",
    " . ($fin ? "'$fin'" : "NULL") . ",
    '$dias',
    '$tipo',
    " . ($obs ? "'$obs'" : "NULL") . "
)";


// 🔥 EJECUTAR
if (!mysqli_query($conexion, $sql)) {
    die("Error: " . mysqli_error($conexion));
}


// 🔥 REDIRECCIÓN
header("Location: historial.php?id=$id");
exit;
