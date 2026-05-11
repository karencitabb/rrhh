<div class="card form-card">
    <div class="form-card-header">
        <h1>Seguridad Social</h1>
    </div>

    <div class="form-grid">

        <!-- FILA 1 -->
        <div class="form-group">
            <label>Tipo de afiliación (EPS)</label>
            <select name="tipo_afiliacion" class="form-control">
                <option value="">Seleccione</option>
                <option value="Contributivo">CONTRIBUTIVO</option>
                <option value="Subsidiado">SUBSIDIADO</option>
                <option value="No afiliado">NO AFILIADO</option>
            </select>
        </div>

        <div class="form-group">
            <label>EPS</label>
            <input type="text" name="eps_nombre" class="form-control">
        </div>

        <div class="form-group">
            <label>AFP</label>
            <input type="text" name="afp_nombre" class="form-control">
        </div>

        <!-- FILA 2 -->
        <div class="form-group">
            <label>¿Tiene beneficiarios en EPS?</label>
            <select name="eps_beneficiarios" id="eps_benef" class="form-control">
                <option value="">Seleccione</option>
                <option value="Si">SI</option>
                <option value="No">NO</option>
                <option value="No Sabe">NO SABE</option>
            </select>
        </div>

        <div class="form-group" id="wrap_parentesco">
            <label>Relación de beneficiarios</label>
            <input type="text" name="parentesco_benef" id="parentesco_input" class="form-control">
        </div>

        <div class="form-group">
            <label>ARL</label>
            <input type="text" name="arl_nombre" class="form-control">
        </div>

    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const select = document.getElementById("eps_benef");
        const input = document.getElementById("parentesco_input");
        const wrap = document.getElementById("wrap_parentesco");

        function toggle() {
            if (select.value === "Si") {
                wrap.style.display = "block";
            } else {
                wrap.style.display = "none";
                input.value = "";
            }
        }

        select.addEventListener("change", toggle);
        toggle();
    });
</script>