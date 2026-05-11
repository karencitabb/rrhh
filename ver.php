<?php
require_once("conexion.php");

function mayus($texto)
{
    return !empty($texto) ? mb_strtoupper($texto, 'UTF-8') : '-';
}
// 🔹 validar id
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT 
    t.id_trabajador,
    t.documento,
    t.nombre,
    t.apellido,

    td.nombre_tipo_doc AS tipo_documento,
    g.nombre_genero AS genero,  

    n.que_nacionalidad AS nacionalidad,
    ts.que_tipo_sangre AS tipo_sangre,

    dp.celular,
    dp.correo,
    dp.fecha_nacimiento,
    dp.lugar_nacimiento,

    dl.cargo,
    tu.que_turno AS turno,

    e.que_empresa AS empresa,
    dl.area_trabajo,
    dl.sede,
    tc.que_tipo_contrato AS tipo_contrato,
    dl.fecha_ingreso,
    dl.fecha_retiro,
    dl.jefe_inmediato,
    TIMESTAMPDIFF(MONTH, dl.fecha_ingreso, IFNULL(dl.fecha_retiro, NOW())) AS antiguedad_meses,
    dl.correo_corporativo,

    -- 🔷 INFORMACIÓN ADICIONAL
    ia.id_lgbt,
    ia.id_grupo_etnico,
    l.que_lgbt AS lgbt,
    ge.que_grupo_etnico AS grupo_etnico,

    ss.eps_nombre,
    ss.afp_nombre,

    i.salario_base AS salario_basico,
    et.que_estado AS estado,
    et.id_estado_trabajador,

    ev.jornadas_salud,
    ev.alcohol_frecuencia,
    ev.ejercicio_horas,
    ev.actividad_fisica_preferida,
    ev.actividad_fisica_otro,
    ev.horas_sueno,
    ev.tiempo_libre,

    f.fuma_tabaco AS fuma,
    f.cigarrillos_dia,
    f.edad_inicio_fumar AS edad_inicio,
    f.tiempo_fumando,
    f.intento_dejar_fumar AS intento_dejar,
    f.tipo_producto_tabaco AS tipo_producto,

    s.consume_medicamentos,
    s.cual_medicamento,
    s.sufre_enfermedad,
    s.cual_enfermedad,
    s.frecuencia_consultas_medicas,
    es.que_estado_salud AS salud_percibida,

    a.comidas_dia,
    a.frecuencia_frut_verdur,
    a.consume_procesados,
    a.procesados_frecuencia,
    a.agua_dia,

    fe.lee_escribe,
    fe.nivel_academico,
    fe.estudios,
    fe.otros_estudios,

    v.direccion,
    v.barrio,
    v.ciudad,
    v.tipo_vivienda,
    v.condicion_vivienda,
    v.estrato,
    v.servicios,

    cf.estado_civil,
    cf.nucleo_familiar_total,
    cf.dependientes,
    cf.dependientes_relacion,
    cf.sosten_economico,
    cf.otro_sosten,

    ce.contacto_emergencia_nombre,
    ce.contacto_emergencia_telefono,
    ce.contacto_emergencia_relacion_otro,
    rc.que_relacion AS contacto_relacion

FROM TRABAJADORES t

LEFT JOIN TIPO_DOCUMENTO td ON t.id_tipo_documento = td.id_tipo_documento
LEFT JOIN GENERO g ON t.id_genero = g.id_genero
LEFT JOIN DATOS_PERSONALES dp ON t.id_trabajador = dp.id_trabajador
LEFT JOIN NACIONALIDAD n ON dp.id_nacionalidad = n.id_nacionalidad
LEFT JOIN TIPO_SANGRE ts ON dp.id_tipo_sangre = ts.id_tipo_sangre
LEFT JOIN DATOS_LABORALES dl ON t.id_trabajador = dl.id_trabajador
LEFT JOIN EMPRESA e ON dl.id_empresa = e.id_empresa
LEFT JOIN TIPO_CONTRATO tc ON dl.id_tipo_contrato = tc.id_tipo_contrato
LEFT JOIN TURNO tu ON dl.id_turno = tu.id_turno
LEFT JOIN INGRESOS i ON t.id_trabajador = i.id_trabajador

LEFT JOIN INFORMACION_ADICIONAL ia ON t.id_trabajador = ia.id_trabajador
LEFT JOIN LGBT l ON ia.id_lgbt = l.id_lgbt
LEFT JOIN GRUPO_ETNICO ge ON ia.id_grupo_etnico = ge.id_grupo_etnico

