<?php
$pageTitle  = 'Inicio';
$activePage = 'inicio';
require __DIR__ . '/includes/header.php';

// icono, título, descripción
$categories = [
    ['bi-laptop',     'Computadoras', 'Equipos para cada desafío'],
    ['bi-phone',      'Celulares',    'Conectividad sin límites'],
    ['bi-headphones', 'Audio',        'Escucha cada detalle'],
    ['bi-mouse',      'Accesorios',   'Complementa tu equipo'],
];

$featured = array_slice($products, 0, 3);
$badges   = ['Destacado', 'Popular', 'Nuevo'];
?>
<main>

  <!-- Hero -->
  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="eyebrow"><i class="bi bi-lightning-charge-fill"></i> Tecnología para tu día a día</span>
          <h1 class="hero-title">El futuro de la tecnología <span>está aquí.</span></h1>
          <p class="hero-copy">Equipos, accesorios y soluciones tecnológicas seleccionadas para estudiar, trabajar, crear y disfrutar.</p>

          <div class="d-flex flex-wrap gap-3">
            <a class="btn btn-brand btn-lg" href="productos.php">Explorar productos <i class="bi bi-arrow-right"></i></a>
            <a class="btn btn-outline-light btn-lg" href="nosotros.php">Conócenos</a>
          </div>

          <div class="hero-stats">
            <div><strong>+500</strong><small>Clientes satisfechos</small></div>
            <div><strong>100%</strong><small>Asesoramiento</small></div>
            <div><strong>6+</strong><small>Categorías</small></div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="hero-visual">
            <div class="hero-orbit orbit-one"></div>
            <div class="hero-orbit orbit-two"></div>
            <div class="hero-product-card">
              <div class="floating-tag"><i class="bi bi-stars"></i> Selección destacada</div>
              <img src="<?= e(img('photo-1498049794561-7780e7231661', 1100, 85)) ?>" alt="Dispositivos tecnológicos sobre un escritorio">
              <div class="hero-product-caption">
                <span>TECNOLOGÍA PREMIUM</span>
                <strong>Conecta con lo que te inspira.</strong>
              </div>
            </div>
            <span class="decor decor-a"><i class="bi bi-cpu"></i></span>
            <span class="decor decor-b"><i class="bi bi-wifi"></i></span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Categorías -->
  <section class="section-space">
    <div class="container">
      <div class="section-heading">
        <div>
          <span class="eyebrow">LO QUE NECESITAS</span>
          <h2>Explora nuestras categorías</h2>
        </div>
        <a href="productos.php" class="text-link">Ver catálogo <i class="bi bi-arrow-up-right"></i></a>
      </div>

      <div class="row g-3">
        <?php foreach ($categories as [$icon, $title, $text]): ?>
          <div class="col-6 col-lg-3">
            <a class="category-card" href="productos.php">
              <span class="category-icon"><i class="bi <?= e($icon) ?>"></i></span>
              <strong><?= e($title) ?></strong>
              <small><?= e($text) ?></small>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Productos destacados -->
  <section class="section-space section-soft">
    <div class="container">
      <div class="section-heading">
        <div>
          <span class="eyebrow">RECOMENDADOS</span>
          <h2>Productos destacados</h2>
          <p>Una selección pensada para acompañarte.</p>
        </div>
        <a href="productos.php" class="text-link">Ver todos <i class="bi bi-arrow-up-right"></i></a>
      </div>

      <div class="row g-4">
        <?php foreach ($featured as $i => $product): ?>
          <div class="col-md-4">
            <?php $badge = $badges[$i]; $compact = true; include __DIR__ . '/includes/product-card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Llamado a la acción -->
  <section class="section-space">
    <div class="container">
      <div class="promo-panel">
        <div>
          <span class="eyebrow">¿BUSCAS ALGO EN PARTICULAR?</span>
          <h2>La tecnología correcta<br>comienza con una buena elección.</h2>
          <p>Te ayudamos a encontrar el equipo que se adapta a tus necesidades.</p>
          <a class="btn btn-brand" href="contacto.php">Habla con nosotros <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="promo-icon"><i class="bi bi-headset"></i></div>
      </div>
    </div>
  </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
