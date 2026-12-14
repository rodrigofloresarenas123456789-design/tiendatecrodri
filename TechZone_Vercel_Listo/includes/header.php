<?php
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/helpers.php';

$pageTitle  = $pageTitle  ?? 'TechZone';
$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="TechZone: tienda de tecnología, computadoras, celulares y accesorios.">
  <title><?= e($pageTitle) ?> | TechZone</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
<header class="site-header">
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <?= brand() ?>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
              aria-controls="mainNav" aria-expanded="false" aria-label="Abrir menú">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <?php foreach ($nav as $key => [$url, $label]): ?>
            <li class="nav-item">
              <a class="nav-link <?= $activePage === $key ? 'active' : '' ?>" href="<?= $url ?>"><?= $label ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
        <a class="nav-contact" href="contacto.php">Contáctanos <i class="bi bi-arrow-up-right"></i></a>
      </div>
    </div>
  </nav>
</header>
