<?php
$mostrarParentesco = (($datos['eps_beneficiarios'] ?? '') == 'Si') ? 'block' : 'none';
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Seguridad Social</h1>
    </div>

    <div class="form-grid">

        <!-- TIPO AFILIACIÓN -->
        <div class="form-group">
            <label>Tipo de afiliación (EPS)</label>
            <select name="tipo_afiliacion">
                <option value="">Seleccione</option>

                <option value="Contributivo" <?= (($datos['tipo_afiliacion'] ?? '') == 'Contributivo') ? 'selected' : '' ?>>
                    CONTRIBUTIVO
                </option>

                <option value="Subsidiado" <?= (($datos['tipo_afiliacion'] ?? '') == 'Subsidiado') ? 'selected' : '' ?>>
                    SUBSIDIADO
                </option>

                <option value="No afiliado" <?= (($datos['tipo_afiliacion'] ?? '') == 'No afiliado') ? 'selected' : '' ?>>
                    NO AFILIADO
                </option>
            </select>
        </div>

        <!-- EPS -->
        <div class="form-group">
            <label>EPS</label>
            <input type="text" name="eps_nombre"
                value="<?= $datos['eps_nombre'] ?? '' ?>">
        </div>

        <!-- AFP -->
        <div class="form-group">
            <label>AFP</label>
            <input type="text" name="afp_nombre"
                value="<?= $datos['afp_nombre'] ?? '' ?>">
        </div>

        <!-- BENEFICIARIOS -->
        <div class="form-group">
            <label>¿Tiene beneficiarios en EPS?</label>
            <select name="eps_beneficiarios" id="eps_benef">
                <option value="">Seleccione</option>

                <option value="Si" <?= (($datos['eps_beneficiarios'] ?? '') == 'Si') ? 'selected' : '' ?>>SI</option>
                <option value="No" <?= (($datos['eps_beneficiarios'] ?? '') == 'No') ? 'selected' : '' ?>>NO</option>
                <option value="No Sabe" <?= (($datos['eps_beneficiarios'] ?? '') == 'No Sabe') ? 'selected' : '' ?>>
                    NO SABE
                </option>
            </select>
        </div>

        <!-- PARENTESCO -->
        <div class="form-group" id="wrap_parentesco" style="display: <?= $mostrarParentesco ?>;">
            <label>Relación de beneficiarios</label>
            <input type="text" name="parentesco_benef" id="parentesco_input"
                value="<?= $datos['parentesco_benef'] ?? '' ?>">
        </div>

        <!-- ARL -->
        <div class="form-group">
            <label>ARL</label>
            <input type="text" name="arl_nombre"
                value="<?= $datos['arl_nombre'] ?? '' ?>">
        </div>

    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const select = document.getElementById("eps_benef");
        const input = document.getElementById("parentesco_input");
        const wrap = document.getElementById("wrap_parentesco");

        function toggle() {
            if (select.value === "Si") {
                wrap.style.display = "block";
            } else {
                wrap.style.display = "none";
                input.value = "";
            }
        }

        select.addEventListener("change", toggle);
        toggle(); // 🔥 editar
    });
</script>