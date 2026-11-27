<?php
/* Ruta base del proyecto dentro de Apache, ej. "/proyectoHotel" (o "" si está en la raíz) */
function base_url(): string{
    return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
}

/* Escapa texto antes de imprimirlo en HTML (previene XSS) */
function e($value): string{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/* Indica si hay un usuario autenticado */
function is_logged(): bool{
    return isset($_SESSION["login"]) && $_SESSION["login"] === 1;
}
?>
