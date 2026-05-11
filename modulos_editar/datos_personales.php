<?php
/** @var mysqli $conexion */
// 🔹 CONSULTAS PARA LOS SELECT
$nacionalidades = mysqli_query($conexion, "SELECT * FROM nacionalidad");
$tipos_sangre = mysqli_query($conexion, "SELECT * FROM tipo_sangre");
$edad_calculada = '';

if (!empty($datos['fecha_nacimiento'])) {
    $nacimiento = new DateTime($datos['fecha_nacimiento']);
    $hoy = new DateTime();
    $edad_calculada = $hoy->diff($nacimiento)->y;
}
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Datos Personales</h1>
    </div>

    <div class="form-grid">

        <!-- Celular -->
        <div class="form-group">
            <label>Celular</label>
            <input type="text" name="celular" class="form-control"
                value="<?= $datos['celular'] ?? '' ?>">
        </div>

        <!-- Correo -->
        <div class="form-group">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control"
                value="<?= $datos['correo'] ?? '' ?>">
        </div>

        <!-- Fecha nacimiento -->
        <div class="form-group">
            <label>Fecha de nacimiento</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control"
                value="<?= $datos['fecha_nacimiento'] ?? '' ?>">
        </div>

        <!-- Edad -->
        <div class="form-group">
            <label>Edad</label>
            <input type="number" id="edad" name="edad" class="form-control" readonly
                value="<?= $edad_calculada ?>">
        </div>

        <!-- Lugar nacimiento -->
        <div class="form-group">
            <label>Lugar de nacimiento</label>
            <input type="text" name="lugar_nacimiento" class="form-control"
                value="<?= $datos['lugar_nacimiento'] ?? '' ?>">
        </div>

        <!-- Nacionalidad -->
        <div class="form-group">
            <label>Nacionalidad</label>
            <select name="id_nacionalidad" id="nacionalidad" class="form-control">
                <option value="">Seleccione</option>

                <?php while ($row = mysqli_fetch_assoc($nacionalidades)) { ?>
                    <option value="<?= $row['id_nacionalidad']; ?>"
                        <?= (($datos['id_nacionalidad'] ?? '') == $row['id_nacionalidad']) ? 'selected' : '' ?>>
                        <?= $row['que_nacionalidad']; ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <!-- Otra nacionalidad -->
        <div class="form-group" id="otra_nacionalidad_div"
            style="<?= (($datos['id_nacionalidad'] ?? '') == 'otra') ? 'display:block;' : 'display:none;' ?>">

            <label>Otra nacionalidad</label>
            <input type="text" name="otra_nacionalidad" class="form-control"
                value="<?= $datos['otra_nacionalidad'] ?? '' ?>">
        </div>

        <!-- Tipo de sangre -->
        <div class="form-group">
            <label>Tipo de sangre</label>
            <select name="id_tipo_sangre" class="form-control">
                <option value="">Seleccione</option>

                <?php while ($row = mysqli_fetch_assoc($tipos_sangre)) { ?>
                    <option value="<?= $row['id_tipo_sangre']; ?>"
                        <?= (($datos['id_tipo_sangre'] ?? '') == $row['id_tipo_sangre']) ? 'selected' : '' ?>>
                        <?= $row['que_tipo_sangre']; ?>
                    </option>
                <?php } ?>

            </select>
        </div>

    </div>
</div>

<script>
    // 🔹 calcular edad
    document.getElementById("fecha_nacimiento").addEventListener("change", function() {

        const fechaNacimiento = new Date(this.value);
        const hoy = new Date();

        let edad = hoy.getFullYear() - fechaNacimiento.getFullYear();
        const mes = hoy.getMonth() - fechaNacimiento.getMonth();

        if (mes < 0 || (mes === 0 && hoy.getDate() < fechaNacimiento.getDate())) {
            edad--;
        }

        document.getElementById("edad").value = edad;
    });

    // 🔹 mostrar otra nacionalidad
    document.addEventListener("DOMContentLoaded", function() {

        const select = document.getElementById("nacionalidad");
        const divOtra = document.getElementById("otra_nacionalidad_div");

        function toggleOtra() {
            if (select.value === "otra") {
                divOtra.style.display = "block";
            } else {
                divOtra.style.display = "none";
            }
        }

        select.addEventListener("change", toggleOtra);

        // 🔥 importante: ejecutar al cargar
        toggleOtra();
    });
</script>