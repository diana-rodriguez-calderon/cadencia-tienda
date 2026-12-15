<?php
require_once __DIR__ . '/includes/seguridad.php';

comprobarPost();
unset($_SESSION['usuario_cadencia'], $_SESSION['csrf_cadencia']);
session_regenerate_id(true);
header('Location: login.php', true, 303);
exit;
