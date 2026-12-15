<?php
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/seguridad.php';
exigirAdmin($pdo);

$idEdicion = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$idEdicion) {
    http_response_code(404);
    exit('Producto no encontrado.');
}
require __DIR__ . '/nuevo_producto.php';
