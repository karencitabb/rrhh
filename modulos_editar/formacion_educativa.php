<?php

/** @var mysqli $conexion */
$datos = $datos ?? [];
?>
<div class="card form-card">
    <div class="form-card-header">
        <h1>Formación Educativa</h1>
    </div>

    <div class="form-grid">

        <!-- LEE Y ESCRIBE -->
        <div class="form-group">
            <label>¿Sabe leer y escribir?</label>
            <select name="lee_escribe">
                <option value="">Seleccione</option>
                <option value="Si" <?= ($datos['lee_escribe'] == 'Si') ? 'selected' : '' ?>>Sí</option>
                <option value="No" <?= ($datos['lee_escribe'] == 'No') ? 'selected' : '' ?>>No</option>
            </select>
        </div>

        <!-- NIVEL ACADEMICO -->
        <div class="form-group">
            <label>Nivel académico</label>
            <select name="nivel_academico">
                <option value="">Seleccione</option>
                <option value="Primaria" <?= ($datos['nivel_academico'] == 'Primaria') ? 'selected' : '' ?>>Primaria</option>
                <option value="Secundaria" <?= ($datos['nivel_academico'] == 'Secundaria') ? 'selected' : '' ?>>Secundaria</option>
                <option value="Técnico" <?= ($datos['nivel_academico'] == 'Técnico') ? 'selected' : '' ?>>Técnico</option>
                <option value="Tecnólogo" <?= ($datos['nivel_academico'] == 'Tecnólogo') ? 'selected' : '' ?>>Tecnólogo</option>
                <option value="Profesional" <?= ($datos['nivel_academico'] == 'Profesional') ? 'selected' : '' ?>>Profesional</option>
                <option value="Posgrado" <?= ($datos['nivel_academico'] == 'Posgrado') ? 'selected' : '' ?>>Posgrado</option>
                <option value="Ninguno" <?= ($datos['nivel_academico'] == 'Ninguno') ? 'selected' : '' ?>>Ninguno</option>
            </select>
        </div>

        <!-- ESTUDIOS -->
        <div class="form-group">
            <label>Estudios realizados</label>
            <select name="estudios" id="estudios">
                <option value="">Seleccione</option>
                <option value="NINGUNO" <?= ($datos['estudios'] == 'NINGUNO') ? 'selected' : '' ?>>NINGUNO</option>
                <option value="SALUD" <?= ($datos['estudios'] == 'SALUD') ? 'selected' : '' ?>>SALUD</option>
                <option value="INGENIERÍA" <?= ($datos['estudios'] == 'INGENIERÍA') ? 'selected' : '' ?>>INGENIERÍA</option>
                <option value="TI" <?= ($datos['estudios'] == 'TI') ? 'selected' : '' ?>>TI</option>
                <option value="ADMINISTRATIVAS" <?= ($datos['estudios'] == 'ADMINISTRATIVAS') ? 'selected' : '' ?>>ADMINISTRATIVAS</option>
                <option value="SOCIALES" <?= ($datos['estudios'] == 'SOCIALES') ? 'selected' : '' ?>>SOCIALES</option>
                <option value="EDUCACIÓN" <?= ($datos['estudios'] == 'EDUCACIÓN') ? 'selected' : '' ?>>EDUCACIÓN</option>
                <option value="ARTES" <?= ($datos['estudios'] == 'ARTES') ? 'selected' : '' ?>>ARTES</option>
                <option value="AGRARIAS" <?= ($datos['estudios'] == 'AGRARIAS') ? 'selected' : '' ?>>AGRARIAS</option>
                <option value="OTRO" <?= ($datos['estudios'] == 'OTRO') ? 'selected' : '' ?>>OTRO</option>
            </select>
        </div>

        <!-- OTROS -->
        <div class="form-group" id="grupo_otros_estudios" style="display:none;">
            <label>Otros estudios</label>
            <textarea name="otros_estudios" id="otros_estudios"><?= $datos['otros_estudios'] ?></textarea>
        </div>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const estudiosSelect = document.getElementById("estudios");
        const otrosDiv = document.getElementById("grupo_otros_estudios");

        function controlarOtrosEstudios() {

            if (estudiosSelect.value === "OTRO") {
                otrosDiv.style.display = "block";
            } else {
                otrosDiv.style.display = "none";
            }
        }

        estudiosSelect.addEventListener("change", controlarOtrosEstudios);

        // 🔥 importante al cargar
        controlarOtrosEstudios();
    });
</script>