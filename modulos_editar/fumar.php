<?php
// 🔥 asegurar que $datos existe
$datos = $datos ?? [];

$edad_trabajador = 0;

if (!empty($datos['fecha_nacimiento'])) {
    $fecha_nac = new DateTime($datos['fecha_nacimiento']);
    $hoy = new DateTime();
    $edad_trabajador = $hoy->diff($fecha_nac)->y;
}

// 🔥 convertir edad inicio (texto → número)
$edad_inicio_txt = $datos['edad_inicio_fumar'] ?? '';

$edad_inicio_num = 0;

switch ($edad_inicio_txt) {
    case "MENOS DE 15":
        $edad_inicio_num = 14;
        break;
    case "15-19":
        $edad_inicio_num = 17;
        break;
    case "20-24":
        $edad_inicio_num = 22;
        break;
    case "25 O MÁS":
        $edad_inicio_num = 25;
        break;
}

// 🔥 calcular tiempo fumando
$tiempo_calculado = $edad_trabajador - $edad_inicio_num;

// 🔥 convertir a rango
$tiempo_auto = '';

if ($tiempo_calculado > 0) {
    if ($tiempo_calculado < 1) {
        $tiempo_auto = "MENOS DE 1 AÑO";
    } elseif ($tiempo_calculado <= 5) {
        $tiempo_auto = "1-5 AÑOS";
    } elseif ($tiempo_calculado <= 10) {
        $tiempo_auto = "6-10 AÑOS";
    } else {
        $tiempo_auto = "MÁS DE 10 AÑOS";
    }
}

// 🔥 checkbox → array seguro
$tipos_tabaco = !empty($datos['tipo_producto_tabaco'])
    ? explode(", ", $datos['tipo_producto_tabaco'])
    : [];

// 🔥 valores seguros
$fuma = $datos['fuma_tabaco'] ?? '';
$cig = $datos['cigarrillos_dia'] ?? '';
$edad = $datos['edad_inicio_fumar'] ?? '';
$tiempo = !empty($datos['tiempo_fumando'])
    ? $datos['tiempo_fumando']
    : $tiempo_auto;
