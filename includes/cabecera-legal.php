<?php require_once __DIR__ . '/idioma.php'; ?>
<!doctype html>
<html lang="<?= $idioma ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($tituloLegal, ENT_QUOTES, 'UTF-8') ?> | Cadencia</title>
    <link rel="stylesheet" href="css/estilos.css?v=7">
</head>
<body>
<header class="cabecera">
    <a class="marca" href="index.php">Cadencia</a>
    <a href="index.php"><?= tr('Volver a la tienda', 'Back to the shop') ?></a>
<?php require __DIR__ . '/selector-idioma.php'; ?>
</header>
<main class="contenedor texto-legal">
    <h1><?= htmlspecialchars($tituloLegal, ENT_QUOTES, 'UTF-8') ?></h1>
