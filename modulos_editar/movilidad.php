<?php
$datos = $datos ?? [];

// 🔥 valor seguro
$medio = $datos['medio_transporte'] ?? '';
?>
<div class="card form-card">
    <div class="form-card-header">
        <h1>Movilidad</h1>
    </div>

    <div class="form-grid">

        <div class="form-group">
            <label>Medio de transporte</label>

            <select name="medio_transporte">
                <option value="">Seleccione</option>

                <option value="CAMINANDO" <?= ($medio == 'CAMINANDO') ? 'selected' : '' ?>>CAMINANDO</option>

                <option value="BICICLETA" <?= ($medio == 'BICICLETA') ? 'selected' : '' ?>>BICICLETA</option>

                <option value="PATINETA ELÉCTRICA" <?= ($medio == 'PATINETA ELÉCTRICA') ? 'selected' : '' ?>>PATINETA ELÉCTRICA</option>

                <option value="MOTO" <?= ($medio == 'MOTO') ? 'selected' : '' ?>>MOTO</option>

                <option value="CARRO" <?= ($medio == 'CARRO') ? 'selected' : '' ?>>CARRO</option>

                <option value="TRANSPORTE PÚBLICO" <?= ($medio == 'TRANSPORTE PÚBLICO') ? 'selected' : '' ?>>TRANSPORTE PÚBLICO</option>

            </select>

        </div>

    </div>
</div>