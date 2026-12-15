<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/productos-idioma.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/vistas.php';
require_once __DIR__ . '/includes/categorias.php';
exigirAdmin($pdo);

$productos = $pdo->query('SELECT id, nombre, precio, categoria FROM productos ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC);
$aviso = $_SESSION['admin_cadencia_aviso'] ?? '';
unset($_SESSION['admin_cadencia_aviso']);
?>
<!doctype html>
<html lang="<?= $idioma ?>">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= tr('Administrar productos', 'Manage products') ?> | Cadencia</title><link rel="stylesheet" href="css/estilos.css?v=7"></head>
<body>
<header class="cabecera"><a class="marca" href="index.php">Cadencia</a><a href="login.php"><?= tr('Mi cuenta', 'My account') ?></a><?php require __DIR__ . '/includes/selector-idioma.php'; ?></header>
<main class="contenedor">
    <p><a href="admin_contacto.php"><?= tr('Buzón de consultas', 'Contact inbox') ?></a></p>
    <h1><?= tr('Administrar productos', 'Manage products') ?></h1>
    <?php if ($aviso): ?><p class="mensaje-exito" role="status"><?= escapar($aviso) ?></p><?php endif; ?>
    <p><a class="boton-enlace" href="nuevo_producto.php"><?= tr('Añadir producto', 'Add product') ?></a></p>
    <div class="tabla-contenedor">
        <table>
            <thead><tr><th><?= tr('Producto', 'Product') ?></th><th><?= tr('Categoría', 'Category') ?></th><th><?= tr('Precio', 'Price') ?></th><th><?= tr('Acciones', 'Actions') ?></th></tr></thead>
            <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= escapar(nombreProducto($producto['nombre'])) ?></td>
                    <td><?= escapar($categorias[$producto['categoria']] ?? $producto['categoria']) ?></td>
                    <td><?= euros((float) $producto['precio']) ?></td>
                    <td><a href="editar_producto.php?id=<?= (int) $producto['id'] ?>"><?= tr('Editar', 'Edit') ?></a> ·
                        <a href="eliminar_producto.php?id=<?= (int) $producto['id'] ?>"><?= tr('Eliminar', 'Delete') ?></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main></body></html>
