<?php
require_once("../conexion.php");
/** @var mysqli $conexion */

// =============================
// 🔹 VALIDAR Y LIMPIAR DATOS
// =============================

$trabajador_id = intval($_POST['trabajador_id'] ?? 0);
$tipo_examen_id = intval($_POST['tipo_examen_id'] ?? 0);
$fecha_examen = $_POST['fecha_examen'] ?? null;

$concepto_id = !empty($_POST['concepto_id']) ? intval($_POST['concepto_id']) : "NULL";
$concepto_altura_id = !empty($_POST['concepto_altura_id']) ? intval($_POST['concepto_altura_id']) : "NULL";

$observaciones = !empty($_POST['observaciones'])
    ? "'" . mysqli_real_escape_string($conexion, $_POST['observaciones']) . "'"
    : "NULL";

// Validación básica
if ($trabajador_id == 0 || $tipo_examen_id == 0 || empty($fecha_examen)) {
    die("❌ Faltan datos obligatorios");
}

// =============================
// 🧪 INSERTAR EXAMEN PRINCIPAL
// =============================

$sql = "INSERT INTO examenes_medicos (
    trabajador_id,
    tipo_examen_id,
    fecha_examen,
    concepto_id,
    concepto_altura_id,
    observaciones
) VALUES (
    $trabajador_id,
    $tipo_examen_id,
    '$fecha_examen',
    $concepto_id,
    $concepto_altura_id,
    $observaciones
)";

$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    die("❌ Error al guardar examen: " . mysqli_error($conexion));
}

// Obtener ID del examen
$examen_id = mysqli_insert_id($conexion);

// =============================
// 🧪 GUARDAR CHECKBOXES
// =============================

function guardarPrueba($conexion, $examen_id, $prueba_id, $valor)
{
    $valor = isset($valor) ? 1 : 0;

    mysqli_query($conexion, "
        INSERT INTO examen_pruebas (examen_id, prueba_id, realizado)
        VALUES ($examen_id, $prueba_id, $valor)
    ");
}

// IDs según tabla tipos_pruebas
guardarPrueba($conexion, $examen_id, 1, $_POST['examen_medico_ocupacional'] ?? null);
guardarPrueba($conexion, $examen_id, 2, $_POST['audiometria'] ?? null);
guardarPrueba($conexion, $examen_id, 3, $_POST['visometria'] ?? null);
guardarPrueba($conexion, $examen_id, 4, $_POST['espirometria'] ?? null);
guardarPrueba($conexion, $examen_id, 5, $_POST['alturas'] ?? null);
guardarPrueba($conexion, $examen_id, 6, $_POST['laboratorios'] ?? null);

// =============================
// 📝 RECOMENDACIONES
// =============================

function guardarTexto($conexion, $examen_id, $tipo, $texto)
{
    if (!empty($texto)) {
        $texto = mysqli_real_escape_string($conexion, $texto);

        mysqli_query($conexion, "
            INSERT INTO recomendaciones (examen_id, tipo, descripcion)
            VALUES ($examen_id, '$tipo', '$texto')
        ");
    }
}

guardarTexto($conexion, $examen_id, 'MEDICA', $_POST['rec_medicas'] ?? null);
guardarTexto($conexion, $examen_id, 'OCUPACIONAL', $_POST['rec_ocupacionales'] ?? null);
guardarTexto($conexion, $examen_id, 'HABITOS', $_POST['habitos_vida'] ?? null);
guardarTexto($conexion, $examen_id, 'RESTRICCION', $_POST['restricciones_laborales'] ?? null);

// =============================
// 📊 SEGUIMIENTO
// =============================

if (!empty($_POST['seguimiento'])) {

    $seguimiento = mysqli_real_escape_string($conexion, $_POST['seguimiento']);
    $fecha_seg = !empty($_POST['fecha_seguimiento'])
        ? "'" . $_POST['fecha_seguimiento'] . "'"
        : "NULL";

    mysqli_query($conexion, "
        INSERT INTO seguimientos (examen_id, descripcion, fecha)
        VALUES (
            $examen_id,
            '$seguimiento',
            $fecha_seg
        )
    ");
}

// =============================
// 🔁 REDIRECCIÓN
// =============================
header("Location: ../ver.php?id=" . $trabajador_id);
exit;
