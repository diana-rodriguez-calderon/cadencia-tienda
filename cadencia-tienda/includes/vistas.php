<?php

function baseImagenProducto(string $imagen): string
{
    if (!preg_match('~^img/([a-z0-9_-]+)[.][a-z0-9]+$~i', $imagen, $partes)) {
        return '';
    }
    return preg_replace('/-subida-[a-f0-9]{32}$/', '', $partes[1]);
}

function recursoDeGiro(string $imagen, string $sufijo): string
{
    $base = baseImagenProducto($imagen);
    if ($base === '') {
        return '';
    }
    $ruta = 'img/' . $base . $sufijo;
    return is_file(__DIR__ . '/../' . $ruta) ? $ruta : '';
}

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}
