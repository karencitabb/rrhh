<div class="card form-card">
    <div class="form-card-header">
        <h1>Datos de Vivienda</h1>
    </div>

    <div class="form-grid">

        <!-- DIRECCIÓN -->
        <div class="form-group">
            <label>Dirección</label>
            <input type="text" name="direccion" value="<?= $datos['direccion'] ?>">
        </div>

        <!-- BARRIO -->
        <div class="form-group">
            <label>Barrio</label>
            <input type="text" name="barrio" value="<?= $datos['barrio'] ?>">
        </div>

        <!-- CIUDAD -->
        <div class="form-group">
            <label>Ciudad</label>
            <input type="text" name="ciudad" value="<?= $datos['ciudad'] ?>">
        </div>

        <!-- TIPO VIVIENDA -->
        <div class="form-group">
            <label>Tipo de vivienda</label>
            <select name="tipo_vivienda">
                <option value="">Seleccione</option>
                <option value="CASA" <?= ($datos['tipo_vivienda'] == 'CASA') ? 'selected' : '' ?>>CASA</option>
                <option value="APARTAMENTO" <?= ($datos['tipo_vivienda'] == 'APARTAMENTO') ? 'selected' : '' ?>>APARTAMENTO</option>
                <option value="FINCA/CHALET" <?= ($datos['tipo_vivienda'] == 'FINCA/CHALET') ? 'selected' : '' ?>>FINCA/CHALET</option>
                <option value="CUARTO/HABITACIÓN" <?= ($datos['tipo_vivienda'] == 'CUARTO/HABITACIÓN') ? 'selected' : '' ?>>CUARTO/HABITACIÓN</option>
            </select>
        </div>

        <!-- CONDICIÓN -->
        <div class="form-group">
            <label>Condición de la vivienda</label>
            <select name="condicion_vivienda">
                <option value="">Seleccione</option>
                <option value="PROPIA(PAGADA)" <?= ($datos['condicion_vivienda'] == 'PROPIA(PAGADA)') ? 'selected' : '' ?>>PROPIA(PAGADA)</option>
                <option value="PROPIA(PAGANDO/HIPOTECA)" <?= ($datos['condicion_vivienda'] == 'PROPIA(PAGANDO/HIPOTECA)') ? 'selected' : '' ?>>PROPIA(PAGANDO/HIPOTECA)</option>
                <option value="ARRIENDO/ALQUILER" <?= ($datos['condicion_vivienda'] == 'ARRIENDO/ALQUILER') ? 'selected' : '' ?>>ARRIENDO/ALQUILER</option>
                <option value="FAMILIAR/CEDIDA" <?= ($datos['condicion_vivienda'] == 'FAMILIAR/CEDIDA') ? 'selected' : '' ?>>FAMILIAR/CEDIDA</option>
                <option value="TOMA/POSESIÓN" <?= ($datos['condicion_vivienda'] == 'TOMA/POSESIÓN') ? 'selected' : '' ?>>TOMA/POSESIÓN</option>
            </select>
        </div>

        <!-- ESTRATO -->
        <div class="form-group">
            <label>Estrato</label>
            <select name="estrato">
                <option value="">Seleccione</option>
                <option value="1" <?= ($datos['estrato'] == '1') ? 'selected' : '' ?>>1</option>
                <option value="2" <?= ($datos['estrato'] == '2') ? 'selected' : '' ?>>2</option>
                <option value="3" <?= ($datos['estrato'] == '3') ? 'selected' : '' ?>>3</option>
                <option value="4" <?= ($datos['estrato'] == '4') ? 'selected' : '' ?>>4</option>
                <option value="5" <?= ($datos['estrato'] == '5') ? 'selected' : '' ?>>5</option>
                <option value="6" <?= ($datos['estrato'] == '6') ? 'selected' : '' ?>>6</option>
                <option value="FINCA O VEREDA" <?= ($datos['estrato'] == 'FINCA O VEREDA') ? 'selected' : '' ?>>FINCA O VEREDA</option>
                <option value="NO REPORTA" <?= ($datos['estrato'] == 'NO REPORTA') ? 'selected' : '' ?>>NO REPORTA</option>
            </select>
        </div>

        <!-- SERVICIOS -->
        <div class="form-group full">
            <label>¿Servicios básicos?</label>

            <?php
            $servicios_guardados = explode(", ", $datos['servicios'] ?? "");
            ?>

            <div class="servicios-grid">

                <label class="servicio-card">
                    <input type="checkbox" name="servicio_vivienda[]" value="Agua potable"
                        <?= in_array("Agua potable", $servicios_guardados) ? 'checked' : '' ?>>
                    <span>Agua potable</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="servicio_vivienda[]" value="Energía eléctrica"
                        <?= in_array("Energía eléctrica", $servicios_guardados) ? 'checked' : '' ?>>
                    <span>Energía eléctrica</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="servicio_vivienda[]" value="Gas natural"
                        <?= in_array("Gas natural", $servicios_guardados) ? 'checked' : '' ?>>
                    <span>Gas natural</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="servicio_vivienda[]" value="Alcantarillado"
                        <?= in_array("Alcantarillado", $servicios_guardados) ? 'checked' : '' ?>>
                    <span>Alcantarillado</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="servicio_vivienda[]" value="Internet en casa"
                        <?= in_array("Internet en casa", $servicios_guardados) ? 'checked' : '' ?>>
                    <span>Internet en casa</span>
                </label>

            </div>
        </div>

    </div>
</div>