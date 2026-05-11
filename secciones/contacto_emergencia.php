<?php

/** @var mysqli $conexion */
$relaciones = mysqli_query($conexion, "SELECT * FROM RELACION_CONTACTO_EMER");
?>
<div class="card form-card">
    <div class="form-card-header">
        <h1>Contacto de Emergencia</h1>
    </div>
    <div class="form-grid">
        <div class="form-group">
            <label>Nombre del contacto</label>
            <input type="text" name="contacto_emergencia_nombre">
        </div>
        <div class="form-group">
            <label>Teléfono</label>
            <input type="text" name="contacto_emergencia_telefono">
        </div>
        <div class="form-group">
            <label>Relación</label>
            <select name="id_relacion_contacto_emer" id="relacion_contacto">
                <option value="">Seleccione</option>
                <?php while ($row = mysqli_fetch_assoc($relaciones)) { ?>
                    <option value="<?php echo $row['id_relacion_contacto_emer']; ?>">
                        <?php echo $row['que_relacion']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group" id="wrap_otro_relacion">
            <label>Otra relación (si aplica)</label>
            <input type="text" name="contacto_emergencia_relacion_otro">
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const select = document.getElementById("relacion_contacto");
        const otro = document.getElementById("wrap_otro_relacion");

        function toggleOtro() {

            const texto = select.options[select.selectedIndex].text.trim().toUpperCase();

            if (texto.includes("OTRO")) {
                otro.style.display = "block";
            } else {
                otro.style.display = "none";
                otro.querySelector("input").value = "";
            }
        }

        select.addEventListener("change", toggleOtro);
        toggleOtro();
    });
</script>