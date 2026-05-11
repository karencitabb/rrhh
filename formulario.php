<?php
require_once("conexion.php");
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Formulario Trabajador</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>

    <div class="header">
        <div class="header-inner">
            <div>
                <div class="header-title">Trabajadores (SST)</div>
                <div class="header-subtitle">Nuevo trabajador</div>
            </div>
            <div><a href="listar.php" class="btn primary">← Volver</a></div>
        </div>
    </div>
    <br>
    <div class="container">
        <form method="POST" action="guardar.php">

            <?php if (isset($_GET['success'])): ?>
                <div id="alerta" class="alert-success">
                    <h2> Datos guardados correctamente </h2>
                </div>
            <?php endif; ?>

            <?php include("secciones/trabajador.php"); ?>

            <br><br>

            <?php include("secciones/datos_personales.php"); ?>

            <br> <br>

            <?php include("secciones/datos_laborales.php"); ?>

            <br> <br>

            <?php include("secciones/informacion_adicional.php"); ?>

            <br> <br>

            <?php include("secciones/formacion_educativa.php"); ?>

            <br> <br>

            <?php include("secciones/vivienda.php"); ?>

            <br> <br>

            <?php include("secciones/composicion_familiar.php"); ?>

            <br> <br>

            <?php include("secciones/hijos.php"); ?>

            <br> <br>

            <?php include("secciones/discapacidad.php"); ?>

            <br> <br>

            <?php include("secciones/ingresos.php"); ?>

            <br> <br>

            <?php include("secciones/seguridad_social.php"); ?>

            <br> <br>

            <?php include("secciones/estilo_vida.php"); ?>

            <br> <br>

            <?php include("secciones/fumar.php"); ?>

            <br> <br>

            <?php include("secciones/salud.php"); ?>

            <br> <br>

            <?php include("secciones/alimentacion.php"); ?>

            <br> <br>

            <?php include("secciones/movilidad.php"); ?>

            <br> <br>

            <?php include("secciones/contacto_emergencia.php"); ?>

            <button type="submit" class="btn primary" id="btnGuardar">Guardar</button>
            <button type="submit" class="btn primary" id="btnCancelar">Cancelar</button>


        </form>
    </div>
    <script>
        setTimeout(() => {
            let alerta = document.getElementById("alerta");
            if (alerta) {
                alerta.classList.add("fade-out");
                setTimeout(() => alerta.remove(), 500);
            }
        }, 1000); // 1 segundos
    </script>
</body>

</html>