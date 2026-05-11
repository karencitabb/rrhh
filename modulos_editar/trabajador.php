<?php

/** @var mysqli $conexion */
$tipos_doc = mysqli_query($conexion, "SELECT * FROM tipo_documento");
$generos = mysqli_query($conexion, "SELECT * FROM genero");
?>

<div class="card form-card">
    <div class="form-card-header">
        <h1>Datos Básicos</h1>
    </div>

    <div class="form-grid">

        <!-- Tipo Documento -->
        <div class="form-group"> 
            <label>Tipo Documento</label>
            <select name="id_tipo_documento" required>
                <option value="">Seleccione</option>

                <?php while ($row = mysqli_fetch_assoc($tipos_doc)) { ?>
                    <option value="<?= $row['id_tipo_documento']; ?>"
                        <?= (($datos['id_tipo_documento'] ?? '') == $row['id_tipo_documento']) ? 'selected' : ''; ?>>
                        <?= $row['nombre_tipo_doc']; ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <!-- Documento -->
        <div class="form-group">
            <label>Documento</label>
            <input type="text" name="documento" id="documento"
                value="<?= $datos['documento'] ?? '' ?>" required>
        </div>

        <!-- Apellidos -->
        <div class="form-group">
            <label>Apellidos</label>
            <input type="text" name="apellido"
                value="<?= $datos['apellido'] ?? '' ?>" required>
        </div>

        <!-- Nombres -->
        <div class="form-group">
            <label>Nombres</label>
            <input type="text" name="nombre"
                value="<?= $datos['nombre'] ?? '' ?>" required>
        </div>

        <!-- Género -->
        <div class="form-group">
            <label>Género</label>
            <select name="id_genero" required>
                <option value="">Seleccione</option>

                <?php while ($row = mysqli_fetch_assoc($generos)) { ?>
                    <option value="<?= $row['id_genero']; ?>"
                        <?= (($datos['id_genero'] ?? '') == $row['id_genero']) ? 'selected' : ''; ?>>
                        <?= $row['nombre_genero']; ?>
                    </option>
                <?php } ?>

            </select>
        </div>

    </div>
</div>