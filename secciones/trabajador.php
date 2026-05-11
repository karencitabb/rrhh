<?php
require_once("conexion.php");

$tipos_doc = mysqli_query($conexion, "SELECT * FROM TIPO_DOCUMENTO");
$generos = mysqli_query($conexion, "SELECT * FROM GENERO");
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Datos Básicos</h1>
    </div>
    <div class="form-grid">
        <div class="form-group">
            <label>Tipo Documento</label>
            <select name="id_tipo_documento" required>
                <option value="">Seleccione</option>
                <?php while ($row = mysqli_fetch_assoc($tipos_doc)) { ?>
                    <option value="<?php echo $row['id_tipo_documento']; ?>">
                        <?php echo $row['nombre_tipo_doc']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Documento</label>
            <input type="text" name="documento" id="documento" required>
        </div>

        <div class="form-group">
            <label>Apellidos</label>
            <input type="text" name="apellido" required>
        </div>

        <div class="form-group">
            <label>Nombres</label>
            <input type="text" name="nombre" required>
        </div>

        <div class="form-group">
            <label>Género</label>
            <select name="id_genero" required>
                <option value="">Seleccione</option>
                <?php while ($row = mysqli_fetch_assoc($generos)) { ?>
                    <option value="<?php echo $row['id_genero']; ?>">
                        <?php echo $row['nombre_genero']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const input = document.getElementById("documento");

        input.addEventListener("input", function(e) {

            // 🔥 quitar todo lo que no sea número
            let valor = this.value.replace(/\D/g, "");

            // 🔥 agregar puntos cada 3 dígitos
            valor = valor.replace(/\B(?=(\d{3})+(?!\d))/g, ".");

            this.value = valor;
        });

    });
</script>