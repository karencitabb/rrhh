<?php
require_once("conexion.php");

// 🔹 CAPTURAR BUSQUEDA
$buscar = $_GET['buscar'] ?? '';

// 🔹 MISMA CONSULTA (igual a listar.php)
$sql = "SELECT 
t.documento,
t.apellido,
t.nombre,

g.nombre_genero,

dp.celular,
dp.correo,
dp.fecha_nacimiento,
n.que_nacionalidad,
ts.que_tipo_sangre,

e.que_empresa,
tu.que_turno,
dl.cargo,
dl.area_trabajo,
dl.fecha_ingreso,
et.que_estado,

tc.que_tipo_contrato,
tv.que_vinculacion,

ss.eps_nombre,
ss.afp_nombre,
ss.arl_nombre,

v.ciudad,
v.barrio,
v.tipo_vivienda,

cf.estado_civil,
cf.nucleo_familiar_total,

i.salario_base,
i.nivel_ingreso,

al.comidas_dia,
al.agua_dia,

m.medio_transporte,

ce.contacto_emergencia_nombre,
ce.contacto_emergencia_telefono,
rce.que_relacion

FROM trabajadores t

LEFT JOIN genero g ON t.id_genero = g.id_genero

LEFT JOIN datos_personales dp ON t.id_trabajador = dp.id_trabajador
LEFT JOIN nacionalidad n ON dp.id_nacionalidad = n.id_nacionalidad
LEFT JOIN tipo_sangre ts ON dp.id_tipo_sangre = ts.id_tipo_sangre

LEFT JOIN datos_laborales dl ON t.id_trabajador = dl.id_trabajador
LEFT JOIN empresa e ON dl.id_empresa = e.id_empresa
LEFT JOIN turno tu ON dl.id_turno = tu.id_turno
LEFT JOIN estado_trabajador et ON dl.id_estado_trabajador = et.id_estado_trabajador
LEFT JOIN tipo_contrato tc ON dl.id_tipo_contrato = tc.id_tipo_contrato
LEFT JOIN tipo_vinculacion tv ON dl.id_tipo_vinc = tv.id_tipo_vinc

LEFT JOIN seguridad_social ss ON t.id_trabajador = ss.id_trabajador

LEFT JOIN vivienda v ON t.id_trabajador = v.id_trabajador

LEFT JOIN composicion_familiar cf ON t.id_trabajador = cf.id_trabajador

LEFT JOIN ingresos i ON t.id_trabajador = i.id_trabajador

LEFT JOIN alimentacion al ON t.id_trabajador = al.id_trabajador

LEFT JOIN movilidad m ON t.id_trabajador = m.id_trabajador

LEFT JOIN contacto_emergencia ce ON t.id_trabajador = ce.id_trabajador
LEFT JOIN relacion_contacto_emer rce ON ce.id_relacion_contacto_emer = rce.id_relacion_contacto_emer

WHERE (
    t.documento LIKE '%$buscar%' OR
    t.nombre LIKE '%$buscar%' OR
    t.apellido LIKE '%$buscar%'
)

ORDER BY t.apellido ASC, t.nombre ASC";
$resultado = mysqli_query($conexion, $sql);

// 🔹 HEADERS PARA DESCARGA
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=trabajadores.xls");
header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
echo "\xEF\xBB\xBF"; // 👈 BOM para Excel (CLAVE)

// 🔥 TABLA EXCEL
echo "<table border='1' style='border-collapse:collapse;' x:autofilter='all'>";

// 🔥 AQUÍ CAMBIAS LOS NOMBRES (LO IMPORTANTE)
echo "<tr style='background-color:#cfe8ff; font-weight:bold; text-align:center;'>
<th>DOCUMENTO</th>
<th>APELLIDOS</th>
<th>NOMBRES</th>
<th>GENERO</th>
<th>CELULAR</th>
<th>CORREO</th>
<th>FECHA NACIMIENTO</th>
<th>NACIONALIDAD</th>
<th>TIPO DE SANGRE</th>

