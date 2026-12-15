<section class="campana-navidad" aria-labelledby="navidad-titulo" data-campana-navidad data-pausa>
    <div class="navidad-luces" aria-hidden="true"></div>
    <div class="navidad-nieve" aria-hidden="true">
        <?php foreach (range(0, 19) as $copo): ?>
            <span style="--x:<?= $copo * 5 + 2 ?>%;--s:<?= 2 + ($copo * 3 % 4) ?>px;--t:<?= 13 + ($copo * 3 % 8) ?>s;--d:-<?= 2 + ($copo * 7 % 14) ?>s"></span>
        <?php endforeach; ?>
    </div>
    <div>
        <h2 id="navidad-titulo"><?= tr('Navidad sobre ruedas', 'Christmas on wheels') ?></h2>
        <p><strong><?= DESCUENTO_NAVIDAD ?> % <?= tr('en cascos y gafas', 'off helmets and eyewear') ?></strong> · <?= tr('Hasta el 31 de diciembre', 'Until 31 December') ?></p>
    </div>
    <div class="campana-enlaces">
        <a href="index.php?categoria=cascos#catalogo"><?= tr('Ver cascos', 'Shop helmets') ?></a>
        <a href="index.php?categoria=gafas#catalogo"><?= tr('Ver gafas', 'Shop eyewear') ?></a>
    </div>
</section>
<script defer src="js/campana-navidad.js?v=2"></script>
