<?php
require_once("../conexion.php");
require_once("helpers.php");
/** @var mysqli $conexion */

$id = $_GET['id'] ?? 0;
$anio = $_GET['anio'] ?? '';

// 🔹 DATOS TRABAJADOR
$sql_trabajador = "SELECT 
    t.documento,
    t.nombre,
    t.apellido,
    CONCAT(t.apellido, ' ', t.nombre) AS nombre_completo,
    dl.fecha_ingreso,
    e.que_empresa AS empresa
FROM trabajadores t
LEFT JOIN datos_laborales dl 
    ON t.id_trabajador = dl.id_trabajador
LEFT JOIN empresa e
    ON dl.id_empresa = e.id_empresa
WHERE t.id_trabajador = $id";

$trabajador = mysqli_fetch_assoc(mysqli_query($conexion, $sql_trabajador));
// 🔹 SIGUIENTE trabajador (orden alfabético por apellido y nombre)
$nombre_actual = $trabajador['nombre'];
$apellido_actual = $trabajador['apellido'];

$sql_siguiente = "
SELECT id_trabajador, CONCAT(apellido, ' ', nombre) AS nombre
FROM trabajadores
WHERE 
    (apellido > '$apellido_actual')
    OR (apellido = '$apellido_actual' AND nombre > '$nombre_actual')
ORDER BY apellido ASC, nombre ASC
LIMIT 1
";

$res_siguiente = mysqli_query($conexion, $sql_siguiente);
$siguiente = mysqli_fetch_assoc($res_siguiente);
if (!$siguiente) {
    $sql_siguiente = "
    SELECT id_trabajador, CONCAT(apellido, ' ', nombre) AS nombre
    FROM trabajadores
    ORDER BY apellido ASC, nombre ASC
    LIMIT 1
    ";
    $res_siguiente = mysqli_query($conexion, $sql_siguiente);
    $siguiente = mysqli_fetch_assoc($res_siguiente);
}

// 🔹 ANTERIOR trabajador
$sql_anterior = "
SELECT id_trabajador, CONCAT(apellido, ' ', nombre) AS nombre
FROM trabajadores
WHERE 
    (apellido < '$apellido_actual')
    OR (apellido = '$apellido_actual' AND nombre < '$nombre_actual')
ORDER BY apellido DESC, nombre DESC
LIMIT 1
";

$res_anterior = mysqli_query($conexion, $sql_anterior);
$anterior = mysqli_fetch_assoc($res_anterior);
if (!$anterior) {
    $sql_anterior = "
    SELECT id_trabajador, CONCAT(apellido, ' ', nombre) AS nombre
    FROM trabajadores
    ORDER BY apellido DESC, nombre DESC
    LIMIT 1
    ";
    $res_anterior = mysqli_query($conexion, $sql_anterior);
    $anterior = mysqli_fetch_assoc($res_anterior);
}
$empresa = trim($trabajador['empresa'] ?? '');

$logo = "logo-default.png";

if ($empresa == "Plastypetco") {
    $logo = "logo-plastypetco.png";
} elseif ($empresa == "Incooriente") {
    $logo = "logo-incooriente.png";
} elseif ($empresa == "A&C Services") {
    $logo = "logo-aycservices.png";
}

// 🔹 VACACIONES
$sql_vacaciones = "SELECT * FROM vacaciones 
WHERE id_trabajador = $id";

if ($anio != '') {
    $sql_vacaciones .= " AND YEAR(fecha_inicio) = '$anio'";
}
$sql_vacaciones .= " ORDER BY created_at DESC";

$vacaciones = mysqli_query($conexion, $sql_vacaciones);

// 🔹 CALCULOS
$meses = 0;
if ($trabajador['fecha_ingreso']) {
    $fecha_ingreso = new DateTime($trabajador['fecha_ingreso']);
    $hoy = new DateTime();
    $diff = $fecha_ingreso->diff($hoy);
    $meses = ($diff->y * 12) + $diff->m;
}

$acumulado = floor($meses / 12) * 15;

$total_usados = 0;
$total_pagados = 0;


