<?php
/** @var mysqli $conexion */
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
            <select name="consume_medicamentos" id="consume_medicamentos" class="form-control">
                <option value="">Seleccione</option>
                <option value="SI">SI</option>
                <option value="NO">NO</option>
            </select>

            <div id="wrap_medicamentos">
                <input type="text" name="cual_medicamento" placeholder="¿Cuál(es)?" class="form-control">
            </div>
        </div>

        <!-- ENFERMEDAD -->
        <div class="form-group">
            <label>¿Sufre alguna enfermedad?</label>
            <select name="sufre_enfermedad" id="sufre_enfermedad" class="form-control">
                <option value="">Seleccione</option>
                <option value="SI">SI</option>
                <option value="NO">NO</option>
            </select>

            <div id="wrap_enfermedad">
                <input type="text" name="cual_enfermedad" placeholder="¿Cuál?" class="form-control">
            </div>
        </div>

        <!-- FRECUENCIA -->
        <div class="form-group">
            <label>¿Cada cuánto recurre a consultas médicas?</label>
            <select name="frecuencia_consultas_medicas" class="form-control">
                <option value="">Seleccione</option>
                <option value="UNA VEZ AL AÑO">UNA VEZ AL AÑO</option>
                <option value="UNA VEZ CADA 3 MESES">UNA VEZ CADA 3 MESES</option>
                <option value="UNA VEZ CADA 6 MESES">UNA VEZ CADA 6 MESES</option>
                <option value="CUANDO SEA NECESARIO">CUANDO SEA NECESARIO</option>
                <option value="NO ASISTE AL MÉDICO">NO ASISTE AL MÉDICO</option>
            </select>
        </div>

        <!-- ESTADO DE SALUD -->
        <div class="form-group">
            <label>Estado de salud</label>
            <select name="id_estado_salud" class="form-control">
                <option value="">Seleccione</option>
                <?php while ($row = mysqli_fetch_assoc($estados_salud)) { ?>
                    <option value="<?php echo $row['id_estado_salud']; ?>">
                        <?php echo $row['que_estado_salud']; ?>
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

        // ejecutar al cargar
        toggleMed();
        toggleEnf();
    });
</script>