<?php
require_once __DIR__ . '/includes/idioma.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/includes/seguridad.php';
require_once __DIR__ . '/includes/vistas.php';

$error = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprobarPost();
    $email = trim(filter_input(INPUT_POST, 'email') ?? '');
    $clave = filter_input(INPUT_POST, 'contrasena') ?? '';
    $consulta = $pdo->prepare('SELECT id, contrasena FROM usuarios WHERE email = ?');
    $consulta->execute([$email]);
    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);
    if ($usuario && strlen($clave) <= 72 && password_verify($clave, $usuario['contrasena'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_cadencia'] = ['id' => (int) $usuario['id']];
        unset($_SESSION['csrf_cadencia']);
        header('Location: login.php', true, 303);
        exit;
    }
    $error = tr('El correo o la contraseña no coinciden.', 'The email or password is incorrect.');
}

$cuenta = cuentaActual($pdo);
$registroOk = !empty($_SESSION['registro_cadencia_ok']);
unset($_SESSION['registro_cadencia_ok']);
?>
<!doctype html>
<html lang="<?= $idioma ?>">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= tr('Tu cuenta', 'Your account') ?> | Cadencia</title><link rel="stylesheet" href="css/estilos.css?v=7"></head>
<body><header class="cabecera"><?php require __DIR__ . '/includes/marca.php'; ?><?php require __DIR__ . '/includes/selector-idioma.php'; ?></header><main class="contenedor formulario-contenedor">
<?php if ($cuenta): ?>
    <h1><?= tr('Hola,', 'Hello,') ?> <?= escapar($cuenta['nombre']) ?></h1>
    <?php if ($cuenta['rol'] === 'admin'): ?><p><a href="admin_productos.php"><?= tr('Administrar productos', 'Manage products') ?></a></p><?php endif; ?>
    <form action="logout.php" method="post">
        <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
        <button type="submit"><?= tr('Cerrar sesión', 'Sign out') ?></button>
    </form>
<?php else: ?>
    <h1><?= tr('Iniciar sesión', 'Sign in') ?></h1>
    <?php if ($registroOk): ?><p class="mensaje-exito" role="status"><?= tr('Cuenta creada. Ya puedes iniciar sesión.', 'Account created. You can now sign in.') ?></p><?php endif; ?>
    <?php if ($error): ?><p class="mensaje-error" role="alert"><?= escapar($error) ?></p><?php endif; ?>
    <form class="formulario-producto" method="post">
        <input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
        <label for="email"><?= tr('Correo electrónico', 'Email address') ?></label>
        <input id="email" name="email" type="email" maxlength="190" autocomplete="username" required value="<?= escapar($email) ?>">
        <label for="contrasena"><?= tr('Contraseña', 'Password') ?></label>
        <input id="contrasena" name="contrasena" type="password" autocomplete="current-password" required>
        <button type="submit"><?= tr('Entrar', 'Sign in') ?></button>
    </form>
    <p><a href="registro.php"><?= tr('Crear una cuenta', 'Create an account') ?></a></p>
<?php endif; ?>
    <p><a href="index.php"><?= tr('Volver a la tienda', 'Back to the shop') ?></a></p>
</main><?php require __DIR__ . '/includes/pie.php'; ?>
</body></html>
