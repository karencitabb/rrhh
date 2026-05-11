<?php

/** @var mysqli $conexion */
$discapacitado = mysqli_query($conexion, "SELECT * FROM DISCAPACITADO");
$tipos_discapacidad = mysqli_query($conexion, "SELECT * FROM TIPO_DISCAPACIDAD");
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Condición de Discapacidad</h1>
    </div>
    <div class="form-grid">
        <div class="form-group">
            <label>¿Tiene alguna discapacidad que afecte su vida diaria?</label>
            <select name="id_discapacitado" id="discapacitado" onchange="toggleDiscapacidad()">
                <option value="">Seleccione</option>
                <?php while ($d = mysqli_fetch_assoc($discapacitado)) { ?>
                    <option value="<?php echo $d['id_discapacitado']; ?>">
                        <?php echo $d['es_discapacitado']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <div id="tipo_discapacidad_div" style="display:none;">
                <label>Tipo de discapacidad:</label><br><br>
                <select name="id_tipo_discapacidad">
                    <option value="">Seleccione</option>
                    <?php while ($t = mysqli_fetch_assoc($tipos_discapacidad)) { ?>
                        <option value="<?php echo $t['id_tipo_discapacidad']; ?>">
                            <?php echo $t['que_discapacidad']; ?>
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
</script>