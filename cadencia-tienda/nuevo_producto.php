<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/categorias.php';
 
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/subir-imagen.php';
exigirAdmin($pdo);

$editando = isset($idEdicion);
$producto = [];
if ($editando) {
    $consulta = $pdo->prepare('SELECT nombre, descripcion, precio, categoria, imagen FROM productos WHERE id = ?');
    $consulta->execute([$idEdicion]);
    $producto = $consulta->fetch(PDO::FETCH_ASSOC);
    if (!$producto) {
        http_response_code(404);
        exit(tr('Producto no encontrado.', 'Product not found.'));
    }
}
$titulo = $editando ? tr('Editar producto', 'Edit product') : tr('Añadir producto', 'Add product');
$errores = [];
$nombre = $producto['nombre'] ?? '';
$descripcion = $producto['descripcion'] ?? '';
$precio = $producto['precio'] ?? '';
$categoria = $producto['categoria'] ?? '';
$imagen = $producto['imagen'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_SERVER['CONTENT_LENGTH']) && !$_POST && !$_FILES) {
        http_response_code(413);
        exit(tr('No se pudo recibir el formulario. Selecciona una foto de hasta 2 MB y vuelve a intentarlo.', 'The form could not be received. Select a photo of up to 2 MB and try again.'));
    }
    comprobarPost();
    $nombre = trim(filter_input(INPUT_POST, 'nombre') ?? '');
    $descripcion = trim(filter_input(INPUT_POST, 'descripcion') ?? '');
    $precio = trim(filter_input(INPUT_POST, 'precio') ?? '');
 
    $categoria = filter_input(INPUT_POST, 'categoria') ?? '';
    $imagen = trim(filter_input(INPUT_POST, 'imagen') ?? $imagen);
    if (!isset($categorias[$categoria])) {
        $errores[] = tr('Elige una categoría.', 'Choose a category.');
    }
    if ($imagen !== '' && $imagen !== ($producto['imagen'] ?? null) && (!preg_match('~^img/[a-z0-9_-]+[.](png|jpe?g|webp)$~i', $imagen) || !is_file(__DIR__ . '/' . $imagen))) {
        $errores[] = tr('Introduce una ruta de imagen existente dentro de img/.', 'Enter the path to an existing image in img/.');
    }
    if ($nombre === '' || preg_match('/^.{1,100}$/us', $nombre) !== 1) {
        $errores[] = tr('Escribe un nombre de hasta 100 caracteres.', 'Enter a name of up to 100 characters.');
    }
    if ($descripcion === '') {
        $errores[] = tr('Escribe una descripción.', 'Enter a description.');
    }
    if (!preg_match('/^\d{1,6}(?:[.]\d{1,2})?$/D', $precio)) {
        $errores[] = tr('Escribe un precio válido, igual o mayor que cero.', 'Enter a valid price of zero or more.');
    }
 
    $imagenSubida = null;
    if (!$errores) {
        try {
            $imagenSubida = guardarImagenSubida($_FILES['foto'] ?? null, $imagen);
        } catch (RuntimeException $error) {
            $errores[] = $error->getMessage();
        }
    }

    if (!$errores) {
        $datos = [$nombre, $descripcion, $precio, $categoria, $imagenSubida ?? ($imagen ?: null)];
        try {
            if ($editando) {
                $consulta = $pdo->prepare('UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, categoria = ?, imagen = ? WHERE id = ?');
                $datos[] = $idEdicion;
            } else {
                $consulta = $pdo->prepare('INSERT INTO productos (nombre, descripcion, precio, categoria, imagen) VALUES (?, ?, ?, ?, ?)');
            }
            $consulta->execute($datos);
            $_SESSION['admin_cadencia_aviso'] = tr('Producto guardado.', 'Product saved.');
            header('Location: admin_productos.php', true, 303);
            exit;
        } catch (PDOException $error) {
            if ($imagenSubida !== null) {
                unlink(__DIR__ . '/' . $imagenSubida);
            }
            if ($error->getCode() !== '23000') {
                throw $error;
            }
            $errores[] = tr('Ya existe un producto con ese nombre.', 'A product with that name already exists.');
        }
    }
}
?>
<!doctype html>
<html lang="<?= $idioma ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titulo ?> | Cadencia</title>
    <link rel="stylesheet" href="css/estilos.css?v=7">
</head>
<body>
<header class="cabecera">
    <a class="marca" href="index.php">Cadencia</a>
    <a class="enlace-carrito" href="carrito.php"><?= tr('Ver carrito', 'View cart') ?></a>
<?php require __DIR__ . '/includes/selector-idioma.php'; ?></header>
<main class="contenedor formulario-contenedor">
    <h1><?= $titulo ?></h1>
    <p class="intro"><?= tr('Completa el formulario para guardar un producto en la base de datos.', 'Complete the form to save the product.') ?></p>
 
    <?php if ($errores): ?>
        <div class="mensaje-error" role="alert">
            <p><?= tr('Revisa estos campos:', 'Check the following fields:') ?></p>
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
 
    <form class="formulario-producto" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
        <label for="nombre"><?= tr('Nombre', 'Name') ?></label>
        <input id="nombre" name="nombre" type="text" maxlength="100" required
               value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>">
 
        <label for="descripcion"><?= tr('Descripción', 'Description') ?></label>
        <textarea id="descripcion" name="descripcion" rows="4" required><?= htmlspecialchars($descripcion, ENT_QUOTES, 'UTF-8') ?></textarea>
 
        <label for="precio"><?= tr('Precio (€)', 'Price (€)') ?></label>
        <input id="precio" name="precio" type="number" min="0" step="0.01" required
               value="<?= htmlspecialchars($precio, ENT_QUOTES, 'UTF-8') ?>">
 
        <label for="categoria"><?= tr('Categoría', 'Category') ?></label>
        <select id="categoria" name="categoria" required>
            <option value=""><?= tr('Selecciona una categoría', 'Select a category') ?></option>
            <?php foreach ($categorias as $clave => $etiqueta): ?>
                <option value="<?= $clave ?>" <?= $categoria === $clave ? 'selected' : '' ?>><?= $etiqueta ?></option>
            <?php endforeach; ?>
        </select>
        <label for="foto"><?= tr('Subir foto (opcional)', 'Upload photo (optional)') ?></label>
        <?php if ($editando && !empty($producto['imagen'])): ?>
            <img src="<?= escapar($producto['imagen']) ?>" alt="<?= tr('Foto actual del producto', 'Current product photo') ?>" width="160">
        <?php endif; ?>
        <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" aria-describedby="ayuda-foto">
        <small id="ayuda-foto"><?= tr('JPG o PNG, hasta 2 MB. Al editar, puedes conservar la foto actual dejando este campo vacío.', 'JPG or PNG, up to 2 MB. Leave blank when editing to keep the current photo.') ?></small>
        <label for="imagen"><?= tr('Ruta de una foto existente (opcional)', 'Existing image path (optional)') ?></label>
        <input id="imagen" name="imagen" placeholder="img/mi-producto.jpg"
               value="<?= htmlspecialchars($imagen, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit"><?= tr('Guardar producto', 'Save product') ?></button>
    </form>
    <p><a href="admin_productos.php"><?= tr('Volver a productos', 'Back to products') ?></a></p>
</main>
</body>
</html>