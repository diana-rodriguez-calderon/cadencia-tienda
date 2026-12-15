<footer class="pie-sitio pie-cadencia">
    <div>
        <?php require __DIR__ . '/marca.php'; ?>
        <p><?= tr('Bicicletas y accesorios para tu próxima ruta.', 'Bikes and gear for your next ride.') ?></p>
    </div>
    <div>
        <h2><?= tr('Tienda', 'Shop') ?></h2>
        <nav class="pie-enlaces" aria-label="<?= tr('Tienda', 'Shop') ?>">
            <a href="index.php#catalogo"><?= tr('Catálogo', 'Shop') ?></a>
            <a href="carrito.php"><?= tr('Carrito', 'Cart') ?></a>
            <a href="contacto.php"><?= tr('Contacta con nosotros', 'Contact us') ?></a>
            <a href="login.php"><?= tr('Mi cuenta', 'My account') ?></a>
        </nav>
    </div>
    <div>
        <h2><?= tr('Información legal', 'Legal information') ?></h2>
        <nav class="pie-enlaces" aria-label="<?= tr('Información legal', 'Legal information') ?>">
            <a href="aviso-legal.php"><?= tr('Aviso legal', 'Legal notice') ?></a>
            <a href="privacidad.php"><?= tr('Privacidad', 'Privacy') ?></a>
            <a href="cookies.php"><?= tr('Cookies', 'Cookies') ?></a>
        </nav>
    </div>
    <div>
        <h2><?= tr('Contacto', 'Contact') ?></h2>
        <div class="pie-enlaces">
            <a href="mailto:dianarodriguez.global@gmail.com"><span class="icono-red" aria-hidden="true">✉</span> dianarodriguez.global@gmail.com</a>
            <a href="https://www.linkedin.com/in/diana-rodriguez-calder%C3%B3n-03226b192/"><span class="icono-red icono-linkedin" aria-hidden="true">in</span> <?= tr('LinkedIn de Diana Rodríguez', 'Diana Rodríguez on LinkedIn') ?></a>
        </div>
    </div>
</footer>
