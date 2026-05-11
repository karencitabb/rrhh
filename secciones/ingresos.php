<div class="card form-card">
    <div class="form-card-header">
        <h1>Ingresos</h1>
    </div>
    <div class="form-grid">
        <div class="form-group">
            <label>Salario base:</label>
            <input type="text" id="salario" name="salario_base" class="form-control" placeholder="Ej: $1.750.905">
        </div>
        <!-- INGRESO ADICIONAL -->
        <div class="form-group">
            <label>¿Tiene ingresos adicionales al salario?</label>
            <select name="ingreso_adicional">
                <option value="">Seleccione</option>
                <option value="SI">SI</option>
                <option value="NO">NO</option>
                <option value="PREFIERO">PREFIERO NO RESPONDER</option>
            </select>
        </div>

        <!-- NIVEL INGRESO -->
        <div class="form-group">
            <label>Nivel de ingresos familiares</label>
            <select name="nivel_ingreso">
                <option value="">Seleccione</option>
                <option value="1-2">1 - 2 SMMLV</option>
                <option value="2-4">2 - 4 SMMLV</option>
                <option value="4+">MÁS DE 4 SMMLV</option>
            </select>
        </div>
        <div class="form-group">
            <label>¿Cubre necesidades básicas?</label>
            <select name="cubre_necesidades">
                <option value="">Seleccione</option>
                <option value="Si">Si</option>
                <option value="No">No</option>
                <option value="Parcialmente">Parcialmente</option>
            </select>
        </div>
    </div>
</div>

<script>
    document.getElementById("salario").addEventListener("input", function(e) {
        let valor = e.target.value;

        // quitar todo lo que no sea número
        valor = valor.replace(/\D/g, "");

        // formatear con puntos (formato colombiano)
        valor = new Intl.NumberFormat("es-CO").format(valor);

        // agregar $
        e.target.value = valor ? "$ " + valor : "";
    });
</script>