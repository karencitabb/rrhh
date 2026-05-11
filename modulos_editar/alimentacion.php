<?php
$datos = $datos ?? [];

// 🔥 valores seguros
$comidas = $datos['comidas_dia'] ?? '';
$frutas = $datos['frecuencia_frut_verdur'] ?? '';
$procesados = $datos['consume_procesados'] ?? '';
$proc_frec = $datos['procesados_frecuencia'] ?? '';
$agua = $datos['agua_dia'] ?? '';
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Hábitos Alimentarios e Hidratación</h1>
    </div>

    <div class="form-grid">

        <!-- COMIDAS -->
        <div class="form-group">
            <label>Comidas al día</label>
            <select name="comidas_dia">
                <option value="">Seleccione</option>

                <option value="1" <?= ($comidas == '1') ? 'selected' : '' ?>>1</option>
                <option value="2-3" <?= ($comidas == '2-3') ? 'selected' : '' ?>>2 - 3</option>
                <option value="MAS DE 4" <?= ($comidas == 'MAS DE 4') ? 'selected' : '' ?>>MAS DE 4</option>
            </select>
        </div>

        <!-- FRUTAS -->
        <div class="form-group">
            <label>Frecuencia consumo frutas y verduras</label>
            <select name="frecuencia_frut_verdur">
                <option value="">Seleccione</option>

                <option value="Diario" <?= ($frutas == 'Diario') ? 'selected' : '' ?>>Diario</option>
                <option value="Varias veces por semana" <?= ($frutas == 'Varias veces por semana') ? 'selected' : '' ?>>Varias veces por semana</option>
                <option value="Pocas veces" <?= ($frutas == 'Pocas veces') ? 'selected' : '' ?>>Pocas veces</option>
                <option value="Nunca" <?= ($frutas == 'Nunca') ? 'selected' : '' ?>>Nunca</option>
            </select>
        </div>

        <!-- PROCESADOS -->
        <div class="form-group">
            <label>¿Consume alimentos procesados?</label>
            <select name="consume_procesados" id="consume_procesados">
                <option value="">Seleccione</option>

                <option value="Si" <?= ($procesados == 'Si') ? 'selected' : '' ?>>Sí</option>
                <option value="No" <?= ($procesados == 'No') ? 'selected' : '' ?>>No</option>
            </select>
        </div>

        <!-- FRECUENCIA PROCESADOS -->
        <div class="form-group"
            id="wrap_procesados"
            style="<?= ($procesados == 'Si') ? 'display:block;' : 'display:none;' ?>">

            <label>Frecuencia de consumo de procesados</label>

            <select name="procesados_frecuencia">
                <option value="">Seleccione</option>

                <option value="Diario" <?= ($proc_frec == 'Diario') ? 'selected' : '' ?>>Diario</option>
                <option value="Semanal" <?= ($proc_frec == 'Semanal') ? 'selected' : '' ?>>Semanal</option>
                <option value="Ocasional" <?= ($proc_frec == 'Ocasional') ? 'selected' : '' ?>>Ocasional</option>
            </select>
        </div>

        <!-- AGUA -->
        <div class="form-group">
            <label>¿Cuánta agua bebe al día?</label>
            <input type="number" name="agua_dia"
                value="<?= $agua ?>" min="0">
        </div>

    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const consume = document.getElementById("consume_procesados");
        const wrap = document.getElementById("wrap_procesados");

        function toggleProcesados() {

            if (consume.value === "Si") {
                wrap.style.display = "block";
            } else {
                wrap.style.display = "none";
                wrap.querySelector("select").selectedIndex = 0;
            }
        }

        consume.addEventListener("change", toggleProcesados);
        toggleProcesados();
    });
</script>