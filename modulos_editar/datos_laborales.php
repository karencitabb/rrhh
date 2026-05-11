<?php

/** @var mysqli $conexion */

if (!isset($datos)) {
    die("ERROR: datos no existe");
}

if (!isset($conexion)) {
    die("ERROR: conexion no existe");
}
$antiguedad_auto = '';

if (!empty($datos['fecha_ingreso'])) {

    $ingreso = new DateTime($datos['fecha_ingreso']);
    $hoy = new DateTime();

    $anios = $hoy->diff($ingreso)->y;

    if ($anios < 1) {
        $antiguedad_auto = "MENOS DE 1 AÑO";
    } elseif ($anios <= 3) {
        $antiguedad_auto = "ENTRE 1 Y 3 AÑOS";
    } elseif ($anios <= 6) {
        $antiguedad_auto = "ENTRE 4 Y 6 AÑOS";
    } else {
        $antiguedad_auto = "7 AÑOS O MÁS";
    }
}
?>
<div class="card form-card">
    <div class="form-card-header">
        <h1>Datos Laborales</h1>
    </div>

    <div class="form-grid">

        <!-- CORREO CORPORATIVO -->
        <div class="form-group">
            <label>Correo corporativo</label>
            <input type="email" name="correo_corporativo"
                value="<?= $datos['correo_corporativo'] ?? '' ?>">
        </div>

        <!-- EMPRESA -->
        <div class="form-group">
            <label>Empresa</label>
            <select name="id_empresa">
                <option value="">Seleccione</option>
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM EMPRESA");
                while ($row = mysqli_fetch_assoc($res)) {
                    $selected = (($datos['id_empresa'] ?? '') == $row['id_empresa']) ? 'selected' : '';
                    echo "<option value='{$row['id_empresa']}' $selected>{$row['que_empresa']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- TURNO -->
        <div class="form-group">
            <label>Turno</label>
            <select name="id_turno">
                <option value="">Seleccione</option>
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM TURNO");
                while ($row = mysqli_fetch_assoc($res)) {
                    $selected = (($datos['id_turno'] ?? '') == $row['id_turno']) ? 'selected' : '';
                    echo "<option value='{$row['id_turno']}' $selected>{$row['que_turno']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- TIPO VINCULACION -->
        <div class="form-group">
            <label>Tipo de vinculación</label>
            <select name="id_tipo_vinc">
                <option value="">Seleccione</option>
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM TIPO_VINCULACION");
                while ($row = mysqli_fetch_assoc($res)) {
                    $selected = (($datos['id_tipo_vinc'] ?? '') == $row['id_tipo_vinc']) ? 'selected' : '';
                    echo "<option value='{$row['id_tipo_vinc']}' $selected>{$row['que_vinculacion']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- CARGO -->
        <div class="form-group">
            <label>Cargo</label>
            <input type="text" name="cargo"
                value="<?= $datos['cargo'] ?? '' ?>">
        </div>

        <!-- AREA -->
        <div class="form-group">
            <label>Área de trabajo</label>
            <input type="text" name="area_trabajo"
                value="<?= $datos['area_trabajo'] ?? '' ?>">
        </div>

        <!-- SEDE -->
        <div class="form-group">
            <label>Sede</label>
            <input type="text" name="sede"
                value="<?= $datos['sede'] ?? '' ?>">
        </div>

        <!-- FECHAS -->
        <div class="form-group">
            <label>Fecha firma contrato</label>
            <input type="date" name="fecha_firma_contrato"
                value="<?= $datos['fecha_firma_contrato'] ?? '' ?>">
        </div>

        <div class="form-group">
            <label>Fecha ingreso</label>
            <input type="date" name="fecha_ingreso"
                value="<?= $datos['fecha_ingreso'] ?? '' ?>">
        </div>

        <!-- ANTIGUEDAD -->
        <div class="form-group">
            <label>Antigüedad</label>
            <input type="text" name="antiguedad" id="antiguedad"
                value="<?= $antiguedad_auto ?>" readonly>

        </div>

        <!-- JEFE -->
        <div class="form-group">
            <label>Jefe inmediato</label>
            <input type="text" name="jefe_inmediato"
                value="<?= $datos['jefe_inmediato'] ?? '' ?>">
        </div>

        <!-- ESTADO -->
        <div class="form-group">
            <label>Estado del trabajador</label>
            <select name="id_estado_trabajador" id="estado_trabajador">
                <option value="">Seleccione</option>
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM ESTADO_TRABAJADOR");
                while ($row = mysqli_fetch_assoc($res)) {
                    $selected = (($datos['id_estado_trabajador'] ?? '') == $row['id_estado_trabajador']) ? 'selected' : '';
                    echo "<option value='{$row['id_estado_trabajador']}' $selected>{$row['que_estado']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- FECHA RETIRO -->
        <div class="form-group" id="grupo_fecha_retiro" style="display:none;">
            <label>Fecha retiro</label>
            <input type="date" name="fecha_retiro"
                value="<?= $datos['fecha_retiro'] ?? '' ?>">
        </div>

        <!-- MOTIVO -->
        <div class="form-group" id="grupo_motivo" style="display:none;">
            <label>Motivo retiro</label>
            <select name="motivo_retiro" id="motivo_retiro">
                <option value="">Seleccione</option>

                <?php
                $motivos = [
                    "RENUNCIA VOLUNTARIA",
                    "TERMINACIÓN DE CONTRATO",
                    "DESPIDO",
                    "FINALIZACIÓN DE OBRA O LABOR",
                    "PENSIÓN",
                    "FALLECIMIENTO",
                    "OTRO"
                ];

                foreach ($motivos as $m) {
                    $selected = (($datos['motivo_retiro'] ?? '') == $m) ? 'selected' : '';
                    echo "<option value='$m' $selected>$m</option>";
                }
                ?>
            </select>
        </div>

        <!-- OTRO MOTIVO -->
        <div class="form-group" id="grupo_motivo_otro" style="display:none;">
            <label>Otro motivo</label>
            <textarea name="motivo_retiro_otro"><?= $datos['motivo_retiro_otro'] ?? '' ?></textarea>
        </div>

        <!-- TIPO CONTRATO -->
        <div class="form-group">
            <label>Tipo contrato</label>
            <select name="id_tipo_contrato">
                <option value="">Seleccione</option>
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM TIPO_CONTRATO");
                while ($row = mysqli_fetch_assoc($res)) {
                    $selected = (($datos['id_tipo_contrato'] ?? '') == $row['id_tipo_contrato']) ? 'selected' : '';
                    echo "<option value='{$row['id_tipo_contrato']}' $selected>{$row['que_tipo_contrato']}</option>";
                }
                ?>
            </select>
        </div>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const inputFecha = document.querySelector('input[name="fecha_ingreso"]');

        if (!inputFecha) return;

        inputFecha.addEventListener('change', function() {

            const fechaIngreso = new Date(this.value);
            const hoy = new Date();

            let anios = hoy.getFullYear() - fechaIngreso.getFullYear();
            const mes = hoy.getMonth() - fechaIngreso.getMonth();

            if (mes < 0 || (mes === 0 && hoy.getDate() < fechaIngreso.getDate())) {
                anios--;
            }

            let antiguedad = "";

            if (anios < 1) {
                antiguedad = "MENOS DE 1 AÑO";
            } else if (anios <= 3) {
                antiguedad = "ENTRE 1 Y 3 AÑOS";
            } else if (anios <= 6) {
                antiguedad = "ENTRE 4 Y 6 AÑOS";
            } else {
                antiguedad = "7 AÑOS O MÁS";
            }

            document.getElementById("antiguedad").value = antiguedad;
        });

    });
</script>