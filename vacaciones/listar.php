<?php
require_once("../conexion.php");
require_once("helpers.php");
/** @var mysqli $conexion */

// 🔹 CONSULTA
$sql = "SELECT 
    t.id_trabajador,
    t.documento,
    CONCAT(t.apellido, ' ', t.nombre) AS nombre,
    dl.fecha_ingreso,
    dl.id_estado_trabajador,
    TIMESTAMPDIFF(MONTH, dl.fecha_ingreso, NOW()) AS meses
FROM TRABAJADORES t
INNER JOIN DATOS_LABORALES dl 
    ON t.id_trabajador = dl.id_trabajador
ORDER BY t.apellido ASC, t.nombre ASC";

$resultado = mysqli_query($conexion, $sql);
if (!$resultado) {
    die(mysqli_error($conexion));
}
$total_query = mysqli_query($conexion, "
    SELECT COUNT(*) as total
    FROM datos_laborales
    WHERE id_estado_trabajador = 1
");

$total = mysqli_fetch_assoc($total_query)['total'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Vacaciones</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <?php include("../nav/form.php"); ?>

    <!-- 🔷 HEADER -->
    <div class="header">
        <div class="header-inner">
            <div>
                <div class="header-title"> Gestión de Vacaciones</div>
                <div class="header-subtitle">Listado de Trabajadores</div>
            </div>
        </div>
    </div>

    <!-- 🔷 CONTENIDO -->
    <div class="container">
        <div class="card form-card">
            <h1>Trabajadores registrados</h1>

            <div class="badge-total">
                <span class="total">
                    Total: <?= $total ?> trabajadores
                </span>
            </div>

            <div class="bottom-row">
                <form method="GET">
                    <input type="text" placeholder="Buscar por documento o nombre">
                </form>
            </div>
        </div>

        <!-- 🔷 TABLA -->
        <div class="card form-card table-card">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Documento</th>
                        <th>Nombre</th>
                        <th>Fecha ingreso</th>
                        <th>Antigüedad</th>
                        <th>Vacaciones disponibles</th>
                        <th>Última actualización</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($resultado)):

                        $meses = $row['meses'] ?? 0;
                        $acumulado = floor($meses / 12) * 15;
                        $sql_v = "SELECT * FROM vacaciones WHERE id_trabajador = " . $row['id_trabajador'];
                        $res_v = mysqli_query($conexion, $sql_v);

                        $total_usados = 0;
                        $total_pagados = 0;

                        while ($v = mysqli_fetch_assoc($res_v)) {

                            if ($v['tipo'] == 'DISFRUTADAS' && $v['fecha_inicio'] && $v['fecha_fin']) {

                                $total_usados += diasLaborales($v['fecha_inicio'], $v['fecha_fin']);
                            } else {
                                $total_pagados += $v['dias'];
                            }
                        }

                        $usados = $total_usados + $total_pagados;
                        $disponibles = $acumulado - $usados;
                    ?>

                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $row['documento'] ?></td>
                            <td><?= $row['nombre'] ?></td>
                            <td><?= $row['fecha_ingreso'] ?? '-' ?></td>
                            <td><?= $meses ?> meses</td>

                            <td class="<?= ($disponibles < 5) ? 'retirado' : 'activo' ?>">
                                <?= $disponibles ?> días
                            </td>

                            <td><?= date("Y-m-d") ?></td>

                            <td class="acciones">
                                <?php if ($row['id_estado_trabajador'] == 1): ?>

                                    <a href="historial.php?id=<?= $row['id_trabajador'] ?>" class="btn-accion historial">
                                        HISTORIAL
                                    </a>

                                <?php else: ?>

                                    <span class="btn-accion deshabilitado">
                                        HISTORIAL
                                    </span>

                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                </tbody>
            </table>
        </div>

    </div>
    </div>
    <script>
        const menuBtn = document.getElementById("menuBtn");
        const navLinks = document.getElementById("navLinks");

        menuBtn.addEventListener("click", () => {
            navLinks.classList.toggle("active");
        });

        // cerrar al hacer click en un link
        document.querySelectorAll(".nav-links a").forEach(link => {
            link.addEventListener("click", () => {
                navLinks.classList.remove("active");
            });
        });
    </script>
</body>

</html>