while ($v = mysqli_fetch_assoc($vacaciones)) {

    if ($v['tipo'] == 'DISFRUTADAS' && $v['fecha_inicio'] && $v['fecha_fin']) {

        $diasReales = diasLaborales($v['fecha_inicio'], $v['fecha_fin']);
        $total_usados += $diasReales;
    } else {
        $total_pagados += $v['dias'];
    }
}
$total_usados_real = $total_usados + $total_pagados;
// volver a ejecutar query
$vacaciones = mysqli_query($conexion, $sql_vacaciones);

$restantes = $acumulado - $total_usados_real;
$total_general = $total_usados + $total_pagados;


?>



<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Historial Vacaciones</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <?php include("../nav/form.php"); ?>

    <div class="main">

        <div class="top-nav">

            <a href="listar.php" class="btn btn-small btn-volver">← Volver</a>

            <div class="nav-trabajadores">

                <?php if ($anterior): ?>
                    <a href="historial.php?id=<?= $anterior['id_trabajador'] ?>"
                        class="btn btn-small btn-anterior">
                        ← <?= $anterior['nombre'] ?>
                    </a>
                <?php endif; ?>

                <?php if ($siguiente): ?>
                    <a href="historial.php?id=<?= $siguiente['id_trabajador'] ?>"
                        class="btn btn-small btn-siguiente">
                        <?= $siguiente['nombre'] ?> →
                    </a>
                <?php endif; ?>

            </div>

        </div><br>
        <!-- 🔷 INFO SIMPLE -->
        <div class="card info-simple card-logo">

            <!-- 🔥 LOGO COMO FONDO -->
            <img src="../img/<?= $logo ?>" class="logo-bg">
            <h1>Historial de Vacaciones</h1>

            <p><strong>Trabajador:</strong> <?= $trabajador['nombre_completo'] ?></p>
            <p><strong>Documento:</strong> <?= $trabajador['documento'] ?></p>
            <p><strong>Fecha de ingreso:</strong> <?= $trabajador['fecha_ingreso'] ?></p>

            <p><strong>Vacaciones disponibles:</strong> <?= $acumulado ?></p>
            <p><strong>Vacaciones disfrutadas:</strong> <?= $total_usados ?></p>
            <p><strong>Días pagados:</strong> <?= $total_pagados ?></p>
            <p>
                <strong>Días restantes:</strong>
                <span class="<?= ($restantes < 0) ? 'rojo' : 'normal' ?>">
                    <?= $restantes ?>
                </span>
            </p>

        </div>

        <!-- 🔷 FORM -->
        <div class="card form-card table-card">
            <h1>Agregar nuevo registro</h1><br>

            <form action="guardar_vacacion.php" method="POST">
                <input type="hidden" name="id_trabajador" value="<?= $id ?>">

                <label>Fecha inicio</label>
                <input type="date" name="fecha_inicio" id="fecha_inicio">

                <label>Fecha fin</label>
                <input type="date" name="fecha_fin" id="fecha_fin">

                <label>Días Pagos(manual)</label>
                <input type="number" name="dias" id="dias">

                <label>Observaciones</label>
                <select name="tipo" id="tipo" required>
                    <option value="DISFRUTADAS">Vacaciones disfrutadas</option>
                    <option value="PAGADAS">Vacaciones pagadas</option>
                </select><br><br>

                <button class="btn primary">Guardar registro</button>
            </form>
        </div>

        <!-- 🔷 TABLA -->
        <div class="card form-card table-card">
            <h1>Registros de vacaciones</h1><br>
            <div id="contador-dias" style="
    display: none; /* 👈 AGREGAR ESTO */
    position: fixed;
    right: 20px;
    top: 150px;
    background: #d9f2ef;
    padding: 10px 15px;
    border-radius: 10px;
    font-weight: bold;
