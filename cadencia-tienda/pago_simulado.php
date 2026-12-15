<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/productos-idioma.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/vistas.php';
require_once __DIR__ . '/includes/resumen-carrito.php';

header('Cache-Control: no-store');
$carrito = $_SESSION['carrito_cadencia'] ?? [];
[$productos, $total, $descuento] = resumenCarrito($pdo, $carrito);
$resumen = hash('sha256', serialize([$carrito, $productos, $total, $descuento]));
$metodosPago = [
    'tarjeta' => tr('Tarjeta bancaria', 'Bank card'),
    'paypal' => 'PayPal',
    'bizum' => 'Bizum',
    'klarna' => 'Klarna',
];
$agenciasEnvio = ['dhl' => 'DHL', 'ups' => 'UPS', 'correos-express' => 'Correos Express'];
$agencia = 'dhl';
$metodo = 'tarjeta';
$nombre = $email = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarPost();
    $nombre = trim(filter_input(INPUT_POST, 'nombre') ?? '');
    $email = trim(filter_input(INPUT_POST, 'email') ?? '');
    $metodo = filter_input(INPUT_POST, 'metodo') ?? '';
    if (!isset($metodosPago[$metodo])) {
        $errores['metodo'] = tr('Selecciona un método de pago.', 'Choose a payment method.');
    }
    $agencia = filter_input(INPUT_POST, 'agencia') ?? '';
    if (!isset($agenciasEnvio[$agencia])) {
        $errores['agencia'] = tr('Selecciona una agencia de envío.', 'Choose a shipping carrier.');
    }
    $revision = filter_input(INPUT_POST, 'revision') ?? '';

    if (!$productos || !hash_equals($resumen, $revision) || count($productos) !== count($carrito)) {
        $errores['resumen'] = tr('El carrito ha cambiado. Vuelve al carrito y revisa los productos.', 'Your cart changed. Go back and review the items.');
    }
    if (preg_match('/^.{1,100}$/us', $nombre) !== 1) {
        $errores['nombre'] = tr('Introduce un nombre de hasta 100 caracteres.', 'Enter a name of up to 100 characters.');
    }
    if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = tr('Introduce un correo electrónico válido.', 'Enter a valid email address.');
    }

    if (!$errores) {
        unset($_SESSION['carrito_cadencia']);
        $_SESSION['pago_cadencia_total'] = $total;
        $_SESSION['pago_cadencia_metodo'] = $metodo;
        $_SESSION['pago_cadencia_agencia'] = $agencia;
        header('Location: pago_simulado.php', true, 303);
        exit;
    }
    http_response_code(422);
}

$importeConfirmado = $_SESSION['pago_cadencia_total'] ?? null;
$metodoConfirmado = $metodosPago[$_SESSION['pago_cadencia_metodo'] ?? ''] ?? null;
$agenciaConfirmada = $agenciasEnvio[$_SESSION['pago_cadencia_agencia'] ?? ''] ?? null;
unset($_SESSION['pago_cadencia_total'], $_SESSION['pago_cadencia_metodo'], $_SESSION['pago_cadencia_agencia']);
?>
<!doctype html>
<html lang="<?= $idioma ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= tr('Pago', 'Checkout') ?> | Cadencia</title>
    <link rel="stylesheet" href="css/estilos.css?v=8">
