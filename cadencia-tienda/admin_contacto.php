<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/vistas.php';
exigirAdmin($pdo);
header('Cache-Control: no-store');

$errorBuzon = false;
$mensajes = [];
try {
    $mensajes = $pdo->query('SELECT nombre, email, tema, referencia, mensaje, idioma, creado_en FROM mensajes_contacto ORDER BY id DESC LIMIT 100')->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    if ($error->getCode() !== '42S02') {
        throw $error;
    }
    $errorBuzon = true;
}
$tituloLegal = tr('Buzón de consultas', 'Contact inbox');
require __DIR__ . '/includes/cabecera-legal.php';
?>
<p><a href="admin_productos.php"><?= tr('Volver a administración', 'Back to administration') ?></a></p>
<?php if ($errorBuzon): ?>
    <p class="mensaje-error"><?= tr('Importa contacto.sql para activar el buzón.', 'Import contacto.sql to enable the inbox.') ?></p>
<?php elseif (!$mensajes): ?>
    <p><?= tr('Todavía no hay consultas.', 'No enquiries yet.') ?></p>
<?php endif; ?>
<?php foreach ($mensajes as $consulta): ?>
    <article class="contacto-ayuda">
        <h2><?= escapar($consulta['nombre']) ?></h2>
        <p><?= escapar($consulta['email']) ?> · <?= escapar($consulta['creado_en']) ?> · <?= escapar(strtoupper($consulta['idioma'])) ?></p>
        <?php $temas = ['productos'=>tr('Productos y tallas', 'Products and sizes'),'pedido'=>tr('Compra de prueba', 'Test purchase'),'otro'=>tr('Otra consulta', 'Other enquiry')]; ?>
        <p><?= escapar($temas[$consulta['tema']] ?? $consulta['tema']) ?><?= $consulta['referencia'] ? ' · ' . escapar($consulta['referencia']) : '' ?></p>
        <p><?= nl2br(escapar($consulta['mensaje'])) ?></p>
    </article>
<?php endforeach; ?>
</main>
</body>
</html>
