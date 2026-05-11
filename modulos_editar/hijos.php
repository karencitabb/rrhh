<?php

/** @var mysqli $conexion */
$datos = $datos ?? [];
$id = $id ?? 0;
?>
<div class="card form-card">
    <div class="form-card-header">
        <h1>Datos de Hijos</h1>
    </div>

    <?php
    $hijos = [];

    $res_hijos = mysqli_query($conexion, "SELECT * FROM HIJOS WHERE id_trabajador = $id");

    while ($row = mysqli_fetch_assoc($res_hijos)) {
        $hijos[] = $row;
    }

    $total_hijos = count($hijos);
    ?>

    <div class="form-grid">

        <!-- NÚMERO DE HIJOS -->
        <div class="form-group">
            <label>Número de hijos</label>
            <select name="numero_hijos" id="numero_hijos">
                <option value="">Seleccione</option>

                <?php for ($i = 0; $i <= 5; $i++): ?>
                    <option value="<?= $i ?>"
                        <?= ($total_hijos == $i) ? 'selected' : '' ?>>
                        <?= ($i == 5) ? 'MÁS DE 4' : $i ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <!-- MÁS DE 4 -->
        <div class="form-group <?= ($total_hijos > 4) ? '' : 'hidden' ?>" id="wrap_cantidad_hijos">
            <label>¿Cuántos hijos tiene?</label>
            <input type="number" id="cantidad_hijos" name="numero_hijos_mas" value="<?= $total_hijos ?>">
        </div>

        <!-- DETALLE -->
        <div class="form-group full <?= ($total_hijos > 0) ? '' : 'hidden' ?>" id="wrap_hijos_detalle">
            <label>Detalle de hijos</label>

            <div class="hijos-header">
                <span>Nombre</span>
                <span>Fecha nacimiento</span>
                <span>Edad</span>
            </div>

            <div id="hijos_container">

                <?php
                foreach ($hijos as $h) {
                    echo "
    <div class='hijo-row'>
        <input type='text' name='hijo_nombre[]' value='" . htmlspecialchars($h['nombre']) . "'>
        <input type='date' name='hijo_fecha[]' class='fecha_hijo' value='" . htmlspecialchars($h['fecha_nacimiento']) . "'>
        <input type='number' name='hijo_edad[]' class='edad_hijo' value='" . htmlspecialchars($h['edad']) . "' readonly>
    </div>
    ";
                }
                ?>

            </div>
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

            container.innerHTML = ""; // 🔥 limpia siempre

            for (let i = 1; i <= cantidad; i++) {
                container.innerHTML += `
        <div class="hijo-row">
            <input type="text" name="hijo_nombre[]" class="form-control" placeholder="Nombre hijo ${i}">
            <input type="date" name="hijo_fecha[]" class="form-control fecha_hijo">
            <input type="number" name="hijo_edad[]" class="form-control edad_hijo" readonly>
        </div>
        `;
            }

            activarCalculoEdad();
        }

        function actualizarHijos() {

            const valor = select.value;

            wrapCantidad.classList.add("hidden");
            wrapDetalle.classList.add("hidden");

            if (valor === "5") {
                wrapCantidad.classList.remove("hidden");
                return;
            }

            if (valor > 0) {
                wrapDetalle.classList.remove("hidden");

                // 🔥 SOLO CREAR SI NO HAY DATOS
                crearInputs(valor);
            }
        }

        select.addEventListener("change", actualizarHijos);

        document.getElementById("cantidad_hijos").addEventListener("input", function() {

            const cantidad = this.value;

            if (cantidad > 0) {
                wrapDetalle.classList.remove("hidden");
                crearInputs(cantidad);
            }
        });

        if (container.children.length === 0) {
            actualizarHijos();
        }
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

                const fila = this.closest(".hijo-row");
                const inputEdad = fila.querySelector(".edad_hijo");

                inputEdad.value = edad >= 0 ? edad : "";
            });
        });
    }
</script>