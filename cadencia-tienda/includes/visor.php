<?php
$nombre = escapar(nombreProducto($producto['nombre']));
$rutaImagen = $producto['imagen'] ?? '';
if ($colorInicial > 0) {
    $rutaImagen = recursoDeGiro($rutaImagen, '-color-' . $colorInicial . '.webp') ?: $rutaImagen;
}
$hoja = recursoDeGiro($rutaImagen, '-vistas.webp');
$video = recursoDeGiro($rutaImagen, '-giro.mp4');
?>
<?php if ($hoja || $video): ?>
    <div class="visor-producto" data-visor data-producto="<?= $nombre ?>" data-hoja="<?= htmlspecialchars($hoja, ENT_QUOTES, 'UTF-8') ?>" data-video="<?= htmlspecialchars($video, ENT_QUOTES, 'UTF-8') ?>">
        <div class="visor-encuadre">
            <button class="visor-foto" type="button" aria-label="<?= tr('Girar', 'Rotate') ?> <?= $nombre ?>">
                <img src="<?= escapar($rutaImagen) ?>" alt="<?= $nombre ?>" width="500" height="500" loading="lazy">
                <span class="visor-indicacion" aria-hidden="true"><?= tr('↻ Girar', '↻ Rotate') ?></span>
            </button>
        </div>
        <div class="visor-controles" hidden>
            <button type="button" data-anterior aria-label="<?= tr('Vista anterior', 'Previous view') ?>">←</button>
            <button type="button" data-girar><?= tr('Girar', 'Rotate') ?></button>
            <button type="button" data-siguiente aria-label="<?= tr('Vista siguiente', 'Next view') ?>">→</button>
        </div>
        <p class="visor-estado" aria-live="polite" hidden></p>
    </div>
<?php else: ?>
<a class="enlace-foto" href="producto.php?id=<?= (int)$producto['id'] ?>" aria-label="<?= tr('Ver', 'View') ?> <?= $nombre ?>">
    <?php if (!empty($producto['imagen'])): ?>
        <img class="foto-producto" src="<?= escapar($rutaImagen) ?>" alt="">
    <?php else: ?>
        <div class="imagen-falsa" aria-hidden="true">🛍️</div>
    <?php endif; ?>
</a>
<?php endif; ?>
