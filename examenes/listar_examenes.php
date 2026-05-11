<?php
require_once("../conexion.php");
/** @var mysqli $conexion */
$buscar = $_GET['buscar'] ?? '';
$condicion = "";

if (!empty($buscar)) {
    $buscar = mysqli_real_escape_string($conexion, $buscar);

    $condicion = "WHERE 
        t.nombre LIKE '%$buscar%' OR
        t.apellido LIKE '%$buscar%' OR
        t.documento LIKE '%$buscar%' OR
        dl.cargo LIKE '%$buscar%' OR
        te.nombre LIKE '%$buscar%' OR
        cm.nombre LIKE '%$buscar%' OR
        ca.nombre LIKE '%$buscar%'
    ";
}

// 🔹 Traer trabajadores + cantidad de exámenes
$sql = "SELECT 
    t.id_trabajador,
    t.documento,
    t.nombre,
    t.apellido,
    dl.cargo,
    dl.id_estado_trabajador,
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

$condicion

GROUP BY t.id_trabajador
ORDER BY t.apellido ASC";

$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Exámenes Médicos</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <?php include("../nav/form.php"); ?>

    <div class="header">
        <div class="header-inner">
            <div>
                <div class="header-title">Exámenes médicos</div>
                <div class="header-subtitle">Listado de trabajadores</div>
            </div>
        </div>
    </div>

    <div class="container">

        <!-- 🔍 TARJETA BUSCADOR -->

        <div class="card form-card">
            <div class="top-row">
                <h1>Buscar exámenes</h1>
            </div>

            <form method="GET" class="buscador-form">

                <input
                    type="text"
                    id="buscador"
                    name="buscar"
                    placeholder="Buscar por nombre, documento, examen..."
                    value="<?= $_GET['buscar'] ?? '' ?>"
                    class="input-buscador">

                <div class="acciones-buscador">
                    <button type="submit" class="btn-filtrar">
                        Filtrar
                    </button>

                    <a href="listar_examenes.php" class="btn-limpiar">
                        Limpiar
                    </a>
                </div>

            </form>

        </div>


        <!-- 📋 TARJETA TABLA -->
        <div class="card form-card table-card">

            <table>
                <thead>
                    <tr>
                        <th>Documento</th>
                        <th>Apellidos</th>
                        <th>Nombres</th>
                        <th>Cargo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody id="tablaResultados">
                    <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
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

                                    <?php if ($row['id_estado_trabajador'] == 1): ?>

                                        <a href="ver_examenes.php?id=<?= $row['id_trabajador'] ?>" class="btn-accion ver">
                                            👀 Ver exámenes
                                        </a>

                                        <a href="formulario_examen.php?id=<?= $row['id_trabajador'] ?>" class="btn-accion editar">
                                            ➕ Nuevo examen
                                        </a>

                                    <?php else: ?>

                                        <span class="btn-accion deshabilitado">
                                            👀 Ver exámenes
                                        </span>

                                        <span class="btn-accion deshabilitado">
                                            ➕ Nuevo examen
                                        </span>

                                    <?php endif; ?>

                                    <!-- ESTE SIEMPRE FUNCIONA -->
                                    <a href="../ver.php?id=<?= $row['id_trabajador'] ?>" class="btn-accion ver">
                                        👀 Ver trabajador
                                    </a>

                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>

            </table>

        </div>

    </div>
    <script>
        const buscador = document.getElementById("buscador");
        const tabla = document.getElementById("tablaResultados");

        buscador.addEventListener("keyup", function() {

            let valor = this.value;

            fetch("buscar_examenes.php?buscar=" + valor)
                .then(response => response.text())
                .then(data => {
                    tabla.innerHTML = data;
                });

        });
    </script>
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