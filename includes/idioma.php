<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$idiomaPedido = filter_input(INPUT_GET, 'lang');
if (in_array($idiomaPedido, ['es', 'en'], true)) {
    $_SESSION['idioma_cadencia'] = $idiomaPedido;
}
$idioma = $_SESSION['idioma_cadencia'] ?? 'es';

function tr(string $es, string $en): string
{
    return $GLOBALS['idioma'] === 'en' ? $en : $es;
}

function idiomaUrl(string $idiomaNuevo): string
{
    $parametros = $_GET;
    $parametros['lang'] = $idiomaNuevo;
    $pagina = basename($_SERVER['SCRIPT_NAME']);
    return htmlspecialchars($pagina . '?' . http_build_query($parametros), ENT_QUOTES, 'UTF-8');
}

function euros(float $importe): string
{
    return tr(number_format($importe, 2, ',', '.') . ' €', '€' . number_format($importe, 2, '.', ','));
}
