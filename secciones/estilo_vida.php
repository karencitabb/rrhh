<div class="card form-card">
    <div class="form-card-header">
        <h1>Estilos de Vida</h1>
    </div>

    <div class="form-grid">

        <!-- ACTIVIDADES SALUDABLES -->
        <div class="form-group full">
            <label>¿Ha participado en actividades saludables?</label>

            <div class="checkbox-grid">

                <label class="servicio-card">
                    <input type="checkbox" name="jornadas_salud[]" value="Vacunación">
                    <span>Vacunación</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="jornadas_salud[]" value="Capacitaciones">
                    <span>Capacitaciones</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="jornadas_salud[]" value="Salud oral">
                    <span>Jornadas de Salud oral</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="jornadas_salud[]" value="Salud visual">
                    <span>Jornadas de Salud visual</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="jornadas_salud[]" value="Exámenes médicos">
                    <span>Exámenes médicos ocupacionales</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="jornadas_salud[]" value="Ninguno">
                    <span>Ninguno</span>
                </label>

            </div>
        </div>

        <!-- FILA 1 -->
        <div class="form-group">
            <label>¿Consume bebidas alcohólicas?</label>
            <select name="alcohol_frecuencia" class="form-control">
                <option value="">Seleccione</option>
                <option value="OCASIONALMENTE">OCASIONALMENTE</option>
                <option value="RECURRENTEMENTE">RECURRENTEMENTE</option>
                <option value="RARA VEZ">RARA VEZ</option>
                <option value="SOCIALMENTE">SOCIALMENTE</option>
                <option value="NO CONSUME">NO CONSUME</option>
            </select>
        </div>

        <div class="form-group">
            <label>Ejercicio semanal</label>
            <select name="ejercicio_horas" class="form-control">
                <option value="">Seleccione</option>
                <option value="1-2 HORAS">1-2 HORAS</option>
                <option value="3 O MÁS HORAS">3 O MÁS HORAS</option>
                <option value="NO HACE EJERCICIO">NO HACE EJERCICIO</option>
            </select>
        </div>

        <div class="form-group">
            <label>Actividad física preferida</label>
            <select name="actividad_fisica_preferida" id="actividad" class="form-control">
                <option value="">Seleccione</option>
                <option value="FUTBOL / BALONCESTO / VOLEIBOL">FUTBOL / BALONCESTO / VOLEIBOL</option>
                <option value="CORRER / CICLISMO">CORRER / CICLISMO</option>
                <option value="YOGA / PILATES / GIMNASIO">YOGA / PILATES / GIMNASIO</option>
                <option value="SENDERISMO / CAMINATAS">SENDERISMO / CAMINATAS</option>
                <option value="BAILE">BAILE</option>
                <option value="NINGUNA">NINGUNA</option>
            </select>
        </div>

        <!-- FILA 2 -->
        <div class="form-group">
            <label>Horas de sueño</label>
            <select name="horas_sueno" class="form-control">
                <option value="">Seleccione</option>
                <option value="4 A 5 HORAS">4 A 5 HORAS</option>
                <option value="6 A 7 HORAS">6 A 7 HORAS</option>
                <option value="8 A 9 HORAS">8 A 9 HORAS</option>
                <option value="10 O MÁS">10 O MÁS</option>
            </select>
        </div>

        <div class="form-group">
            <label>¿Que hace en su tiempo libre?</label>
            <select name="tiempo_libre" class="form-control">
                <option value="">Seleccione</option>
                <option value="RECREACIÓN">RECREACIÓN</option>
                <option value="EDUCACIÓN">EDUCACIÓN</option>
                <option value="DEPORTE">DEPORTE</option>
                <option value="LABORES DEL HOGAR">LABORES DEL HOGAR</option>
                <option value="DESCANSAR">DESCANSAR</option>
                <option value="NINGUNA">NINGUNA</option>
            </select>
        </div>

    </div>
</div>

<script>
    function toggleOtro() {
        const actividad = document.getElementById("actividad").value;
        const div = document.getElementById("otro_div");

        if (actividad === "Otro") {
            div.style.display = "block";
        } else {
            div.style.display = "none";
        }
    }
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const checks = document.querySelectorAll("input[name='jornadas_salud[]']");

        checks.forEach(chk => {
            chk.addEventListener("change", function() {

                // Si selecciona "Ninguno"
                if (this.value === "Ninguno" && this.checked) {
                    checks.forEach(c => {
                        if (c.value !== "Ninguno") {
                            c.checked = false;
                        }
                    });
                }

                // Si selecciona otro diferente a "Ninguno"
                if (this.value !== "Ninguno" && this.checked) {
                    checks.forEach(c => {
                        if (c.value === "Ninguno") {
                            c.checked = false;
                        }
                    });
                }

            });
        });

    });
</script>