<?php

/** @var mysqli $conexion */
?>
<div class="card form-card">
    <div class="form-card-header">
        <h1>Datos Laborales</h1>
    </div>
    <div class="form-grid">

        <!-- CORREO CORPORATIVO -->
        <div class="form-group">
            <label>Correo corporativo</label>
            <input type="email" name="correo_corporativo" class="form-control" placeholder="ejemplo@empresa.com">
        </div>
        <!-- EMPRESA -->
        <div class="form-group">
            <label>Empresa</label>
            <select name="id_empresa" class="form-control">
                <option value="">Seleccione</option>
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM EMPRESA");
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<option value='{$row['id_empresa']}'>{$row['que_empresa']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- TURNO -->
        <div class="form-group">
            <label>Turno</label>
            <select name="id_turno" class="form-control">
                <option value="">Seleccione</option>
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM TURNO");
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<option value='{$row['id_turno']}'>{$row['que_turno']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- TIPO VINCULACION -->
        <div class="form-group">
            <label>Tipo de vinculación</label>
            <select name="id_tipo_vinc" class="form-control">
                <option value="">Seleccione</option>
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM TIPO_VINCULACION");
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<option value='{$row['id_tipo_vinc']}'>{$row['que_vinculacion']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- CARGO -->
        <div class="form-group">
            <label>Cargo</label>
            <input type="text" name="cargo" class="form-control">
        </div>

        <!-- AREA -->
        <div class="form-group">
            <label>Área de trabajo</label>
            <input type="text" name="area_trabajo" class="form-control">
        </div>

        <!-- SEDE -->
        <div class="form-group">
            <label>Sede</label>
            <input type="text" name="sede" class="form-control">
        </div>

        <!-- FECHAS -->
        <div class="form-group">
            <label>Fecha firma contrato</label>
            <input type="date" name="fecha_firma_contrato" class="form-control">
        </div>

        <div class="form-group">
            <label>Fecha ingreso</label>
            <input type="date" id="fecha_ingreso" name="fecha_ingreso" class="form-control">
        </div>

        <!-- ANTIGUEDAD -->

        <div class="form-group">
            <label>Antigüedad</label>
            <select name="antiguedad" id="antiguedad" class="form-control">
                <option value="">Seleccione</option>
                <option value="MENOS DE 1 AÑO">MENOS DE 1 AÑO</option>
                <option value="ENTRE 1 Y 3 AÑOS">ENTRE 1 Y 3 AÑOS</option>
                <option value="ENTRE 4 Y 6 AÑOS">ENTRE 4 Y 6 AÑOS</option>
                <option value="7 AÑOS O MÁS">7 AÑOS O MÁS</option>
            </select>
        </div>

        <!-- JEFE -->
        <div class="form-group">
            <label>Jefe inmediato</label>
            <input type="text" name="jefe_inmediato" class="form-control">
        </div>

        <!-- ESTADO -->
        <div class="form-group">
            <label>Estado del trabajador</label>
            <select name="id_estado_trabajador" class="form-control" id="estado_trabajador">
                <option value="">Seleccione</option>
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM ESTADO_TRABAJADOR");
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<option value='{$row['id_estado_trabajador']}'>{$row['que_estado']}</option>";
                }
                ?>
            </select>
        </div>

        <!-- FECHA RETIRO -->
        <div class="form-group" id="grupo_fecha_retiro" style="display:none;">
            <label>Fecha retiro</label>
            <input type="date" name="fecha_retiro" class="form-control">
        </div>

        <div class="form-group" id="grupo_motivo" style="display:none;">
            <label>Motivo retiro</label>
            <select name="motivo_retiro" id="motivo_retiro" class="form-control">
                <option value="">Seleccione</option>
                <option value="RENUNCIA VOLUNTARIA">RENUNCIA VOLUNTARIA</option>
                <option value="TERMINACIÓN DE CONTRATO">TERMINACIÓN DE CONTRATO</option>
                <option value="DESPIDO">DESPIDO</option>
                <option value="FINALIZACIÓN DE OBRA O LABOR">FINALIZACIÓN DE OBRA O LABOR</option>
                <option value="PENSIÓN">PENSIÓN</option>
                <option value="FALLECIMIENTO">FALLECIMIENTO</option>
                <option value="OTRO">OTRO</option>
            </select>
        </div>

        <div class="form-group" id="grupo_motivo_otro" style="display:none;">
            <label>Otro motivo</label>
            <textarea name="motivo_retiro_otro" id="motivo_retiro_otro" class="form-control"></textarea>
        </div>
        <!-- TIPO CONTRATO -->
        <div class="form-group">
            <label>Tipo contrato</label>
            <select name="id_tipo_contrato" class="form-control">
                <option value="">Seleccione</option>
                <?php
                $res = mysqli_query($conexion, "SELECT * FROM TIPO_CONTRATO");
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<option value='{$row['id_tipo_contrato']}'>{$row['que_tipo_contrato']}</option>";
                }
                ?>
            </select>
        </div>
    </div>
</div>

<script>
    // antiguedad 
    document.querySelector("input[name='fecha_ingreso']").addEventListener("change", function() {

        const fechaIngreso = new Date(this.value);
        const hoy = new Date();

        let años = hoy.getFullYear() - fechaIngreso.getFullYear();
        const mes = hoy.getMonth() - fechaIngreso.getMonth();

        if (mes < 0 || (mes === 0 && hoy.getDate() < fechaIngreso.getDate())) {
            años--;
        }

        let antiguedad = "";

        if (años < 1) {
            antiguedad = "MENOS DE 1 AÑO";
        } else if (años >= 1 && años <= 3) {
            antiguedad = "ENTRE 1 Y 3 AÑOS";
        } else if (años >= 4 && años <= 6) {
            antiguedad = "ENTRE 4 Y 6 AÑOS";
        } else {
            antiguedad = "7 AÑOS O MÁS";
        }

        const select = document.getElementById("antiguedad");
        select.value = antiguedad;
    });
</script>
<script>
    //estado trabajador activo/retirado 
    document.addEventListener("DOMContentLoaded", function() {

        const estado = document.getElementById("estado_trabajador");

        const fechaRetiro = document.getElementById("grupo_fecha_retiro");
        const motivo = document.getElementById("grupo_motivo");
        const motivoOtro = document.getElementById("grupo_motivo_otro");

        function controlarCampos() {

            const texto = estado.options[estado.selectedIndex].text.toUpperCase();

            // 🔴 OCULTAR TODO por defecto
            fechaRetiro.style.display = "none";
            motivo.style.display = "none";
            motivoOtro.style.display = "none";

            // 🟢 SOLO mostrar si es RETIRADO
            if (texto === "RETIRADO") {
                fechaRetiro.style.display = "block";
                motivo.style.display = "block";

            }
        }

        estado.addEventListener("change", controlarCampos);

        // 👇 CLAVE: ejecutar al cargar
        controlarCampos();
    });
</script>

<script>
    //otro motivo de retiro
    document.addEventListener("DOMContentLoaded", function() {

        const motivoSelect = document.getElementById("motivo_retiro");
        const otroDiv = document.getElementById("grupo_motivo_otro");

        function controlarOtroMotivo() {

            if (motivoSelect.value === "OTRO") {
                otroDiv.style.display = "block";
            } else {
                otroDiv.style.display = "none";
                document.getElementById("motivo_retiro_otro").value = "";
            }

        }

        motivoSelect.addEventListener("change", controlarOtroMotivo);

        // 👇 IMPORTANTE: ocultarlo al cargar
        controlarOtroMotivo();
    });
</script>