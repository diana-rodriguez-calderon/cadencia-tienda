<?php
require_once __DIR__ . '/vistas.php';

function coloresDeProducto(string $imagen): array
{
    $paletas = [
        'carretera' => ['Azul noche', 'Burdeos', 'Verde bosque', 'Marfil'],
        'gravel' => ['Arcilla', 'Verde oliva', 'Azul petróleo', 'Grafito'],
        'ciudad' => ['Marfil', 'Verde salvia', 'Azul cielo', 'Rosa empolvado'],
        'casco-perla' => ['Gris perla', 'Negro mate', 'Rojo coral', 'Verde oliva'],
        'casco-tierra' => ['Marrón tierra', 'Blanco', 'Azul marino', 'Gris grafito'],
        'casco-azul' => ['Azul claro', 'Blanco', 'Negro', 'Rojo'],
        'gafas-ambar' => ['Ámbar', 'Azul espejo', 'Rosa espejo', 'Gris humo'],
        'gafas-violeta' => ['Violeta', 'Ámbar', 'Azul espejo', 'Gris humo'],
        'gafas-iridiscentes' => ['Iridiscente', 'Rojo espejo', 'Dorado espejo', 'Gris humo'],
    ];

    return $paletas[baseImagenProducto($imagen)] ?? [];
}

function etiquetaColor(string $color): string
{
    $traducciones = [
        'Azul noche' => 'Midnight blue', 'Burdeos' => 'Burgundy', 'Verde bosque' => 'Forest green',
        'Marfil' => 'Ivory', 'Arcilla' => 'Clay', 'Verde oliva' => 'Olive green',
        'Azul petróleo' => 'Petrol blue', 'Grafito' => 'Graphite', 'Verde salvia' => 'Sage green',
        'Azul cielo' => 'Sky blue', 'Rosa empolvado' => 'Dusty pink', 'Gris perla' => 'Pearl grey',
        'Negro mate' => 'Matte black', 'Rojo coral' => 'Coral red', 'Marrón tierra' => 'Earth brown',
        'Blanco' => 'White', 'Azul marino' => 'Navy blue', 'Gris grafito' => 'Graphite grey',
        'Azul claro' => 'Light blue', 'Negro' => 'Black', 'Rojo' => 'Red', 'Ámbar' => 'Amber',
        'Azul espejo' => 'Blue mirror', 'Rosa espejo' => 'Pink mirror', 'Gris humo' => 'Smoke grey',
        'Violeta' => 'Violet', 'Iridiscente' => 'Iridescent', 'Rojo espejo' => 'Red mirror',
        'Dorado espejo' => 'Gold mirror',
    ];
    return tr($color, $traducciones[$color] ?? $color);
}
