<?php
/** @var mysqli $conexion */
?>
<div class="card form-card">
    <div class="form-card-header">
        <h1>Datos Personales</h1>
    </div>
    <div class="form-grid">
        <div class="form-group">
            <label>Celular</label>
            <input type="text" name="celular" class="form-control">
        </div>
        <div class="form-group">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control">
        </div>

        <div class="form-group">
            <label>Fecha de nacimiento</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control">
        </div>
        <div class="form-group">
            <label>Edad</label>
            <input type="number" id="edad" name="edad" class="form-control" readonly>
        </div>
        <div class="form-group">
            <label>Lugar de nacimiento</label>
            <input type="text" name="lugar_nacimiento" class="form-control">
        </div>

        <div class="form-group">
            <label>Nacionalidad</label>
            <select name="id_nacionalidad" id="nacionalidad" class="form-control">
                <option value="">Seleccione</option>

                <?php
                $sql = "SELECT * FROM NACIONALIDAD";
                $res = mysqli_query($conexion, $sql);
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<option value='{$row['id_nacionalidad']}'>{$row['que_nacionalidad']}</option>";
                }
                ?>

                <option value="otra">OTRA</option>
            </select>
        </div>
        <div class="form-group" id="otra_nacionalidad_div" style="display:none;">
            <label>Otra nacionalidad</label>
            <input type="text" name="otra_nacionalidad" class="form-control">
        </div>
        <div class="form-group">
            <label>Tipo de sangre</label>
            <select name="id_tipo_sangre" class="form-control">
                <option value="">Seleccione</option>
                <?php
                $sql = "SELECT * FROM TIPO_SANGRE";
                $res = mysqli_query($conexion, $sql);
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<option value='{$row['id_tipo_sangre']}'>{$row['que_tipo_sangre']}</option>";
                }
                ?>
            </select>
        </div>
    </div>
</div>

<script>
    // Cálculo de edad
    document.getElementById("fecha_nacimiento").addEventListener("change", function() {

        const fechaNacimiento = new Date(this.value);
        const hoy = new Date();

        let edad = hoy.getFullYear() - fechaNacimiento.getFullYear();

        const mes = hoy.getMonth() - fechaNacimiento.getMonth();

        // Ajustar si aún no ha cumplido años este año
        if (mes < 0 || (mes === 0 && hoy.getDate() < fechaNacimiento.getDate())) {
            edad--;
        }

        document.getElementById("edad").value = edad;
    });
</script>

<script>
    // Mostrar campo "Otra nacionalidad"
    document.addEventListener("DOMContentLoaded", function() {

        const select = document.getElementById("nacionalidad");
        const divOtra = document.getElementById("otra_nacionalidad_div");

        select.addEventListener("change", function() {
            if (this.value === "otra") {
                divOtra.style.display = "block";
            } else {
                divOtra.style.display = "none";
            }
        });

    });
</script>