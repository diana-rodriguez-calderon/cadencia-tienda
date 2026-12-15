<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/vistas.php';
require_once __DIR__ . '/includes/recaptcha.php';

header('Cache-Control: no-store');
$temas = [
    'productos' => tr('Productos y tallas', 'Products and sizes'),
    'pedido' => tr('Compra de prueba', 'Test purchase'),
    'otro' => tr('Otra consulta', 'Other enquiry'),
];
$captcha = recaptchaCadencia();
$captchaSolicitado = $captcha['sitio'] || $captcha['secreto'];
$captchaConfigurado = $captcha['sitio'] && $captcha['secreto'];
$nombre = $email = $tema = $referencia = $mensaje = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarPost();
    $nombre = trim(filter_input(INPUT_POST, 'nombre') ?? '');
    $email = trim(filter_input(INPUT_POST, 'email') ?? '');
    $tema = filter_input(INPUT_POST, 'tema') ?? '';
    $referencia = trim(filter_input(INPUT_POST, 'referencia') ?? '');
    $mensaje = trim(filter_input(INPUT_POST, 'mensaje') ?? '');

    if (preg_match('/^.{1,100}$/us', $nombre) !== 1) {
        $errores['nombre'] = tr('Escribe un nombre de hasta 100 caracteres.', 'Enter a name of up to 100 characters.');
    }
    if (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = tr('Escribe un correo válido.', 'Enter a valid email address.');
    }
    if (!isset($temas[$tema])) {
        $errores['tema'] = tr('Elige un tema.', 'Choose a subject.');
    }
    if (preg_match('/^.{0,40}$/us', $referencia) !== 1) {
        $errores['referencia'] = tr('La referencia admite hasta 40 caracteres.', 'The reference can be up to 40 characters.');
    }
    if (preg_match('/^.{1,2000}$/us', $mensaje) !== 1) {
        $errores['mensaje'] = tr('Escribe un mensaje de hasta 2000 caracteres.', 'Enter a message of up to 2000 characters.');
    }
    if (trim(filter_input(INPUT_POST, 'web') ?? '') !== '' || time() - ($_SESSION['cadencia_ultimo_contacto'] ?? 0) < 30) {
        $errores['envio'] = tr('Espera unos segundos antes de enviar otra consulta.', 'Wait a few seconds before sending another message.');
    }

    if (!$errores && $captchaSolicitado
        && !verificarRecaptcha($captcha, filter_input(INPUT_POST, 'g-recaptcha-response') ?? '')) {
        $errores['captcha'] = tr('No se pudo validar reCAPTCHA. Vuelve a intentarlo.', 'reCAPTCHA verification failed. Please try again.');
    }

    if (!$errores) {
        try {
            $consulta = $pdo->prepare(
                'INSERT INTO mensajes_contacto (nombre, email, tema, referencia, mensaje, idioma) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $consulta->execute([$nombre, $email, $tema, $referencia ?: null, $mensaje, $idioma]);
            $_SESSION['cadencia_ultimo_contacto'] = time();
            $_SESSION['cadencia_contacto_ok'] = true;
            header('Location: contacto.php', true, 303);
            exit;
        } catch (PDOException $error) {
            error_log('Cadencia: no se pudo guardar una consulta. Código ' . $error->getCode());
            $errores['envio'] = tr('No se pudo guardar la consulta. Inténtalo más tarde o escríbenos por correo.', 'The message could not be saved. Try again later or email us.');
        }
    }
    http_response_code(422);
}

