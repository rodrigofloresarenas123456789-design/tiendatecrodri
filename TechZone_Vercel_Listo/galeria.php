<?php
$pageTitle  = 'Galería';
$activePage = 'galeria';
require __DIR__ . '/includes/header.php';
?>
<main>

  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">GALERÍA</span>
      <h1>Un vistazo al mundo <span>TechZone.</span></h1>
      <p>Explora algunas de las categorías y productos que forman parte de nuestra propuesta.</p>
    </div>
  </section>

  <section class="section-space">
    <div class="container">
      <div class="gallery-grid">
        <?php foreach ($gallery as $i => [$photo, $title]): ?>
          <a class="gallery-tile" href="<?= e(img($photo, 1400, 90)) ?>" target="_blank" rel="noopener">
            <img loading="lazy" src="<?= e(img($photo, 900)) ?>" alt="<?= e($title) ?>">
            <span>
              <small><?= sprintf('%02d', $i + 1) ?></small>
              <strong><?= e($title) ?></strong>
              <i class="bi bi-arrow-up-right"></i>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
