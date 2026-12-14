/* TechZone | Interacciones del sitio */

// Validación del formulario de contacto (no transmite ni almacena datos).
function initContactForm() {
  const form = document.getElementById("contactForm");
  if (!form) return;

  const message = document.getElementById("formMessage");

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    form.classList.add("was-validated");

    if (!form.checkValidity()) {
      message.classList.add("d-none");
      form.querySelector(":invalid")?.focus();
      return;
    }

    message.classList.remove("d-none");
    form.reset();
    form.classList.remove("was-validated");
  });
}

// Filtro instantáneo del catálogo.
function initProductSearch() {
  const input = document.getElementById("productSearch");
  if (!input) return;

  const items = document.querySelectorAll(".product-item");
  const emptyMessage = document.getElementById("noProducts");

  input.addEventListener("input", () => {
    const term = input.value.trim().toLocaleLowerCase("es");
    let visible = 0;

    items.forEach((item) => {
      const match = item.dataset.search.includes(term);
      item.classList.toggle("d-none", !match);
      if (match) visible++;
    });

    emptyMessage.classList.toggle("d-none", visible > 0);
  });
}

// Botón para volver al inicio.
function initBackToTop() {
  const button = document.getElementById("backToTop");
  if (!button) return;

  window.addEventListener("scroll", () => {
    button.classList.toggle("show", window.scrollY > 450);
  });
  button.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
}

document.addEventListener("DOMContentLoaded", () => {
  initContactForm();
  initProductSearch();
  initBackToTop();
});
