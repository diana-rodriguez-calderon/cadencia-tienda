<div class="aviso-carrito aviso-carrito-flotante" data-aviso-cesta hidden>
    <p role="status" data-estado-cesta
       data-exito="<?= tr('Producto añadido a la cesta.', 'Item added to your cart.') ?>"
       data-error="<?= tr('No se pudo añadir el producto. Inténtalo de nuevo.', 'The item could not be added. Try again.') ?>"></p>
    <div class="acciones-aviso-cesta">
        <?php if (isset($filtro)): ?>
            <button type="button" data-seguir><?= tr('Seguir comprando', 'Keep shopping') ?></button>
        <?php else: ?>
            <a href="index.php#catalogo"><?= tr('Seguir comprando', 'Keep shopping') ?></a>
        <?php endif; ?>
        <a href="carrito.php"><?= tr('Ver cesta', 'View cart') ?></a>
    </div>
</div>
