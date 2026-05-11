<?php
$lgbt = mysqli_query($conexion, "SELECT * FROM LGBT");
$grupos = mysqli_query($conexion, "SELECT * FROM GRUPO_ETNICO");
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Información Adicional</h1>
    </div>

    <div class="form-grid">

        <!-- LGBT -->
        <div class="form-group">
            <label>¿Pertenece a comunidad LGBT?</label>
            <select name="id_lgbt">
                <option value="">Seleccione</option>

                <?php while ($row = mysqli_fetch_assoc($lgbt)) { ?>
                    <option value="<?php echo $row['id_lgbt']; ?>"
                        <?php echo ($datos['id_lgbt'] == $row['id_lgbt']) ? 'selected' : ''; ?>>
                        <?php echo $row['que_lgbt']; ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <!-- GRUPO ETNICO -->
        <div class="form-group">
            <label>Grupo étnico</label>  
            <select name="id_grupo_etnico">
                <option value="">Seleccione</option>

                <?php while ($row = mysqli_fetch_assoc($grupos)) { ?>
                    <option value="<?php echo $row['id_grupo_etnico']; ?>"
                        <?php echo ($datos['id_grupo_etnico'] == $row['id_grupo_etnico']) ? 'selected' : ''; ?>>
                        <?php echo $row['que_grupo_etnico']; ?>
                    </option>
                <?php } ?>

            </select>
        </div>

    </div>
</div>