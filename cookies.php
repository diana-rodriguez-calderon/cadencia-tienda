<?php
require_once __DIR__ . '/includes/idioma.php';
$tituloLegal = tr('Política de cookies', 'Cookie policy');
$nombreSesion = htmlspecialchars(session_name(), ENT_QUOTES, 'UTF-8');
$duracion = (int) ini_get('session.cookie_lifetime');
require __DIR__ . '/includes/cabecera-legal.php';
?>
    <p><?= tr('La versión de clase de Cadencia utiliza una cookie técnica propia. Permite que PHP mantenga la sesión al pasar de una página a otra.', 'The classroom version of Cadencia uses a first-party essential cookie so PHP can maintain the session as you navigate.') ?></p>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr><th scope="col"><?= tr('Cookie', 'Cookie') ?></th><th scope="col"><?= tr('Finalidad', 'Purpose') ?></th><th scope="col"><?= tr('Duración', 'Duration') ?></th></tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row"><code><?= $nombreSesion ?></code></th>
                    <td><?= tr('Identifica la sesión necesaria para mantener el carrito y el inicio de sesión. El contenido del carrito se guarda en el servidor.', 'Identifies the session that keeps your cart and login active. The server stores the contents of the cart.') ?></td>
                    <td><?= $duracion > 0 ? number_format($duracion, 0, ',', '.') . tr(' segundos, según la configuración de PHP.', ' seconds, as configured in PHP.') : tr('Durante la sesión del navegador, según la configuración de PHP.', 'For the browser session, as configured in PHP.') ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <h2><?= tr('Gestión de la cookie', 'Managing the cookie') ?></h2>
    <p><?= tr('Puedes borrarla o bloquearla desde la configuración de tu navegador. Si la eliminas o la bloqueas, Cadencia puede perder el carrito o pedirte que vuelvas a iniciar sesión.', 'You can delete or block it in your browser settings. This may clear your cart or require you to sign in again.') ?></p>

    <h2><?= tr('Cookies opcionales', 'Optional cookies') ?></h2>
    <p><?= tr('Cadencia no integra herramientas de analítica ni publicidad. La sesión también recuerda el idioma seleccionado. Si el formulario ofrece reCAPTCHA, solo se carga al pulsar el botón de activación. Google puede utilizar cookies para esa verificación.', 'Cadencia does not integrate analytics or advertising tools. The session also remembers the selected language. If the contact form offers reCAPTCHA, it only loads when you activate it. Google may use cookies for that verification.') ?></p>
</main>
<?php require __DIR__ . '/includes/pie.php'; ?>
</body>
</html>