LEFT JOIN ESTILO_VIDA ev ON t.id_trabajador = ev.id_trabajador
LEFT JOIN FUMAR f ON t.id_trabajador = f.id_trabajador
LEFT JOIN SEGURIDAD_SOCIAL ss ON t.id_trabajador = ss.id_trabajador
LEFT JOIN SALUD s ON t.id_trabajador = s.id_trabajador
LEFT JOIN ESTADO_SALUD es ON s.id_estado_salud = es.id_estado_salud
LEFT JOIN ESTADO_TRABAJADOR et ON dl.id_estado_trabajador = et.id_estado_trabajador
LEFT JOIN ALIMENTACION a ON t.id_trabajador = a.id_trabajador
LEFT JOIN FORMACION_EDUCATIVA fe ON t.id_trabajador = fe.id_trabajador
LEFT JOIN VIVIENDA v ON t.id_trabajador = v.id_trabajador
LEFT JOIN COMPOSICION_FAMILIAR cf ON t.id_trabajador = cf.id_trabajador
LEFT JOIN CONTACTO_EMERGENCIA ce ON t.id_trabajador = ce.id_trabajador
LEFT JOIN RELACION_CONTACTO_EMER rc 
ON ce.id_relacion_contacto_emer = rc.id_relacion_contacto_emer

WHERE t.id_trabajador = $id";
$resultado = mysqli_query($conexion, $sql);
$trabajador = mysqli_fetch_assoc($resultado);

// 🔹 HIJOS
$hijos = [];
$res = mysqli_query($conexion, "SELECT * FROM hijos WHERE id_trabajador = $id");
while ($row = mysqli_fetch_assoc($res)) {
    $hijos[] = $row;
}


