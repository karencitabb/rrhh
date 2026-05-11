<?php
require_once("../conexion.php");
/** @var mysqli $conexion */

$examen_id = $_GET['id'] ?? 0;

// 🔹 TRAER EXAMEN
$sql = "SELECT 
    em.*,
    te.nombre AS tipo,
    cm.nombre AS concepto,
    ca.nombre AS alturas,
    t.nombre,
    t.apellido,
    t.documento,
    dl.cargo
FROM examenes_medicos em
LEFT JOIN tipos_examen te ON em.tipo_examen_id = te.id
LEFT JOIN conceptos_medicos cm ON em.concepto_id = cm.id
LEFT JOIN conceptos_alturas ca ON em.concepto_altura_id = ca.id
LEFT JOIN trabajadores t ON em.trabajador_id = t.id_trabajador
LEFT JOIN datos_laborales dl ON t.id_trabajador = dl.id_trabajador
WHERE em.id = $examen_id";

$res = mysqli_query($conexion, $sql);
$examen = mysqli_fetch_assoc($res);

// 🔹 PRUEBAS
$sqlPruebas = "SELECT tp.nombre, ep.realizado
FROM examen_pruebas ep
JOIN tipos_pruebas tp ON ep.prueba_id = tp.id
WHERE ep.examen_id = $examen_id";
$pruebas = mysqli_query($conexion, $sqlPruebas);

// 🔹 RECOMENDACIONES
$sqlRec = "SELECT * FROM recomendaciones WHERE examen_id = $examen_id";
$recs = mysqli_query($conexion, $sqlRec);

// 🔹 SEGUIMIENTO
$sqlSeg = "SELECT * FROM seguimientos WHERE examen_id = $examen_id";
$seg = mysqli_query($conexion, $sqlSeg);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Detalle examen</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <div class="container">

        <!-- 🔷 HEADER IGUAL A ver.php -->
        <div class="card header-card">
            <div class="header-left">
                <h2><?= $examen['apellido'] . " " . $examen['nombre']; ?></h2>
                <p>
                    Documento: <?= $examen['documento']; ?> -
                    Cargo: <?= $examen['cargo'] ?? 'N/A'; ?>
                </p>
            </div>

            <div class="header-right">
                <a href="listar_examenes.php" class="btn cancel">← Volver</a>
                <a href="editar_examen.php?id=<?= $examen_id ?>" class="btn primary">Editar</a>
                <a href="pdf_examen.php?id=<?= $examen_id ?>" target="_blank" class="btn pdf">
                    🖨 Generar PDF
                </a>
            </div>
        </div>

        <!-- 🔷 INFORMACIÓN GENERAL -->
        <div class="card form-card">

            <h1 class="titulo-seccion">INFORMACIÓN GENERAL</h1>

            <div class="grid">

                <div class="card-item">
                    <span>Fecha</span>
                    <strong><?= $examen['fecha_examen'] ?></strong>
                </div>

                <div class="card-item">
                    <span>Tipo</span>
                    <strong><?= $examen['tipo'] ?></strong>
                </div>

                <div class="card-item">
                    <span>Concepto</span>
                    <strong><?= $examen['concepto'] ?? '-' ?></strong>
                </div>

                <div class="card-item" style="grid-column: 1 / -1;">
                    <span>Alturas</span>
                    <strong><?= $examen['alturas'] ?? '-' ?></strong>
                </div>

            </div>

        </div>

        <!-- 🔷 EXÁMENES -->
        <div class="card form-card">

            <h1 class="titulo-seccion">EXÁMENES REALIZADOS</h1>

            <div class="grid">

                <?php while ($p = mysqli_fetch_assoc($pruebas)): ?>
                    <div class="card-item">
                        <span><?= $p['nombre'] ?></span>
                        <strong><?= $p['realizado'] ? 'SI' : 'NO' ?></strong>
                    </div>
                <?php endwhile; ?>

            </div>

        </div>

        <!-- 🔷 OBSERVACIONES -->
        <div class="card form-card">

            <h1 class="titulo-seccion">OBSERVACIONES</h1>

            <div class="card-item" style="grid-column: 1 / -1;">
                <strong><?= $examen['observaciones'] ?: 'Sin observaciones' ?></strong>
            </div>

        </div>

        <!-- 🔷 RECOMENDACIONES -->
        <div class="card form-card">

            <h1 class="titulo-seccion">RECOMENDACIONES</h1>

            <?php while ($r = mysqli_fetch_assoc($recs)): ?>
                <div class="card-item" style="margin-bottom:10px;">
                    <span><?= $r['tipo'] ?></span>
                    <strong><?= $r['descripcion'] ?></strong>
                </div>
            <?php endwhile; ?>

        </div>

        <!-- 🔷 SEGUIMIENTO -->
        <div class="card form-card">

            <h1 class="titulo-seccion">SEGUIMIENTO</h1>

            <?php while ($s = mysqli_fetch_assoc($seg)): ?>
                <div class="card-item" style="margin-bottom:10px;">
                    <span><?= $s['fecha'] ?? 'Sin fecha' ?></span>
                    <strong><?= $s['descripcion'] ?></strong>
                </div>
            <?php endwhile; ?>

        </div>

    </div>

</body>

</html>