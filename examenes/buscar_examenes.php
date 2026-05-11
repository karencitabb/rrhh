<?php
require_once("../conexion.php");
/** @var mysqli $conexion */

$buscar = $_GET['buscar'] ?? '';
$buscar = mysqli_real_escape_string($conexion, $buscar);

$sql = "SELECT 
    t.id_trabajador,
    t.documento,
    t.nombre,
    t.apellido,
    dl.cargo,
    COUNT(em.id) as total_examenes

FROM trabajadores t

LEFT JOIN datos_laborales dl 
    ON t.id_trabajador = dl.id_trabajador

LEFT JOIN examenes_medicos em 
    ON t.id_trabajador = em.trabajador_id

LEFT JOIN tipos_examen te 
    ON em.tipo_examen_id = te.id

LEFT JOIN conceptos_medicos cm 
    ON em.concepto_id = cm.id

LEFT JOIN conceptos_alturas ca 
    ON em.concepto_altura_id = ca.id

WHERE 
    t.nombre LIKE '%$buscar%' OR
    t.apellido LIKE '%$buscar%' OR
    t.documento LIKE '%$buscar%' OR
    dl.cargo LIKE '%$buscar%' OR
    te.nombre LIKE '%$buscar%' OR
    cm.nombre LIKE '%$buscar%' OR
    ca.nombre LIKE '%$buscar%'

GROUP BY t.id_trabajador
ORDER BY t.apellido ASC";

$resultado = mysqli_query($conexion, $sql);

while ($row = mysqli_fetch_assoc($resultado)):
?>
    <tr>
        <td><?= $row['documento'] ?></td>
        <td><?= $row['apellido'] ?></td>
        <td><?= $row['nombre'] ?></td>
        <td><?= $row['cargo'] ?? '-' ?></td>

        <td>
            <?php if ($row['total_examenes'] > 0): ?>
                <span class="estado">Con exámenes (<?= $row['total_examenes'] ?>)</span>
            <?php else: ?>
                <span class="estado retirado">Sin exámenes</span>
            <?php endif; ?>
        </td>

        <td>
            <div class="acciones">

                <a href="ver_examenes.php?id=<?= $row['id_trabajador'] ?>" class="btn-accion ver">
                    👀 Ver exámenes
                </a>

                <a href="formulario_examen.php?id=<?= $row['id_trabajador'] ?>" class="btn-accion editar">
                    ➕ Nuevo examen
                </a>

                <a href="../ver.php?id=<?= $row['id_trabajador'] ?>" class="btn-accion ver">
                    👀 Ver trabajador
                </a>

            </div>
        </td>
    </tr>
<?php endwhile; ?>