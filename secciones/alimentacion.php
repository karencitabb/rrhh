<div class="card form-card">
    <div class="form-card-header">
        <h1>Hábitos Alimentarios e Hidratación</h1>
    </div>
    <div class="form-grid">
        <div class="form-group">
            <label>Comidas al día</label>
            <select name="comidas_dia" class="form-control">
                <option value="">Seleccione</option>
                <option value="1">1</option>
                <option value="2-3">2 - 3</option>
                <option value="MAS DE 4">MAS DE 4</option>
            </select>
        </div>
        <div class="form-group">
            <label>Frecuencia consumo frutas y verduras</label>
            <select name="frecuencia_frut_verdur">
                <option value="">Seleccione</option>
                <option value="Diario">Diario</option>
                <option value="Varias veces por semana">Varias veces por semana</option>
                <option value="Pocas veces">Pocas veces</option>
                <option value="Nunca">Nunca</option>
            </select>
        </div>
        <div class="form-group">

            <label>¿Consume alimentos procesados?</label>
            <select name="consume_procesados">
                <option value="">Seleccione</option>
                <option value="Si">Sí</option>
                <option value="No">No</option>
            </select>
        </div>
        <div class="form-group" id="wrap_procesados">
            <label>Frecuencia de consumo de procesados</label>
            <select name="procesados_frecuencia" class="form-control">
                <option value="">Seleccione</option>
                <option value="Diario">Diario</option>
                <option value="Semanal">Semanal</option>
                <option value="Ocasional">Ocasional</option>
            </select>
        </div>
        <div class="form-group">
            <label>¿Cuánta agua bebe al día?</label>
            <input type="number" name="agua_dia" min="0">
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const consume = document.querySelector("select[name='consume_procesados']");
        const wrap = document.getElementById("wrap_procesados");

        function toggleProcesados() {

            if (consume.value === "Si") {

                wrap.style.display = "block";

            } else {

                wrap.style.display = "none";

                // limpiar selección
                wrap.querySelector("select").selectedIndex = 0;
            }
        }

        consume.addEventListener("change", toggleProcesados);

        // ejecutar al cargar
        toggleProcesados();
    });
</script>