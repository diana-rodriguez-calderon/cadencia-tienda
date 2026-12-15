<?php
require_once __DIR__ . '/includes/idioma.php';
$tituloLegal = tr('Política de privacidad', 'Privacy policy');
require __DIR__ . '/includes/cabecera-legal.php';
?>
    <p><?= tr('Este documento explica qué datos utiliza la versión de clase de Cadencia. La identidad y el contacto del responsable se completarán antes de publicar la tienda.', 'This page explains which data the classroom version uses. The controller\'s identity and contact details will be provided before publication.') ?></p>

    <h2><?= tr('Datos y finalidad', 'Data and purpose') ?></h2>
    <ul>
        <li><strong><?= tr('Cuenta.', 'Account.') ?></strong> <?= tr('El nombre y el correo identifican la cuenta local. La contraseña se guarda como un hash y el rol controla el acceso administrativo.', 'Your name and email identify your local account. The password is stored as a hash and the role controls administrative access.') ?></li>
        <li><strong><?= tr('Sesión y carrito.', 'Session and cart.') ?></strong> <?= tr('Los datos de sesión conservan el carrito y la preferencia de idioma.', 'Session data keeps your cart and language preference.') ?> <a href="cookies.php"><?= tr('Política de cookies', 'Cookie policy') ?></a></li>
        <li><strong><?= tr('Pago simulado.', 'Test payment.') ?></strong> <?= tr('Se comprueban los datos de prueba al enviar el formulario. La aplicación no guarda pedidos ni solicita datos bancarios.', 'Test details are checked on submission. The application does not store orders or request bank details.') ?></li>
        <li><strong><?= tr('Consultas.', 'Enquiries.') ?></strong> <?= tr('El nombre, correo, tema, referencia opcional, mensaje, idioma y fecha se guardan en la base de datos local para que la administración pueda revisar la consulta.', 'Your name, email, subject, optional reference, message, language and submission date are stored in the local database so an administrator can review your enquiry.') ?></li>
    </ul>

    <h2><?= tr('Conservación y acceso', 'Retention and access') ?></h2>
    <p><?= tr('Las cuentas y consultas permanecen en la base local hasta su eliminación. La duración de la sesión depende de PHP. Si se configura reCAPTCHA y se activa en el formulario, Google procesa los datos necesarios para verificar el envío.', 'Accounts and enquiries remain in the local database until deleted. The session duration depends on PHP. If reCAPTCHA is configured and enabled on the form, Google processes the data needed to verify the submission.') ?></p>

    <h2><?= tr('Derechos y publicación', 'Rights and publication') ?></h2>
    <p><?= tr('Antes de publicar, se completarán la base jurídica, los plazos de conservación, los destinatarios que correspondan y el canal para ejercer los derechos de acceso, rectificación, supresión y demás derechos aplicables. También se incluirá la información para presentar una reclamación ante la autoridad de control.', 'Before publication, the legal basis, retention periods, applicable recipients and a channel for exercising rights such as access, rectification and erasure will be provided, together with information on lodging a complaint with the supervisory authority.') ?></p>
</main>
<?php require __DIR__ . '/includes/pie.php'; ?>
</body>
</html>
