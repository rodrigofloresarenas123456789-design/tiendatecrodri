<?php
$pageTitle  = 'Nosotros';
$activePage = 'nosotros';
require __DIR__ . '/includes/header.php';

// título, descripción
$values = [
    ['Atención cercana',        'Escuchamos tus necesidades antes de recomendar.'],
    ['Selección de productos',  'Priorizamos funcionalidad, calidad y utilidad.'],
    ['Compromiso',              'Buscamos construir relaciones de confianza.'],
];

// título, texto
$pillars = [
    ['Misión',  'Ofrecer productos tecnológicos y asesoramiento claro para facilitar el acceso a herramientas que mejoren el estudio, el trabajo y el entretenimiento.'],
    ['Visión',  'Ser una tienda reconocida por su atención confiable, variedad de soluciones y compromiso con la innovación.'],
    ['Valores', 'Responsabilidad, honestidad, innovación, respeto y orientación al cliente en cada interacción.'],
];
?>
<main>

  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">SOBRE TECHZONE</span>
      <h1>Conectamos personas<br>con <span>nuevas posibilidades.</span></h1>
      <p>Somos una tienda tecnológica enfocada en acercar soluciones útiles, actuales y accesibles.</p>
    </div>
  </section>

  <section class="section-space">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <img class="about-image" src="<?= e(img('photo-1497366754035-f200968a6e72', 1100, 85)) ?>" alt="Espacio de tecnología">
        </div>

        <div class="col-lg-6">
          <span class="eyebrow">NUESTRA HISTORIA</span>
          <h2 class="display-heading">La tecnología debe hacer la vida más simple.</h2>
          <p class="lead-copy">TechZone nace como una propuesta comercial para reunir productos tecnológicos y orientación cercana en un solo lugar. Nuestro propósito es que cada persona encuentre herramientas que impulsen sus proyectos.</p>

          <div class="value-list">
            <?php foreach ($values as [$title, $text]): ?>
              <div>
                <i class="bi bi-check-circle-fill"></i>
                <span><strong><?= e($title) ?></strong><small><?= e($text) ?></small></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section-space section-soft">
    <div class="container">
      <div class="row g-4">
        <?php foreach ($pillars as $i => [$title, $text]): ?>
          <div class="col-md-4">
            <div class="mission-card">
              <span><?= sprintf('%02d', $i + 1) ?></span>
              <h3><?= e($title) ?></h3>
              <p><?= e($text) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
