<?php

function nombreProducto(string $nombre): string
{
    return match ($nombre) {
        'Carretera Azul Noche' => tr($nombre, 'Midnight Blue Road Bike'),
        'Gravel Arcilla' => tr($nombre, 'Clay Gravel Bike'),
        'Ciudad Marfil' => tr($nombre, 'Ivory City Bike'),
        'Casco Perla' => tr($nombre, 'Pearl Helmet'),
        'Casco Tierra' => tr($nombre, 'Earth Helmet'),
        'Casco Azul' => tr($nombre, 'Blue Helmet'),
        'Gafas Ámbar' => tr($nombre, 'Amber Eyewear'),
        'Gafas Violeta' => tr($nombre, 'Violet Eyewear'),
        'Gafas Iridiscentes' => tr($nombre, 'Iridescent Eyewear'),
        default => $nombre,
    };
}

function descripcionProducto(string $descripcion): string
{
    return match ($descripcion) {
        'Bicicleta de carretera con cuadro fino de acero y llantas de aluminio. Manillar curvo y neumáticos estrechos para asfalto. Materiales orientativos para esta ficha de demostración.', 'Cuadro de tubos finos, manillar curvo y neumáticos estrechos.' => tr($descripcion, 'Road bike with a slim steel frame and aluminium rims. Drop handlebars and narrow tyres for paved roads. Illustrative materials for this demo.'),
        'Bicicleta gravel con cuadro de aluminio y cubiertas de goma con dibujo. Manillar abierto para rutas por asfalto y pistas. Materiales orientativos para esta ficha de demostración.', 'Manillar abierto y cubiertas con dibujo para pistas de tierra.' => tr($descripcion, 'Gravel bike with an aluminium frame and treaded rubber tyres. Flared handlebars for roads and gravel tracks. Illustrative materials for this demo.'),
        'Bicicleta urbana con cuadro bajo de acero, guardabarros de plástico y portaequipajes metálico para trayectos diarios. Materiales orientativos para esta ficha de demostración.', 'Cuadro bajo, guardabarros y portaequipajes para el día a día.' => tr($descripcion, 'City bike with a step-through steel frame, plastic mudguards and a metal rear rack for daily rides. Illustrative materials for this demo.'),
        'Casco de perfil deportivo con carcasa de policarbonato, interior de espuma EPS y correas de nailon. Materiales orientativos para esta ficha de demostración.', 'Casco de perfil deportivo en gris perla y negro.' => tr($descripcion, 'Sport-profile helmet with a polycarbonate shell, EPS foam liner and nylon straps. Illustrative materials for this demo.'),
        'Casco ventilado con carcasa de policarbonato, interior de espuma EPS y correas de nailon con cierre ajustable. Materiales orientativos para esta ficha de demostración.', 'Casco marrón oscuro con abertura de ventilación y cierre ajustable.' => tr($descripcion, 'Vented helmet with a polycarbonate shell, EPS foam liner and adjustable nylon straps. Illustrative materials for this demo.'),
        'Casco de ciclismo con carcasa de policarbonato, interior de espuma EPS y correas de nailon. Materiales orientativos para esta ficha de demostración.', 'Casco azul claro con detalles negros.' => tr($descripcion, 'Cycling helmet with a polycarbonate shell, EPS foam liner and nylon straps. Illustrative materials for this demo.'),
        'Gafas envolventes con lente de policarbonato y montura de poliamida. La versión inicial lleva lente ámbar. Materiales orientativos para esta ficha de demostración.', 'Lente envolvente de color ámbar y montura negra.' => tr($descripcion, 'Wraparound glasses with a polycarbonate lens and a polyamide frame. The original colour uses an amber lens. Illustrative materials for this demo.'),
        'Gafas de lente panorámica de policarbonato, con patillas de poliamida y apoyo nasal de goma. Materiales orientativos para esta ficha de demostración.', 'Lente panorámica violeta con patillas negras.' => tr($descripcion, 'Panoramic polycarbonate lens, polyamide arms and a rubber nose pad. Illustrative materials for this demo.'),
        'Gafas de ciclismo con montura blanca de poliamida y lente de policarbonato con acabado iridiscente en la versión inicial. Materiales orientativos para esta ficha de demostración.', 'Lente azul y violeta con montura blanca.' => tr($descripcion, 'White polyamide frame and polycarbonate lens with an iridescent finish in the original colour. Illustrative materials for this demo.'),
        default => $descripcion,
    };
}