$intento = $datos['intento_dejar_fumar'] ?? '';
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Consumo de Tabaco</h1>
    </div>

    <div class="form-grid">

        <!-- FUMA -->
        <div class="form-group full">
            <label>¿Fuma usted actualmente productos de tabaco?</label>
            <select name="fuma_tabaco" id="fuma_tabaco">
                <option value="">Seleccione</option>

                <option value="Diariamente" <?= ($fuma == 'Diariamente') ? 'selected' : '' ?>>DIARIAMENTE</option>
                <option value="Ocasionalmente" <?= ($fuma == 'Ocasionalmente') ? 'selected' : '' ?>>OCASIONALMENTE</option>
                <option value="No fuma" <?= ($fuma == 'No fuma') ? 'selected' : '' ?>>NO FUMA</option>
            </select>
        </div>

        <!-- BLOQUE -->
        <div id="bloque_fumador"
            style="<?= ($fuma == 'No fuma' || $fuma == '') ? 'display:none;' : 'display:contents;' ?>">

            <!-- CIGARRILLOS -->
            <div class="form-group">
                <label>¿Cuántos cigarrillos fuma al día?</label>
                <select name="cigarrillos_dia">
                    <option value="">Seleccione</option>

                    <option value="1 AL DIA" <?= ($cig == '1 AL DIA') ? 'selected' : '' ?>>1 AL DIA</option>
                    <option value="2-5" <?= ($cig == '2-5') ? 'selected' : '' ?>>2-5</option>
                    <option value="5-10" <?= ($cig == '5-10') ? 'selected' : '' ?>>5-10</option>
                    <option value="11-20" <?= ($cig == '11-20') ? 'selected' : '' ?>>11-20</option>
                    <option value="MAS DE 20" <?= ($cig == 'MAS DE 20') ? 'selected' : '' ?>>MAS DE 20</option>
                </select>
            </div>

            <!-- EDAD INICIO -->
            <div class="form-group">
                <label>¿Edad en la que empezó?</label>
                <select name="edad_inicio_fumar" id="edad_inicio_fumar">
                    <option value="">Seleccione</option>

                    <option value="MENOS DE 15" <?= ($edad == 'MENOS DE 15') ? 'selected' : '' ?>>MENOS DE 15</option>
                    <option value="15-19" <?= ($edad == '15-19') ? 'selected' : '' ?>>15-19</option>
                    <option value="20-24" <?= ($edad == '20-24') ? 'selected' : '' ?>>20-24</option>
                    <option value="25 O MÁS" <?= ($edad == '25 O MÁS') ? 'selected' : '' ?>>25 O MÁS</option>
                </select>
            </div>

            <!-- TIEMPO -->
            <div class="form-group">
                <label>Tiempo fumando</label>
                <select name="tiempo_fumando">
                    <option value="">Seleccione</option>

                    <option value="MENOS DE 1 AÑO" <?= ($tiempo == 'MENOS DE 1 AÑO') ? 'selected' : '' ?>>MENOS DE 1 AÑO</option>
                    <option value="1-5 AÑOS" <?= ($tiempo == '1-5 AÑOS') ? 'selected' : '' ?>>1-5 AÑOS</option>
                    <option value="6-10 AÑOS" <?= ($tiempo == '6-10 AÑOS') ? 'selected' : '' ?>>6-10 AÑOS</option>
                    <option value="MÁS DE 10 AÑOS" <?= ($tiempo == 'MÁS DE 10 AÑOS') ? 'selected' : '' ?>>MÁS DE 10 AÑOS</option>
                </select>
            </div>

            <!-- INTENTO -->
            <div class="form-group full">
                <label>¿Ha intentado dejar de fumar?</label>
                <select name="intento_dejar_fumar">
                    <option value="">Seleccione</option>

                    <option value="SI" <?= ($intento == 'SI') ? 'selected' : '' ?>>SI</option>
                    <option value="NO" <?= ($intento == 'NO') ? 'selected' : '' ?>>NO</option>
                </select>
            </div>

            <!-- CHECKBOX -->
            <div class="form-group full">
                <label>Tipo de producto que consume</label>

                <div class="checkbox-grid">

                    <?php
                    $opciones = ["Cigarrillos", "Vapeadores", "Tabaco calentado", "Otros"];

                    foreach ($opciones as $op):
                        $checked = in_array($op, $tipos_tabaco) ? "checked" : "";
                    ?>
                        <label class="servicio-card">
                            <input type="checkbox" name="tipo_producto_tabaco[]" value="<?= $op ?>" <?= $checked ?>>
                            <span><?= $op ?></span>
                        </label>
                    <?php endforeach; ?>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const fuma = document.getElementById("fuma_tabaco");
        const bloque = document.getElementById("bloque_fumador");
        const edadInicio = document.getElementById("edad_inicio_fumar");
        const tiempoSelect = document.querySelector("[name='tiempo_fumando']");
        const edadTrabajador = <?= $edad_trabajador ?>;

        function toggleFumador() {
            if (fuma.value === "No fuma" || fuma.value === "") {
                bloque.style.display = "none";
            } else {
                bloque.style.display = "contents";
            }
        }

        function calcularTiempo() {

            let valor = edadInicio.value;
            let edad = 0;

            if (valor === "MENOS DE 15") edad = 14;
            if (valor === "15-19") edad = 17;
            if (valor === "20-24") edad = 22;
            if (valor === "25 O MÁS") edad = 25;

            let tiempo = edadTrabajador - edad;

            let resultado = "";

            if (tiempo < 1) resultado = "MENOS DE 1 AÑO";
            else if (tiempo <= 5) resultado = "1-5 AÑOS";
            else if (tiempo <= 10) resultado = "6-10 AÑOS";
            else resultado = "MÁS DE 10 AÑOS";

            tiempoSelect.value = resultado;
        }

        fuma.addEventListener("change", toggleFumador);
        edadInicio.addEventListener("change", calcularTiempo);

        toggleFumador();

        // 🔥 ESTA LÍNEA ERA LA QUE TE FALTABA
        calcularTiempo();
    });
</script>