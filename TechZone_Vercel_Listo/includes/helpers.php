<?php
// Funciones auxiliares reutilizables.

/** Escapa texto para imprimirlo de forma segura en HTML. */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/** URL de una imagen de Unsplash con el ancho y calidad indicados. */
function img(string $photo, int $width = 800, int $quality = 80): string
{
    return "https://images.unsplash.com/{$photo}?auto=format&fit=crop&w={$width}&q={$quality}";
}

/** Logotipo de la marca (header y footer). */
function brand(string $class = ''): string
{
    return '<a class="' . trim("navbar-brand $class") . '" href="index.php">'
         . '<span class="brand-mark"><i class="bi bi-cpu"></i></span>tech<span>zone</span><small>.</small></a>';
}
