<div class="card form-card">
<div class="form-card-header">
        <h1>Consumo de Tabaco</h1>
    </div>

    <div class="form-grid">

        <!-- FILA 1 (ANCHO COMPLETO) -->
        <div class="form-group full">
            <label>¿Fuma usted actualmente productos de tabaco?</label>
            <select name="fuma_tabaco" class="form-control">
                <option value="">Seleccione</option>
                <option value="Diariamente">DIARIAMENTE</option>
                <option value="Ocasionalmente">OCASIONALMENTE</option>
                <option value="No fuma">NO FUMA</option>
            </select>
        </div>
        <div id="bloque_fumador">
            <!-- FILA 2 -->
            <div class="form-group">
                <label>¿Cuántos cigarrillos fuma al día?</label>
                <select name="cigarrillos_dia" class="form-control">
                    <option value="">Seleccione</option>
                    <option value="1 AL DIA">1 AL DIA</option>
                    <option value="2-5">2-5</option>
                    <option value="5-10">5-10</option>
                    <option value="11-20">11-20</option>
                    <option value="MAS DE 20">MAS DE 20</option>
                </select>
            </div>

            <div class="form-group">
                <label>¿Edad en la que empezó?</label>
                <select name="edad_inicio_fumar" id="edad_inicio" class="form-control">
                    <option value="">Seleccione</option>
                    <option value="MENOS DE 15">MENOS DE 15</option>
                    <option value="15-19">15-19</option>
                    <option value="20-24">20-24</option>
                    <option value="25 O MÁS">25 O MÁS</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tiempo fumando</label>
                <select name="tiempo_fumando" id="tiempo_fumando" class="form-control">
                    <option value="">Seleccione</option>
                    <option value="MENOS DE 1 AÑO">MENOS DE 1 AÑO</option>
                    <option value="1-5 AÑOS">1-5 AÑOS</option>
                    <option value="6-10 AÑOS">6-10 AÑOS</option>
                    <option value="MÁS DE 10 AÑOS">MÁS DE 10 AÑOS</option>
                </select>
            </div>

            <!-- FILA 3 -->
            <div class="form-group full">
                <label>¿Ha intentado dejar de fumar?</label>
                <select name="intento_dejar_fumar" class="form-control">
                    <option value="">Seleccione</option>
                    <option value="SI">si</option>
                    <option value="NO">no</option>
                </select>
            </div>

            <!-- FILA 4 -->
            <div class="form-group full">
                <label>Tipo de producto que consume</label>

                <div class="checkbox-grid">

                    <label class="servicio-card">
                        <input type="checkbox" name="tipo_producto_tabaco[]" value="Cigarrillos">
                        <span>Cigarrillos</span>
                    </label>

                    <label class="servicio-card">
                        <input type="checkbox" name="tipo_producto_tabaco[]" value="Vapeadores">
                        <span>Vapeadores</span>
                    </label>

                    <label class="servicio-card">
                        <input type="checkbox" name="tipo_producto_tabaco[]" value="Tabaco calentado">
                        <span>Tabaco calentado</span>
                    </label>

                    <label class="servicio-card">
                        <input type="checkbox" name="tipo_producto_tabaco[]" value="Otros">
                        <span>Otros</span>
                    </label>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const edadInicio = document.getElementById("edad_inicio");
        const tiempo = document.getElementById("tiempo_fumando");

        let edadActual = 21; // 👈 usa el valor real que ya tienes

        function calcularTiempo() {

            let inicio = edadInicio.value;
            let edadInicioNum = 0;

            if (inicio === "MENOS DE 15") edadInicioNum = 14;
            else if (inicio === "15-19") edadInicioNum = 17;
            else if (inicio === "20-24") edadInicioNum = 22;
            else if (inicio === "25 O MÁS") edadInicioNum = 26;
            else return;

            let años = edadActual - edadInicioNum;

            if (años < 1) {
                tiempo.selectedIndex = 1; // MENOS DE 1 AÑO
            } else if (años <= 5) {
                tiempo.selectedIndex = 2; // 1-5
            } else if (años <= 10) {
                tiempo.selectedIndex = 3; // 6-10
            } else {
                tiempo.selectedIndex = 4; // MÁS DE 10
            }
        }

        edadInicio.addEventListener("change", calcularTiempo);
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const fuma = document.querySelector("select[name='fuma_tabaco']");
        const bloque = document.getElementById("bloque_fumador");

        function toggleFumador() {

            if (fuma.value === "No fuma") {

                // ❌ ocultar todo
                bloque.style.display = "none";

                // 🧹 limpiar selects
                bloque.querySelectorAll("select").forEach(s => s.selectedIndex = 0);

                // 🧹 limpiar checkboxes
                bloque.querySelectorAll("input[type='checkbox']").forEach(c => c.checked = false);

            } else if (fuma.value === "Diariamente" || fuma.value === "Ocasionalmente") {

                // ✅ mostrar
                bloque.style.display = "contents"; // importante por tu grid

            } else {

                bloque.style.display = "none";
            }
        }

        fuma.addEventListener("change", toggleFumador);

        // ejecutar al cargar
        toggleFumador();
    });
</script>