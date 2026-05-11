<?php
require_once("../conexion.php");
/** @var mysqli $conexion */

$examen_id = $_POST['examen_id'];
$trabajador_id = $_POST['trabajador_id'] ?? 0;

// 🔹 DATOS BÁSICOS
$tipo = $_POST['tipo_examen_id'];
$fecha = $_POST['fecha_examen'];
$concepto = $_POST['concepto_id'] ?: "NULL";
$altura = $_POST['concepto_altura_id'] ?: "NULL";
$obs = mysqli_real_escape_string($conexion, $_POST['observaciones'] ?? '');

// 🔹 ACTUALIZAR EXAMEN
mysqli_query($conexion, "
UPDATE examenes_medicos SET
    tipo_examen_id = $tipo,
    fecha_examen = '$fecha',
    concepto_id = $concepto,
    concepto_altura_id = $altura,
    observaciones = '$obs'
WHERE id = $examen_id
");


// ================= 🔹 PRUEBAS =================

// borrar anteriores
mysqli_query($conexion, "DELETE FROM examen_pruebas WHERE examen_id = $examen_id");

// función guardar
function guardar($conexion, $examen_id, $id, $val)
{
    $val = isset($val) ? 1 : 0;

    mysqli_query($conexion, "
        INSERT INTO examen_pruebas (examen_id, prueba_id, realizado)
        VALUES ($examen_id, $id, $val)
    ");
}

guardar($conexion, $examen_id, 1, $_POST['examen_medico_ocupacional'] ?? null);
guardar($conexion, $examen_id, 2, $_POST['audiometria'] ?? null);
guardar($conexion, $examen_id, 3, $_POST['visometria'] ?? null);
guardar($conexion, $examen_id, 4, $_POST['espirometria'] ?? null);
guardar($conexion, $examen_id, 5, $_POST['alturas'] ?? null);
guardar($conexion, $examen_id, 6, $_POST['laboratorios'] ?? null);


// ================= 🔥 RECOMENDACIONES =================

// borrar todas las anteriores
mysqli_query($conexion, "DELETE FROM recomendaciones WHERE examen_id = $examen_id");

// función guardar por tipo
function guardarRec($conexion, $examen_id, $tipo, $texto)
{
    if (!empty(trim($texto))) {

        $texto = mysqli_real_escape_string($conexion, $texto);

        mysqli_query($conexion, "
            INSERT INTO recomendaciones (examen_id, tipo, descripcion)
            VALUES ($examen_id, '$tipo', '$texto')
        ");
    }
}

// guardar cada tipo
guardarRec($conexion, $examen_id, 'MEDICAS', $_POST['rec_medicas'] ?? '');
guardarRec($conexion, $examen_id, 'OCUPACIONALES', $_POST['rec_ocupacionales'] ?? '');
guardarRec($conexion, $examen_id, 'HABITOS', $_POST['habitos_vida'] ?? '');
guardarRec($conexion, $examen_id, 'RESTRICCIONES', $_POST['restricciones_laborales'] ?? '');


/// ================= 🔥 SEGUIMIENTO (SIN DUPLICADOS) =================

$seguimiento = mysqli_real_escape_string($conexion, $_POST['seguimiento'] ?? '');
$fecha_seg = $_POST['fecha_seguimiento'] ?? null;

if (!empty(trim($seguimiento))) {

    // 🔍 verificar si ya existe exactamente igual
    $existe = mysqli_query($conexion, "
        SELECT id FROM seguimientos 
        WHERE examen_id = $examen_id
        AND descripcion = '$seguimiento'
        AND " . ($fecha_seg ? "fecha = '$fecha_seg'" : "fecha IS NULL") . "
    ");

    if (mysqli_num_rows($existe) == 0) {

        mysqli_query($conexion, "
            INSERT INTO seguimientos (examen_id, descripcion, fecha)
            VALUES (
                $examen_id,
                '$seguimiento',
                " . ($fecha_seg ? "'$fecha_seg'" : "NULL") . "
            )
        ");
    }
}


// 🔁 REDIRIGIR
header("Location: ver_examenes.php?id=" . $trabajador_id);
exit;
