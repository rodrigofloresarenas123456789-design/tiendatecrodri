<?php
$pageTitle  = 'Productos';
$activePage = 'productos';
require __DIR__ . '/includes/header.php';
?>
<main>

  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">CATÁLOGO TECHZONE</span>
      <h1>Encuentra tu próximo <span>upgrade.</span></h1>
      <p>Productos seleccionados para potenciar tus ideas y tu día a día.</p>
    </div>
  </section>

  <section class="section-space">
    <div class="container">

      <div class="catalog-toolbar">
        <div><strong><?= count($products) ?> productos</strong><span> · Catálogo referencial</span></div>
        <div class="input-group catalog-search">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input id="productSearch" class="form-control" type="search" placeholder="Buscar producto..." aria-label="Buscar producto">
        </div>
      </div>

      <div class="row g-4" id="productGrid">
        <?php foreach ($products as $i => $product): ?>
          <div class="col-sm-6 col-lg-3 product-item" data-search="<?= e(strtolower("$product[0] $product[1]")) ?>">
            <?php $number = $i + 1; include __DIR__ . '/includes/product-card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>

      <p id="noProducts" class="empty-state d-none">No se encontraron productos con ese nombre.</p>
    </div>
  </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
