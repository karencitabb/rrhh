<div class="card form-card">
    <div class="form-card-header">
        <h1>Formación Educativa</h1>
    </div>
    <!-- LEE Y ESCRIBE -->
    <div class="form-grid">
        <div class="form-group">
            <label>¿Sabe leer y escribir?</label>
            <select name="lee_escribe" class="form-control">
                <option value="">Seleccione</option>
                <option value="Si">Sí</option>
                <option value="No">No</option>
            </select>
        </div>

        <!-- NIVEL ACADEMICO -->
        <div class="form-group">
            <label>Nivel académico</label>
            <select name="nivel_academico" class="form-control">
                <option value="">Seleccione</option>
                <option value="Primaria">Primaria</option>
                <option value="Secundaria">Secundaria</option>
                <option value="Técnico">Técnico</option>
                <option value="Tecnólogo">Tecnólogo</option>
                <option value="Profesional">Profesional</option>
                <option value="Posgrado">Posgrado</option>
                <option value="Ninguno">Ninguno</option>
            </select>
        </div>

        <!-- ESTUDIOS -->
        <div class="form-group">
            <label>Estudios realizados</label>
            <select name="estudios" id="estudios" class="form-control">
                <option value="">Seleccione</option>
                <option value="NINGUNO">NINGUNO</option>
                <option value="SALUD">SALUD</option>
                <option value="INGENIERÍA">INGENIERÍA</option>
                <option value="TI">TI</option>
                <option value="ADMINISTRATIVAS">ADMINISTRATIVAS</option>
                <option value="SOCIALES">SOCIALES</option>
                <option value="EDUCACIÓN">EDUCACIÓN</option>
                <option value="ARTES">ARTES</option>
                <option value="AGRARIAS">AGRARIAS</option>
                <option value="OTRO">OTRO</option>
            </select>
        </div>

        <!-- OTROS -->
        <div class="form-group" id="grupo_otros_estudios" style="display:none;">
            <label>Otros estudios</label>
            <textarea name="otros_estudios" id="otros_estudios" class="form-control"></textarea>
        </div>
    </div>
</div>

<script>
    //estudios realizados 
    document.addEventListener("DOMContentLoaded", function() {

        const estudiosSelect = document.getElementById("estudios");
        const otrosDiv = document.getElementById("grupo_otros_estudios");

        function controlarOtrosEstudios() {

            if (estudiosSelect.value === "OTRO") {
                otrosDiv.style.display = "block";
            } else {
                otrosDiv.style.display = "none";
                document.getElementById("otros_estudios").value = "";
            }

        }

        estudiosSelect.addEventListener("change", controlarOtrosEstudios);

        // 👇 importante al cargar
        controlarOtrosEstudios();
    });
</script>