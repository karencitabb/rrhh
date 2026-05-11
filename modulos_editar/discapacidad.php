<?php

/** @var mysqli $conexion */
$datos = $datos ?? [];
$discapacitado = mysqli_query($conexion, "SELECT * FROM DISCAPACITADO");
$tipos_discapacidad = mysqli_query($conexion, "SELECT * FROM TIPO_DISCAPACIDAD");
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Condición de Discapacidad</h1>
    </div>

    <div class="form-grid">

        <!-- ¿TIENE DISCAPACIDAD? -->
        <div class="form-group">
            <label>¿Tiene alguna discapacidad?</label>

            <select name="id_discapacitado" id="discapacitado" onchange="toggleDiscapacidad()">
                <option value="">Seleccione</option>

                <?php while ($d = mysqli_fetch_assoc($discapacitado)) { ?>
                    <option value="<?= $d['id_discapacitado']; ?>"
                        <?= (($datos['id_discapacitado'] ?? '') == $d['id_discapacitado']) ? 'selected' : ''; ?>>
                        <?= $d['es_discapacitado']; ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <!-- TIPO DISCAPACIDAD -->
        <div class="form-group">
            <?php
            $mostrarTipo = (($datos['id_discapacitado'] ?? '') == 1) ? 'block' : 'none';
            ?>

            <div id="tipo_discapacidad_div" style="display: <?= $mostrarTipo ?>;">

                <label>Tipo de discapacidad</label>

                <select name="id_tipo_discapacidad">
                    <option value="">Seleccione</option>

                    <?php while ($t = mysqli_fetch_assoc($tipos_discapacidad)) { ?>
                        <option value="<?= $t['id_tipo_discapacidad']; ?>"
                            <?= (($datos['id_tipo_discapacidad'] ?? '') == $t['id_tipo_discapacidad']) ? 'selected' : ''; ?>>
                            <?= $t['que_discapacidad']; ?>
                        </option>
                    <?php } ?>

                </select>

            </div>
        </div>

    </div>
</div>

<script>
    function toggleDiscapacidad() {

        const select = document.getElementById("discapacitado");
        const div = document.getElementById("tipo_discapacidad_div");

        if (select.value == "1") {
            div.style.display = "block";
        } else {
            div.style.display = "none";
        }
    }

    // 🔥 IMPORTANTE: ejecutar al cargar (para editar)
    document.addEventListener("DOMContentLoaded", toggleDiscapacidad);
</script>