</head>
<body>
<header class="cabecera"><a class="marca" href="index.php">Cadencia</a><a href="carrito.php"><?= tr('Carrito', 'Cart') ?></a><?php require __DIR__ . '/includes/selector-idioma.php'; ?></header>
<main class="contenedor formulario-contenedor">
    <?php if ($importeConfirmado !== null): ?>
        <h1><?= tr('Pago simulado completado', 'Test payment completed') ?></h1>
        <p class="mensaje-exito" role="status"><?= tr('Importe simulado:', 'Test amount:') ?> <?= escapar(is_numeric($importeConfirmado) ? euros((float) $importeConfirmado) : $importeConfirmado) ?>. <?= tr('No se realizó ningún cobro.', 'No payment was charged.') ?></p>
        <?php if ($metodoConfirmado !== null): ?>
            <p><?= tr('Método elegido', 'Selected method') ?> · <?= escapar($metodoConfirmado) ?></p>
        <?php endif; ?>
        <?php if ($agenciaConfirmada !== null): ?>
            <p><?= tr('Agencia seleccionada', 'Selected carrier') ?> · <?= escapar($agenciaConfirmada) ?>. <?= tr('No se realizará ningún envío.', 'Nothing will be shipped.') ?></p>
        <?php endif; ?>
        <p><a href="index.php"><?= tr('Volver a la tienda', 'Back to the shop') ?></a></p>
    <?php else: ?>
        <h1><?= tr('Pago', 'Checkout') ?></h1>
        <?php if (isset($errores['resumen'])): ?>
            <p class="mensaje-error" role="alert"><?= escapar($errores['resumen']) ?></p>
        <?php elseif (!$productos): ?>
            <p><?= tr('Tu carrito está vacío.', 'Your cart is empty.') ?></p>
        <?php elseif (count($productos) !== count($carrito)): ?>
            <p class="mensaje-error"><?= tr('Hay productos del carrito que ya no están disponibles. Revisa el carrito antes de continuar.', 'Some items are no longer available. Review your cart before continuing.') ?></p>
        <?php else: ?>
            <p class="intro"><?= tr('Usa un nombre y un correo inventados para esta simulación.', 'Use a fictional name and email address for this test.') ?></p>
            <div class="tabla-contenedor">
                <table>
                    <thead><tr><th scope="col"><?= tr('Producto', 'Product') ?></th><th scope="col"><?= tr('Cantidad', 'Quantity') ?></th><th scope="col"><?= tr('Subtotal', 'Subtotal') ?></th></tr></thead>
                    <tbody>
                    <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?= escapar(nombreProducto($producto['nombre'])) ?><?php if ($producto['color']): ?><br><small><?= escapar(etiquetaColor($producto['color'])) ?></small><?php endif; ?></td>
                            <td><?= $producto['cantidad'] ?></td>
                            <td><?= euros($producto['subtotal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <?php if ($descuento > 0): ?>
                            <tr><th scope="row" colspan="2"><?= tr('Descuento de Navidad', 'Christmas discount') ?></th><td>−<?= euros($descuento) ?></td></tr>
                        <?php endif; ?>
                        <tr><th scope="row" colspan="2">Total</th><td><?= euros($total) ?></td></tr></tfoot>
                </table>
            </div>
            <form class="formulario-producto" method="post">
                <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
                <input type="hidden" name="revision" value="<?= $resumen ?>">
                <label for="nombre"><?= tr('Nombre', 'Name') ?></label>
                <input id="nombre" name="nombre" maxlength="100" required value="<?= escapar($nombre) ?>"
                       <?= isset($errores['nombre']) ? 'aria-invalid="true" aria-describedby="error-nombre"' : '' ?>>
                <?php if (isset($errores['nombre'])): ?><p class="mensaje-error" id="error-nombre" role="alert"><?= escapar($errores['nombre']) ?></p><?php endif; ?>
                <label for="email"><?= tr('Correo electrónico', 'Email address') ?></label>
                <input id="email" name="email" type="email" maxlength="190" required value="<?= escapar($email) ?>"
                       <?= isset($errores['email']) ? 'aria-invalid="true" aria-describedby="error-email"' : '' ?>>
                <?php if (isset($errores['email'])): ?><p class="mensaje-error" id="error-email" role="alert"><?= escapar($errores['email']) ?></p><?php endif; ?>
                <label for="agencia"><?= tr('Agencia de envío', 'Shipping carrier') ?></label>
                <select id="agencia" name="agencia" required
                        <?= isset($errores['agencia']) ? 'aria-invalid="true" aria-describedby="error-agencia"' : '' ?>>
                    <option value=""><?= tr('Selecciona una agencia', 'Choose a carrier') ?></option>
                    <?php foreach ($agenciasEnvio as $clave => $etiqueta): ?>
                        <option value="<?= $clave ?>" <?= $agencia === $clave ? 'selected' : '' ?>><?= escapar($etiqueta) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errores['agencia'])): ?><p class="mensaje-error" id="error-agencia" role="alert"><?= escapar($errores['agencia']) ?></p><?php endif; ?>
                <fieldset class="metodos-pago">
                    <legend><?= tr('Método de pago', 'Payment method') ?></legend>
                    <div class="opciones-pago">
                        <?php foreach ($metodosPago as $clave => $etiqueta): ?>
                            <label class="opcion-pago">
                                <input type="radio" name="metodo" value="<?= $clave ?>" <?= $metodo === $clave ? 'checked' : '' ?> required>
                                <img class="icono-pago icono-pago-<?= $clave ?>" src="img/pagos/<?= $clave ?>.svg" alt="">
                                <span><?= escapar($etiqueta) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <?php if (isset($errores['metodo'])): ?><p class="mensaje-error" role="alert"><?= escapar($errores['metodo']) ?></p><?php endif; ?>
                </fieldset>
                <button type="submit"><?= tr('Simular pago', 'Simulate payment') ?></button>
            </form>
        <?php endif; ?>
        <p><a href="carrito.php"><?= tr('Volver al carrito', 'Back to cart') ?></a></p>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/pie.php'; ?>
</body>
</html>
