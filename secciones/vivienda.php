<div class="card form-card">
    <div class="form-card-header">
        <h1>Datos de Vivienda</h1>
    </div>

    <div class="form-grid">

        <div class="form-group">
            <label>Dirección</label>
            <input type="text" name="direccion" class="form-control">
        </div>

        <div class="form-group">
            <label>Barrio</label>
            <input type="text" name="barrio" class="form-control">
        </div>

        <div class="form-group">
            <label>Ciudad</label>
            <input type="text" name="ciudad" class="form-control">
        </div>

        <!-- TIPO DE VIVIENDA -->
        <div class="form-group">
            <label>Tipo de vivienda</label>
            <select name="tipo_vivienda" class="form-control">
                <option value="">Seleccione</option>
                <option value="CASA">CASA</option>
                <option value="APARTAMENTO">APARTAMENTO</option>
                <option value="FINCA/CHALET">FINCA/CHALET</option>
                <option value="CUARTO/HABITACIÓN">CUARTO/HABITACIÓN</option>
            </select>
        </div>

        <!-- CONDICIÓN OCUPACIÓN -->
        <div class="form-group">
            <label>Condición de la vivienda que ocupa</label>
            <select name="condicion_vivienda" class="form-control">
                <option value="">Seleccione</option>
                <option value="PROPIA(PAGADA)">PROPIA(PAGADA)</option>
                <option value="PROPIA(PAGANDO/HIPOTECA)">PROPIA(PAGANDO/HIPOTECA)</option>
                <option value="ARRIENDO/ALQUILER">ARRIENDO/ALQUILER</option>
                <option value="FAMILIAR/CEDIDA">FAMILIAR/CEDIDA</option>
                <option value="TOMA/POSESIÓN">TOMA/POSESIÓN</option>
            </select>
        </div>

        <!-- ESTRATO -->
        <div class="form-group">
            <label>Estrato</label>
            <select name="estrato" class="form-control">
                <option value="">Seleccione</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
                <option value="6">6</option>
                <option value="FINCA O VEREDA">FINCA O VEREDA</option>
                <option value="NO REPORTA">NO REPORTA</option>
            </select>
        </div>

        <!-- SERVICIOS -->

        <!-- CHECKBOX -->
        <div class="form-group full">
            <label>¿Con qué servicios básicos cuenta su vivienda?</label>

            <div class="servicios-grid">

                <label class="servicio-card">
                    <input type="checkbox" name="servicio_vivienda[]" value="Agua potable">
                    <span>Agua potable</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="servicio_vivienda[]" value="Energía eléctrica">
                    <span>Energía eléctrica</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="servicio_vivienda[]" value="Gas natural">
                    <span>Gas natural</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="servicio_vivienda[]" value="Alcantarillado">
                    <span>Alcantarillado</span>
                </label>

                <label class="servicio-card">
                    <input type="checkbox" name="servicio_vivienda[]" value="Internet en casa">
                    <span>Internet en casa</span>
                </label>

            </div>
        </div>

    </div>
</div>