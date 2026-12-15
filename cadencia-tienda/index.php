<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/productos-idioma.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/vistas.php';
require_once __DIR__ . '/includes/colores.php';
require_once __DIR__ . '/includes/navidad.php';
$campanaActiva = campanaNavidadActiva();
 
require_once __DIR__ . '/includes/categorias.php';

$filtro = filter_input(INPUT_GET, 'categoria') ?? '';
if (!isset($categorias[$filtro])) {
    $filtro = '';
}
$sql = 'SELECT id, nombre, descripcion, precio, imagen, categoria FROM productos';
if ($filtro !== '') {
    $sql .= ' WHERE categoria = :categoria';
}
$consulta = $pdo->prepare($sql . ' ORDER BY id');
$consulta->execute($filtro !== '' ? ['categoria' => $filtro] : []);
$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);
$numeroCarrito = array_sum($_SESSION['carrito_cadencia'] ?? []);
?>
<!doctype html>
<html lang="<?= $idioma ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= tr('Cadencia | Bicicletas y accesorios', 'Cadencia | Bikes and cycling gear') ?></title>
    <meta name="description" content="<?= tr('Bicicletas de carretera, gravel y ciudad, cascos y gafas de ciclismo.', 'Road, gravel and city bikes, cycling helmets and eyewear.') ?>">
    <link rel="stylesheet" href="css/estilos.css?v=9">
    <script defer src="js/vistas-producto.js?v=4"></script>
    <script defer src="js/cesta.js?v=2"></script>
</head>
<body>
<header class="cabecera">
    <?php require __DIR__ . '/includes/marca.php'; ?>
    <nav class="menu-principal" aria-label="<?= tr('Navegación principal', 'Main navigation') ?>"><a href="index.php#catalogo"><?= tr('Bicicletas y accesorios', 'Bikes and gear') ?></a> <a href="contacto.php"><?= tr('Contacto', 'Contact') ?></a></nav>
    <nav class="acciones-compra" aria-label="<?= tr('Cuenta y compra', 'Account and shopping') ?>">
        <a class="accion-compra" href="login.php">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="8" r="3.3"/>
                <path d="M5 20v-1a7 7 0 0 1 14 0v1"/>
            </svg>
            <span class="texto-accion"><?= tr('Mi cuenta', 'My account') ?></span>
        </a>
        <a class="accion-compra accion-carrito" data-cesta data-etiqueta="<?= tr('Carrito', 'Cart') ?>" href="carrito.php"
           aria-label="<?= tr('Carrito', 'Cart') ?>, <?= $numeroCarrito ?> <?= $numeroCarrito === 1 ? tr('artículo', 'item') : tr('artículos', 'items') ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M2.5 4h3l2.4 11h10.8l2.3-7.5H6.3"/>
                <circle cx="9.5" cy="19.5" r="1"/>
                <circle cx="17.5" cy="19.5" r="1"/>
            </svg>
            <span class="texto-accion" aria-hidden="true"><?= tr('Carrito', 'Cart') ?></span>
            <span class="contador-carrito" aria-hidden="true"><?= $numeroCarrito ?></span>
        </a>
    </nav>
<?php require __DIR__ . '/includes/selector-idioma.php'; ?>
</header>
<main>
    <?php if ($campanaActiva && $filtro === ''): ?>
        <?php require __DIR__ . '/includes/banner-navidad.php'; ?>
    <?php endif; ?>
    <?php if ($filtro === ''): ?>
        <section class="portada" aria-labelledby="titular">
            <div class="portada-texto">
                <h1 id="titular"><?= tr('Tu próxima ruta', 'Your next ride') ?><br><?= tr('empieza aquí.', 'starts here.') ?></h1>
                <p><?= tr('Bicicletas para asfalto, pistas y ciudad.', 'Bikes for roads, trails and city streets.') ?></p>
                <a class="boton-enlace" href="#catalogo"><?= tr('Explorar catálogo', 'Explore the shop') ?></a>
            </div>
            <img class="portada-bici" src="img/portada-carretera.webp" alt="<?= tr('Bicicleta de carretera azul con cuadro fino', 'Blue road bike with a slim frame') ?>" width="1000" height="700" fetchpriority="high">
        </section>
    <?php endif; ?>
    <section class="contenedor" id="catalogo">
        <?php if ($filtro): ?>
            <h1><?= $categorias[$filtro] ?></h1>
        <?php else: ?>
            <h2 class="titulo-catalogo"><?= tr('Catálogo', 'Shop') ?></h2>
        <?php endif; ?>
        <nav class="filtros" aria-label="<?= tr('Categorías', 'Categories') ?>">
            <a href="index.php#catalogo" <?= $filtro === '' ? 'aria-current="page"' : '' ?>><?= tr('Todo', 'All') ?></a>
            <?php foreach ($categorias as $clave => $etiqueta): ?>
                <a href="index.php?categoria=<?= $clave ?>#catalogo" <?= $filtro === $clave ? 'aria-current="page"' : '' ?>><?= $etiqueta ?></a>
            <?php endforeach; ?>
        </nav>
    <?php if (!$productos): ?>
        <p><?= tr('Aún no hay productos en esta categoría.', 'There are no products in this category yet.') ?></p>
    <?php else: ?>
        <?php if (!empty($_SESSION['aviso_carrito'])): ?>
            <aside id="aviso-carrito" class="aviso-carrito" role="status">
                <p><?= $_SESSION['aviso_carrito'] === 'agregado' ? tr('Producto añadido a la cesta.', 'Item added to your cart.') : tr('No se pudo añadir el producto.', 'The item could not be added.') ?></p>
                <a href="#catalogo"><?= tr('Seguir comprando', 'Keep shopping') ?></a>
                <a href="carrito.php"><?= tr('Ver cesta', 'View cart') ?></a>
            </aside>
            <?php unset($_SESSION['aviso_carrito']); ?>
            <?php endif; ?>
            <section class="productos">
            <?php foreach ($productos as $producto): ?>
                <article class="tarjeta" data-producto-color>
                    <?php $colorInicial = 0; require __DIR__ . '/includes/visor.php'; ?>
                    <div class="contenido-tarjeta">
                        <p class="categoria-tarjeta"><?= $categorias[$producto['categoria']] ?? '' ?><?php if ($campanaActiva && categoriaNavidad($producto['categoria'])): ?> <span class="etiqueta-navidad">−<?= DESCUENTO_NAVIDAD ?> %</span><?php endif; ?></p>
                        <h2><a data-enlace-producto href="producto.php?id=<?= (int)$producto['id'] ?>"><?= htmlspecialchars(nombreProducto($producto['nombre']), ENT_QUOTES, 'UTF-8') ?></a></h2>
                        <p><?= htmlspecialchars(descripcionProducto($producto['descripcion']), ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="pie-tarjeta">
                            <strong><?= euros((float)$producto['precio']) ?></strong>
                            <form action="agregar.php" method="post" data-agregar>
                                <?php if (!empty($filtro)): ?><input type="hidden" name="categoria" value="<?= escapar($filtro) ?>"><?php endif; ?>
                                <input type="hidden" name="producto_id" value="<?= (int)$producto['id'] ?>">
                                <?php require __DIR__ . '/includes/selector-color.php'; ?>
                                <button type="submit"><?= tr('Añadir', 'Add') ?></button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
    </section>
    <?php require __DIR__ . '/includes/aviso-carrito.php'; ?>
</main>
<?php require __DIR__ . '/includes/pie.php'; ?>
</body>
</html>