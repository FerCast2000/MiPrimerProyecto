<?php
// Define un título predeterminado si la vista no proporciona uno.
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Plantilla web inicial adaptable con PHP, CSS y JavaScript.">
    <meta name="theme-color" content="#f7f8fc">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
<a class="skip-link" href="#contenido">Saltar al contenido</a>
<header class="site-header">
    <nav class="navbar container" aria-label="Navegación principal">
        <a class="brand" href="index.php" aria-label="<?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?> - Inicio">
            <span class="brand__mark" aria-hidden="true">M</span>
            <span><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></span>
        </a>
        <div class="nav-links">
            <a href="#caracteristicas">Características</a>
            <a href="#demostracion">Demostración</a>
            <a class="nav-cta" href="#demostracion">Comenzar <span aria-hidden="true">↗</span></a>
        </div>
    </nav>
</header>
