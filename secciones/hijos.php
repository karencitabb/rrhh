    <div class="card form-card">
        <div class="form-card-header">
            <h1>Datos de Hijos</h1>
        </div>

        <div class="form-grid">

            <!-- NÚMERO DE HIJOS -->
            <div class="form-group">
                <label>Número de hijos</label>
                <select name="numero_hijos" id="numero_hijos" class="form-control">
                    <option value="">Seleccione</option>
                    <option value="0">0</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">MÁS DE 4</option>
                </select>
            </div>

            <!-- MÁS DE 4 -->
            <div class="form-group hidden" id="wrap_cantidad_hijos">
                <label>¿Cuántos hijos tiene?</label>
                <input type="number" id="cantidad_hijos" name="numero_hijos_mas" class="form-control">
            </div>

            <!-- DETALLE HIJOS -->
            <div class="form-group full hidden" id="wrap_hijos_detalle">
                <label>Detalle de hijos</label>

                <div class="hijos-header">
                    <span>Nombre completo</span>
                    <span>Fecha nacimiento</span>
                    <span>Edad</span>
                </div>

                <div id="hijos_container"></div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const select = document.getElementById("numero_hijos");
            const wrapCantidad = document.getElementById("wrap_cantidad_hijos");
            const wrapDetalle = document.getElementById("wrap_hijos_detalle");
            const container = document.getElementById("hijos_container");

            function crearInputs(cantidad) {
                container.innerHTML = "";

                for (let i = 1; i <= cantidad; i++) {
                    container.innerHTML += `
            <div class="hijo-row">
                <input type="text" name="hijo_nombre[]" class="form-control" placeholder="Nombre hijo ${i}">
                <input type="date" name="hijo_fecha[]" class="form-control fecha_hijo">
                <input type="number" name="hijo_edad[]" class="form-control edad_hijo" placeholder="Edad" readonly>
            </div>
        `;
                }

                // 🔥 activar cálculo después de crear inputs
                activarCalculoEdad();
            }

            function actualizarHijos() {
                const valor = select.value;

                wrapCantidad.classList.add("hidden");
                wrapDetalle.classList.add("hidden");
                container.innerHTML = "";

                if (valor === "5") {
                    wrapCantidad.classList.remove("hidden");
                    return;
                }

                if (valor > 0) {
                    wrapDetalle.classList.remove("hidden");
                    crearInputs(valor);
                }
            }

            // cuando cambia el select
            select.addEventListener("change", actualizarHijos);

            // cuando escriben cantidad manual
            document.getElementById("cantidad_hijos").addEventListener("input", function() {
                const cantidad = this.value;

                if (cantidad > 0) {
                    wrapDetalle.classList.remove("hidden");
                    crearInputs(cantidad);
                }
            });

            actualizarHijos();
        });
    </script>

    <script>
        function activarCalculoEdad() {

            const fechas = document.querySelectorAll(".fecha_hijo");

            fechas.forEach((inputFecha) => {

                inputFecha.addEventListener("change", function() {

                    const fechaNacimiento = new Date(this.value);
                    const hoy = new Date();

                    let edad = hoy.getFullYear() - fechaNacimiento.getFullYear();

                    const mes = hoy.getMonth() - fechaNacimiento.getMonth();

                    if (mes < 0 || (mes === 0 && hoy.getDate() < fechaNacimiento.getDate())) {
                        edad--;
                    }

                    // 🔥 buscar el input de edad en la misma fila
                    const fila = this.closest(".hijo-row");
                    const inputEdad = fila.querySelector(".edad_hijo");

                    inputEdad.value = edad >= 0 ? edad : "";
                });

            });
        }
    </script>