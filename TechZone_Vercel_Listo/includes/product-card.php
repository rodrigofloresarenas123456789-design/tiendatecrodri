<?php
/**
 * Tarjeta de producto reutilizable.
 * Variables esperadas: $product
 * Opcionales: $badge (etiqueta), $number (número de imagen), $compact (oculta la descripción)
 */
[$name, $category, $description, $price, $photo] = $product;
$badge   = $badge   ?? null;
$number  = $number  ?? null;
$compact = $compact ?? false;
?>
<article class="product-card h-100">
  <div class="product-image">
    <?php if ($badge): ?><span class="product-badge"><?= e($badge) ?></span><?php endif; ?>
    <img loading="lazy" src="<?= e(img($photo)) ?>" alt="<?= e($name) ?>">
    <?php if ($number): ?><span class="image-number"><?= sprintf('%02d', $number) ?></span><?php endif; ?>
  </div>
  <div class="product-info">
    <small><?= e(strtoupper($category)) ?></small>
    <h3><?= e($name) ?></h3>
    <?php if (!$compact): ?><p><?= e($description) ?></p><?php endif; ?>
    <div class="product-bottom">
      <strong>$ <?= $price ?></strong>
      <a href="contacto.php?producto=<?= urlencode($name) ?>" aria-label="Consultar <?= e($name) ?>"><i class="bi bi-arrow-up-right"></i></a>
    </div>
  </div>
</article>
