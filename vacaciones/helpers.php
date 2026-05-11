<?php

function siguienteLunes($fecha)
{
    $f = new DateTime($fecha);
    if ($f->format('N') != 1) {
        $f->modify('next monday');
    }
    return $f->format('Y-m-d');
}

function obtenerFestivosColombia($anio)
{
    $a = $anio % 19;
    $b = intdiv($anio, 100);
    $c = $anio % 100;
    $d = intdiv($b, 4);
    $e = $b % 4;
    $f = intdiv($b + 8, 25);
    $g = intdiv($b - $f + 1, 3);
    $h = (19 * $a + $b - $d - $g + 15) % 30;
    $i = intdiv($c, 4);
    $k = $c % 4;
    $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
    $m = intdiv($a + 11 * $h + 22 * $l, 451);
    $mes = intdiv($h + $l - 7 * $m + 114, 31);
    $dia = (($h + $l - 7 * $m + 114) % 31) + 1;

    $pascua = new DateTime("$anio-$mes-$dia");

    $festivos = [
        "$anio-01-01",
        "$anio-05-01",
        "$anio-07-20",
        "$anio-08-07",
        "$anio-12-08",
        "$anio-12-25"
    ];

    $jueves = clone $pascua;
    $jueves->modify('-3 days');

    $viernes = clone $pascua;
    $viernes->modify('-2 days');

    $festivos[] = $jueves->format('Y-m-d');
    $festivos[] = $viernes->format('Y-m-d');

    $trasladables = [
        "$anio-01-06",
        "$anio-03-19",
        "$anio-06-29",
        "$anio-08-15",
        "$anio-10-12",
        "$anio-11-01",
        "$anio-11-11"
    ];

    foreach ($trasladables as $f) {
        $festivos[] = siguienteLunes($f);
    }

    $ascension = clone $pascua;
    $ascension->modify('+43 days');

    $corpus = clone $pascua;
    $corpus->modify('+64 days');

    $sagrado = clone $pascua;
    $sagrado->modify('+71 days');

    $festivos[] = siguienteLunes($ascension->format('Y-m-d'));
    $festivos[] = siguienteLunes($corpus->format('Y-m-d'));
    $festivos[] = siguienteLunes($sagrado->format('Y-m-d'));

    return $festivos;
}

function diasLaborales($inicio, $fin)
{
    $fechaInicio = new DateTime($inicio);
    $fechaFin = new DateTime($fin);

    $diasLaborales = 0;

    $festivos = array_merge(
        obtenerFestivosColombia($fechaInicio->format('Y')),
        obtenerFestivosColombia($fechaFin->format('Y'))
    );

    while ($fechaInicio <= $fechaFin) {

        $diaSemana = $fechaInicio->format('N');
        $fechaActual = $fechaInicio->format('Y-m-d');

        if ($diaSemana != 7 && !in_array($fechaActual, $festivos)) {
            $diasLaborales++;
        }

        $fechaInicio->modify('+1 day');
    }

    return $diasLaborales;
}
