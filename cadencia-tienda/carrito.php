<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/productos-idioma.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/resumen-carrito.php';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $linea = filter_input(INPUT_POST, 'linea') ?? filter_input(INPUT_POST, 'producto_id');
    $existe = $linea !== null && isset($_SESSION['carrito_cadencia'][$linea]);
 
    if ($accion === 'vaciar') {
        $_SESSION['carrito_cadencia'] = [];
    } elseif ($existe && $accion === 'quitar') {
        unset($_SESSION['carrito_cadencia'][$linea]);
    } elseif ($existe && $accion === 'actualizar') {
        $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);
        if (!$cantidad || $cantidad < 1) {
            unset($_SESSION['carrito_cadencia'][$linea]);
        } else {
            $_SESSION['carrito_cadencia'][$linea] = min($cantidad, 99);
        }
    }
    header('Location: carrito.php');
    exit;
}
 
$carrito = $_SESSION['carrito_cadencia'] ?? [];
[$productos, $total, $descuento] = resumenCarrito($pdo, $carrito);
$retirados = count($productos) !== count($carrito);
if ($retirados) {
    $_SESSION['carrito_cadencia'] = array_intersect_key($carrito, array_flip(array_column($productos, 'linea')));
}
?>
<!doctype html>
<html lang="<?= $idioma ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= tr('Carrito', 'Cart') ?> | Cadencia</title>
    <link rel="stylesheet" href="css/estilos.css?v=7">
</head>
<body>
<header class="cabecera">
    <a class="marca" href="index.php">Cadencia</a>
    <a class="enlace-carrito" href="index.php#catalogo"><?= tr('Seguir comprando', 'Keep shopping') ?></a>
<?php require __DIR__ . '/includes/selector-idioma.php'; ?></header>
<main class="contenedor">
    <h1><?= tr('Tu carrito', 'Your cart') ?></h1>
    <?php if ($retirados): ?><p role="status"><?= tr('Retiramos del carrito los productos que ya no están disponibles.', 'We removed products that are no longer available from your cart.') ?></p><?php endif; ?>
    <?php if (!$productos): ?>
        <p><?= tr('El carrito está vacío.', 'Your cart is empty.') ?></p>
    <?php else: ?>
        <div class="tabla-contenedor"><table>
            <thead><tr><th><?= tr('Producto', 'Product') ?></th><th><?= tr('Precio', 'Price') ?></th><th><?= tr('Cantidad', 'Quantity') ?></th><th><?= tr('Subtotal', 'Subtotal') ?></th><th></th></tr></thead>
            <tbody>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= htmlspecialchars(nombreProducto($producto['nombre']), ENT_QUOTES, 'UTF-8') ?><?php if ($producto['color']): ?><br><small><?= htmlspecialchars(etiquetaColor($producto['color']), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></td>
                    <td><?= euros((float)$producto['precio']) ?></td>
                    <td><form class="form-cantidad" method="post">
                        <input type="hidden" name="accion" value="actualizar">
                        <input type="hidden" name="linea" value="<?= htmlspecialchars((string) $producto['linea'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="number" min="1" max="99" name="cantidad" value="<?= $producto['cantidad'] ?>" aria-label="<?= tr('Cantidad', 'Quantity') ?>">
                        <button class="boton-secundario" type="submit"><?= tr('Actualizar', 'Update') ?></button>
                    </form></td>
                    <td><?= euros($producto['subtotal']) ?></td>
                    <td><form method="post">
                        <input type="hidden" name="accion" value="quitar">
                        <input type="hidden" name="linea" value="<?= htmlspecialchars((string) $producto['linea'], ENT_QUOTES, 'UTF-8') ?>">
                        <button class="boton-texto" type="submit"><?= tr('Quitar', 'Remove') ?></button>
                    </form></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php if ($descuento > 0): ?>
            <p class="descuento-navidad"><?= tr('Descuento de Navidad', 'Christmas discount') ?> (<?= DESCUENTO_NAVIDAD ?> % <?= tr('en cascos y gafas', 'on helmets and eyewear') ?>): −<?= euros($descuento) ?></p>
        <?php endif; ?>
        <div class="total"><strong><?= tr('Total:', 'Total:') ?> <?= euros($total) ?></strong>
            <form method="post"><input type="hidden" name="accion" value="vaciar"><button class="boton-secundario" type="submit"><?= tr('Vaciar carrito', 'Empty cart') ?></button></form>
        </div>
        <p><a class="boton-enlace" href="pago_simulado.php"><?= tr('Continuar al pago', 'Continue to checkout') ?></a></p>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/pie.php'; ?>
</body>
</html>