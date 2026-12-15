<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/vistas.php';

$nombre = $email = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarPost();
    $nombre = trim(filter_input(INPUT_POST, 'nombre') ?? '');
    $email = trim(filter_input(INPUT_POST, 'email') ?? '');
    $clave = filter_input(INPUT_POST, 'contrasena') ?? '';

    if (preg_match('/^.{1,100}$/us', $nombre) !== 1) {
        $error = tr('Escribe un nombre de hasta 100 caracteres.', 'Enter a name of up to 100 characters.');
    } elseif (strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = tr('Escribe un correo electrónico válido.', 'Enter a valid email address.');
    } elseif (preg_match('/^.{8,}$/us', $clave) !== 1 || strlen($clave) > 72 || str_contains($clave, "\0")) {
        $error = tr('Usa una contraseña de 8 a 72 caracteres con un máximo de 72 bytes.', 'Use a password of 8 to 72 characters, up to 72 bytes.');
    } else {
        try {
            $consulta = $pdo->prepare('INSERT INTO usuarios (nombre, email, contrasena) VALUES (?, ?, ?)');
            $consulta->execute([$nombre, $email, password_hash($clave, PASSWORD_DEFAULT)]);
            $_SESSION['registro_cadencia_ok'] = true;
            header('Location: login.php', true, 303);
            exit;
        } catch (PDOException $excepcion) {
            if ($excepcion->getCode() !== '23000') {
                throw $excepcion;
            }
            $error = tr('Ya existe una cuenta con ese correo.', 'An account with that email already exists.');
        }
    }
}
?>
<!doctype html>
<html lang="<?= $idioma ?>">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= tr('Crear cuenta', 'Create account') ?> | Cadencia</title><link rel="stylesheet" href="css/estilos.css?v=7"></head>
<body><header class="cabecera"><?php require __DIR__ . '/includes/marca.php'; ?><?php require __DIR__ . '/includes/selector-idioma.php'; ?></header><main class="contenedor formulario-contenedor">
    <h1><?= tr('Crear cuenta', 'Create account') ?></h1>
    <?php if ($error): ?><p class="mensaje-error" role="alert"><?= escapar($error) ?></p><?php endif; ?>
    <form class="formulario-producto" method="post">
        <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
        <label for="nombre"><?= tr('Nombre', 'Name') ?></label>
        <input id="nombre" name="nombre" maxlength="100" autocomplete="name" required value="<?= escapar($nombre) ?>">
        <label for="email"><?= tr('Correo electrónico', 'Email address') ?></label>
        <input id="email" name="email" type="email" maxlength="190" autocomplete="email" required value="<?= escapar($email) ?>">
        <label for="contrasena"><?= tr('Contraseña (mínimo 8 caracteres)', 'Password (at least 8 characters)') ?></label>
        <input id="contrasena" name="contrasena" type="password" minlength="8" autocomplete="new-password" required>
        <button type="submit"><?= tr('Crear cuenta', 'Create account') ?></button>
    </form>
    <p><a href="login.php"><?= tr('Iniciar sesión', 'Sign in') ?></a> · <a href="index.php"><?= tr('Volver a la tienda', 'Back to the shop') ?></a></p>
</main><?php require __DIR__ . '/includes/pie.php'; ?>
</body></html>
