<?php

/** @var mysqli $conexion */
// 🔥 asegurar datos
$datos = $datos ?? [];

// 🔥 valores seguros
$consume_medicamentos = $datos['consume_medicamentos'] ?? '';
$cual_medicamento     = $datos['cual_medicamento'] ?? '';

$sufre_enfermedad = $datos['sufre_enfermedad'] ?? '';
$cual_enfermedad  = $datos['cual_enfermedad'] ?? '';

$frecuencia = $datos['frecuencia_consultas_medicas'] ?? '';
$estado_salud_sel = $datos['id_estado_salud'] ?? '';

// 🔹 consulta
$estados_salud = mysqli_query($conexion, "SELECT * FROM ESTADO_SALUD");
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Condiciones de Salud Percibidas</h1>
    </div>

    <div class="form-grid">

        <!-- MEDICAMENTOS -->
        <div class="form-group">
            <label>¿Consume medicamentos?</label>
            <select name="consume_medicamentos" id="consume_medicamentos">
                <option value="">Seleccione</option>

                <option value="SI" <?= ($consume_medicamentos == 'SI') ? 'selected' : '' ?>>SI</option>
                <option value="NO" <?= ($consume_medicamentos == 'NO') ? 'selected' : '' ?>>NO</option>
            </select>

            <div id="wrap_medicamentos"
                style="<?= ($consume_medicamentos == 'SI') ? 'display:block;' : 'display:none;' ?>">

                <input type="text" name="cual_medicamento"
                    value="<?= $cual_medicamento ?>"
                    placeholder="¿Cuál(es)?">
            </div>
        </div>

        <!-- ENFERMEDAD -->
        <div class="form-group">
            <label>¿Sufre alguna enfermedad?</label>
            <select name="sufre_enfermedad" id="sufre_enfermedad">
                <option value="">Seleccione</option>

                <option value="SI" <?= ($sufre_enfermedad == 'SI') ? 'selected' : '' ?>>SI</option>
                <option value="NO" <?= ($sufre_enfermedad == 'NO') ? 'selected' : '' ?>>NO</option>
            </select>

            <div id="wrap_enfermedad"
                style="<?= ($sufre_enfermedad == 'SI') ? 'display:block;' : 'display:none;' ?>">

                <input type="text" name="cual_enfermedad"
                    value="<?= $cual_enfermedad ?>"
                    placeholder="¿Cuál?">
            </div>
        </div>

        <!-- FRECUENCIA -->
        <div class="form-group">
            <label>¿Cada cuánto va a consultas médicas?</label>
            <select name="frecuencia_consultas_medicas">
                <option value="">Seleccione</option>

                <option value="UNA VEZ AL AÑO" <?= ($frecuencia == 'UNA VEZ AL AÑO') ? 'selected' : '' ?>>UNA VEZ AL AÑO</option>
                <option value="UNA VEZ CADA 3 MESES" <?= ($frecuencia == 'UNA VEZ CADA 3 MESES') ? 'selected' : '' ?>>UNA VEZ CADA 3 MESES</option>
                <option value="UNA VEZ CADA 6 MESES" <?= ($frecuencia == 'UNA VEZ CADA 6 MESES') ? 'selected' : '' ?>>UNA VEZ CADA 6 MESES</option>
                <option value="CUANDO SEA NECESARIO" <?= ($frecuencia == 'CUANDO SEA NECESARIO') ? 'selected' : '' ?>>CUANDO SEA NECESARIO</option>
                <option value="NO ASISTE AL MÉDICO" <?= ($frecuencia == 'NO ASISTE AL MÉDICO') ? 'selected' : '' ?>>NO ASISTE AL MÉDICO</option>
            </select>
        </div>

        <!-- ESTADO DE SALUD -->
        <div class="form-group">
            <label>Estado de salud</label>
            <select name="id_estado_salud">
                <option value="">Seleccione</option>

                <?php while ($row = mysqli_fetch_assoc($estados_salud)) { ?>
                    <option value="<?= $row['id_estado_salud']; ?>"
                        <?= ($estado_salud_sel == $row['id_estado_salud']) ? 'selected' : '' ?>>
                        <?= $row['que_estado_salud']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const consume = document.getElementById("consume_medicamentos");
        const wrapMed = document.getElementById("wrap_medicamentos");

        const enfermedad = document.getElementById("sufre_enfermedad");
        const wrapEnf = document.getElementById("wrap_enfermedad");

        function toggleMed() {
            if (consume.value === "SI") {
                wrapMed.style.display = "block";
            } else {
                wrapMed.style.display = "none";
                wrapMed.querySelector("input").value = "";
            }
        }

        function toggleEnf() {
            if (enfermedad.value === "SI") {
                wrapEnf.style.display = "block";
            } else {
                wrapEnf.style.display = "none";
                wrapEnf.querySelector("input").value = "";
            }
        }

        consume.addEventListener("change", toggleMed);
        enfermedad.addEventListener("change", toggleEnf);

        toggleMed();
        toggleEnf();
    });
</script>