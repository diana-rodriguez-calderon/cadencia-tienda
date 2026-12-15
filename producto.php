<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/productos-idioma.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/vistas.php';
require_once __DIR__ . '/includes/colores.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$producto = false;
if ($id) {
    $consulta = $pdo->prepare('SELECT id, nombre, descripcion, precio, imagen FROM productos WHERE id = :id');
    $consulta->execute(['id' => $id]);
    $producto = $consulta->fetch(PDO::FETCH_ASSOC);
}

if (!$producto) {
    http_response_code(404);
}

$nombre = $producto ? nombreProducto($producto['nombre']) : tr('Producto no encontrado', 'Product not found');
$colorInicial = filter_input(INPUT_GET, 'color', FILTER_VALIDATE_INT) ?: 0;
if (!isset(coloresDeProducto($producto['imagen'] ?? '')[$colorInicial])) {
    $colorInicial = 0;
}
?>
<!doctype html>
<html lang="<?= $idioma ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escapar($nombre) ?> | Cadencia</title>
    <link rel="stylesheet" href="css/estilos.css?v=9">
    <script defer src="js/vistas-producto.js?v=4"></script>
    <script defer src="js/cesta.js?v=2"></script>
</head>
<body>
<header class="cabecera">
    <a class="marca" href="index.php">Cadencia</a>
    <a class="enlace-carrito" data-cesta data-etiqueta="<?= tr('Carrito', 'Cart') ?>" href="carrito.php"><?= tr('Carrito', 'Cart') ?> (<span class="contador-carrito"><?= array_sum($_SESSION['carrito_cadencia'] ?? []) ?></span>)</a>
<?php require __DIR__ . '/includes/selector-idioma.php'; ?></header>
<main class="contenedor">
    <p><a href="index.php"><?= tr('← Volver al catálogo', '← Back to the shop') ?></a></p>
    <h1><?= escapar($nombre) ?></h1>
    <?php if ($producto): ?>
        <div class="detalle-producto" data-producto-color>
            <?php require __DIR__ . '/includes/visor.php'; ?>
            <div>
                <p><?= escapar(descripcionProducto($producto['descripcion'])) ?></p>
                <p><strong><?= euros((float) $producto['precio']) ?></strong></p>
                <form action="agregar.php" method="post" data-agregar>
                    <input type="hidden" name="producto_id" value="<?= (int) $producto['id'] ?>">
                    <?php require __DIR__ . '/includes/selector-color.php'; ?>
                    <button type="submit"><?= tr('Añadir al carrito', 'Add to cart') ?></button>
                </form>
            </div>
        </div>
        <?php if (baseImagenProducto($producto['imagen'] ?? '') === 'carretera'): ?>
            <img class="foto-adicional-bici" src="img/bicicleta-adicional.jpg"
                 alt="<?= tr('Fotografía de muestra de una bicicleta de carretera verde salvia', 'Sample photograph of a sage green road bike') ?>"
                 width="1200" height="800" loading="lazy">
        <?php endif; ?>
    <?php endif; ?>
    <?php require __DIR__ . '/includes/aviso-carrito.php'; ?>
</main>
<?php require __DIR__ . '/includes/pie.php'; ?>
</body>
</html>
