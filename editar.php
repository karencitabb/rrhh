<?php
require_once("conexion.php");
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

/* ================= GUARDAR CAMBIOS ================= */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    /* ========= TRABAJADOR ========= */
    $documento = str_replace(".", "", $_POST['documento']);
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $id_tipo_documento = !empty($_POST['id_tipo_documento'])
        ? intval($_POST['id_tipo_documento'])
        : "NULL";

    $id_genero = !empty($_POST['id_genero'])
        ? intval($_POST['id_genero'])
        : "NULL";

    mysqli_query($conexion, "
UPDATE trabajadores SET
    documento='$documento',
    nombre='$nombre',
    apellido='$apellido',
    id_tipo_documento=$id_tipo_documento,
    id_genero=$id_genero
WHERE id_trabajador=$id
");

    /* ========= DATOS PERSONALES ========= */
    $celular = !empty($_POST['celular'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['celular']) . "'"
        : "NULL";

    $correo = !empty($_POST['correo'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['correo']) . "'"
        : "NULL";

    $fecha = !empty($_POST['fecha_nacimiento'])
        ? "'" . $_POST['fecha_nacimiento'] . "'"
        : "NULL";

    $edad = !empty($_POST['edad']) ? intval($_POST['edad']) : "NULL";

    $lugar = !empty($_POST['lugar_nacimiento'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['lugar_nacimiento']) . "'"
        : "NULL";

    $nacionalidad = !empty($_POST['id_nacionalidad']) ? $_POST['id_nacionalidad'] : "NULL";

    if ($nacionalidad === "otra") {

        $otra = $_POST['otra_nacionalidad'] ?? '';

        if (!empty($otra)) {

            $sql_check = "SELECT id_nacionalidad FROM NACIONALIDAD WHERE que_nacionalidad = '$otra'";
            $res_check = mysqli_query($conexion, $sql_check);

            if (mysqli_num_rows($res_check) > 0) {
                $row = mysqli_fetch_assoc($res_check);
                $nacionalidad = $row['id_nacionalidad'];
            } else {
                mysqli_query($conexion, "INSERT INTO NACIONALIDAD (que_nacionalidad) VALUES ('$otra')");
                $nacionalidad = mysqli_insert_id($conexion);
            }
        } else {
            $nacionalidad = "NULL";
        }
    }
    $sangre = !empty($_POST['id_tipo_sangre']) ? $_POST['id_tipo_sangre'] : "NULL";

    $check = mysqli_query($conexion, "SELECT id_trabajador FROM datos_personales WHERE id_trabajador=$id");

    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conexion, "
    UPDATE datos_personales SET
celular=$celular,
correo=$correo,
fecha_nacimiento=$fecha,
lugar_nacimiento=$lugar,
    id_nacionalidad=$nacionalidad,
    id_tipo_sangre=$sangre
    WHERE id_trabajador=$id
");
    } else {
        mysqli_query($conexion, "
INSERT INTO datos_personales
(id_trabajador, celular, correo, fecha_nacimiento, lugar_nacimiento, id_nacionalidad, id_tipo_sangre)
VALUES ($id, $celular, $correo, $fecha, $lugar, $nacionalidad, $sangre)
");
    }


    /* ========= DATOS LABORALES ========= */

    // 🔹 TEXTOS
    $correo_corporativo = !empty($_POST['correo_corporativo'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['correo_corporativo']) . "'"
        : "NULL";

    $cargo = !empty($_POST['cargo'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['cargo']) . "'"
        : "NULL";

    $area = !empty($_POST['area_trabajo'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['area_trabajo']) . "'"
        : "NULL";

    $sede = !empty($_POST['sede'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['sede']) . "'"
        : "NULL";

    $jefe = !empty($_POST['jefe_inmediato'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['jefe_inmediato']) . "'"
        : "NULL";

    $motivo = !empty($_POST['motivo_retiro'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['motivo_retiro']) . "'"
        : "NULL";

    $motivo_otro = !empty($_POST['motivo_retiro_otro'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['motivo_retiro_otro']) . "'"
        : "NULL";

    // 🔹 NUMÉRICOS (sin comillas)
    $id_empresa = !empty($_POST['id_empresa']) ? intval($_POST['id_empresa']) : "NULL";
    $id_turno = !empty($_POST['id_turno']) ? intval($_POST['id_turno']) : "NULL";
    $id_tipo_vinc = !empty($_POST['id_tipo_vinc']) ? intval($_POST['id_tipo_vinc']) : "NULL";
    $id_estado = isset($_POST['id_estado_trabajador']) && $_POST['id_estado_trabajador'] !== ""
        ? intval($_POST['id_estado_trabajador'])
        : "NULL";
    $id_tipo_contrato = !empty($_POST['id_tipo_contrato']) ? intval($_POST['id_tipo_contrato']) : "NULL";

    // 🔹 FECHAS
    $fecha_firma = !empty($_POST['fecha_firma_contrato'])
        ? "'" . $_POST['fecha_firma_contrato'] . "'"
        : "NULL";

    $fecha_ingreso = !empty($_POST['fecha_ingreso'])
        ? "'" . $_POST['fecha_ingreso'] . "'"
        : "NULL";

    $fecha_retiro = !empty($_POST['fecha_retiro'])
        ? "'" . $_POST['fecha_retiro'] . "'"
        : "NULL";

    // 🔹 ANTIGÜEDAD
    $antiguedad = !empty($_POST['antiguedad'])
        ? "'" . $_POST['antiguedad'] . "'"
        : "NULL";


    // 🔹 VALIDACIÓN lógica
    if ($id_estado !== null && $id_estado != 2) { // ejemplo: 2 = RETIRADO (ajusta según tu BD)
        $fecha_retiro = "NULL";
        $motivo = "NULL";
        $motivo_otro = "NULL";
    }


    // 🔹 VERIFICAR SI EXISTE
    $check = mysqli_query($conexion, "SELECT id_trabajador FROM datos_laborales WHERE id_trabajador=$id");

    if (mysqli_num_rows($check) > 0) {

        // 🔥 UPDATE
        mysqli_query($conexion, "
        UPDATE datos_laborales SET
        correo_corporativo=$correo_corporativo,
        id_empresa=$id_empresa,
        id_turno=$id_turno,
        id_tipo_vinc=$id_tipo_vinc,
        cargo=$cargo,
        area_trabajo=$area,
        sede=$sede,
        fecha_firma_contrato=$fecha_firma,
        fecha_ingreso=$fecha_ingreso,
        antiguedad=$antiguedad,
        jefe_inmediato=$jefe,
        id_estado_trabajador=$id_estado,
        fecha_retiro=$fecha_retiro,
        motivo_retiro=$motivo,
        motivo_retiro_otro=$motivo_otro,
        id_tipo_contrato=$id_tipo_contrato
        WHERE id_trabajador=$id
    ");
    } else {

        // 🔥 INSERT
        mysqli_query($conexion, "
        INSERT INTO datos_laborales (
            id_trabajador,
            correo_corporativo,
            id_empresa,
            id_turno,
            id_tipo_vinc,
            cargo,
            area_trabajo,
            sede,
            fecha_firma_contrato,
            fecha_ingreso,
            antiguedad,
            jefe_inmediato,
            id_estado_trabajador,
            fecha_retiro,
            motivo_retiro,
            motivo_retiro_otro,
            id_tipo_contrato
        ) VALUES (
            $id,
            $correo_corporativo,
            $id_empresa,
            $id_turno,
            $id_tipo_vinc,
            $cargo,
            $area,
            $sede,
            $fecha_firma,
            $fecha_ingreso,
            $antiguedad,
            $jefe,
            $id_estado,
            $fecha_retiro,
            $motivo,
            $motivo_otro,
            $id_tipo_contrato
        )
    ");
    }

    /* ========= INFORMACION ADICIONAL ========= */

    // 🔹 valores seguros (NUMÉRICOS o NULL real)
    $id_lgbt = (isset($_POST['id_lgbt']) && $_POST['id_lgbt'] !== "")
        ? intval($_POST['id_lgbt'])
        : "NULL";

    $id_grupo = (isset($_POST['id_grupo_etnico']) && $_POST['id_grupo_etnico'] !== "")
        ? intval($_POST['id_grupo_etnico'])
        : "NULL";

    // 🔹 verificar si existe
    $check = mysqli_query($conexion, "
    SELECT id_trabajador 
    FROM informacion_adicional 
    WHERE id_trabajador = $id
");

    if (mysqli_num_rows($check) > 0) {

        // 🔥 UPDATE
        $sql = "
        UPDATE informacion_adicional SET
        id_lgbt = $id_lgbt,
        id_grupo_etnico = $id_grupo
        WHERE id_trabajador = $id
    ";
    } else {

        // 🔥 INSERT
        $sql = "
        INSERT INTO informacion_adicional (
            id_trabajador, id_lgbt, id_grupo_etnico
        ) VALUES (
            $id, $id_lgbt, $id_grupo
        )
    ";
    }

    // 🔹 ejecutar y validar
    if (!mysqli_query($conexion, $sql)) {
        die("Error información adicional: " . mysqli_error($conexion));
    }
    /* ========= FORMACION EDUCATIVA ========= */

    // 🔹 TEXTOS (con protección)
    $lee = !empty($_POST['lee_escribe'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['lee_escribe']) . "'"
        : "NULL";

    $nivel = !empty($_POST['nivel_academico'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['nivel_academico']) . "'"
        : "NULL";

    $estudios = !empty($_POST['estudios'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['estudios']) . "'"
        : "NULL";

    $otros = isset($_POST['otros_estudios']) && $_POST['otros_estudios'] !== ''
        ? "'" . mysqli_real_escape_string($conexion, $_POST['otros_estudios']) . "'"
        : "NULL";


    // 🔥 lógica importante
    // si NO es "OTRO", limpiar campo
    if (($_POST['estudios'] ?? '') !== "OTRO") {
        $otros = "NULL";
    }


    // 🔹 verificar si existe
    $check = mysqli_query($conexion, "SELECT id_trabajador FROM formacion_educativa WHERE id_trabajador=$id");

    if (mysqli_num_rows($check) > 0) {

        // 🔥 UPDATE
        mysqli_query($conexion, "
        UPDATE formacion_educativa SET
        lee_escribe=$lee,
        nivel_academico=$nivel,
        estudios=$estudios,
        otros_estudios=$otros
        WHERE id_trabajador=$id
    ");
    } else {

        // 🔥 INSERT
        mysqli_query($conexion, "
        INSERT INTO formacion_educativa
        (id_trabajador, lee_escribe, nivel_academico, estudios, otros_estudios)
        VALUES ($id, $lee, $nivel, $estudios, $otros)
    ");
    }

    /* ========= VIVIENDA ========= */

    $direccion = !empty($_POST['direccion'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['direccion']) . "'"
        : "NULL";

    $barrio = !empty($_POST['barrio'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['barrio']) . "'"
        : "NULL";

    $ciudad = !empty($_POST['ciudad'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['ciudad']) . "'"
        : "NULL";

    $tipo = !empty($_POST['tipo_vivienda'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['tipo_vivienda']) . "'"
        : "NULL";

    $condicion = !empty($_POST['condicion_vivienda'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['condicion_vivienda']) . "'"
        : "NULL";

    $estrato = !empty($_POST['estrato'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['estrato']) . "'"
        : "NULL";

    // servicios
    $servicios_array = $_POST['servicio_vivienda'] ?? [];

    $servicios = !empty($servicios_array)
        ? "'" . mysqli_real_escape_string($conexion, implode(", ", $servicios_array)) . "'"
        : "NULL";

    // check independiente
    $check_vivienda = mysqli_query($conexion, "SELECT id_trabajador FROM vivienda WHERE id_trabajador=$id");

    if (mysqli_num_rows($check_vivienda) > 0) {

        $sql = "
    UPDATE vivienda SET
    direccion=$direccion,
    barrio=$barrio,
    ciudad=$ciudad,
    tipo_vivienda=$tipo,
    condicion_vivienda=$condicion,
    estrato=$estrato,
    servicios=$servicios
    WHERE id_trabajador=$id
    ";
    } else {

        $sql = "
    INSERT INTO vivienda (
        id_trabajador,
        direccion,
        barrio,
        ciudad,
        tipo_vivienda,
        condicion_vivienda,
        estrato,
        servicios
    ) VALUES (
        $id,
        $direccion,
        $barrio,
        $ciudad,
        $tipo,
        $condicion,
        $estrato,
        $servicios
    )
    ";
    }

    if (!mysqli_query($conexion, $sql)) {
        die("Error vivienda: " . mysqli_error($conexion));
    }

    /* ========= COMPOSICIÓN FAMILIAR ========= */

    // 🔹 valores simples
    $estado_civil = !empty($_POST['estado_civil'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['estado_civil']) . "'"
        : "NULL";

    $nucleo = !empty($_POST['nucleo_familiar_total'])
        ? $_POST['nucleo_familiar_total']
        : "NULL";

    $dependientes = !empty($_POST['dependientes'])
        ? $_POST['dependientes']
        : "NULL";

    $dependientes_mas = !empty($_POST['dependientes_mas'])
        ? $_POST['dependientes_mas']
        : "NULL";

    $sosten = !empty($_POST['sosten_economico'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['sosten_economico']) . "'"
        : "NULL";

    $otro_sosten = !empty($_POST['otro_sosten'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['otro_sosten']) . "'"
        : "NULL";


    // 🔹 ARRAY dependientes_relacion[]
    $relaciones_array = $_POST['dependientes_relacion'] ?? [];

    if (!empty($relaciones_array)) {

        // limpiar espacios y vacíos
        $relaciones_array = array_filter(array_map('trim', $relaciones_array));

        // unir como string
        $relaciones = "'" . mysqli_real_escape_string(
            $conexion,
            implode(", ", $relaciones_array)
        ) . "'";
    } else {
        $relaciones = "NULL";
    }


    // 🔹 verificar si ya existe
    $check = mysqli_query($conexion, "
    SELECT id_trabajador 
    FROM composicion_familiar 
    WHERE id_trabajador=$id
");

    if (mysqli_num_rows($check) > 0) {

        // 🔥 UPDATE
        mysqli_query($conexion, "
        UPDATE composicion_familiar SET
        estado_civil=$estado_civil,
        nucleo_familiar_total=$nucleo,
        dependientes=$dependientes,
        dependientes_mas=$dependientes_mas,
        dependientes_relacion=$relaciones,
        sosten_economico=$sosten,
        otro_sosten=$otro_sosten
        WHERE id_trabajador=$id
    ");
    } else {

        // 🔥 INSERT
        mysqli_query($conexion, "
        INSERT INTO composicion_familiar (
            id_trabajador,
            estado_civil,
            nucleo_familiar_total,
            dependientes,
            dependientes_mas,
            dependientes_relacion,
            sosten_economico,
            otro_sosten
        ) VALUES (
            $id,
            $estado_civil,
            $nucleo,
            $dependientes,
            $dependientes_mas,
            $relaciones,
            $sosten,
            $otro_sosten
        )
    ");
    }


    /* ========= HIJOS ========= */

    // 🔥 eliminar hijos actuales del trabajador
    mysqli_query($conexion, "DELETE FROM HIJOS WHERE id_trabajador = $id");

    // 🔹 recoger arrays del formulario
    $hijos_nombres = $_POST['hijo_nombre'] ?? [];
    $hijos_fechas  = $_POST['hijo_fecha'] ?? [];
    $hijos_edades  = $_POST['hijo_edad'] ?? [];

    // 🔹 recorrer hijos
    for ($i = 0; $i < count($hijos_nombres); $i++) {

        $nombre = !empty($hijos_nombres[$i])
            ? "'" . mysqli_real_escape_string($conexion, $hijos_nombres[$i]) . "'"
            : "NULL";

        $fecha = !empty($hijos_fechas[$i])
            ? "'" . $hijos_fechas[$i] . "'"
            : "NULL";

        $edad = is_numeric($hijos_edades[$i])
            ? $hijos_edades[$i]
            : "NULL";

        // 🔥 solo insertar si hay datos reales
        if (
            trim($hijos_nombres[$i]) != ''
            && $fecha != "NULL"
        ) {

            $sql = "
        INSERT INTO HIJOS (
            id_trabajador,
            nombre,
            fecha_nacimiento,
            edad
        ) VALUES (
            $id,
            $nombre,
            $fecha,
            $edad
        )
        ";

            if (!mysqli_query($conexion, $sql)) {
                die("Error al guardar hijos: " . mysqli_error($conexion));
            }
        }
    }

    /* ========= DISCAPACIDAD ========= */

    // 🔹 valores
    $discapacitado = !empty($_POST['id_discapacitado'])
        ? $_POST['id_discapacitado']
        : "NULL";

    // 🔥 si NO tiene discapacidad → tipo = NULL
    if ($discapacitado == 1) {

        $tipo = !empty($_POST['id_tipo_discapacidad'])
            ? $_POST['id_tipo_discapacidad']
            : "NULL";
    } else {
        $tipo = "NULL";
    }


    // 🔹 verificar si ya existe
    $check = mysqli_query($conexion, "
    SELECT id_trabajador 
    FROM discapacidad 
    WHERE id_trabajador=$id
");

    if (mysqli_num_rows($check) > 0) {

        // 🔥 UPDATE
        mysqli_query($conexion, "
        UPDATE discapacidad SET
        id_discapacitado=$discapacitado,
        id_tipo_discapacidad=$tipo
        WHERE id_trabajador=$id
    ");
    } else {

        // 🔥 INSERT
        mysqli_query($conexion, "
        INSERT INTO discapacidad (
            id_trabajador,
            id_discapacitado,
            id_tipo_discapacidad
        ) VALUES (
            $id,
            $discapacitado,
            $tipo
        )
    ");
    }

    /* ========= INGRESOS ========= */

    // 🔥 limpiar salario
    $salario = $_POST['salario_base'] ?? '';
    $salario = str_replace(['$', ' ', '.'], '', $salario);
    $salario = is_numeric($salario) ? $salario : "NULL";

    // 🔹 otros campos
    $ingreso_adicional = !empty($_POST['ingreso_adicional'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['ingreso_adicional']) . "'"
        : "NULL";

    $nivel_ingreso = !empty($_POST['nivel_ingreso'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['nivel_ingreso']) . "'"
        : "NULL";

    $cubre = !empty($_POST['cubre_necesidades'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['cubre_necesidades']) . "'"
        : "NULL";


    // 🔹 verificar si existe
    $check = mysqli_query($conexion, "
    SELECT id_trabajador 
    FROM ingresos 
    WHERE id_trabajador=$id
");

    if (mysqli_num_rows($check) > 0) {

        mysqli_query($conexion, "
        UPDATE ingresos SET
        salario_base=$salario,
        ingreso_adicional=$ingreso_adicional,
        nivel_ingreso=$nivel_ingreso,
        cubre_necesidades=$cubre
        WHERE id_trabajador=$id
    ");
    } else {

        mysqli_query($conexion, "
        INSERT INTO ingresos (
            id_trabajador,
            salario_base,
            ingreso_adicional,
            nivel_ingreso,
            cubre_necesidades
        ) VALUES (
            $id,
            $salario,
            $ingreso_adicional,
            $nivel_ingreso,
            $cubre
        )
    ");
    }

    /* ========= SEGURIDAD SOCIAL ========= */

    // 🔹 textos seguros
    $tipo = !empty($_POST['tipo_afiliacion'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['tipo_afiliacion']) . "'"
        : "NULL";

    $eps = !empty($_POST['eps_nombre'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['eps_nombre']) . "'"
        : "NULL";

    $afp = !empty($_POST['afp_nombre'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['afp_nombre']) . "'"
        : "NULL";

    $arl = !empty($_POST['arl_nombre'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['arl_nombre']) . "'"
        : "NULL";

    // 🔹 beneficiarios
    $benef = !empty($_POST['eps_beneficiarios'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['eps_beneficiarios']) . "'"
        : "NULL";

    // 🔥 CORREGIDO AQUÍ
    if (($_POST['eps_beneficiarios'] ?? '') === "Si") {
        $parentesco = !empty($_POST['parentesco_benef'])
            ? "'" . mysqli_real_escape_string($conexion, $_POST['parentesco_benef']) . "'"
            : "NULL";
    } else {
        $parentesco = "NULL";
    }


    // 🔹 verificar si existe
    $check = mysqli_query($conexion, "
    SELECT id_trabajador 
    FROM seguridad_social 
    WHERE id_trabajador=$id
");

    if (mysqli_num_rows($check) > 0) {

        mysqli_query($conexion, "
        UPDATE seguridad_social SET
        tipo_afiliacion=$tipo,
        eps_nombre=$eps,
        afp_nombre=$afp,
        arl_nombre=$arl,
        eps_beneficiarios=$benef,
        parentesco_benef=$parentesco
        WHERE id_trabajador=$id
    ");
    } else {

        mysqli_query($conexion, "
        INSERT INTO seguridad_social (
            id_trabajador,
            tipo_afiliacion,
            eps_nombre,
            afp_nombre,
            arl_nombre,
            eps_beneficiarios,
            parentesco_benef
        ) VALUES (
            $id,
            $tipo,
            $eps,
            $afp,
            $arl,
            $benef,
            $parentesco
        )
    ");
    }
    /* ========= ESTILOS DE VIDA ========= */

    // 🔹 CHECKBOX (array → string)
    $jornadas_array = $_POST['jornadas_salud'] ?? [];

    $jornadas = !empty($jornadas_array)
        ? "'" . mysqli_real_escape_string($conexion, implode(", ", $jornadas_array)) . "'"
        : "NULL";


    // 🔹 SELECTS
    $alcohol = !empty($_POST['alcohol_frecuencia'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['alcohol_frecuencia']) . "'"
        : "NULL";

    $ejercicio = !empty($_POST['ejercicio_horas'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['ejercicio_horas']) . "'"
        : "NULL";

    $actividad = !empty($_POST['actividad_fisica_preferida'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['actividad_fisica_preferida']) . "'"
        : "NULL";

    $sueno = !empty($_POST['horas_sueno'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['horas_sueno']) . "'"
        : "NULL";

    $tiempo = !empty($_POST['tiempo_libre'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['tiempo_libre']) . "'"
        : "NULL";


    // 🔹 verificar si ya existe
    $check = mysqli_query($conexion, "
    SELECT id_trabajador 
    FROM estilo_vida 
    WHERE id_trabajador=$id
");

    if (mysqli_num_rows($check) > 0) {

        // 🔥 UPDATE
        mysqli_query($conexion, "
        UPDATE estilo_vida SET
        jornadas_salud=$jornadas,
        alcohol_frecuencia=$alcohol,
        ejercicio_horas=$ejercicio,
        actividad_fisica_preferida=$actividad,
        horas_sueno=$sueno,
        tiempo_libre=$tiempo
        WHERE id_trabajador=$id
    ");
    } else {

        // 🔥 INSERT
        mysqli_query($conexion, "
        INSERT INTO estilo_vida (
            id_trabajador,
            jornadas_salud,
            alcohol_frecuencia,
            ejercicio_horas,
            actividad_fisica_preferida,
            horas_sueno,
            tiempo_libre
        ) VALUES (
            $id,
            $jornadas,
            $alcohol,
            $ejercicio,
            $actividad,
            $sueno,
            $tiempo
        )
    ");
    }
    /* ========= FUMAR ========= */

    // 🔹 valores simples
    $fuma = !empty($_POST['fuma_tabaco'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['fuma_tabaco']) . "'"
        : "NULL";

    $cig = !empty($_POST['cigarrillos_dia'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['cigarrillos_dia']) . "'"
        : "NULL";

    $edad_inicio = !empty($_POST['edad_inicio_fumar'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['edad_inicio_fumar']) . "'"
        : "NULL";

    $tiempo = !empty($_POST['tiempo_fumando'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['tiempo_fumando']) . "'"
        : "NULL";

    $intento = !empty($_POST['intento_dejar_fumar'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['intento_dejar_fumar']) . "'"
        : "NULL";


    // 🔥 checkbox → array a string
    $tipos_array = $_POST['tipo_producto_tabaco'] ?? [];

    if (!empty($tipos_array)) {
        $tipos = "'" . mysqli_real_escape_string(
            $conexion,
            implode(", ", array_map('trim', $tipos_array))
        ) . "'";
    } else {
        $tipos = "NULL";
    }


    // 🔥 lógica importante
    // 👉 si NO fuma → limpiar todo
    if (($_POST['fuma_tabaco'] ?? '') === "No fuma") {
        $cig = "NULL";
        $edad_inicio = "NULL";
        $tiempo = "NULL";
        $intento = "NULL";
        $tipos = "NULL";
    }


    // 🔹 verificar si ya existe
    $check = mysqli_query($conexion, "
    SELECT id_trabajador 
    FROM fumar 
    WHERE id_trabajador = $id
");

    if (mysqli_num_rows($check) > 0) {

        // 🔥 UPDATE
        mysqli_query($conexion, "
        UPDATE fumar SET
            fuma_tabaco = $fuma,
            cigarrillos_dia = $cig,
            edad_inicio_fumar = $edad_inicio,
            tiempo_fumando = $tiempo,
            intento_dejar_fumar = $intento,
            tipo_producto_tabaco = $tipos
        WHERE id_trabajador = $id
    ");
    } else {

        // 🔥 INSERT
        mysqli_query($conexion, "
        INSERT INTO fumar (
            id_trabajador,
            fuma_tabaco,
            cigarrillos_dia,
            edad_inicio_fumar,
            tiempo_fumando,
            intento_dejar_fumar,
            tipo_producto_tabaco
        ) VALUES (
            $id,
            $fuma,
            $cig,
            $edad_inicio,
            $tiempo,
            $intento,
            $tipos
        )
    ");
    }

    /* ========= SALUD ========= */

    // 🔹 valores
    $consume = !empty($_POST['consume_medicamentos'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['consume_medicamentos']) . "'"
        : "NULL";

    $cual_med = !empty($_POST['cual_medicamento'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['cual_medicamento']) . "'"
        : "NULL";

    $enfermedad = !empty($_POST['sufre_enfermedad'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['sufre_enfermedad']) . "'"
        : "NULL";

    $cual_enf = !empty($_POST['cual_enfermedad'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['cual_enfermedad']) . "'"
        : "NULL";

    $frecuencia = !empty($_POST['frecuencia_consultas_medicas'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['frecuencia_consultas_medicas']) . "'"
        : "NULL";

    $estado = !empty($_POST['id_estado_salud'])
        ? $_POST['id_estado_salud']
        : "NULL";


    // 🔥 lógica
    if (($_POST['consume_medicamentos'] ?? '') !== "SI") {
        $cual_med = "NULL";
    }

    if (($_POST['sufre_enfermedad'] ?? '') !== "SI") {
        $cual_enf = "NULL";
    }


    // 🔹 verificar si existe
    $check = mysqli_query($conexion, "
    SELECT id_trabajador 
    FROM salud 
    WHERE id_trabajador=$id
");

    if (mysqli_num_rows($check) > 0) {

        mysqli_query($conexion, "
        UPDATE salud SET
        consume_medicamentos=$consume,
        cual_medicamento=$cual_med,
        sufre_enfermedad=$enfermedad,
        cual_enfermedad=$cual_enf,
        frecuencia_consultas_medicas=$frecuencia,
        id_estado_salud=$estado
        WHERE id_trabajador=$id
    ");
    } else {

        mysqli_query($conexion, "
        INSERT INTO salud (
            id_trabajador,
            consume_medicamentos,
            cual_medicamento,
            sufre_enfermedad,
            cual_enfermedad,
            frecuencia_consultas_medicas,
            id_estado_salud
        ) VALUES (
            $id,
            $consume,
            $cual_med,
            $enfermedad,
            $cual_enf,
            $frecuencia,
            $estado
        )
    ");
    }

    /* ========= ALIMENTACION ========= */

    $comidas = !empty($_POST['comidas_dia'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['comidas_dia']) . "'"
        : "NULL";

    $frutas = !empty($_POST['frecuencia_frut_verdur'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['frecuencia_frut_verdur']) . "'"
        : "NULL";

    $procesados = !empty($_POST['consume_procesados'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['consume_procesados']) . "'"
        : "NULL";

    $proc_frec = !empty($_POST['procesados_frecuencia'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['procesados_frecuencia']) . "'"
        : "NULL";

    $agua = is_numeric($_POST['agua_dia'] ?? '')
        ? $_POST['agua_dia']
        : "NULL";
    // lógica
    if (($_POST['consume_procesados'] ?? '') !== "Si") {
        $proc_frec = "NULL";
    }

    /* ========= GUARDAR ALIMENTACION ========= */

    $check = mysqli_query($conexion, "
    SELECT id_trabajador 
    FROM alimentacion 
    WHERE id_trabajador=$id
");

    if (mysqli_num_rows($check) > 0) {

        mysqli_query($conexion, "
        UPDATE alimentacion SET
        comidas_dia=$comidas,
        frecuencia_frut_verdur=$frutas,
        consume_procesados=$procesados,
        procesados_frecuencia=$proc_frec,
        agua_dia=$agua
        WHERE id_trabajador=$id
    ");
    } else {

        mysqli_query($conexion, "
        INSERT INTO alimentacion (
            id_trabajador,
            comidas_dia,
            frecuencia_frut_verdur,
            consume_procesados,
            procesados_frecuencia,
            agua_dia
        ) VALUES (
            $id,
            $comidas,
            $frutas,
            $procesados,
            $proc_frec,
            $agua
        )
    ");
    }

    /* ========= MOVILIDAD ========= */

    $medio = !empty($_POST['medio_transporte'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['medio_transporte']) . "'"
        : "NULL";

    // verificar
    $check = mysqli_query($conexion, "
    SELECT id_trabajador 
    FROM movilidad 
    WHERE id_trabajador=$id
");

    if (mysqli_num_rows($check) > 0) {

        mysqli_query($conexion, "
        UPDATE movilidad SET
        medio_transporte=$medio
        WHERE id_trabajador=$id
    ");
    } else {

        mysqli_query($conexion, "
        INSERT INTO movilidad (
            id_trabajador,
            medio_transporte
        ) VALUES (
            $id,
            $medio
        )
    ");
    }

    /* ========= CONTACTO EMERGENCIA ========= */

    $nombre = !empty($_POST['contacto_emergencia_nombre'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['contacto_emergencia_nombre']) . "'"
        : "NULL";

    $telefono = !empty($_POST['contacto_emergencia_telefono'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['contacto_emergencia_telefono']) . "'"
        : "NULL";

    $relacion = !empty($_POST['id_relacion_contacto_emer'])
        ? intval($_POST['id_relacion_contacto_emer'])
        : "NULL";

    $otro = !empty($_POST['contacto_emergencia_relacion_otro'])
        ? "'" . mysqli_real_escape_string($conexion, $_POST['contacto_emergencia_relacion_otro']) . "'"
        : "NULL";

    // lógica
    if ($relacion !== "NULL") {
        $otro = "NULL";
    }

    // verificar
    $check = mysqli_query($conexion, "
    SELECT id_trabajador 
    FROM contacto_emergencia 
    WHERE id_trabajador=$id
");

    if (mysqli_num_rows($check) > 0) {

        mysqli_query($conexion, "
        UPDATE contacto_emergencia SET
        contacto_emergencia_nombre=$nombre,
        contacto_emergencia_telefono=$telefono,
        id_relacion_contacto_emer=$relacion,
        contacto_emergencia_relacion_otro=$otro
        WHERE id_trabajador=$id
    ");
    } else {

        mysqli_query($conexion, "
        INSERT INTO contacto_emergencia (
            id_trabajador,
            contacto_emergencia_nombre,
            contacto_emergencia_telefono,
            id_relacion_contacto_emer,
            contacto_emergencia_relacion_otro
        ) VALUES (
            $id,
            $nombre,
            $telefono,
            $relacion,
            $otro
        )
    ");
    }
    header("Location: listar.php");
    exit();
}
/* ================= CONSULTAR DATOS ================= */
$sql = "SELECT 
   /*==TRABAJADOR==*/
    t.id_trabajador,
    t.id_tipo_documento,
    t.documento,
    t.nombre,
    t.apellido,
    t.id_genero,
    /*==DATOS PERSONALES==*/
    dp.celular,
    dp.correo,
    dp.fecha_nacimiento,
    dp.lugar_nacimiento,
    dp.id_nacionalidad,
    dp.id_tipo_sangre,
     /*==DATOS LABORALES==*/
    dl.correo_corporativo,
    dl.id_empresa,
    dl.id_turno,
    dl.id_tipo_vinc,
    dl.cargo,
    dl.area_trabajo,
    dl.sede,
    dl.fecha_firma_contrato,
    dl.fecha_ingreso,
    dl.antiguedad,
    dl.jefe_inmediato,
    dl.id_estado_trabajador,
    dl.fecha_retiro,
    dl.motivo_retiro,
    dl.motivo_retiro_otro,
    dl.id_tipo_contrato,
     /*==INFORMACIÓN ADICIONAL==*/
    ia.id_lgbt,
    ia.id_grupo_etnico,
     /*==FORMACIÓN EDUCATIVA==*/
    fe.lee_escribe,
    fe.nivel_academico,
    fe.estudios,
    fe.otros_estudios,
    /*==VIVIENDA==*/
      v.direccion,
    v.barrio,
    v.ciudad,
    v.tipo_vivienda,
    v.condicion_vivienda,
    v.estrato,
    v.servicios,
     /*==COMPOSICIÓN FAMILIAR==*/
     cf.nucleo_familiar_total,
     cf.dependientes,
     cf.dependientes_mas,
     cf.dependientes_relacion,
     cf.sosten_economico,
     cf.otro_sosten,
     cf.estado_civil,
     /*==HIJOS==*/
     (SELECT COUNT(*) FROM hijos h WHERE h.id_trabajador = t.id_trabajador) AS numero_hijos,
    /*==DISCAPACIDAD==*/
     d.id_discapacitado,
     d.id_tipo_discapacidad,
    /*==INGRESOS==*/
     i.salario_base,
     i.ingreso_adicional,
     i.nivel_ingreso,
     i.cubre_necesidades,
    /*==SEGURIDAD SOCIAL==*/
    ss.tipo_afiliacion,
    ss.eps_nombre,
    ss.afp_nombre,
    ss.arl_nombre,
    ss.eps_beneficiarios,
    ss.parentesco_benef,

   /*==ESTILO DE VIDA==*/
    ev.jornadas_salud,
    ev.alcohol_frecuencia,
    ev.ejercicio_horas,
    ev.actividad_fisica_preferida,
    ev.horas_sueno,
    ev.tiempo_libre,
     /*==TABACO==*/
    f.fuma_tabaco,
    f.cigarrillos_dia,
    f.edad_inicio_fumar,
    f.tiempo_fumando,
    f.intento_dejar_fumar,
    f.tipo_producto_tabaco,
  /*==SALUD==*/
     s.consume_medicamentos,
     s.cual_medicamento,
     s.sufre_enfermedad,
     s.cual_enfermedad,
     s.frecuencia_consultas_medicas,
     s.id_estado_salud,
    /*==ALIMENTACION==*/
    a.comidas_dia,
    a.frecuencia_frut_verdur,
    a.consume_procesados,
    a.procesados_frecuencia,
    a.agua_dia,
    /*==MOVILIDAD==*/
    m.medio_transporte,

    /*==CONTACTO EMERGENCIA==*/
    ce.contacto_emergencia_nombre,
    ce.contacto_emergencia_telefono,
    ce.id_relacion_contacto_emer,
    ce.contacto_emergencia_relacion_otro


FROM trabajadores t

LEFT JOIN datos_personales dp ON t.id_trabajador = dp.id_trabajador
LEFT JOIN datos_laborales dl ON t.id_trabajador = dl.id_trabajador
LEFT JOIN seguridad_social ss ON t.id_trabajador = ss.id_trabajador
LEFT JOIN vivienda v ON t.id_trabajador = v.id_trabajador
LEFT JOIN estilo_vida ev ON t.id_trabajador = ev.id_trabajador
LEFT JOIN fumar f ON t.id_trabajador = f.id_trabajador
LEFT JOIN salud s ON t.id_trabajador = s.id_trabajador
LEFT JOIN alimentacion a ON t.id_trabajador = a.id_trabajador
LEFT JOIN movilidad m ON t.id_trabajador = m.id_trabajador
LEFT JOIN contacto_emergencia ce ON t.id_trabajador = ce.id_trabajador
LEFT JOIN informacion_adicional ia ON t.id_trabajador = ia.id_trabajador
LEFT JOIN formacion_educativa fe ON t.id_trabajador = fe.id_trabajador
LEFT JOIN composicion_familiar cf 
ON t.id_trabajador = cf.id_trabajador
LEFT JOIN discapacidad d 
ON t.id_trabajador = d.id_trabajador
LEFT JOIN ingresos i 
ON t.id_trabajador = i.id_trabajador

WHERE t.id_trabajador = $id";

$res = mysqli_query($conexion, $sql);
$datos = mysqli_fetch_assoc($res);
$sql_hijos = "SELECT * FROM hijos WHERE id_trabajador = $id";
$res_hijos = mysqli_query($conexion, $sql_hijos);

$hijos = [];
while ($row = mysqli_fetch_assoc($res_hijos)) {
    $hijos[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar Trabajador</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>

<body>

    <div class="header">
        <div class="header-inner">
            <div>
                <div class="header-title">Trabajadores (SST)</div>
                <div class="header-subtitle">Editar trabajador</div>
            </div>
            <div>
                <a href="listar.php" class="btn primary">← Volver</a>
            </div>
        </div>
    </div>

    <br>

    <div class="container">

        <form method="POST" action="editar.php?id=<?php echo $id; ?>">

            <!-- 🔹 DATOS BÁSICOS -->
            <?php include("modulos_editar/trabajador.php"); ?>
            <br><br>

            <!-- 🔹 DATOS PERSONALES -->
            <?php include("modulos_editar/datos_personales.php"); ?>
            <br><br>

            <!-- 🔹 DATOS LABORALES -->
            <?php include("modulos_editar/datos_laborales.php"); ?>
            <br><br>

            <!-- 🔹 INFORMACIÓN ADICIONAL -->
            <?php include("modulos_editar/informacion_adicional.php"); ?>
            <br><br>

            <!-- 🔹 FORMACIÓN EDUCATIVA  -->
            <?php include("modulos_editar/formacion_educativa.php"); ?>
            <br><br>

            <!-- 🔹 VIVIENDA -->
            <?php include("modulos_editar/vivienda.php"); ?>
            <br><br>

            <!-- 🔹 COMPOSICION FAMILIAR -->
            <?php include("modulos_editar/composicion_familiar.php"); ?>
            <br><br>

            <!-- 🔹 HIJOS  -->
            <?php include("modulos_editar/hijos.php"); ?>
            <br><br>

            <!-- 🔹 DISCAPACIDAD  -->
            <?php include("modulos_editar/discapacidad.php"); ?>
            <br><br>

            <!-- 🔹 INGRESOS -->
            <?php include("modulos_editar/ingresos.php"); ?>
            <br><br>

            <!-- 🔹 SEGURIDAD SOCIAL -->
            <?php include("modulos_editar/seguridad_social.php"); ?>
            <br><br>

            <!-- 🔹 ESTILO DE VIDA -->
            <?php include("modulos_editar/estilo_vida.php"); ?>
            <br><br>

            <!-- 🔹 FUMAR  -->
            <?php include("modulos_editar/fumar.php"); ?>
            <br><br>

            <!-- 🔹 SALUD  -->
            <?php include("modulos_editar/salud.php"); ?>
            <br><br>

            <!-- 🔹 ALIMENTACIÓN -->
            <?php include("modulos_editar/alimentacion.php"); ?>
            <br><br>

            <!-- 🔹 MOVILIDAD -->
            <?php include("modulos_editar/movilidad.php"); ?>
            <br><br>

            <!-- 🔹 CONTACTO DE EMERGENCIA -->
            <?php include("modulos_editar/contacto_emergencia.php"); ?>

            <br><br>

            <button type="submit" class="btn primary">Actualizar</button>
            <a href="listar.php" class="btn cancel">Cancelar</a>

        </form>

    </div>

</body>

</html>