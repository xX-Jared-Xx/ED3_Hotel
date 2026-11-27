<?php
session_start();
ob_start();
define('BASE_PATH', __DIR__);
require_once(BASE_PATH . "/src/loader.php");
$base = base_url();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hotel Villa Primavera - Cuernavaca, Morelos</title>
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="<?=$base?>/resources/css/style.css">
    </head>

    <body>
        <!-- rutas estaticas -->
        <?php include_once(BASE_PATH . "/view/static/header.php") ?>
        <?php include_once(BASE_PATH . "/view/static/navigator.php") ?>

        <!-- Contenido Principal -->
        <main id="inicio">
            <?php
            $frontController->getRoute();
            ?>
        </main>
        <!-- rutas estaticas -->
        <?php include_once(BASE_PATH . "/view/static/footer.php") ?>

        <!-- Script Bootstrap 5 Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Script Personalizado JS -->
        <script src="<?=$base?>/resources/js/main.js"></script>
    </body>
</html>
