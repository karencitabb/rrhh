<?php
require_once("../conexion.php");
/** @var mysqli $conexion */

$trabajador_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($trabajador_id == 0) {
    die("❌ ID de trabajador inválido");
}

// 🔹 TRAER TRABAJADOR
$sqlTrabajador = "SELECT 
    t.nombre,
    t.apellido,
    t.documento,
    dl.cargo,
    e.que_empresa AS empresa
FROM trabajadores t
LEFT JOIN datos_laborales dl 
    ON t.id_trabajador = dl.id_trabajador
LEFT JOIN empresa e
    ON dl.id_empresa = e.id_empresa
WHERE t.id_trabajador = $trabajador_id";

$resTrabajador = mysqli_query($conexion, $sqlTrabajador);
$trabajador = mysqli_fetch_assoc($resTrabajador);

$empresa = trim($trabajador['empresa'] ?? '');

$logo = "logo-default.png";

$esHorizontal = false;

if ($empresa == "Incooriente") {
    $esHorizontal = true;
}
if ($empresa == "Plastypetco") {
    $logo = "logo-plastypetco.png";
} elseif ($empresa == "Incooriente") {
    $logo = "logo-incooriente.png";
} elseif ($empresa == "A&C Services") {
    $logo = "logo-aycservices.png";
}



// 🔹 TRAER EXÁMENES
$sql = "SELECT 
    em.id,
    em.fecha_examen,
    te.nombre AS tipo,
    cm.nombre AS concepto,
    ca.nombre AS alturas
FROM examenes_medicos em
LEFT JOIN tipos_examen te ON em.tipo_examen_id = te.id
LEFT JOIN conceptos_medicos cm ON em.concepto_id = cm.id
LEFT JOIN conceptos_alturas ca ON em.concepto_altura_id = ca.id
WHERE em.trabajador_id = $trabajador_id
ORDER BY em.fecha_examen DESC";

$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ver Exámenes</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <div class="header">
        <div class="header-inner">

            <div>
                <div class="header-title">Exámenes médicos</div>
                <div class="header-subtitle">
                    <?= $trabajador['apellido'] ?> <?= $trabajador['nombre'] ?>
                    (<?= $trabajador['documento'] ?>)
                    - <?= $trabajador['cargo'] ?? 'SIN CARGO' ?>
                </div>
            </div>

            <!-- 🔥 LOGO -->
            <div class="logo-container">

                <?php if ($esHorizontal): ?>
                    <img src="../img/<?= $logo ?>" class="logo-horizontal">
                <?php else: ?>
                    <div class="logo-circle">
                        <img src="../img/<?= $logo ?>">
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <div class="container">
        <div class="card">

            <h2 class="titulo-seccion">Historial de exámenes</h2>

            <div class="table-card">

                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Concepto</th>
                            <th>Alturas</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                            <tr>

                                <td><?= $row['fecha_examen'] ?></td>

                                <td><?= $row['tipo'] ?></td>

                                <td><?= $row['concepto'] ?? '-' ?></td>

                                <td>
                                    <?php if ($row['alturas']): ?>
                                        <span class="badge-altura">
                                            <?= $row['alturas'] ?>
                                        </span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="acciones">

                                        <a href="detalle_examen.php?id=<?= $row['id'] ?>"
                                            class="btn-accion ver">
                                            Ver
                                        </a>

                                        <a href="editar_examen.php?id=<?= $row['id'] ?>"
                                            class="btn-accion editar">
                                            Editar
                                        </a>

                                        <a href="eliminar_examen.php?id=<?= $row['id'] ?>"
                                            class="btn-accion eliminar"
                                            onclick="return confirm('¿Seguro que deseas eliminar este examen?')">
                                            Eliminar
                                        </a>

                                    </div>
                                </td>

                            </tr>
                        <?php endwhile; ?>
                    </tbody>

                </table>
            </div>
        </div>

</body>

</html>