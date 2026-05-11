<?php

/** @var mysqli $conexion */
$datos = $datos ?? [];

// 🔥 valores seguros
$nombre = $datos['contacto_emergencia_nombre'] ?? '';
$telefono = $datos['contacto_emergencia_telefono'] ?? '';
$relacion_sel = $datos['id_relacion_contacto_emer'] ?? '';
$otro_relacion = $datos['contacto_emergencia_relacion_otro'] ?? '';

// 🔹 consulta
$relaciones = mysqli_query($conexion, "SELECT * FROM RELACION_CONTACTO_EMER");
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Contacto de Emergencia</h1>
    </div>

    <div class="form-grid">

        <!-- NOMBRE -->
        <div class="form-group">
            <label>Nombre del contacto</label>
            <input type="text" name="contacto_emergencia_nombre"
                value="<?= $nombre ?>">
        </div>

        <!-- TELÉFONO -->
        <div class="form-group">
            <label>Teléfono</label>
            <input type="text" name="contacto_emergencia_telefono"
                value="<?= $telefono ?>">
        </div>

        <!-- RELACIÓN -->
        <div class="form-group">
            <label>Relación</label>
            <select name="id_relacion_contacto_emer" id="relacion_contacto">
                <option value="">Seleccione</option>

                <?php while ($row = mysqli_fetch_assoc($relaciones)) { ?>
                    <option value="<?= $row['id_relacion_contacto_emer']; ?>"
                        <?= ($relacion_sel == $row['id_relacion_contacto_emer']) ? 'selected' : '' ?>>
                        <?= $row['que_relacion']; ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <!-- OTRO -->
        <div class="form-group" id="wrap_otro_relacion"
            style="<?= (stripos($otro_relacion, '') !== false && $otro_relacion != '') ? 'display:block;' : 'display:none;' ?>">

            <label>Otra relación (si aplica)</label>
            <input type="text" name="contacto_emergencia_relacion_otro"
                value="<?= $otro_relacion ?>">
        </div>

    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const select = document.getElementById("relacion_contacto");
        const otro = document.getElementById("wrap_otro_relacion");

        function toggleOtro() {

            const texto = select.options[select.selectedIndex]?.text.toUpperCase();

            if (texto && texto.includes("OTRO")) {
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