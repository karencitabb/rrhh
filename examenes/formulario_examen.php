<?php
require_once("../conexion.php");
/** @var mysqli $conexion */

$trabajador_id = $_GET['id'] ?? 0;

$sql = "SELECT 
    t.nombre,
    t.apellido,
    t.documento,
    dl.cargo
FROM trabajadores t
LEFT JOIN datos_laborales dl 
    ON t.id_trabajador = dl.id_trabajador
WHERE t.id_trabajador = $trabajador_id";

$resultado = mysqli_query($conexion, $sql);
$trabajador = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Formulario exámenes</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <!-- NAV -->
    <?php include("../nav/form.php"); ?>

    <!-- HEADER -->
    <div class="header">
        <div class="header-inner">
            <div>
                <div class="header-title">Exámenes médicos</div>
                <div class="header-subtitle">
                    Trabajador:
                    <?= $trabajador['apellido'] ?>
                    <?= $trabajador['nombre'] ?>
                    (<?= $trabajador['documento'] ?>)
                    - <?= $trabajador['cargo'] ?? 'SIN CARGO' ?>
                </div>
            </div>

            <a href="listar_examenes.php" class="btn primary">← Volver</a>
        </div>
    </div>

    <!-- CONTENIDO -->
    <div class="container">

        <div class="card form-card">

            <form method="POST" action="guardar_examen.php">

                <input type="hidden" name="trabajador_id" value="<?= $trabajador_id ?>">

                <?php include("secciones/basico.php"); ?>

                <?php include("secciones/realizados.php"); ?>

                <?php include("secciones/observaciones.php"); ?>

                <?php include("secciones/recomendaciones.php"); ?>

                <?php include("secciones/seguimiento.php"); ?>

                <button type="submit" class="btn primary">
                    Guardar examen
                </button>

            </form>

        </div>

    </div>

</body>

</html>