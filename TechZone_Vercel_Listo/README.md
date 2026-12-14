# TechZone — versión preparada para Vercel

## Qué se corrigió
- Se aplanó la estructura: `index.php` y las carpetas del sitio quedan en la raíz del repositorio.
- Se añadió `vercel.json` con runtime PHP comunitario `vercel-php@0.9.0`.
- Se añadió `api/index.php` como front controller para las páginas y recursos `assets`.
- Se conservaron las páginas, componentes PHP, estilos y JavaScript originales.

## Deploy desde GitHub
1. Descomprime este ZIP y sube **todo el contenido interno** al nivel raíz del repositorio GitHub (no subas una carpeta contenedora adicional).
2. En Vercel, abre Settings → Build and Deployment.
3. Root Directory: `.` / raíz del repositorio. Framework Preset: `Other`.
4. No configures un Output Directory como `dist` o `build`; no hay proceso de compilación estática.
5. Commit y push; Vercel debe generar un deployment nuevo.
6. Prueba `/`, `/productos.php`, `/nosotros.php`, `/galeria.php` y `/contacto.php`.

## Importante sobre compatibilidad
El runtime `vercel-php@0.9.0` es comunitario, no oficial ni soportado por Vercel. Si Vercel falla al construirlo o ejecutarlo, no es un error del HTML/CSS: este proyecto requiere PHP. En ese caso despliega la carpeta original en un hosting que soporte PHP 8+ (por ejemplo, hosting PHP con `public_html`) o migra la aplicación a un runtime/container PHP compatible.

## Desarrollo local
Usa XAMPP con Apache y coloca la carpeta del proyecto en `htdocs`; visita `http://localhost/`.

El formulario de contacto sigue siendo demostrativo: valida en navegador pero no envía ni almacena datos.
