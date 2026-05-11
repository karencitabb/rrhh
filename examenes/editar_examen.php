<?php
require_once("../conexion.php");
/** @var mysqli $conexion */

$examen_id = $_GET['id'] ?? 0;

// 🔹 TRAER EXAMEN
$sql = "SELECT 
    em.*,
    t.nombre,
    t.apellido,
    t.documento,
    dl.cargo
FROM examenes_medicos em
LEFT JOIN trabajadores t 
    ON em.trabajador_id = t.id_trabajador
LEFT JOIN datos_laborales dl 
    ON t.id_trabajador = dl.id_trabajador
WHERE em.id = $examen_id";
$res = mysqli_query($conexion, $sql);
$examen = mysqli_fetch_assoc($res);

// 🔹 RECOMENDACIONES
$recs = [];

$resRec = mysqli_query($conexion, "
    SELECT tipo, descripcion 
    FROM recomendaciones 
    WHERE examen_id = $examen_id
");

while ($r = mysqli_fetch_assoc($resRec)) {
    $recs[$r['tipo']] = $r['descripcion'];
}

// 🔹 SEGUIMIENTO
$seg = mysqli_fetch_assoc(mysqli_query($conexion, "
    SELECT * FROM seguimientos 
    WHERE examen_id = $examen_id
"));

// 🔹 TRAER DATOS PARA SELECTS
$tipos = mysqli_query($conexion, "SELECT * FROM tipos_examen");
$conceptos = mysqli_query($conexion, "SELECT * FROM conceptos_medicos");
$alturas = mysqli_query($conexion, "SELECT * FROM conceptos_alturas");

// 🔹 TRAER CHECKBOXES
$pruebas = [];
$resPruebas = mysqli_query($conexion, "
    SELECT prueba_id, realizado 
    FROM examen_pruebas 
    WHERE examen_id = $examen_id
");

while ($p = mysqli_fetch_assoc($resPruebas)) {
    $pruebas[$p['prueba_id']] = $p['realizado'];
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar examen</title>
    <link rel="stylesheet" href="../CSS/style.css">
</head>

<body>

    <div class="header">
        <div class="header-inner">
            <div>
                <div class="header-title">Editar examen</div>
                <div class="header-subtitle">
                    <?= $examen['apellido'] ?> <?= $examen['nombre'] ?>
                    (<?= $examen['documento'] ?>)
                    - <?= $examen['cargo'] ?? 'SIN CARGO' ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container">

        <div class="card form-card">

            <form method="POST" action="actualizar_examen.php">

                <input type="hidden" name="examen_id" value="<?= $examen_id ?>">
                <input type="hidden" name="trabajador_id" value="<?= $examen['trabajador_id'] ?? 0 ?>">

                <!-- ================= BÁSICO ================= -->
                <h1>Básico</h1>

                <div class="grid-2">

                    <div class="form-group">
                        <label>Tipo de examen</label>
                        <select name="tipo_examen_id">
                            <?php while ($t = mysqli_fetch_assoc($tipos)): ?>
                                <option value="<?= $t['id'] ?>"
                                    <?= ($t['id'] == $examen['tipo_examen_id']) ? 'selected' : '' ?>>
                                    <?= $t['nombre'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Fecha</label>
                        <input type="date" name="fecha_examen" value="<?= $examen['fecha_examen'] ?>">
                    </div>

                </div>

                <div class="form-group">
                    <label>Concepto</label>
                    <select name="concepto_id">
                        <option value="">Seleccione</option>
                        <?php while ($c = mysqli_fetch_assoc($conceptos)): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= ($c['id'] == $examen['concepto_id']) ? 'selected' : '' ?>>
                                <?= $c['nombre'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Alturas</label>
                    <select name="concepto_altura_id">
                        <option value="">Seleccione</option>
                        <?php while ($a = mysqli_fetch_assoc($alturas)): ?>
                            <option value="<?= $a['id'] ?>"
                                <?= ($a['id'] == $examen['concepto_altura_id']) ? 'selected' : '' ?>>
                                <?= $a['nombre'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <br><br>
                <!-- ================= CHECKBOX ================= -->
                <h1>Exámenes realizados</h1>

                <div class="checkbox-group">

                    <label class="checkbox-card">
                        <input type="checkbox" name="examen_medico_ocupacional"
                            <?= !empty($pruebas[1]) ? 'checked' : '' ?>>
                        <span>Examen médico ocupacional</span>
                    </label>

                    <label class="checkbox-card">
                        <input type="checkbox" name="audiometria"
                            <?= !empty($pruebas[2]) ? 'checked' : '' ?>>
                        <span>Audiometría</span>
                    </label>

                    <label class="checkbox-card">
                        <input type="checkbox" name="visometria"
                            <?= !empty($pruebas[3]) ? 'checked' : '' ?>>
                        <span>Visometría</span>
                    </label>

                    <label class="checkbox-card">
                        <input type="checkbox" name="espirometria"
                            <?= !empty($pruebas[4]) ? 'checked' : '' ?>>
                        <span>Espirometría</span>
                    </label>

                    <label class="checkbox-card">
                        <input type="checkbox" name="alturas"
                            <?= !empty($pruebas[5]) ? 'checked' : '' ?>>
                        <span>Trabajo en alturas</span>
                    </label>

                    <label class="checkbox-card">
                        <input type="checkbox" name="laboratorios"
                            <?= !empty($pruebas[6]) ? 'checked' : '' ?>>
                        <span>Laboratorios</span>
                    </label>

                </div>
                <br><br>
                <!-- ================= OBSERVACIONES ================= -->
                <h1>Observaciones</h1>

                <div class="form-group">
                    <textarea name="observaciones"><?= $examen['observaciones'] ?></textarea>
                </div>
                <br><br>
                <!-- ================= RECOMENDACIONES ================= -->
                <h1>Recomendaciones</h1>

                <div class="form-grid">

                    <div class="form-group full">
                        <label>Recomendaciones médicas</label>
                        <textarea name="rec_medicas"><?= $recs['MEDICAS'] ?? '' ?></textarea>
                    </div>

                    <div class="form-group full">
                        <label>Recomendaciones ocupacionales</label>
                        <textarea name="rec_ocupacionales"><?= $recs['OCUPACIONALES'] ?? '' ?></textarea>
                    </div>

                    <div class="form-group full">
                        <label>Hábitos de vida saludable</label>
                        <textarea name="habitos_vida"><?= $recs['HABITOS'] ?? '' ?></textarea>
                    </div>

                    <div class="form-group full">
                        <label>Restricciones laborales</label>
                        <textarea name="restricciones_laborales"><?= $recs['RESTRICCIONES'] ?? '' ?></textarea>
                    </div>

                </div>
                 <br><br>
                <!-- ================= RECOMENDACIONES ================= -->
                <h1>Seguimiento</h1>

                <div class="form-grid">

                    <div class="form-group full">
                        <label>Observaciones de seguimiento</label>
                        <textarea name="seguimiento"><?= $seg['descripcion'] ?? '' ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Fecha de seguimiento</label>
                        <input type="date" name="fecha_seguimiento" value="<?= $seg['fecha'] ?? '' ?>">
                    </div>

                </div>
                 <br><br>
                <!-- BOTÓN -->
                <button type="submit" class="btn primary">
                    Actualizar examen
                </button>

            </form>

        </div>
    </div>

</body>

</html>