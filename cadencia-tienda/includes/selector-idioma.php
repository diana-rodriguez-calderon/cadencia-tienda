<nav class="idiomas-cadencia" aria-label="<?= tr('Idioma', 'Language') ?>">
    <a href="<?= idiomaUrl('es') ?>" lang="es" aria-label="Español" <?= $idioma === 'es' ? 'aria-current="true"' : '' ?>>ES</a>
    <a href="<?= idiomaUrl('en') ?>" lang="en" aria-label="English" <?= $idioma === 'en' ? 'aria-current="true"' : '' ?>>EN</a>
</nav>
