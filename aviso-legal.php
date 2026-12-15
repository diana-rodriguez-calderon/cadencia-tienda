<?php
require_once __DIR__ . '/includes/idioma.php';
$tituloLegal = tr('Aviso legal', 'Legal notice');
require __DIR__ . '/includes/cabecera-legal.php';
?>
    <p><?= tr('Cadencia es una tienda de demostración creada para un ejercicio de clase. Esta versión funciona en un entorno local.', 'Cadencia is a demonstration shop built for a class project. This version runs locally.') ?></p>

    <h2><?= tr('Titular y contacto', 'Owner and contact details') ?></h2>
    <p><?= tr('Antes de publicar la tienda se completarán el nombre o la razón social del titular, el NIF, el domicilio y el correo de contacto. Si corresponde, se añadirán los datos de inscripción registral.', 'Before publication, the owner\'s name or company name, tax ID, address and contact email will be provided. Registration details will be added where applicable.') ?></p>

    <h2><?= tr('Catálogo y compra de prueba', 'Catalogue and test purchases') ?></h2>
    <p><?= tr('Las imágenes, los materiales y los precios se muestran como ejemplos. El carrito permite simular una compra. La simulación no genera un pedido real, un cobro ni un envío.', 'Images, materials and prices are examples. The cart lets you simulate a purchase. No order, charge or shipment is created.') ?></p>

    <h2><?= tr('Uso del entorno de clase', 'Using the classroom version') ?></h2>
    <p><?= tr('Usa datos inventados para registrar cuentas o probar el proceso de compra. El panel de administración está reservado a las cuentas autorizadas.', 'Use fictional details when registering or trying the checkout. The administration area is reserved for authorised accounts.') ?></p>
</main>
<?php require __DIR__ . '/includes/pie.php'; ?>
</body>
</html>