$edad = '-';
if (!empty($trabajador['fecha_nacimiento'])) {
    $nacimiento = new DateTime($trabajador['fecha_nacimiento']);
    $hoy = new DateTime();
    $edad = $hoy->diff($nacimiento)->y;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ver Trabajador</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>

    <?php include("nav/form.php"); ?>

    <div class="container">

        <?php if (!empty($trabajador)): ?>

            <!-- 🔷 CABECERA -->
            <div class="card header-card">
                <div class="header-left">
                    <h2><?= $trabajador['apellido'] . " " . $trabajador['nombre']; ?></h2>
                    <p>
                        Documento: <?= $trabajador['documento']; ?> -
                        Cargo: <?= $trabajador['cargo'] ?? 'N/A'; ?>
                    </p>
                </div>

                <div class="header-right">
                    <a href="listar.php" class="btn cancel">← Volver</a>
                    <a href="editar.php?id=<?= $trabajador['id_trabajador']; ?>" class="btn primary">Editar</a>
                    <a href="ver_pdf.php?id=<?= $trabajador['id_trabajador']; ?>" target="_blank" class="btn pdf">
                        🖨 Generar PDF
                    </a>
                </div>
            </div>

            <!-- 🔷 TABS -->
            <div class="tabs">
                <button class="tab active" onclick="mostrarTab('personales', this)">Personales</button>
                <button class="tab" onclick="mostrarTab('laborales', this)">Laborales</button>
                <button class="tab" onclick="mostrarTab('salud', this)">Salud</button>
                <button class="tab" onclick="mostrarTab('mas_info', this)">Más información</button>
            </div>
            <!-- 🔷 PERSONALES -->
            <div id="personales" class="tab-content" style="display:block;">
                <div class="card form-card">

                    <h1 class="titulo-seccion">DATOS PERSONALES</h1>

                    <div class="grid">

                        <div class="card-item">
                            <span>Tipo documento</span>
                            <strong><?= $trabajador['tipo_documento'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Documento</span>
                            <strong><?= $trabajador['documento']; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Apellidos y nombres</span>
                            <strong><?= $trabajador['apellido'] . " " . $trabajador['nombre']; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Celular</span>
                            <strong><?= $trabajador['celular'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Correo electrónico</span>
                            <strong><?= $trabajador['correo'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Género</span>
                            <strong><?= $trabajador['genero'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Fecha nacimiento</span>
                            <strong><?= $trabajador['fecha_nacimiento'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Edad</span>
                            <strong><?= $edad; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Lugar nacimiento</span>
                            <strong><?= $trabajador['lugar_nacimiento'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Nacionalidad</span>
                            <strong><?= $trabajador['nacionalidad'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Tipo sangre</span>
                            <strong><?= $trabajador['tipo_sangre'] ?? '-'; ?></strong>
                        </div>

                    </div>

                </div>
            </div>

            <!-- 🔷 LABORALES -->
            <div id="laborales" class="tab-content">
                <div class="card form-card">

                    <h1 class="titulo-seccion">DATOS LABORALES</h1>

                    <div class="grid">

                        <div class="card-item">
                            <span>Empresa</span>
                            <strong><?= $trabajador['empresa'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Área</span>
                            <strong><?= $trabajador['area_trabajo'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Sede</span>
                            <strong><?= $trabajador['sede'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Cargo</span>
                            <strong><?= $trabajador['cargo'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Tipo contrato</span>
                            <strong><?= $trabajador['tipo_contrato'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Correo corporativo</span>
                            <strong><?= $trabajador['correo_corporativo'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Fecha ingreso</span>
                            <strong><?= $trabajador['fecha_ingreso'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Fecha retiro</span>
                            <strong><?= $trabajador['fecha_retiro'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Jefe inmediato</span>
                            <strong><?= $trabajador['jefe_inmediato'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Salario</span>
                            <strong>
                                <?= !empty($trabajador['salario_basico'])
                                    ? '$' . number_format($trabajador['salario_basico'], 0, ',', '.')
                                    : '-' ?>
                            </strong>
                        </div>

                        <div class="card-item">
                            <span>Antigüedad (meses)</span>
                            <strong><?= $trabajador['antiguedad_meses'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Estado</span>
                            <strong class="<?= ($trabajador['id_estado_trabajador'] == 1) ? 'activo' : 'retirado'; ?>">
                                <?= $trabajador['estado']; ?>
                            </strong>
                        </div>

                    </div>

                </div>
            </div>

            <div id="salud" class="tab-content">
                <div class="card form-card">

                    <!-- 🔹 ESTILOS DE VIDA -->
                    <h1 class="titulo-seccion">ESTILOS DE VIDA</h1>

                    <div class="grid">

                        <div class="card-item">
                            <span>Jornadas de salud</span>
                            <strong><?= $trabajador['jornadas_salud'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Alcohol</span>
                            <strong><?= $trabajador['alcohol_frecuencia'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Ejercicio</span>
                            <strong><?= $trabajador['ejercicio_horas'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Actividad preferida</span>
                            <strong><?= $trabajador['actividad_fisica_preferida'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Actividad (otra)</span>
                            <strong><?= $trabajador['actividad_fisica_otro'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Horas de sueño</span>
                            <strong><?= $trabajador['horas_sueno'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Tiempo libre</span>
                            <strong><?= $trabajador['tiempo_libre'] ?? '-' ?></strong>
                        </div>

                    </div>
                    <br><br>
                    <!-- 🔹 TABACO -->
                    <h1 class="titulo-seccion">TABACO</h1>

                    <div class="grid">

                        <div class="card-item">
                            <span>Fuma tabaco</span>
                            <strong><?= $trabajador['fuma'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Cigarrillos/día</span>
                            <strong><?= $trabajador['cigarrillos_dia'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Edad inicio</span>
                            <strong><?= $trabajador['edad_inicio'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Tiempo fumando</span>
                            <strong><?= $trabajador['tiempo_fumando'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Intentó dejar</span>
                            <strong><?= $trabajador['intento_dejar'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Tipo producto</span>
                            <strong><?= $trabajador['tipo_producto'] ?? '-' ?></strong>
                        </div>

                    </div><br><br>

                    <h1 class="titulo-seccion">CONDICIONES DE SALUD PERCIBIDAS</h1>

                    <div class="grid">

                        <div class="card-item">
                            <span>Consume medicamentos</span>
                            <strong><?= $trabajador['consume_medicamentos'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Medicamentos (cuál)</span>
                            <strong><?= $trabajador['cual_medicamento'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Sufre enfermedad</span>
                            <strong><?= $trabajador['sufre_enfermedad'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Enfermedad (cuál)</span>
                            <strong><?= $trabajador['cual_enfermedad'] ?? '-'; ?></strong>
                        </div>
                        <div class="card-item">
                            <span>Frecuencia consultas</span>
                            <strong><?= $trabajador['frecuencia_consultas_medicas'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Salud percibida</span>
                            <strong><?= $trabajador['salud_percibida'] ?? '-'; ?></strong>
                        </div>

                    </div><br><br>

                    <!-- 🔹 ALIMENTACIÓN -->
                    <h1 class="titulo-seccion">ALIMENTACIÓN</h1>

                    <div class="grid">

                        <div class="card-item">
                            <span>Comidas al día</span>
                            <strong><?= $trabajador['comidas_dia'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Frutas/verduras</span>
                            <strong><?= $trabajador['frecuencia_frut_verdur'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Consume procesados</span>
                            <strong><?= $trabajador['consume_procesados'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Frecuencia procesados</span>
                            <strong><?= $trabajador['procesados_frecuencia'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Agua al día</span>
                            <strong><?= $trabajador['agua_dia'] ?? '-'; ?></strong>
                        </div>

                    </div><br><br>

                </div>
            </div>

            <div id="mas_info" class="tab-content">

                <div class="card form-card">

                    <!-- 🔷 INFORMACIÓN ADICIONAL -->
                    <h1 class="titulo-seccion">INFORMACIÓN ADICIONAL</h1>

                    <div class="grid">
                        <div class="card-item">
                            <span>LGBTIQ+</span>
                            <strong><?= $trabajador['lgbt'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Grupo étnico</span>
                            <strong><?= $trabajador['grupo_etnico'] ?? '-' ?></strong>
                        </div>
                    </div><br><br>

                    <!-- 🔷 EDUCACIÓN -->
                    <h1 class="titulo-seccion">NIVEL EDUCATIVO Y FORMACIÓN</h1>

                    <div class="grid">
                        <div class="card-item">
                            <span>¿Sabe leer y escribir?</span>
                            <strong><?= $trabajador['lee_escribe'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Nivel escolaridad</span>
                            <strong><?= $trabajador['nivel_academico'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Área formación</span>
                            <strong>
                                <?= $trabajador['estudios'] ?? '-' ?>
                                <?= !empty($trabajador['otros_estudios']) ? " - " . $trabajador['otros_estudios'] : "" ?>
                            </strong>
                        </div>
                    </div><br><br>



                    <!-- 🔷 VIVIENDA -->
                    <h1 class="titulo-seccion">RESIDENCIA Y VIENDA</h1>

                    <div class="grid">
                        <div class="card-item">
                            <span>Dirección</span>
                            <strong><?= $trabajador['direccion'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Barrio</span>
                            <strong><?= $trabajador['barrio'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Ciudad</span>
                            <strong><?= $trabajador['ciudad'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Tipo vivienda</span>
                            <strong><?= $trabajador['tipo_vivienda'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Condición vivienda</span>
                            <strong><?= $trabajador['condicion_vivienda'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Estrato</span>
                            <strong><?= $trabajador['estrato'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Servicios</span>
                            <strong><?= $trabajador['servicios'] ?? '-'; ?></strong>
                        </div>
                    </div><br><br>



                    <!-- 🔷 FAMILIA -->
                    <h1 class="titulo-seccion">ESTADO CIVIL Y COMPOSICIÓN FAMILIAR </h1>

                    <div class="grid">
                        <div class="card-item">
                            <span>Estado civil</span>
                            <strong><?= $trabajador['estado_civil'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Número de hijos</span>
                            <strong><?= count($hijos); ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Total núcleo familiar</span>
                            <strong><?= $trabajador['nucleo_familiar_total'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Personas dependientes</span>
                            <strong><?= $trabajador['dependientes'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Relación dependientes</span>
                            <strong><?= $trabajador['dependientes_relacion'] ?? '-'; ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Principal sostén económico</span>
                            <strong><?= $trabajador['sosten_economico'] ?? '-'; ?></strong>
                        </div>
                    </div><br><br>



                    <!-- 🔷 CONTACTO -->
                    <h1 class="titulo-seccion">CONTACTO DE EMERGENCIA</h1>

                    <div class="grid">
                        <div class="card-item">
                            <span>Nombre</span>
                            <strong><?= $trabajador['contacto_emergencia_nombre'] ?? '-' ?></strong>

                        </div>

                        <div class="card-item">
                            <span>Teléfono</span>
                            <strong><?= $trabajador['contacto_emergencia_telefono'] ?? '-' ?></strong>
                        </div>

                        <div class="card-item">
                            <span>Relación</span>
                            <strong>
                                <?= $trabajador['contacto_relacion']
                                    ?? $trabajador['contacto_emergencia_relacion_otro']
                                    ?? '-' ?>
                            </strong>
                        </div>
                    </div>

                </div>
            </div>

        <?php else: ?>

            <div class="card form-card">
                <p>No se encontró el trabajador.</p>
                <a href="listar.php" class="btn cancel">Volver</a>
            </div>

        <?php endif; ?>

    </div>
    <script>
        function mostrarTab(id, boton) {

            // ocultar todos los contenidos
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.style.display = 'none';
            });

            // quitar active a todos los botones
            document.querySelectorAll('.tab').forEach(btn => {
                btn.classList.remove('active');
            });

            // mostrar el seleccionado
            document.getElementById(id).style.display = 'block';

            // activar botón actual
            boton.classList.add('active');
        }
    </script>
    <script>
        const menuBtn = document.getElementById("menuBtn");
        const navLinks = document.getElementById("navLinks");

        menuBtn.addEventListener("click", () => {
            navLinks.classList.toggle("active");
        });

        // cerrar al hacer click en un link
        document.querySelectorAll(".nav-links a").forEach(link => {
            link.addEventListener("click", () => {
                navLinks.classList.remove("active");
            });
        });
    </script>
</body>

</html>