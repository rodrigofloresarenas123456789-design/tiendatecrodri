<footer class="site-footer">
  <div class="container">
    <div class="row g-4 footer-main">

      <div class="col-lg-5">
        <?= brand('footer-brand') ?>
        <p>Tecnología que conecta tus ideas con nuevas posibilidades. Encuentra equipos y accesorios para cada momento.</p>
      </div>

      <div class="col-6 col-lg-2">
        <h6>Explorar</h6>
        <a href="productos.php">Productos</a>
        <a href="nosotros.php">Nosotros</a>
        <a href="galeria.php">Galería</a>
      </div>

      <div class="col-6 col-lg-2">
        <h6>Ayuda</h6>
        <a href="contacto.php">Contacto</a>
        <a href="contacto.php">Asesoramiento</a>
        <a href="contacto.php">Consultas</a>
      </div>

      <div class="col-lg-3">
        <h6>Conecta con nosotros</h6>
        <p class="footer-contact"><i class="bi bi-envelope"></i> <?= e($site['email']) ?></p>
        <p class="footer-contact"><i class="bi bi-telephone"></i> <?= e($site['phone']) ?></p>
        <div class="social-links">
          <a href="https://www.facebook.com/profile.php?id=100086021627699" aria-label="Facebook" target="_blank" rel="noopener noreferrer">
            <i class="bi bi-facebook"></i></a>
          <a href="https://www.instagram.com/rodrigo_ttt2" aria-label="Instagram" target="_blank" rel="noopener noreferrer">
            <i class="bi bi-instagram"></i></a>
          <a href="https://www.tiktok.com/@user634122054/" aria-label="TikTok" target="_blank" rel="noopener noreferrer">
            <i class="bi bi-tiktok"></i></a>
        </div>
      </div>

    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> TechZone. Todos los derechos reservados.</span>
      <span></span>
    </div>
  </div>
</footer>

<button id="backToTop" class="back-to-top" aria-label="Volver arriba"><i class="bi bi-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
