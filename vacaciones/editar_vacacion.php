<?php
require_once("../conexion.php");
/** @var mysqli $conexion */

$id = $_GET['id'] ?? 0;

// 🔹 TRAER REGISTRO
$sql = "SELECT * FROM vacaciones WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$data = mysqli_fetch_assoc($resultado);

if (!$data) {
    die("Registro no encontrado");
}

// 🔹 ACTUALIZAR
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $tipo = $_POST['tipo'];
    $inicio = $_POST['fecha_inicio'] ?? null;
    $fin = $_POST['fecha_fin'] ?? null;
    $dias = $_POST['dias'] ?? 0;

    if ($tipo == 'PAGADAS') {
        $inicio = null;
        $fin = null;

        if (empty($dias) || $dias <= 0) {
            die("Ingrese días pagados");
        }
    } else {
        if (empty($inicio) || empty($fin)) {
            die("Ingrese fechas");
        }

        $f1 = new DateTime($inicio);
        $f2 = new DateTime($fin);
        $dias = $f1->diff($f2)->days + 1;
    }

    $sqlUpdate = "UPDATE vacaciones SET 
        fecha_inicio = " . ($inicio ? "'$inicio'" : "NULL") . ",
        fecha_fin = " . ($fin ? "'$fin'" : "NULL") . ",
        dias = '$dias',
        tipo = '$tipo'
        WHERE id = $id";

    mysqli_query($conexion, $sqlUpdate);

    header("Location: historial.php?id=" . $data['id_trabajador']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Vacación</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <?php include("../nav/form.php"); ?>

    <div class="main">

        <div class="top">
            <a href="historial.php?id=<?= $data['id_trabajador'] ?>" class="btn-volver">← Volver</a>
            <h1>Editar registro</h1>
        </div>

        <div class="card form-card table-card">

            <form method="POST" class="form-vertical">

                <div>
                    <label>Fecha inicio</label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio"
                        value="<?= $data['fecha_inicio'] ?>">
                </div>

                <div>
                    <label>Fecha fin</label>
                    <input type="date" name="fecha_fin" id="fecha_fin"
                        value="<?= $data['fecha_fin'] ?>">
                </div>

                <div>
                    <label>Días</label>
                    <input type="number" name="dias" id="dias"
                        value="<?= $data['dias'] ?>">
                </div>

                <div>
                    <label>Tipo</label>
                    <select name="tipo" id="tipo">
                        <option value="DISFRUTADAS" <?= $data['tipo'] == 'DISFRUTADAS' ? 'selected' : '' ?>>
                            Vacaciones disfrutadas
                        </option>
                        <option value="PAGADAS" <?= $data['tipo'] == 'PAGADAS' ? 'selected' : '' ?>>
                            Vacaciones pagadas
                        </option>
                    </select>
                </div>

                <div class="full">
                    <button class="btn primary">Actualizar registro</button>
                </div>

            </form>

        </div>

    </div>

    <script>
        const tipo = document.getElementById("tipo");
        const fechaInicio = document.getElementById("fecha_inicio");
        const fechaFin = document.getElementById("fecha_fin");
        const dias = document.getElementById("dias");

        function actualizarFormulario() {

            if (tipo.value === "PAGADAS") {

                fechaInicio.disabled = true;
                fechaFin.disabled = true;
                dias.disabled = false;

                fechaInicio.value = "";
                fechaFin.value = "";

            } else {

                fechaInicio.disabled = false;
                fechaFin.disabled = false;
                dias.disabled = true;

                dias.value = "";
            }
        }

        actualizarFormulario();
        tipo.addEventListener("change", actualizarFormulario);
    </script>

</body>

</html>