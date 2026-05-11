<?php
// 🔥 asegurar que $datos existe
$datos = $datos ?? [];

// 🔥 convertir string a array (seguro)
$jornadas = !empty($datos['jornadas_salud'])
    ? explode(", ", $datos['jornadas_salud'])
    : [];
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Estilos de Vida</h1>
    </div>

    <div class="form-grid">

        <!-- CHECKBOX -->
        <div class="form-group full">
            <label>¿Ha participado en actividades saludables?</label>

            <div class="checkbox-grid">

                <?php
                $opciones = [
                    "Vacunación",
                    "Capacitaciones",
                    "Salud oral",
                    "Salud visual",
                    "Exámenes médicos",
                    "Ninguno"
                ];

                foreach ($opciones as $op):
                    $checked = in_array($op, $jornadas) ? "checked" : "";
                ?>
                    <label class="servicio-card">
                        <input type="checkbox" name="jornadas_salud[]" value="<?= $op ?>" <?= $checked ?>>
                        <span><?= $op ?></span>
                    </label>
                <?php endforeach; ?>

            </div>
        </div>

        <!-- ALCOHOL -->
        <div class="form-group">
            <label>¿Consume bebidas alcohólicas?</label>
            <select name="alcohol_frecuencia">
                <option value="">Seleccione</option>

                <?php $val = $datos['alcohol_frecuencia'] ?? ''; ?>

                <option value="OCASIONALMENTE" <?= ($val == 'OCASIONALMENTE') ? 'selected' : '' ?>>OCASIONALMENTE</option>
                <option value="RECURRENTEMENTE" <?= ($val == 'RECURRENTEMENTE') ? 'selected' : '' ?>>RECURRENTEMENTE</option>
                <option value="RARA VEZ" <?= ($val == 'RARA VEZ') ? 'selected' : '' ?>>RARA VEZ</option>
                <option value="SOCIALMENTE" <?= ($val == 'SOCIALMENTE') ? 'selected' : '' ?>>SOCIALMENTE</option>
                <option value="NO CONSUME" <?= ($val == 'NO CONSUME') ? 'selected' : '' ?>>NO CONSUME</option>
            </select>
        </div>

        <!-- EJERCICIO -->
        <div class="form-group">
            <label>Ejercicio semanal</label>
            <select name="ejercicio_horas">
                <option value="">Seleccione</option>

                <?php $val = $datos['ejercicio_horas'] ?? ''; ?>

                <option value="1-2 HORAS" <?= ($val == '1-2 HORAS') ? 'selected' : '' ?>>1-2 HORAS</option>
                <option value="3 O MÁS HORAS" <?= ($val == '3 O MÁS HORAS') ? 'selected' : '' ?>>3 O MÁS HORAS</option>
                <option value="NO HACE EJERCICIO" <?= ($val == 'NO HACE EJERCICIO') ? 'selected' : '' ?>>NO HACE EJERCICIO</option>
            </select>
        </div>

        <!-- ACTIVIDAD -->
        <div class="form-group">
            <label>Actividad física preferida</label>
            <select name="actividad_fisica_preferida">
                <option value="">Seleccione</option>

                <?php $val = $datos['actividad_fisica_preferida'] ?? ''; ?>

                <option value="FUTBOL / BALONCESTO / VOLEIBOL" <?= ($val == 'FUTBOL / BALONCESTO / VOLEIBOL') ? 'selected' : '' ?>>FUTBOL / BALONCESTO / VOLEIBOL</option>
                <option value="CORRER / CICLISMO" <?= ($val == 'CORRER / CICLISMO') ? 'selected' : '' ?>>CORRER / CICLISMO</option>
                <option value="YOGA / PILATES / GIMNASIO" <?= ($val == 'YOGA / PILATES / GIMNASIO') ? 'selected' : '' ?>>YOGA / PILATES / GIMNASIO</option>
                <option value="SENDERISMO / CAMINATAS" <?= ($val == 'SENDERISMO / CAMINATAS') ? 'selected' : '' ?>>SENDERISMO / CAMINATAS</option>
                <option value="BAILE" <?= ($val == 'BAILE') ? 'selected' : '' ?>>BAILE</option>
                <option value="NINGUNA" <?= ($val == 'NINGUNA') ? 'selected' : '' ?>>NINGUNA</option>
            </select>
        </div>

        <!-- SUEÑO -->
        <div class="form-group">
            <label>Horas de sueño</label>
            <select name="horas_sueno">
                <option value="">Seleccione</option>

                <?php $val = $datos['horas_sueno'] ?? ''; ?>

                <option value="4 A 5 HORAS" <?= ($val == '4 A 5 HORAS') ? 'selected' : '' ?>>4 A 5 HORAS</option>
                <option value="6 A 7 HORAS" <?= ($val == '6 A 7 HORAS') ? 'selected' : '' ?>>6 A 7 HORAS</option>
                <option value="8 A 9 HORAS" <?= ($val == '8 A 9 HORAS') ? 'selected' : '' ?>>8 A 9 HORAS</option>
                <option value="10 O MÁS" <?= ($val == '10 O MÁS') ? 'selected' : '' ?>>10 O MÁS</option>
            </select>
        </div>

        <!-- TIEMPO LIBRE -->
        <div class="form-group">
            <label>Tiempo libre</label>
            <select name="tiempo_libre">
                <option value="">Seleccione</option>

                <?php $val = $datos['tiempo_libre'] ?? ''; ?>

                <option value="RECREACIÓN" <?= ($val == 'RECREACIÓN') ? 'selected' : '' ?>>RECREACIÓN</option>
                <option value="EDUCACIÓN" <?= ($val == 'EDUCACIÓN') ? 'selected' : '' ?>>EDUCACIÓN</option>
                <option value="DEPORTE" <?= ($val == 'DEPORTE') ? 'selected' : '' ?>>DEPORTE</option>
                <option value="LABORES DEL HOGAR" <?= ($val == 'LABORES DEL HOGAR') ? 'selected' : '' ?>>LABORES DEL HOGAR</option>
                <option value="DESCANSAR" <?= ($val == 'DESCANSAR') ? 'selected' : '' ?>>DESCANSAR</option>
                <option value="NINGUNA" <?= ($val == 'NINGUNA') ? 'selected' : '' ?>>NINGUNA</option>
            </select>
        </div>

    </div>
</div>