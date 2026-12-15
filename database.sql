CREATE DATABASE IF NOT EXISTS tienda_cadencia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_cadencia;

CREATE TABLE IF NOT EXISTS productos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(8,2) UNSIGNED NOT NULL,
    imagen VARCHAR(255) DEFAULT NULL,
    categoria VARCHAR(24) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (nombre),
    INDEX (categoria)
);

INSERT IGNORE INTO productos (nombre, descripcion, precio, imagen, categoria) VALUES
('Carretera Azul Noche', 'Cuadro de tubos finos, manillar curvo y neumáticos estrechos.', 899.00, 'img/carretera.webp', 'carretera'),
('Gravel Arcilla', 'Manillar abierto y cubiertas con dibujo para pistas de tierra.', 1149.00, 'img/gravel.webp', 'gravel'),
('Ciudad Marfil', 'Cuadro bajo, guardabarros y portaequipajes para el día a día.', 449.00, 'img/ciudad.webp', 'ciudad'),
('Casco Perla', 'Casco de perfil deportivo en gris perla y negro.', 79.00, 'img/casco-perla.webp', 'cascos'),
('Casco Tierra', 'Casco marrón oscuro con abertura de ventilación y cierre ajustable.', 69.00, 'img/casco-tierra.webp', 'cascos'),
('Casco Azul', 'Casco azul claro con detalles negros.', 59.00, 'img/casco-azul.webp', 'cascos'),
('Gafas Ámbar', 'Lente envolvente de color ámbar y montura negra.', 39.00, 'img/gafas-ambar.webp', 'gafas'),
('Gafas Violeta', 'Lente panorámica violeta con patillas negras.', 49.00, 'img/gafas-violeta.webp', 'gafas'),
('Gafas Iridiscentes', 'Lente azul y violeta con montura blanca.', 45.00, 'img/gafas-iridiscentes.webp', 'gafas');
