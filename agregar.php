<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/colores.php';
require_once __DIR__ . '/includes/vistas.php';
 
$guardado = false;
$id = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
$color = filter_input(INPUT_POST, 'color', FILTER_VALIDATE_INT) ?? 0;
if ($id && $color !== false) {
    $consulta = $pdo->prepare('SELECT imagen FROM productos WHERE id = :id');
    $consulta->execute(['id' => $id]);
    if ($producto = $consulta->fetch(PDO::FETCH_ASSOC)) {
        $imagen = $producto['imagen'] ?? '';
        if ($color === 0 || (isset(coloresDeProducto($imagen)[$color]) && recursoDeGiro($imagen, '-color-' . $color . '.webp'))) {
            $guardado = true;
            $linea = $color ? "$id:$color" : $id;
            $_SESSION['carrito_cadencia'][$linea] = min(99, ($_SESSION['carrito_cadencia'][$linea] ?? 0) + 1);
        }
    }
}
 
if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
    header('Content-Type: application/json');
    http_response_code($guardado ? 200 : 422);
    echo json_encode(['cantidad' => array_sum($_SESSION['carrito_cadencia'] ?? [])]);
    exit;
}

require __DIR__ . '/includes/categorias.php';
$categoria = filter_input(INPUT_POST, 'categoria') ?? '';
$destino = isset($categorias[$categoria]) ? '?categoria=' . rawurlencode($categoria) : '';
$_SESSION['aviso_carrito'] = $guardado ? 'agregado' : 'error';
header('Location: index.php' . $destino . '#aviso-carrito', true, 303);
exit;