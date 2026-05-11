<div class="card form-card">
    <div class="form-card-header">
        <h1>Composición Familiar</h1>
    </div>
    <div class="form-grid">
        <!-- ESTADO CIVIL -->
        <div class="form-group">
            <label>Estado civil</label>
            <select name="estado_civil" class="form-control">
                <option value="">Seleccione</option>
                <option value="CASADO(A)">CASADO(A)</option>
                <option value="DIVORCIADO(A)">DIVORCIADO(A)</option>
                <option value="SEPARADO(A)">SEPARADO(A)</option>
                <option value="UNIÓN LIBRE">UNIÓN LIBRE</option>
                <option value="SOLTERO(A)">SOLTERO(A)</option>
                <option value="VIUDO(A)">VIUDO(A)</option>
            </select>
        </div>

        <!-- NÚCLEO FAMILIAR -->
        <div class="form-group">
            <label>Total personas de su núcleo familiar</label>
            <input type="number" name="nucleo_familiar_total" class="form-control">
        </div>

        <!-- DEPENDIENTES -->
        <div class="form-group">
            <label>Personas que dependen de usted</label>
            <select name="dependientes" id="dependientes_numero" class="form-control">
                <option value="" selected>Seleccione</option>
                <option value="0">0</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">MÁS DE 4</option>
            </select>
        </div>

        <!-- 👇 ESTE VA COMO CAMPO NORMAL -->
        <div class="form-group hidden full" id="wrap_dependientes_mas">
            <label>¿Cuántos dependientes?</label>
            <input type="number" name="dependientes_mas" class="form-control">
        </div>

        <!-- 👇 DETALLE BONITO -->
        <div class="form-group hidden full" id="wrap_dependientes_detalle">
            <label>Parentesco de los dependientes</label>
            <div id="dependientes_container" class="dependientes-grid"></div>
        </div>

        <!-- SOSTÉN ECONÓMICO -->
        <div class="form-group">
            <label>Principal sostén económico del hogar</label>
            <select name="sosten_economico" id="sosten_economico" class="form-control">
                <option value="">Seleccione</option>
                <option value="YO">YO</option>
                <option value="MI CÓNYUGE">MI CÓNYUGE</option>
                <option value="AMBOS">AMBOS</option>
                <option value="OTRO">OTRO</option>
            </select>

            <div class="hidden" id="wrap_sosten_otro">
                <input type="text" name="otro_sosten" class="form-control">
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

            // 👇 si está vacío
            if (cantidad === "") {
                wrapMas.classList.add("hidden");
                wrapDetalle.classList.add("hidden");
                container.innerHTML = "";
                return;
            }

            cantidad = parseInt(cantidad);

            // ocultar todo
            wrapMas.classList.add("hidden");
            wrapDetalle.classList.add("hidden");
            container.innerHTML = "";

            if (cantidad === 5) {
                wrapMas.classList.remove("hidden");
                return;
            }

            if (cantidad >= 1 && cantidad <= 4) {
                wrapDetalle.classList.remove("hidden");

                for (let i = 1; i <= cantidad; i++) {
                    container.innerHTML += `
                <input type="text" 
                name="dependientes_relacion[]" 
                class="form-control" 
                placeholder="Dependiente ${i}">
            `;
                }
            }
        }

        function actualizarSosten() {
            if (sostenSelect.value === "OTRO") {
                wrapSostenOtro.classList.remove("hidden");
            } else {
                wrapSostenOtro.classList.add("hidden");
                document.querySelector("input[name='otro_sosten']").value = "";
            }
        }

        dependientesSelect.addEventListener("change", actualizarDependientes);
        sostenSelect.addEventListener("change", actualizarSosten);

        actualizarDependientes();
        actualizarSosten();
    });
</script>