$enviado = !empty($_SESSION['cadencia_contacto_ok']);
unset($_SESSION['cadencia_contacto_ok']);
$tituloLegal = tr('Contacta con nosotros', 'Contact us');
require __DIR__ . '/includes/cabecera-legal.php';
?>
<div class="contacto-grid">
    <div>
        <?php if ($enviado): ?><p class="mensaje-exito" role="status"><?= tr('Tu consulta quedó guardada en el buzón de Cadencia.', 'Your message was saved in the Cadencia inbox.') ?></p><?php endif; ?>
        <?php if ($errores): ?>
            <ul class="mensaje-error" role="alert">
                <?php foreach ($errores as $error): ?><li><?= escapar($error) ?></li><?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form class="formulario-producto" method="post">
            <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
            <div hidden><label for="web">Website</label><input id="web" name="web" autocomplete="off"></div>
            <label for="nombre"><?= tr('Nombre y apellidos', 'Full name') ?></label>
            <input id="nombre" name="nombre" autocomplete="name" maxlength="100" required value="<?= escapar($nombre) ?>" <?= isset($errores['nombre']) ? 'aria-invalid="true"' : '' ?>>
            <label for="email"><?= tr('Correo electrónico', 'Email address') ?></label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="190" required value="<?= escapar($email) ?>" <?= isset($errores['email']) ? 'aria-invalid="true"' : '' ?>>
            <label for="tema"><?= tr('Tema', 'Subject') ?></label>
            <select id="tema" name="tema" required <?= isset($errores['tema']) ? 'aria-invalid="true"' : '' ?>>
                <option value=""><?= tr('Selecciona un tema', 'Select a subject') ?></option>
                <?php foreach ($temas as $clave => $etiqueta): ?>
                    <option value="<?= $clave ?>" <?= $tema === $clave ? 'selected' : '' ?>><?= $etiqueta ?></option>
                <?php endforeach; ?>
            </select>
            <label for="referencia"><?= tr('Referencia (opcional)', 'Reference (optional)') ?></label>
            <input id="referencia" name="referencia" maxlength="40" value="<?= escapar($referencia) ?>" <?= isset($errores['referencia']) ? 'aria-invalid="true"' : '' ?>>
            <label for="mensaje"><?= tr('Tu consulta', 'Your message') ?></label>
            <textarea id="mensaje" name="mensaje" rows="5" maxlength="2000" required <?= isset($errores['mensaje']) ? 'aria-invalid="true"' : '' ?>><?= escapar($mensaje) ?></textarea>
            <p><a href="privacidad.php"><?= tr('Cómo tratamos tus datos', 'How we handle your data') ?></a></p>
            <?php if ($captchaConfigurado): ?>
                <p><?= tr('Para verificar el envío puedes activar reCAPTCHA de Google. Al activarlo se carga un servicio externo.', 'To verify your submission, you can enable Google reCAPTCHA. This loads an external service.') ?>
                    <a href="https://policies.google.com/privacy"><?= tr('Privacidad de Google', 'Google Privacy Policy') ?></a> ·
                    <a href="https://policies.google.com/terms"><?= tr('Condiciones', 'Terms') ?></a>
                </p>
                <button type="button" id="activar-recaptcha" data-sitio="<?= escapar($captcha['sitio']) ?>" data-idioma="<?= $idioma ?>"
                    data-error="<?= tr('No se pudo cargar reCAPTCHA. Recarga la página para reintentar.', 'reCAPTCHA could not load. Reload the page to try again.') ?>"><?= tr('Activar reCAPTCHA', 'Enable reCAPTCHA') ?></button>
                <div id="captcha-contacto" aria-live="polite"></div>
                <script defer src="js/contacto-recaptcha.js"></script>
            <?php elseif ($captchaSolicitado): ?>
                <p class="mensaje-error" role="alert"><?= tr('La verificación está pendiente de configuración. Puedes escribirnos por correo.', 'Verification setup is incomplete. You can email us instead.') ?></p>
            <?php endif; ?>
            <button type="submit" <?= $captchaSolicitado ? 'disabled' : '' ?> id="enviar-contacto"><?= tr('Enviar consulta', 'Send message') ?></button>
        </form>
    </div>
    <aside class="contacto-ayuda" aria-labelledby="ayuda-contacto">
        <h2 id="ayuda-contacto"><?= tr('¿Necesitas ayuda?', 'Need help?') ?></h2>
        <p><?= tr('Pregúntanos por las bicicletas, los accesorios o la compra de prueba.', 'Ask us about bikes, accessories or the test checkout.') ?></p>
        <p><a href="mailto:dianarodriguez.global@gmail.com">dianarodriguez.global@gmail.com</a></p>
        <h3><?= tr('Horario de atención', 'Support hours') ?></h3>
        <p><?= tr('Horario de demostración: lunes a viernes, de 9:00 a 18:00 (hora peninsular española). Pendiente de confirmación.', 'Demo hours: Monday to Friday, 9:00 am to 6:00 pm (mainland Spain time). To be confirmed.') ?></p>
    </aside>
</div>
</main>
<?php require __DIR__ . '/includes/pie.php'; ?>
</body>
</html>
