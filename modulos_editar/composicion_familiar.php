<div class="card form-card">
    <div class="form-card-header">
        <h1>Composición Familiar</h1>
    </div>

    <?php
    $relaciones = explode(", ", $datos['dependientes_relacion'] ?? "");
    $cantidad_dependientes = $datos['dependientes'] ?? "";
    ?>

    <div class="form-grid">

        <!-- ESTADO CIVIL -->
        <div class="form-group">
            <label>Estado civil</label>
            <select name="estado_civil">
                <option value="">Seleccione</option>
                <option value="CASADO(A)" <?= (($datos['estado_civil'] ?? '') == 'CASADO(A)') ? 'selected' : '' ?>>CASADO(A)</option>
                <option value="DIVORCIADO(A)" <?= (($datos['estado_civil'] ?? '') == 'DIVORCIADO(A)') ? 'selected' : '' ?>>DIVORCIADO(A)</option>
                <option value="SEPARADO(A)" <?= (($datos['estado_civil'] ?? '') == 'SEPARADO(A)') ? 'selected' : '' ?>>SEPARADO(A)</option>
                <option value="UNIÓN LIBRE" <?= (($datos['estado_civil'] ?? '') == 'UNIÓN LIBRE') ? 'selected' : '' ?>>UNIÓN LIBRE</option>
                <option value="SOLTERO(A)" <?= (($datos['estado_civil'] ?? '') == 'SOLTERO(A)') ? 'selected' : '' ?>>SOLTERO(A)</option>
                <option value="VIUDO(A)" <?= (($datos['estado_civil'] ?? '') == 'VIUDO(A)') ? 'selected' : '' ?>>VIUDO(A)</option>
            </select>
        </div>

        <!-- NÚCLEO -->
        <div class="form-group">
            <label>Total núcleo familiar</label>
            <input type="number" name="nucleo_familiar_total" value="<?= $datos['nucleo_familiar_total'] ?? '' ?>">
        </div>

        <!-- DEPENDIENTES -->
        <div class="form-group">
            <label>Dependientes</label>
            <select name="dependientes" id="dependientes_numero">
                <option value="">Seleccione</option>
                <?php for ($i = 0; $i <= 5; $i++): ?>
                    <option value="<?= $i ?>" <?= ($cantidad_dependientes == $i) ? 'selected' : '' ?>>
                        <?= ($i == 5) ? 'MÁS DE 4' : $i ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <!-- MÁS DE 4 -->
        <div class="form-group <?= ($cantidad_dependientes == 5) ? '' : 'hidden' ?>" id="wrap_dependientes_mas">
            <label>¿Cuántos dependientes?</label>
            <input type="number" name="dependientes_mas" value="<?= $datos['dependientes_mas'] ?? '' ?>">
        </div>

        <!-- DETALLE -->
        <div class="form-group <?= ($cantidad_dependientes > 0 && $cantidad_dependientes < 5) ? '' : 'hidden' ?>" id="wrap_dependientes_detalle">
            <label>Parentesco</label>

            <div id="dependientes_container" class="dependientes-grid">

                <?php
                if (!empty($relaciones) && $cantidad_dependientes < 5) {
                    foreach ($relaciones as $rel) {
                        echo "<input type='text' name='dependientes_relacion[]' class='form-control' value='" . htmlspecialchars($rel) . "'>";
                    }
                }
                ?>

            </div>
        </div>

        <!-- SOSTÉN -->
        <div class="form-group">
            <label>Sostén económico</label>

            <select name="sosten_economico" id="sosten_economico">
                <option value="">Seleccione</option>
                <option value="YO" <?= (($datos['sosten_economico'] ?? '') == 'YO') ? 'selected' : '' ?>>YO</option>
                <option value="MI CÓNYUGE" <?= (($datos['sosten_economico'] ?? '') == 'MI CÓNYUGE') ? 'selected' : '' ?>>MI CÓNYUGE</option>
                <option value="AMBOS" <?= (($datos['sosten_economico'] ?? '') == 'AMBOS') ? 'selected' : '' ?>>AMBOS</option>
                <option value="OTRO" <?= (($datos['sosten_economico'] ?? '') == 'OTRO') ? 'selected' : '' ?>>OTRO</option>
            </select>

            <div class="<?= (($datos['sosten_economico'] ?? '') == 'OTRO') ? '' : 'hidden' ?>" id="wrap_sosten_otro">
                <input type="text" name="otro_sosten" value="<?= $datos['otro_sosten'] ?? '' ?>">
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const dependientesSelect = document.getElementById("dependientes_numero");
        const wrapMas = document.getElementById("wrap_dependientes_mas");
        const wrapDetalle = document.getElementById("wrap_dependientes_detalle");
        const container = document.getElementById("dependientes_container");

        const sostenSelect = document.getElementById("sosten_economico");
        const wrapSostenOtro = document.getElementById("wrap_sosten_otro");

        function actualizarDependientes() {

            let cantidad = dependientesSelect.value;

            wrapMas.classList.add("hidden");
            wrapDetalle.classList.add("hidden");

            if (cantidad === "5") {
                wrapMas.classList.remove("hidden");
                return;
            }

            if (cantidad > 0) {
                wrapDetalle.classList.remove("hidden");

                // 🔥 SOLO crear inputs si NO existen
                if (container.children.length == 0) {

                    for (let i = 1; i <= cantidad; i++) {
                        container.innerHTML += `
                    <input type="text" name="dependientes_relacion[]" 
                    class="form-control" 
                    placeholder="Dependiente ${i}">
                `;
                    }

                }
            }
        }

        function actualizarSosten() {
            if (sostenSelect.value === "OTRO") {
                wrapSostenOtro.classList.remove("hidden");
            } else {
                wrapSostenOtro.classList.add("hidden");
            }
        }

        dependientesSelect.addEventListener("change", actualizarDependientes);
        sostenSelect.addEventListener("change", actualizarSosten);

        actualizarDependientes();
        actualizarSosten();
    });
</script>