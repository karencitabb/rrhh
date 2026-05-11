<?php
// 🔹 Validar conexión
if (!isset($conexion)) {
    die("❌ Error: conexión no disponible");
}

// 🔹 Consultas
$tipos = mysqli_query($conexion, "SELECT * FROM tipos_examen");
$conceptos = mysqli_query($conexion, "SELECT * FROM conceptos_medicos");
$alturas = mysqli_query($conexion, "SELECT * FROM conceptos_alturas");
?>

<div class="form-section">

    <h1>Básico</h1>

    <div class="grid-2">

        <div class="form-group">
            <label>Tipo de examen</label>
            <select name="tipo_examen_id" required>
                <option value="">Seleccione tipo</option>

                <?php while ($t = mysqli_fetch_assoc($tipos)): ?>
                    <option value="<?= $t['id'] ?>">
                        <?= strtoupper($t['nombre']) ?>
                    </option>
                <?php endwhile; ?>

            </select>
        </div>

        <div class="form-group">
            <label>Fecha del examen *</label>
            <input type="date" name="fecha_examen" required>
        </div>

    </div>

    <div class="form-group">
        <label>Concepto</label>
        <select name="concepto_id">
            <option value="">Seleccione concepto</option>

            <?php while ($c = mysqli_fetch_assoc($conceptos)): ?>
                <option value="<?= $c['id'] ?>">
                    <?= strtoupper($c['nombre']) ?>
                </option>
            <?php endwhile; ?>

        </select>
    </div>

    <div class="form-group">
        <label>Concepto alturas</label>
        <select name="concepto_altura_id">
            <option value="">Seleccione</option>

            <?php while ($a = mysqli_fetch_assoc($alturas)): ?>
                <option value="<?= $a['id'] ?>">
                    <?= strtoupper($a['nombre']) ?>
                </option>
            <?php endwhile; ?>

        </select>
    </div>

</div>