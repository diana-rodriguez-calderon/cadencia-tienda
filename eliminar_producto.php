<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/vistas.php';
exigirAdmin($pdo);

$metodo = $_SERVER['REQUEST_METHOD'];
if ($metodo !== 'GET') {
    comprobarPost();
}

$id = filter_input($metodo === 'POST' ? INPUT_POST : INPUT_GET, 'id', FILTER_VALIDATE_INT);
$consulta = $pdo->prepare('SELECT nombre FROM productos WHERE id = ?');
$consulta->execute([$id ?: 0]);
$nombre = $consulta->fetchColumn();
if ($nombre === false) {
    http_response_code(404);
    exit(tr('Producto no encontrado.', 'Product not found.'));
}

if ($metodo === 'POST') {
    $consulta = $pdo->prepare('DELETE FROM productos WHERE id = ?');
    $consulta->execute([$id]);
    foreach (array_keys($_SESSION['carrito_cadencia'] ?? []) as $linea) {
        if ((int) $linea === $id) {
            unset($_SESSION['carrito_cadencia'][$linea]);
        }
    }
    $_SESSION['admin_cadencia_aviso'] = tr('Producto eliminado.', 'Product deleted.');
    header('Location: admin_productos.php', true, 303);
    exit;
}
?>
<!doctype html>
<html lang="<?= $idioma ?>">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= tr('Eliminar producto', 'Delete product') ?> | Cadencia</title><link rel="stylesheet" href="css/estilos.css?v=7"></head>
<body><header class="cabecera"><?php require __DIR__ . '/includes/marca.php'; ?><?php require __DIR__ . '/includes/selector-idioma.php'; ?></header><main class="contenedor formulario-contenedor">
    <h1><?= tr('Eliminar producto', 'Delete product') ?></h1>
    <p><?= tr('¿Quieres eliminar', 'Delete') ?> <strong><?= escapar($nombre) ?></strong> <?= tr('del catálogo?', 'from the shop?') ?></p>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <button type="submit"><?= tr('Sí, eliminar producto', 'Yes, delete product') ?></button>
    </form>
    <p><a href="admin_productos.php"><?= tr('Cancelar y volver', 'Cancel and go back') ?></a></p>
</main></body></html>
