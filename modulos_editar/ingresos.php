<div class="card form-card">
    <div class="form-card-header">
        <h1>Ingresos</h1>
    </div>

    <div class="form-grid">

        <!-- SALARIO -->
        <div class="form-group">
            <label>Salario base</label>
            <input type="text" id="salario" name="salario_base"
                value="<?= !empty($datos['salario_base'] ?? '')
                            ? '$ ' . number_format($datos['salario_base'], 0, ',', '.')
                            : '' ?>"
                placeholder="Ej: $1.750.905">
        </div>

        <!-- INGRESO ADICIONAL -->
        <div class="form-group">
            <label>¿Tiene ingresos adicionales?</label>
            <select name="ingreso_adicional">
                <option value="">Seleccione</option>

                <option value="SI" <?= (strtoupper($datos['ingreso_adicional'] ?? '') == 'SI') ? 'selected' : '' ?>>SI</option>
                <option value="NO" <?= (strtoupper($datos['ingreso_adicional'] ?? '') == 'NO') ? 'selected' : '' ?>>NO</option>
                <option value="PREFIERO" <?= (strtoupper($datos['ingreso_adicional'] ?? '') == 'PREFIERO') ? 'selected' : '' ?>>
                    PREFIERO NO RESPONDER
                </option>
            </select>
        </div>

        <!-- NIVEL INGRESO -->
        <div class="form-group">
            <label>Nivel de ingresos familiares</label>
            <select name="nivel_ingreso">
                <option value="">Seleccione</option>

                <option value="1-2" <?= (($datos['nivel_ingreso'] ?? '') == '1-2') ? 'selected' : '' ?>>1 - 2 SMMLV</option>
                <option value="2-4" <?= (($datos['nivel_ingreso'] ?? '') == '2-4') ? 'selected' : '' ?>>2 - 4 SMMLV</option>
                <option value="4+" <?= (($datos['nivel_ingreso'] ?? '') == '4+') ? 'selected' : '' ?>>MÁS DE 4 SMMLV</option>
            </select>
        </div>

        <!-- CUBRE NECESIDADES -->
        <div class="form-group">
            <label>¿Cubre necesidades básicas?</label>
            <select name="cubre_necesidades">
                <option value="">Seleccione</option>

                <option value="SI" <?= (strtoupper($datos['cubre_necesidades'] ?? '') == 'SI') ? 'selected' : '' ?>>SI</option>
                <option value="NO" <?= (strtoupper($datos['cubre_necesidades'] ?? '') == 'NO') ? 'selected' : '' ?>>NO</option>
                <option value="PARCIALMENTE" <?= (strtoupper($datos['cubre_necesidades'] ?? '') == 'PARCIALMENTE') ? 'selected' : '' ?>>
                    PARCIALMENTE
                </option>
            </select>
        </div>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const salarioInput = document.getElementById("salario");

        if (salarioInput) {
            salarioInput.addEventListener("input", function(e) {

                let valor = e.target.value;

                valor = valor.replace(/\D/g, "");
                valor = new Intl.NumberFormat("es-CO").format(valor);

                e.target.value = valor ? "$ " + valor : "";
            });
        }

    });
</script>