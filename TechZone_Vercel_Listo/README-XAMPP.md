# TechZone — Tienda de tecnología

Proyecto final de **Taller de Programación 3**. Sitio web comercial informativo para una tienda de computadoras, celulares, periféricos y accesorios.

## 1. Tecnologías utilizadas

- HTML5: estructura semántica del contenido.
- CSS3: estilos propios, distribución, tipografía y adaptación a pantallas.
- Bootstrap 5.3: sistema de columnas, navegación, botones, formularios y componentes responsivos.
- JavaScript: validación del formulario, filtro del catálogo y botón volver arriba.
- PHP: componentes reutilizables con `include` y `require`.
- XAMPP: servidor local para ejecutar PHP.

## 2. Estructura del proyecto

```text
techzone_store/
├── index.php
├── productos.php
├── nosotros.php
├── galeria.php
├── contacto.php
├── includes/
│   ├── data.php          (contacto, menú, productos y galería)
│   ├── helpers.php       (funciones e(), img(), brand())
│   ├── header.php
│   ├── footer.php
│   └── product-card.php  (tarjeta de producto reutilizable)
├── assets/
│   ├── css/
│   │   └── styles.css
│   └── js/
│       └── main.js
└── README.md
```

## 3. Instalación y ejecución en XAMPP (Windows)

1. Instala e inicia XAMPP.
2. Copia la carpeta `techzone_store` dentro de `C:\\xampp\\htdocs\\`.
3. Abre el panel de XAMPP e inicia **Apache**. No se necesita MySQL.
4. En el navegador visita: `http://localhost/techzone_store/`.
5. Comprueba el menú, catálogo, filtro de productos, galería y formulario.

## 4. Publicación en hosting gratuito

El hosting debe admitir PHP. Procedimiento general:

1. Regístrate en un servicio de hosting gratuito compatible con PHP.
2. Crea el sitio y localiza el administrador de archivos o los datos FTP.
3. Sube el contenido de `techzone_store` a la carpeta pública del hosting (normalmente `public_html` o `htdocs`).
4. Verifica que `index.php` esté en la raíz pública.
5. Abre la URL asignada y revisa todas las páginas, imágenes, enlaces y el formulario.
6. Guarda la URL pública para incluirla en la entrega.

**Importante:** la publicación no se realiza automáticamente desde este ZIP. El estudiante debe crear la cuenta y subir los archivos para obtener su URL pública.

## 5. Funcionalidades y cumplimiento

| Requisito del PDF | Implementación |
|---|---|
| Página de inicio e identidad visual | `index.php`, marca TechZone |
| Menú funcional | `includes/header.php` |
| Información institucional | `nosotros.php` (historia, misión, visión y valores) |
| Mínimo seis productos | `productos.php` (8 productos) |
| Mínimo seis imágenes | `galeria.php` (8 imágenes) |
| Formulario y validaciones JS | `contacto.php` y `assets/js/main.js` |
| Pie de página | `includes/footer.php` |
| Diseño responsivo | Bootstrap 5 y `assets/css/styles.css` |
| Interactividad | Filtro de catálogo, validación y botón volver arriba |
| PHP reutilizable | `require` de encabezado y pie |

## 6. Restricciones respetadas

- No utiliza base de datos.
- No incluye registro ni inicio de sesión.
- No implementa CRUD ni panel administrativo.
- No procesa compras ni reservas.
- El formulario solo valida en el navegador y muestra una confirmación; no almacena ni transmite información.

## 7. Personalización antes de entregar

- Sustituye el correo, teléfono y ubicación de ejemplo en `includes/data.php` (se refleja en footer y contacto).
- Revisa los productos y precios referenciales en `includes/data.php`.
- Cambia los enlaces sociales de ejemplo por los enlaces reales o elimínalos.
- Las imágenes se cargan desde Unsplash mediante Internet; para una entrega sin conexión, descarga imágenes autorizadas y guarda los archivos en `assets/img/`.
- Añade tu nombre y los datos de la asignatura en la presentación que acompañará el proyecto.

## 8. Guion breve para la defensa

1. Presentar TechZone y explicar que es una tienda tecnológica informativa.
2. Mostrar Inicio, Productos, Nosotros, Galería y Contacto.
3. Explicar HTML5 en la estructura de las páginas.
4. Mostrar Bootstrap 5 en la barra de navegación, grillas, botones y formulario.
5. Explicar los estilos propios en `assets/css/styles.css`.
6. Mostrar la validación del formulario y el filtro del catálogo en `assets/js/main.js`.
7. Abrir `includes/header.php` y `includes/footer.php` para demostrar la reutilización con PHP.
8. Ejecutar el sitio desde XAMPP y posteriormente mostrar la URL pública cuando se haya publicado.
