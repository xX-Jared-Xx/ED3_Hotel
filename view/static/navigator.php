<?php

$currentUri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$isActive = fn(string $segment): string => str_contains($currentUri, $segment) ? " active" : "";
$isHome = !preg_match('#/(habitaciones|servicios|empleados|reservaciones|promociones|noticias|metricas|user)#', $currentUri) ? " active" : "";
?>
<!-- Navegación Principal -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm" aria-label="Navegación Principal">
    <div class="container">
        <h2 class="visually-hidden">Navegación Principal</h2>
        <a class="navbar-brand d-lg-none fw-bold" href="<?=$base?>/">VILLA GATEorade</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">
                <li class="nav-item"><a class="nav-link<?=$isHome?>" href="<?=$base?>/"><i class="fa-solid fa-house me-1"></i> Inicio</a></li>
                <li class="nav-item"><a class="nav-link<?=$isActive('/habitaciones')?>" href="<?=$base?>/habitaciones/main"><i class="fa-solid fa-bed me-1"></i> Habitaciones</a></li>
                <li class="nav-item"><a class="nav-link<?=$isActive('/servicios')?>" href="<?=$base?>/servicios/main"><i class="fa-solid fa-concierge-bell me-1"></i> Servicios</a></li>
                <li class="nav-item"><a class="nav-link<?=$isActive('/promociones')?>" href="<?=$base?>/promociones"><i class="fa-solid fa-tags me-1"></i> Promociones</a></li>
                <li class="nav-item"><a class="nav-link<?=$isActive('/noticias')?>" href="<?=$base?>/noticias"><i class="fa-solid fa-newspaper me-1"></i> Novedades</a></li>
                <?php
                //>Hola profa ponganos 10 :D
                if(is_logged()){?>
                    <li class="nav-item"><a class="nav-link<?=$isActive('/reservaciones')?>" href="<?=$base?>/reservaciones/main"><i class="fa-solid fa-calendar-check me-1"></i> Reservaciones</a></li>
                    <li class="nav-item"><a class="nav-link<?=$isActive('/empleados')?>" href="<?=$base?>/empleados/main"><i class="fa-solid fa-id-badge me-1"></i> Empleados</a></li>
                    <li class="nav-item"><a class="nav-link<?=$isActive('/user')?>" href="<?=$base?>/user/main"><i class="fa-solid fa-users-gear me-1"></i> Usuarios</a></li>
                <?php
                }?>
            </ul>
        </div>
    </div>
</nav>