<th>EMPRESA</th>
<th>TURNO</th>
<th>CARGO</th>
<th>AREA</th>
<th>FECHA INGRESO</th>
<th>ESTADO</th>
<th>TIPO CONTRATO</th>
<th>TIPO VINCULACION</th>

<th>EPS</th>
<th>AFP</th>
<th>ARL</th>

<th>CIUDAD</th>
<th>BARRIO</th>
<th>TIPO VIVIENDA</th>

<th>ESTADO CIVIL</th>
<th>FAMILIA</th>

<th>SALARIO</th>
<th>NIVEL INGRESO</th>

<th>COMIDAS DIA</th>
<th>AGUA DIA</th>

<th>TRANSPORTE</th>

<th>CONTACTO EMERGENCIA</th>
<th>TELEFONO</th>
<th>RELACION</th>
</tr>";

function mayus($texto)
{
    return mb_strtoupper($texto ?? '', 'UTF-8');
}

function minus($texto)
{
    return mb_strtolower($texto ?? '', 'UTF-8');
}

function fechaBonita($fecha)
{
    if (!$fecha) return '';

    $meses = [
        '01' => 'enero',
        '02' => 'febrero',
        '03' => 'marzo',
        '04' => 'abril',
        '05' => 'mayo',
        '06' => 'junio',
        '07' => 'julio',
        '08' => 'agosto',
        '09' => 'septiembre',
        '10' => 'octubre',
        '11' => 'noviembre',
        '12' => 'diciembre'
    ];

    $partes = explode('-', $fecha); // YYYY-MM-DD

    if (count($partes) != 3) return $fecha;

    return $partes[2] . '/' . $meses[$partes[1]] . '/' . $partes[0];
}
// 🔹 DATOS
while ($row = mysqli_fetch_assoc($resultado)) {

    echo "<tr>
<td>" . mayus($row['documento']) . "</td>
<td>" . mayus($row['apellido']) . "</td>
<td>" . mayus($row['nombre']) . "</td>
<td>" . mayus($row['nombre_genero']) . "</td>
<td>" . mayus($row['celular']) . "</td>
<td>" . minus($row['correo']) . "</td>
<td>'" . fechaBonita($row['fecha_nacimiento']) . "</td>
<td>" . mayus($row['que_nacionalidad']) . "</td>
<td>" . mayus($row['que_tipo_sangre']) . "</td>

<td>" . mayus($row['que_empresa']) . "</td>
<td>" . mayus($row['que_turno']) . "</td>
<td>" . mayus($row['cargo']) . "</td>
<td>" . mayus($row['area_trabajo']) . "</td>
<td>'" . fechaBonita($row['fecha_ingreso']) . "</td>
<td>" . mayus($row['que_estado']) . "</td>
<td>" . mayus($row['que_tipo_contrato']) . "</td>
<td>" . mayus($row['que_vinculacion']) . "</td>

<td>" . mayus($row['eps_nombre']) . "</td>
<td>" . mayus($row['afp_nombre']) . "</td>
<td>" . mayus($row['arl_nombre']) . "</td>

<td>" . mayus($row['ciudad']) . "</td>
<td>" . mayus($row['barrio']) . "</td>
<td>" . mayus($row['tipo_vivienda']) . "</td>

<td>" . mayus($row['estado_civil']) . "</td>
<td>" . mayus($row['nucleo_familiar_total']) . "</td>

<td>$" . number_format($row['salario_base'], 0, ',', '.') . "</td>
<td>'" . mayus($row['nivel_ingreso']) . "</td>

<td>" . mayus($row['comidas_dia']) . "</td>
<td>" . mayus($row['agua_dia']) . "</td>

<td>" . mayus($row['medio_transporte']) . "</td>

<td>" . mayus($row['contacto_emergencia_nombre']) . "</td>
<td>" . mayus($row['contacto_emergencia_telefono']) . "</td>
<td>" . mayus($row['que_relacion']) . "</td>
</tr>";
}
echo "</table>";
