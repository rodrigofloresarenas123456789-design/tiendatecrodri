<?php
$pageTitle  = 'Contacto';
$activePage = 'contacto';
require __DIR__ . '/includes/header.php';

$productQuery = trim($_GET['producto'] ?? '');
$prefill      = $productQuery ? "Hola, quisiera recibir información sobre: $productQuery" : '';

// icono, etiqueta, valor
$details = [
    ['bi-envelope',  'Correo electrónico', $site['email']],
    ['bi-telephone', 'Teléfono',           $site['phone']],
    ['bi-geo-alt',   'Ubicación',          $site['location']],
];

$subjects = ['Consulta de producto', 'Disponibilidad', 'Asesoramiento', 'Otro'];
?>
<main>

  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">ESTAMOS PARA AYUDARTE</span>
      <h1>Hablemos de <span>tecnología.</span></h1>
      <p>Cuéntanos qué necesitas. Nuestro equipo estará encantado de orientarte.</p>
    </div>
  </section>

  <section class="section-space">
    <div class="container">
      <div class="row g-5">

        <!-- Datos de contacto -->
        <div class="col-lg-5">
          <span class="eyebrow">CONTACTO DIRECTO</span>
          <h2 class="display-heading">¿Tienes una consulta?</h2>
          <p class="lead-copy">Completa el formulario o utiliza nuestros canales de contacto. Este formulario es demostrativo y no almacena información.</p>

          <?php foreach ($details as [$icon, $label, $value]): ?>
            <div class="contact-detail">
              <span><i class="bi <?= $icon ?>"></i></span>
              <div><small><?= $label ?></small><strong><?= e($value) ?></strong></div>
            </div>
          <?php endforeach; ?>

          <div class="contact-note">
            <i class="bi bi-info-circle"></i> Los datos mostrados son referenciales y pueden personalizarse antes de publicar el sitio.
          </div>
        </div>

        <!-- Formulario -->
        <div class="col-lg-7">
          <form id="contactForm" class="contact-form" novalidate>
            <div class="row g-3">

              <div class="col-md-6">
                <label for="fullName" class="form-label">Nombre completo *</label>
                <input class="form-control" id="fullName" name="fullName" type="text" placeholder="Tu nombre" required minlength="3">
                <div class="invalid-feedback">Escribe tu nombre completo (mínimo 3 caracteres).</div>
              </div>

              <div class="col-md-6">
                <label for="email" class="form-label">Correo electrónico *</label>
                <input class="form-control" id="email" name="email" type="email" placeholder="nombre@correo.com" required>
                <div class="invalid-feedback">Ingresa un correo electrónico válido.</div>
              </div>

              <div class="col-md-6">
                <label for="phone" class="form-label">Número de teléfono *</label>
                <input class="form-control" id="phone" name="phone" type="tel" placeholder="+591 70000000" required pattern="[0-9+() -]{7,20}">
                <div class="invalid-feedback">Ingresa un número de teléfono válido.</div>
              </div>

              <div class="col-md-6">
                <label for="subject" class="form-label">Asunto</label>
                <select class="form-select" id="subject" name="subject">
                  <option value="">Selecciona una opción</option>
                  <?php foreach ($subjects as $subject): ?>
                    <option><?= $subject ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-12">
                <label for="message" class="form-label">Mensaje *</label>
                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Escribe tu consulta..." required minlength="10"><?= e($prefill) ?></textarea>
                <div class="invalid-feedback">El mensaje debe tener al menos 10 caracteres.</div>
              </div>

              <div class="col-12">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="privacy" required>
                  <label class="form-check-label" for="privacy">Confirmo que los datos ingresados son correctos.</label>
                  <div class="invalid-feedback">Debes confirmar antes de continuar.</div>
                </div>
              </div>

              <div class="col-12">
                <button class="btn btn-brand btn-lg" type="submit">Enviar consulta <i class="bi bi-arrow-right"></i></button>
                <p class="form-hint">* Campos obligatorios. No se envía ni almacena información.</p>
              </div>

            </div>

            <div id="formMessage" class="alert alert-success mt-3 d-none" role="status">
              ¡Gracias! La validación se realizó correctamente. Este formulario es una demostración y no transmite datos.
            </div>
          </form>
        </div>

      </div>
    </div>
  </section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
