# Osten Academy — theme hijo de DSS Theme Core

Web de Osten Academy (academy.osten.es): talleres prácticos para estudiantes de Fisioterapia y Medicina en Sevilla. Textos en español.

- Theme WordPress hijo de `dss-theme-core` (ver su `CLAUDE.md`). La web estática original está en la rama `dev`.
- Local: `~/Local Sites/osten-acedemy` (themes enlazados por symlink: `dss-theme-core`, `osten-academy` → este repo).
- Plugins: elementor (+ pro), WooCommerce + Redsys (redsyspur) para el pago. Sin CF7 (el formulario es propio).
- Prefijo: funciones `osten_`, dominio `osten`. Las clases CSS son las de la web original (`.wrap`, `.btn`, `.view`…), no `.dss-`.

## Cómo está montado

```
functions.php                  osten_pages() (páginas creadas al activar), una sección del theme por página (dss_home_parts),
                               portada = sección "inicio", semilla de Elementor = sección de la página, osten_nav_attr() (menú activo)
page.php                       Elementor si la página está maquetada; si no, template-parts/home/{slug}.php; sin sección, page.php del core
404.php                        404 de la web original
template-parts/header.php      cabecera original (logo SVG en línea + menú fijo con osten_nav_attr)
template-parts/footer.php      pie original (sello SVG + legales)
template-parts/home/{slug}.php HTML de cada página tal cual (inicio, tutores, cursos, instalaciones, inscripcion, dudas, legales)
seo/{slug}.php                 title, description, noindex y JSON-LD; los pinta inc/seo.php (+ OG, favicon, preload de Figtree)
inc/preinscripcion.php         admin-post oa_preinscripcion: honeypot, 1 envío/30 s por IP, validación, dss_save_message, wp_mail
inc/pago.php                   admin-post oa_pagar ("Pagar con tarjeta" de /inscripcion/): crea el pedido Woo con los datos del formulario (producto por SKU = data-id, pack como tasa negativa) y redirige a Redsys sin carrito ni finalizar compra
assets/css/theme.css           estilos originales (tokens propios en :root: --brand #003B4D, beige #D0D09F) + Figtree autoalojada
assets/js/theme.js             interacción: tutores, precio/packs (best()), ?taller= / ?aviso=, envío del formulario a form.action
```

## Al cambiar contenido

- El HTML está en `template-parts/home/{slug}.php`. Rutas de imágenes con `get_stylesheet_directory_uri()`; enlaces internos absolutos (`/cursos/`, `/inscripcion/?taller=<id>`): WordPress tiene que estar en la raíz del dominio.
- Fechas, precios o tutores: tocar el HTML **y** el `jsonld` de `seo/{slug}.php` (Course/CourseInstance/Offer en cursos, Person en tutores, FAQPage en dudas). Los nodos se enlazan por `@id` (`https://academy.osten.es/#organizacion`…).
- Packs: `data-price` / `data-h` de los checkboxes de inscripción; importes en `best()` de `theme.js`, en `inc/compra.php` (tasa del carrito) **y** en `osten_pack_total()` de `inc/pago.php` (lo que se cobra desde /inscripcion/). Precio de cada taller = producto Woo (SKU = `data-id`).
- Página nueva: añadirla a `osten_pages()`, crear `template-parts/home/{slug}.php` y `seo/{slug}.php`, y el enlace en header/footer.
- Destinatario del formulario: DSS Core → Datos (email); remitente: DSS Core → Correo.

## Convenciones

- Escapar toda salida. Comentarios en español.
- Al cambiar CSS/JS, subir `Version` en `style.css`.
- Toda plantilla de página llama a `the_content()` si `dss_use_elementor_content()` es true.
- Verificar con `php -l` (`/opt/homebrew/opt/php@8.4/bin/php`) y `curl` + grep; el usuario revisa lo visual.
