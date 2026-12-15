<?php

const DESCUENTO_NAVIDAD = 10;
const INICIO_NAVIDAD = '2026-12-03';
const FIN_NAVIDAD = '2026-12-31';

function campanaNavidadActiva(?DateTimeImmutable $fecha = null): bool
{
    $zona = new DateTimeZone('Europe/Madrid');
    $dia = ($fecha ?? new DateTimeImmutable('now', $zona))->setTimezone($zona)->format('Y-m-d');
    return $dia >= INICIO_NAVIDAD && $dia <= FIN_NAVIDAD;
}

function categoriaNavidad(string $categoria): bool
{
    return in_array($categoria, ['cascos', 'gafas'], true);
}
