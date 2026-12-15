<?php
require_once __DIR__ . '/idioma.php';


function tokenCsrf(): string
{
    return $_SESSION['csrf_cadencia'] ??= bin2hex(random_bytes(32));
}

function comprobarPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit(tr('Método no permitido.', 'Method not allowed.'));
    }

    $token = filter_input(INPUT_POST, 'csrf');
    if (!is_string($token) || !hash_equals(tokenCsrf(), $token)) {
        http_response_code(403);
        exit(tr('El formulario ha caducado. Vuelve atrás y recarga la página.', 'The form has expired. Go back and reload the page.'));
    }
}

function cuentaActual(PDO $pdo): ?array
{
    $id = $_SESSION['usuario_cadencia']['id'] ?? null;
    if (!$id) {
        return null;
    }
    $consulta = $pdo->prepare('SELECT id, nombre, rol FROM usuarios WHERE id = ?');
    $consulta->execute([$id]);
    return $consulta->fetch(PDO::FETCH_ASSOC) ?: null;
}

function exigirAdmin(PDO $pdo): void
{
    $cuenta = cuentaActual($pdo);
    if (!$cuenta) {
        header('Location: login.php');
        exit;
    }
    if ($cuenta['rol'] !== 'admin') {
        http_response_code(403);
        exit(tr('Este panel está reservado a las cuentas administradoras.', 'This area is restricted to administrators.'));
    }
}
