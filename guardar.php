<?php
require_once("conexion.php");
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

mysqli_begin_transaction($conexion);

try {

    // ------------------
    // DATOS TRABAJADOR
    // ------------------
    $id_tipo_documento = $_POST['id_tipo_documento'];
    $documento = $_POST['documento'];
    $documento = str_replace(".", "", $documento);
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $id_genero = $_POST['id_genero'];

    if (empty($documento) || empty($nombre)) {
        throw new Exception("Faltan datos obligatorios");
    }


    // ------------------
    // INSERT TRABAJADOR
    // ------------------
    $sql_trabajador = "INSERT INTO TRABAJADORES 
    (id_tipo_documento, documento, nombre, apellido, id_genero)
    VALUES 
    ('$id_tipo_documento', '$documento', '$nombre', '$apellido', '$id_genero')";

    if (!mysqli_query($conexion, $sql_trabajador)) {
        throw new Exception(mysqli_error($conexion));
    }

    $id_trabajador = mysqli_insert_id($conexion);

    // ------------------
    // DATOS PERSONALES
    // ------------------
    $celular = $_POST['celular'];
    $correo = $_POST['correo'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $lugar_nacimiento = $_POST['lugar_nacimiento'];
    $id_nacionalidad = $_POST['id_nacionalidad'];
    $id_tipo_sangre = $_POST['id_tipo_sangre'];


    // 👇👇👇 AQUI EMPIEZA (ANTES DEL INSERT)
    if (
        !empty($celular) ||
        !empty($correo) ||
        !empty($fecha_nacimiento) ||
        !empty($lugar_nacimiento) ||
        !empty($id_nacionalidad) ||
        !empty($id_tipo_sangre)
    ) {

        $id_nacionalidad = !empty($_POST['id_nacionalidad']) ? $_POST['id_nacionalidad'] : "NULL";
        $fecha_nacimiento = !empty($fecha_nacimiento) ? "'$fecha_nacimiento'" : "NULL";

        if ($id_nacionalidad == "otra") {
            $otra = $_POST['otra_nacionalidad'];

            // Validar que no venga vacío
            if (!empty($otra)) {

                // Verificar si ya existe
                $sql_check = "SELECT id_nacionalidad FROM NACIONALIDAD WHERE que_nacionalidad = '$otra'";
                $res_check = mysqli_query($conexion, $sql_check);

                if (mysqli_num_rows($res_check) > 0) {
                    $row = mysqli_fetch_assoc($res_check);
                    $id_nacionalidad = $row['id_nacionalidad'];
                } else {
                    // Insertar nueva nacionalidad
                    $sql_insert = "INSERT INTO NACIONALIDAD (que_nacionalidad) VALUES ('$otra')";
                    mysqli_query($conexion, $sql_insert);

                    // Obtener el ID nuevo
                    $id_nacionalidad = mysqli_insert_id($conexion);
                }
            } else {
                throw new Exception("Debe escribir la otra nacionalidad");
            }
        }

        $sql_personales = "INSERT INTO DATOS_PERSONALES
(id_trabajador, celular, correo, fecha_nacimiento, lugar_nacimiento, id_nacionalidad, id_tipo_sangre)
VALUES
('$id_trabajador', '$celular', '$correo', $fecha_nacimiento, '$lugar_nacimiento', $id_nacionalidad, $id_tipo_sangre)";

        if (!mysqli_query($conexion, $sql_personales)) {
            throw new Exception(mysqli_error($conexion));
        }
    }

    // ------------------
    // DATOS LABORALES
    // ------------------
    $correo_corporativo = $_POST['correo_corporativo'] ?? null;
    $id_empresa = $_POST['id_empresa'];
    $id_turno = $_POST['id_turno'];
    $id_tipo_vinc = $_POST['id_tipo_vinc'];
    $cargo = $_POST['cargo'];
    $area = $_POST['area_trabajo'];
    $sede = $_POST['sede'];
    $fecha_firma = $_POST['fecha_firma_contrato'];
    $fecha_ingreso = $_POST['fecha_ingreso'];
    $antiguedad = "NULL";

    if (!empty($fecha_ingreso)) {
        $fechaInicio = new DateTime($fecha_ingreso);
        $hoy = new DateTime();

        $antiguedad = $hoy->diff($fechaInicio)->y; // años
    }
    $jefe = $_POST['jefe_inmediato'];
    $id_estado = $_POST['id_estado_trabajador'];
    $fecha_retiro = $_POST['fecha_retiro'];
    $motivo = $_POST['motivo_retiro'];
    $motivo_otro = $_POST['motivo_retiro_otro'];
    $id_tipo_contrato = $_POST['id_tipo_contrato'];


    // 👇👇👇 AQUI EMPIEZA
    if (
        !empty($correo_corporativo) || // 👈 AGREGA ESTE
        !empty($id_empresa) ||
        !empty($id_turno) ||
        !empty($id_tipo_vinc) ||
        !empty($cargo) ||
        !empty($area) ||
        !empty($sede) ||
        !empty($fecha_firma) ||
        !empty($fecha_ingreso) ||
        !empty($jefe) ||
        !empty($id_estado) ||
        !empty($fecha_retiro) ||
        !empty($motivo) ||
        !empty($id_tipo_contrato)
    ) {

        // convertir NULL correctamente
        $id_empresa = !empty($id_empresa) ? $id_empresa : "NULL";
        $id_turno = !empty($id_turno) ? $id_turno : "NULL";
        $id_tipo_vinc = !empty($id_tipo_vinc) ? $id_tipo_vinc : "NULL";
        $id_estado = !empty($id_estado) ? $id_estado : "NULL";
        $id_tipo_contrato = !empty($id_tipo_contrato) ? $id_tipo_contrato : "NULL";

        $correo_corporativo = !empty($correo_corporativo) ? "'$correo_corporativo'" : "NULL";
        $cargo = !empty($cargo) ? "'$cargo'" : "NULL";
        $area = !empty($area) ? "'$area'" : "NULL";
        $sede = !empty($sede) ? "'$sede'" : "NULL";
        $jefe = !empty($jefe) ? "'$jefe'" : "NULL";
        $motivo = !empty($motivo) ? "'$motivo'" : "NULL";
        $motivo_otro = !empty($motivo_otro) ? "'$motivo_otro'" : "NULL";

        $fecha_firma = !empty($fecha_firma) ? "'$fecha_firma'" : "NULL";
        $fecha_ingreso = !empty($fecha_ingreso) ? "'$fecha_ingreso'" : "NULL";
        $antiguedad = is_numeric($antiguedad) ? $antiguedad : "NULL";
        $fecha_retiro = !empty($fecha_retiro) ? "'$fecha_retiro'" : "NULL";

        $sql_laborales = "INSERT INTO DATOS_LABORALES (
    id_trabajador,correo_corporativo, id_empresa, id_turno, id_tipo_vinc, cargo, area_trabajo, sede,
    fecha_firma_contrato, fecha_ingreso, antiguedad, jefe_inmediato, id_estado_trabajador,
    fecha_retiro, motivo_retiro, motivo_retiro_otro, id_tipo_contrato
) VALUES (
    '$id_trabajador',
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
)";

        if (!mysqli_query($conexion, $sql_laborales)) {
            throw new Exception(mysqli_error($conexion));
        }
    }

    // ------------------
    // INFORMACION ADICIONAL
    // ------------------

    $id_lgbt = $_POST['id_lgbt'] ?? null;
    $id_grupo_etnico = $_POST['id_grupo_etnico'] ?? null;



    if (!empty($id_lgbt) || !empty($id_grupo_etnico)) {

        $id_lgbt = !empty($id_lgbt) ? $id_lgbt : "NULL";
        $id_grupo_etnico = !empty($id_grupo_etnico) ? $id_grupo_etnico : "NULL";

        $sql_info = "INSERT INTO INFORMACION_ADICIONAL
(id_trabajador, id_LGBT, id_grupo_etnico)
VALUES
('$id_trabajador', $id_lgbt, $id_grupo_etnico)";

        if (!mysqli_query($conexion, $sql_info)) {
            throw new Exception(mysqli_error($conexion));
        }

        // 👇👇👇 AQUI TERMINA
    }

    // ------------------
    // FORMACION EDUCATIVA
    // ------------------

    $lee_escribe = $_POST['lee_escribe'];
    $nivel_academico = $_POST['nivel_academico'];
    $estudios = $_POST['estudios'];
    $otros_estudios = $_POST['otros_estudios'] ?? null;


    // 👇👇👇 AQUI EMPIEZA
    if (
        !empty($lee_escribe) ||
        !empty($nivel_academico) ||
        !empty($estudios) ||
        !empty($otros_estudios)
    ) {

        $lee_escribe = !empty($lee_escribe) ? "'$lee_escribe'" : "NULL";
        $nivel_academico = !empty($nivel_academico) ? "'$nivel_academico'" : "NULL";
        $estudios = !empty($estudios) ? "'$estudios'" : "NULL";
        $otros_estudios = !empty($otros_estudios) ? "'$otros_estudios'" : "NULL";

        $sql_formacion = "INSERT INTO FORMACION_EDUCATIVA
(id_trabajador, lee_escribe, nivel_academico, estudios, otros_estudios)
VALUES
('$id_trabajador', $lee_escribe, $nivel_academico, $estudios, $otros_estudios)";

        if (!mysqli_query($conexion, $sql_formacion)) {
            throw new Exception(mysqli_error($conexion));
        }

        // 👇👇👇 AQUI TERMINA
    }

    // ------------------
    // VIVIENDA
    // ------------------

    $direccion = $_POST['direccion'];
    $barrio = $_POST['barrio'];
    $ciudad = $_POST['ciudad'];
    $tipo_vivienda = $_POST['tipo_vivienda'];
    $condicion_vivienda = $_POST['condicion_vivienda'] ?? null;
    $estrato = $_POST['estrato'];
    $servicios = $_POST['servicio_vivienda'] ?? [];

    if (!empty($servicios)) {
        $servicios = implode(", ", $servicios);
        $servicios = "'" . mysqli_real_escape_string($conexion, $servicios) . "'";
    } else {
        $servicios = "NULL";
    }

    if (
        !empty($direccion) ||
        !empty($barrio) ||
        !empty($ciudad) ||
        !empty($tipo_vivienda) ||
        !empty($condicion_vivienda) ||
        !empty($estrato) ||
        $servicios != "NULL"
    ) {

        $direccion = !empty($direccion) ? "'$direccion'" : "NULL";
        $barrio = !empty($barrio) ? "'$barrio'" : "NULL";
        $ciudad = !empty($ciudad) ? "'$ciudad'" : "NULL";
        $tipo_vivienda = !empty($tipo_vivienda) ? "'$tipo_vivienda'" : "NULL";
        $condicion_vivienda = !empty($condicion_vivienda) ? "'$condicion_vivienda'" : "NULL";
        $estrato = !empty($estrato) ? "'$estrato'" : "NULL";

        $sql_vivienda = "INSERT INTO VIVIENDA (
    id_trabajador, direccion, barrio, ciudad, tipo_vivienda,
    condicion_vivienda, estrato, servicios
) VALUES (
    '$id_trabajador', $direccion, $barrio, $ciudad, $tipo_vivienda,
    $condicion_vivienda, $estrato, $servicios
)";

        $resultado_vivienda = mysqli_query($conexion, $sql_vivienda);

        if (!$resultado_vivienda) {
            die("Error vivienda: " . mysqli_error($conexion));
        }
    }


    // ------------------
    // COMPOSICION FAMILIAR
    // ------------------

    $estado_civil = $_POST['estado_civil'];
    $nucleo = $_POST['nucleo_familiar_total'];
    $dependientes = $_POST['dependientes'] ?? null;

    $relacion = $_POST['dependientes_relacion'] ?? [];

    if (!empty($relacion)) {
        $relacion = implode(", ", $relacion);
        $relacion = "'" . mysqli_real_escape_string($conexion, $relacion) . "'";
    } else {
        $relacion = "NULL";
    }
    $sosten = $_POST['sosten_economico'];
    $otro_sosten = $_POST['otro_sosten'];


    if (
        !empty($estado_civil) ||
        !empty($nucleo) ||
        !empty($dependientes) ||
        !empty($relacion) ||
        !empty($sosten) ||
        !empty($otro_sosten)
    ) {

        $estado_civil = !empty($estado_civil) ? "'$estado_civil'" : "NULL";
        $nucleo = !empty($nucleo) ? "'$nucleo'" : "NULL";
        $dependientes = !empty($dependientes) ? "'$dependientes'" : "NULL";
        $sosten = !empty($sosten) ? "'$sosten'" : "NULL";
        $otro_sosten = !empty($otro_sosten) ? "'$otro_sosten'" : "NULL";

        $sql_cf = "INSERT INTO COMPOSICION_FAMILIAR (
    id_trabajador, estado_civil, nucleo_familiar_total, dependientes,
    dependientes_relacion, sosten_economico, otro_sosten
) VALUES (
    '$id_trabajador', $estado_civil, $nucleo, $dependientes,
    $relacion, $sosten, $otro_sosten
)";

        if (!mysqli_query($conexion, $sql_cf)) {
            die("Error composicion familiar: " . mysqli_error($conexion));
        }
    }
    // ------------------
    // HIJOS
    // ------------------

    $hijos_nombres = $_POST['hijo_nombre'] ?? [];
    $hijos_fechas = $_POST['hijo_fecha'] ?? [];
    $hijos_edades = $_POST['hijo_edad'] ?? [];

    if (!empty($hijos_nombres)) {

        for ($i = 0; $i < count($hijos_nombres); $i++) {

            $nombre = $hijos_nombres[$i] ?? '';
            $fecha = $hijos_fechas[$i] ?? null;
            $edad = $hijos_edades[$i] ?? null;

            if (!empty($nombre) || !empty($fecha)) {

                $nombre = !empty($nombre)
                    ? "'" . mysqli_real_escape_string($conexion, $nombre) . "'"
                    : "NULL";

                $fecha = !empty($fecha) ? "'$fecha'" : "NULL";
                $edad = is_numeric($edad) ? $edad : "NULL";

                $sql_hijo = "INSERT INTO HIJOS (
                id_trabajador, nombre, fecha_nacimiento, edad
            ) VALUES (
                '$id_trabajador', $nombre, $fecha, $edad
            )";

                if (!mysqli_query($conexion, $sql_hijo)) {
                    die("Error hijos: " . mysqli_error($conexion));
                }
            }
        }
    }

    // ------------------
    // DISCAPACIDAD
    // ------------------

    $id_discapacitado = $_POST['id_discapacitado'];
    $id_tipo_discapacidad = $_POST['id_tipo_discapacidad'] ?? null;


    if (!empty($id_discapacitado)) {

        if ($id_discapacitado != 1) {
            $id_tipo_discapacidad = NULL;
        }

        $id_discapacitado = !empty($id_discapacitado) ? $id_discapacitado : "NULL";

        $sql_discapacidad = "INSERT INTO DISCAPACIDAD (
    id_trabajador, id_discapacitado, id_tipo_discapacidad
) VALUES (
    '$id_trabajador',
    $id_discapacitado,
    " . ($id_tipo_discapacidad ? "'$id_tipo_discapacidad'" : "NULL") . "
)";

        if (!mysqli_query($conexion, $sql_discapacidad)) {
            die("Error discapacidad: " . mysqli_error($conexion));
        }
    }

    // ------------------
    // INGRESOS
    // ------------------

    $salario = $_POST['salario_base'] ?? 0;

    if (!empty($salario)) {
        // quitar $, espacios y puntos
        $salario = str_replace(['$', ' ', '.'], '', $salario);

        // convertir a número
        $salario = floatval($salario);
    } else {
        $salario = 0;
    }

    $ingreso_adicional = $_POST['ingreso_adicional'];
    $nivel = $_POST['nivel_ingreso'];
    $cubre = $_POST['cubre_necesidades'];


    if (
        !empty($salario) ||
        !empty($ingreso_adicional) ||
        !empty($nivel) ||
        !empty($cubre)
    ) {

        $ingreso_adicional = !empty($ingreso_adicional) ? "'$ingreso_adicional'" : "NULL";
        $nivel = !empty($nivel) ? "'$nivel'" : "NULL";
        $cubre = !empty($cubre) ? "'$cubre'" : "NULL";

        $sql_ingresos = "INSERT INTO INGRESOS (
    id_trabajador, salario_base, ingreso_adicional, nivel_ingreso, cubre_necesidades
) VALUES (
    '$id_trabajador',
    '$salario',
    $ingreso_adicional,
    $nivel,
    $cubre
)";

        if (!mysqli_query($conexion, $sql_ingresos)) {
            die("Error ingresos: " . mysqli_error($conexion));
        }
    }

    // ------------------
    // SEGURIDAD SOCIAL
    // ------------------

    $tipo_afiliacion = $_POST['tipo_afiliacion'];
    $eps = $_POST['eps_nombre'];
    $eps_benef = $_POST['eps_beneficiarios'];
    $parentesco = $_POST['parentesco_benef'] ?? null;
    $afp = $_POST['afp_nombre'];
    $arl = $_POST['arl_nombre'];


    if (
        !empty($tipo_afiliacion) ||
        !empty($eps) ||
        !empty($eps_benef) ||
        !empty($afp) ||
        !empty($arl)
    ) {

        if ($eps_benef != "Si") {
            $parentesco = NULL;
        }

        $tipo_afiliacion = !empty($tipo_afiliacion) ? "'$tipo_afiliacion'" : "NULL";
        $eps = !empty($eps) ? "'$eps'" : "NULL";
        $eps_benef = !empty($eps_benef) ? "'$eps_benef'" : "NULL";
        $afp = !empty($afp) ? "'$afp'" : "NULL";
        $arl = !empty($arl) ? "'$arl'" : "NULL";

        $sql_seguridad = "INSERT INTO SEGURIDAD_SOCIAL (
    id_trabajador, tipo_afiliacion, eps_nombre, eps_beneficiarios,
    parentesco_benef, afp_nombre, arl_nombre
) VALUES (
    '$id_trabajador',
    $tipo_afiliacion,
    $eps,
    $eps_benef,
    " . ($parentesco ? "'$parentesco'" : "NULL") . ",
    $afp,
    $arl
)";

        if (!mysqli_query($conexion, $sql_seguridad)) {
            die("Error seguridad social: " . mysqli_error($conexion));
        }
    }

    // ------------------
    // ESTILO DE VIDA
    // ------------------

    $jornadas_array = $_POST['jornadas_salud'] ?? [];
    if (!empty($jornadas_array)) {
        $jornadas = implode(", ", $jornadas_array);
        $jornadas = "'" . mysqli_real_escape_string($conexion, $jornadas) . "'";
    } else {
        $jornadas = "NULL";
    }
    $alcohol = $_POST['alcohol_frecuencia'];
    $ejercicio = $_POST['ejercicio_horas'];
    $actividad = $_POST['actividad_fisica_preferida'];
    $actividad_otro = $_POST['actividad_fisica_otro'] ?? null;
    $sueno = $_POST['horas_sueno'];
    $tiempo_libre = $_POST['tiempo_libre'];

    if (
        !empty($jornadas) ||
        !empty($alcohol) ||
        !empty($ejercicio) ||
        !empty($actividad) ||
        !empty($actividad_otro) ||
        !empty($sueno) ||
        !empty($tiempo_libre)
    ) {

        $ejercicio = !empty($ejercicio) ? "'$ejercicio'" : "NULL";
        $sueno = !empty($sueno) ? "'$sueno'" : "NULL";
        $tiempo_libre = !empty($tiempo_libre) ? "'$tiempo_libre'" : "NULL";

        $alcohol = !empty($alcohol) ? "'$alcohol'" : "NULL";
        $actividad = !empty($actividad) ? "'$actividad'" : "NULL";

        if ($actividad != "Otro") {
            $actividad_otro = NULL;
        }

        $sql_estilo = "INSERT INTO ESTILO_VIDA (
    id_trabajador, jornadas_salud, alcohol_frecuencia, ejercicio_horas,
    actividad_fisica_preferida, actividad_fisica_otro, horas_sueno, tiempo_libre
) VALUES (
    '$id_trabajador',
    $jornadas,
    $alcohol,
    $ejercicio,
    $actividad,
    " . ($actividad_otro ? "'$actividad_otro'" : "NULL") . ",
    $sueno,
    $tiempo_libre
)";

        if (!mysqli_query($conexion, $sql_estilo)) {
            die("Error estilo de vida: " . mysqli_error($conexion));
        }
    }

    // ------------------
    // FUMAR
    // ------------------

    $fuma = $_POST['fuma_tabaco'] ?? null;
    $cigarrillos = $_POST['cigarrillos_dia'] ?? null;
    $edad_inicio = $_POST['edad_inicio_fumar'] ?? null;
    $tiempo = $_POST['tiempo_fumando'] ?? null;
    $intento = $_POST['intento_dejar_fumar'] ?? null;
    $tipo = $_POST['tipo_producto_tabaco'] ?? null;


    // 🔹 limpiar
    if ($fuma === "No fuma") {
        $cigarrillos = NULL;
        $edad_inicio = NULL;
        $tiempo = NULL;
        $intento = NULL;
        $tipo = NULL;
    }


    // 🔹 convertir valores
    $fuma_sql = !empty($fuma) ? "'$fuma'" : "NULL";
    $cigarrillos_sql = !empty($cigarrillos) ? "'$cigarrillos'" : "NULL";
    $edad_inicio_sql = !empty($edad_inicio) ? "'$edad_inicio'" : "NULL";
    $tiempo_sql = !empty($tiempo) ? "'$tiempo'" : "NULL";
    $intento_sql = !empty($intento) ? "'$intento'" : "NULL";

    if (!empty($tipo) && is_array($tipo)) {
        $tipo_sql = "'" . implode(", ", $tipo) . "'";
    } else {
        $tipo_sql = "NULL";
    }


    // 🔍 verificar si ya existe
    $check = mysqli_query($conexion, "SELECT id_trabajador FROM fumar WHERE id_trabajador = '$id_trabajador'");

    if (mysqli_num_rows($check) > 0) {

        // 🔁 UPDATE
        $sql_fumar = "UPDATE fumar SET
        fuma_tabaco = $fuma_sql,
        cigarrillos_dia = $cigarrillos_sql,
        edad_inicio_fumar = $edad_inicio_sql,
        tiempo_fumando = $tiempo_sql,
        intento_dejar_fumar = $intento_sql,
        tipo_producto_tabaco = $tipo_sql
    WHERE id_trabajador = '$id_trabajador'";
    } else {

        // 🆕 INSERT
        $sql_fumar = "INSERT INTO fumar (
        id_trabajador,
        fuma_tabaco,
        cigarrillos_dia,
        edad_inicio_fumar,
        tiempo_fumando,
        intento_dejar_fumar,
        tipo_producto_tabaco
    ) VALUES (
        '$id_trabajador',
        $fuma_sql,
        $cigarrillos_sql,
        $edad_inicio_sql,
        $tiempo_sql,
        $intento_sql,
        $tipo_sql
    )";
    }


    // 🔥 ejecutar
    $resultado = mysqli_query($conexion, $sql_fumar);

    if (!$resultado) {
        die("Error fumar: " . mysqli_error($conexion) . "<br>SQL: " . $sql_fumar);
    }

    // ------------------
    // SALUD
    // ------------------


    $consume = $_POST['consume_medicamentos'] ?? null;
    $medicamento = $_POST['cual_medicamento'] ?? null;
    $enfermedad = $_POST['sufre_enfermedad'] ?? null;
    $cual_enfermedad = $_POST['cual_enfermedad'] ?? null;
    $frecuencia = $_POST['frecuencia_consultas_medicas'] ?? null;
    $id_estado_salud = $_POST['id_estado_salud'] ?? null;


    // 🔹 LIMPIEZA
    if ($consume === "NO") {
        $medicamento = NULL;
    }

    if ($enfermedad === "NO") {
        $cual_enfermedad = NULL;
    }


    // 🔹 VALIDAR
    if (
        !empty($consume) ||
        !empty($medicamento) ||
        !empty($enfermedad) ||
        !empty($cual_enfermedad) ||
        !empty($frecuencia) ||
        !empty($id_estado_salud)
    ) {

        $consume = !empty($consume) ? "'$consume'" : "NULL";
        $medicamento = !empty($medicamento) ? "'$medicamento'" : "NULL";

        $enfermedad = !empty($enfermedad) ? "'$enfermedad'" : "NULL";
        $cual_enfermedad = !empty($cual_enfermedad) ? "'$cual_enfermedad'" : "NULL";

        $frecuencia = !empty($frecuencia) ? "'$frecuencia'" : "NULL";

        // 🔥 IMPORTANTE: SIEMPRE numérico o NULL
        $id_estado_salud = !empty($id_estado_salud) ? (int)$id_estado_salud : "NULL";


        // 🔍 VERIFICAR SI EXISTE
        $check = mysqli_query($conexion, "SELECT id_trabajador FROM salud WHERE id_trabajador = '$id_trabajador'");

        if (!$check) {
            die("Error en SELECT salud: " . mysqli_error($conexion));
        }


        if (mysqli_num_rows($check) > 0) {

            // 🔁 UPDATE
            $sql_salud = "UPDATE salud SET
            consume_medicamentos = $consume,
            cual_medicamento = $medicamento,
            sufre_enfermedad = $enfermedad,
            cual_enfermedad = $cual_enfermedad,
            frecuencia_consultas_medicas = $frecuencia,
            id_estado_salud = $id_estado_salud
        WHERE id_trabajador = '$id_trabajador'";
        } else {

            // 🆕 INSERT
            $sql_salud = "INSERT INTO salud (
            id_trabajador,
            consume_medicamentos,
            cual_medicamento,
            sufre_enfermedad,
            cual_enfermedad,
            frecuencia_consultas_medicas,
            id_estado_salud
        ) VALUES (
            '$id_trabajador',
            $consume,
            $medicamento,
            $enfermedad,
            $cual_enfermedad,
            $frecuencia,
            $id_estado_salud
        )";
        }


        // 🔥 EJECUTAR
        $resultado = mysqli_query($conexion, $sql_salud);

        if (!$resultado) {
            die("Error salud: " . mysqli_error($conexion) . "<br><br>SQL: " . $sql_salud);
        }
    }
    // ------------------
    // ALIMENTACION
    // ------------------

    $comidas = $_POST['comidas_dia'] ?? null;
    $frutas = $_POST['frecuencia_frut_verdur'] ?? null;
    $procesados = $_POST['consume_procesados'] ?? null;
    $proc_frec = $_POST['procesados_frecuencia'] ?? null;
    $agua = $_POST['agua_dia'] ?? null;



    if (
        !empty($comidas) ||
        !empty($frutas) ||
        !empty($procesados) ||
        !empty($proc_frec) ||
        !empty($agua)
    ) {

        $comidas = ($comidas === "" ? "NULL" : intval($comidas));
        $agua = ($agua === "" ? "NULL" : intval($agua)); // este sí puede quedar

        $frutas = !empty($frutas) ? "'$frutas'" : "NULL";
        $procesados = !empty($procesados) ? "'$procesados'" : "NULL";

        if ($procesados === "No") {
            $proc_frec = "NULL";
        } else {
            $proc_frec = !empty($proc_frec) ? "'$proc_frec'" : "NULL";
        }

        $sql_alimentacion = "INSERT INTO ALIMENTACION (
    id_trabajador, comidas_dia, frecuencia_frut_verdur,
    consume_procesados, procesados_frecuencia, agua_dia
) VALUES (
    '$id_trabajador',
    $comidas,
    $frutas,
    $procesados,
    $proc_frec,
    $agua
)";

        $resultado = mysqli_query($conexion, $sql_alimentacion);

        if (!$resultado) {
            die("Error alimentación: " . mysqli_error($conexion));
        }
    }

    // ------------------
    // MOVILIDAD
    // ------------------

    $transporte = $_POST['medio_transporte'] ?? null;



    if (!empty($transporte)) {

        $transporte = !empty($transporte) ? "'$transporte'" : "NULL";

        $sql_movilidad = "INSERT INTO MOVILIDAD (
    id_trabajador, medio_transporte
) VALUES (
    '$id_trabajador',
    $transporte
)";

        $resultado = mysqli_query($conexion, $sql_movilidad);

        if (!$resultado) {
            die("Error movilidad: " . mysqli_error($conexion));
        }
    }

    // ------------------
    // CONTACTO EMERGENCIA
    // ------------------

    $nombre_contacto = $_POST['contacto_emergencia_nombre'] ?? null;
    $telefono = $_POST['contacto_emergencia_telefono'] ?? null;
    $id_relacion = $_POST['id_relacion_contacto_emer'] ?? null;
    $relacion_otro = $_POST['contacto_emergencia_relacion_otro'] ?? null;
    $es_otro = false;

    if (!empty($id_relacion)) {
        $sql_check = "SELECT que_relacion FROM RELACION_CONTACTO_EMER 
                  WHERE id_relacion_contacto_emer = '$id_relacion'";
        $res = mysqli_query($conexion, $sql_check);

        if ($row = mysqli_fetch_assoc($res)) {
            if (strtoupper($row['que_relacion']) == "OTRO") {
                $es_otro = true;
            }
        }
    }


    if (
        !empty($nombre_contacto) ||
        !empty($telefono) ||
        !empty($id_relacion) ||
        !empty($relacion_otro)
    ) {

        $id_relacion = ($id_relacion === "" ? "NULL" : intval($id_relacion));

        if ($es_otro) {
            if (empty($relacion_otro)) {
                throw new Exception("Debe escribir la otra relación");
            }
        } else {
            $relacion_otro = NULL;
        }

        $nombre_contacto = !empty($nombre_contacto) ? "'$nombre_contacto'" : "NULL";
        $telefono = !empty($telefono) ? "'$telefono'" : "NULL";
        $relacion_otro = !empty($relacion_otro) ? "'$relacion_otro'" : "NULL";

        $sql_contacto = "INSERT INTO CONTACTO_EMERGENCIA (
    id_trabajador, contacto_emergencia_nombre, contacto_emergencia_telefono,
    id_relacion_contacto_emer, contacto_emergencia_relacion_otro
) VALUES (
    '$id_trabajador',
    $nombre_contacto,
    $telefono,
    $id_relacion,
    $relacion_otro
)";

        $resultado = mysqli_query($conexion, $sql_contacto);

        if (!$resultado) {
            die("Error contacto emergencia: " . mysqli_error($conexion));
        }
    }

    mysqli_commit($conexion);

    header("Location: formulario.php?success=1");
    exit;
} catch (Exception $e) {

    mysqli_rollback($conexion);

    if (mysqli_errno($conexion) == 1062) {
        echo "El documento ya existe";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
