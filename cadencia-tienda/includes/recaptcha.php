<?php

function recaptchaCadencia(): array
{
    return [
        'sitio' => getenv('CADENCIA_RECAPTCHA_SITE_KEY') ?: '',
        'secreto' => getenv('CADENCIA_RECAPTCHA_SECRET_KEY') ?: '',
        'host' => getenv('CADENCIA_RECAPTCHA_HOST') ?: 'localhost',
    ];
}

function verificarRecaptcha(array $configuracion, string $respuesta): bool
{
    if ($respuesta === '' || strlen($respuesta) > 4096 || !$configuracion['sitio'] || !$configuracion['secreto']) {
        return false;
    }

    $contexto = stream_context_create(['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query(['secret' => $configuracion['secreto'], 'response' => $respuesta]),
        'timeout' => 6,
        'follow_location' => 0,
    ]]);
    $resultado = @file_get_contents('https://www.google.com/recaptcha/api/siteverify', false, $contexto);
    $datos = $resultado === false ? [] : json_decode($resultado, true);
    return ($datos['success'] ?? false) === true
        && strcasecmp($datos['hostname'] ?? '', $configuracion['host']) === 0;
}
