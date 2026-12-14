<?php
// Datos del sitio: se editan aquí y se reflejan en todas las páginas.

$site = [
    'email'    => 'rodrigoflores@gmail.com',
    'phone'    => '+591 71409556',
    'location' => 'Bolivia - Cochabamba',
];

$nav = [
    'inicio'    => ['index.php',     'Inicio'],
    'productos' => ['productos.php', 'Productos'],
    'nosotros'  => ['nosotros.php',  'Nosotros'],
    'galeria'   => ['galeria.php',   'Galería'],
    'contacto'  => ['contacto.php',  'Contacto'],
];

// nombre, categoría, descripción, precio, foto (Unsplash), icono
$products = [
    ['Laptop Pro 14',        'Computadoras', 'Portátil ligera para productividad y estudio.',       899, 'photo-1496181133206-80ce9b88a853', 'bi-laptop'],
    ['Smartphone X',         'Celulares',    'Pantalla amplia, cámara avanzada y gran rendimiento.', 649, 'photo-1511707171634-5f897ff02aa9', 'bi-phone'],
    ['Auriculares Studio',   'Audio',        'Sonido envolvente y comodidad durante todo el día.',   129, 'photo-1505740420928-5e560c06d30e', 'bi-headphones'],
    ['Teclado Mecánico RGB', 'Accesorios',   'Precisión y respuesta para trabajo y gaming.',          89, 'photo-1587829741301-dc798b83add3', 'bi-keyboard'],
    ['Monitor UltraWide',    'Monitores',    'Más espacio visual para crear y trabajar.',            329, 'photo-1527443224154-c4a3942d3acf', 'bi-display'],
    ['Smartwatch Active',    'Wearables',    'Consulta tu actividad y notificaciones fácilmente.',   159, 'photo-1523275335684-37898b6baf30', 'bi-smartwatch'],
    ['Cámara Mirrorless',    'Fotografía',   'Captura imágenes con gran nivel de detalle.',          749, 'photo-1516035069371-29a1b244cc32', 'bi-camera'],
    ['Mouse Ergonomic',      'Accesorios',   'Control cómodo y preciso para largas jornadas.',        39, 'photo-1527814050087-3793815479db', 'bi-mouse'],
];

// foto (Unsplash), título
$gallery = [
    ['photo-1496181133206-80ce9b88a853', 'Computadoras y productividad'],
    ['photo-1511707171634-5f897ff02aa9', 'Tecnología móvil'],
    ['photo-1505740420928-5e560c06d30e', 'Audio y entretenimiento'],
    ['photo-1587829741301-dc798b83add3', 'Accesorios'],
    ['photo-1527443224154-c4a3942d3acf', 'Monitores'],
    ['photo-1523275335684-37898b6baf30', 'Dispositivos inteligentes'],
    ['photo-1516035069371-29a1b244cc32', 'Fotografía digital'],
    ['photo-1527814050087-3793815479db', 'Periféricos'],
];