">
                Total de días seleccionados: <span>0</span>
            </div>
            <form method="GET">
                <input type="hidden" name="id" value="<?= $id ?>">

                <label><strong>Filtrar por año</strong></label>
                <select name="anio" onchange="this.form.submit()">

                    <option value="" <?= ($anio == '') ? 'selected' : '' ?>>
                        Todos los años
                    </option>

                    <?php
                    $años_query = mysqli_query($conexion, "
            SELECT DISTINCT YEAR(fecha_inicio) AS anio 
            FROM vacaciones 
            WHERE id_trabajador = $id
            ORDER BY anio DESC
        ");

                    while ($a = mysqli_fetch_assoc($años_query)):
                    ?>
                        <option value="<?= $a['anio'] ?>"
                            <?= ($anio == $a['anio']) ? 'selected' : '' ?>>
                            <?= $a['anio'] ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </form>
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th>#</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Días</th>
                        <th>Tipo</th>
                        <th>Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (mysqli_num_rows($vacaciones) == 0): ?>
                        <tr>
                            <td colspan="7">
                                <div class="alert">No hay registros de vacaciones.</div>
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php $i = 1;
                        while ($row = mysqli_fetch_assoc($vacaciones)): ?>
                            <tr class="<?= ($row['tipo'] == 'PAGADAS') ? 'fila-pagada' : '' ?>">
                                <?php
                                $dias = $row['dias'];

                                if ($row['tipo'] == 'DISFRUTADAS' && $row['fecha_inicio'] && $row['fecha_fin']) {
                                    $inicio = new DateTime($row['fecha_inicio']);
                                    $fin = new DateTime($row['fecha_fin']);

                                    $dias = diasLaborales($row['fecha_inicio'], $row['fecha_fin']); // incluye ambos días
                                }
                                ?>
                                <td>
                                    <input type="checkbox" class="check-dia" value="<?= $dias ?>">
                                </td>

                                <td><?= $i++ ?></td>
                                <td><?= $row['fecha_inicio'] ?></td>
                                <td><?= $row['fecha_fin'] ?></td>


                                <td><?= $dias ?></td>


                                <?php
                                $tipoTexto = ($row['tipo'] == 'PAGADAS')
                                    ? 'Vacaciones pagadas'
                                    : 'Vacaciones disfrutadas';
                                ?>

                                <td>
                                    <span class="badge <?= ($row['tipo'] == 'PAGADAS') ? 'info' : 'success' ?>">
                                        <?= $tipoTexto ?>
                                    </span>
                                </td>



                                <td><?= date("Y-m-d", strtotime($row['created_at'])) ?></td>

                                <td>
                                    <a href="editar_vacacion.php?id=<?= $row['id'] ?>" class="btn-editar">
                                        Editar
                                    </a>

                                    <a href="eliminar_vacacion.php?id=<?= $row['id'] ?>"
                                        class="btn-eliminar"
                                        onclick="return confirm('¿Eliminar este registro?')">
                                        Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
    <script>
        const tipo = document.getElementById("tipo");
        const fechaInicio = document.getElementById("fecha_inicio");
        const fechaFin = document.getElementById("fecha_fin");
        const dias = document.getElementById("dias");

        function actualizarFormulario() {

            if (tipo.value === "PAGADAS") {

                // PAGADAS
                fechaInicio.required = false;
                fechaFin.required = false;
                dias.required = true;

                fechaInicio.disabled = true;
                fechaFin.disabled = true;
                dias.disabled = false;

                fechaInicio.value = "";
                fechaFin.value = "";

            } else {

                // DISFRUTADAS
                fechaInicio.required = true;
                fechaFin.required = true;
                dias.required = false;

                fechaInicio.disabled = false;
                fechaFin.disabled = false;
                dias.disabled = true;

                dias.value = "";
            }
        }

        // Ejecutar al cargar
        actualizarFormulario();

        // Ejecutar al cambiar
        tipo.addEventListener("change", actualizarFormulario);

        const checks = document.querySelectorAll(".check-dia");
        const contador = document.querySelector("#contador-dias span");

        function actualizarTotal() {
            let total = 0;

            checks.forEach(chk => {
                if (chk.checked) {
                    total += parseInt(chk.value) || 0;
                }
            });

            contador.textContent = total;

            const box = document.getElementById("contador-dias");

            if (total > 0) {
                box.style.display = "block"; // 👈 mostrar
            } else {
                box.style.display = "none"; // 👈 ocultar
            }
        }

        checks.forEach(chk => {
            chk.addEventListener("change", actualizarTotal);
        });
    </script>
</body>

</html>