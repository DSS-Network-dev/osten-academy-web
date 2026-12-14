# Osten Academy — academy.osten.es

Theme hijo de WordPress sobre **dss-theme-core** (`Template: dss-theme-core`). El diseño y el contenido son los de la web estática original (rama `dev`), pasados a secciones del theme. Detalles técnicos en `CLAUDE.md`.
## URLs

| URL | Contenido |
|---|---|
| `/` | Inicio: presentación, quiénes somos, por qué Osten Academy |
| `/tutores/` | Fichas de los 5 tutores (cada una con ancla: `/tutores/#pedro-morales`) |
| `/cursos/` | Talleres presenciales (`#taller-vendaje`…), ejemplo de un sábado, precios y packs, calendario, cursos online |
| `/instalaciones/` | Aula, clínicas y futuro centro |
| `/inscripcion/` | Formulario de preinscripción y resumen de precio |
| `/dudas/` | Preguntas frecuentes y contacto |
| `/aviso-legal/`, `/privacidad/`, `/cookies/`, `/condiciones/` | Textos legales (noindex) |
| `/404.html` | Página de error (noindex) |

Los botones «Reservar plaza» llevan a `/inscripcion/?taller=<id>` y dejan marcado ese taller; los «Avisadme» de cursos online llevan a `/inscripcion/?aviso=<texto>` y lo añaden a comentarios. Los enlaces antiguos de la versión de una sola página (`/#cursos`, `/#pago`…) redirigen a la URL nueva.

## Estructura

```
style.css, functions.php        cabecera del theme y filtros del core (páginas, secciones, Elementor)
page.php, 404.php               página = Elementor si está maquetada; si no, template-parts/home/{slug}.php
template-parts/header.php, footer.php   cabecera y pie de la web original
template-parts/home/{slug}.php  HTML de cada página (inicio, tutores, cursos…)
seo/{slug}.php                  title, description, noindex y JSON-LD de cada página (inc/seo.php)
inc/preinscripcion.php          formulario de /inscripcion/ → admin-post → wp_mail
assets/css/theme.css            estilos + Figtree autoalojada
assets/js/theme.js              solo interacción (tutores, precio/packs, preselección, envío)
assets/img/, assets/fonts/, assets/docs/
```

Todo el contenido sigue en el HTML (no lo genera el JS) para SEO.

## Marca

- Colores de la marca Osten Academy en `:root` de `styles.css`: azul petróleo `#003B4D` (fondos oscuros, botones, texto de marca) y beige `#D0D09F` (acentos sobre oscuro). Sobre fondo claro el beige solo se usa decorativo, no para texto.
- Logos en `assets/img/logos/academy/`: horizontal para fondo claro (cabecera) y oscuro, sello beige (pie) y blanco, isotipos y `osten-academy-logo.png` (logo del schema). La cabecera y el sello del pie van como SVG en línea en el HTML.
- **Tipografía de los logos**: los SVG originales usan textos en Gilroy SemiBold sin convertir a trazados. En la web se ven con Figtree como sustituta; cuando lleguen las versiones con el texto trazado, hay que reemplazar el SVG de la cabecera y del pie en cada página y volver a exportar `osten-academy-logo.png`, `favicon.png`, `apple-touch-icon.png` y la imagen `og/`.

## SEO

- Cada página tiene su `title`, `meta description`, `canonical`, Open Graph (`og:url`, `og:image`) y un único H1.
- Datos estructurados JSON-LD en cada página, conectados por `@id`:
  - Todas: `WebSite`, `EducationalOrganization` (Osten Academy) con `parentOrganization` → `MedicalClinic` (Clínica Osten) y `MedicalBusiness` (Osten Recovery), `WebPage` y `BreadcrumbList` (salvo inicio).
  - `/cursos/`: un `Course` por taller con `CourseInstance` (presencial, fechas, horas, instructores) y `Offer` (precio en EUR, enlace a inscripción).
  - `/tutores/`: un `Person` por tutor con cargo, foto y centro.
  - `/dudas/`: `FAQPage` con las preguntas y respuestas.
- `sitemap.xml` con las 6 URLs y referencia en `robots.txt`.

**Al cambiar fechas, precios o tutores** hay que tocar el HTML de la página y también su JSON-LD (`<script type="application/ld+json">` en el `<head>`). El cálculo de packs lee precio y horas de los `data-price` / `data-h` de los checkboxes de `/inscripcion/`; los importes de los packs (390 € y 795 €) están en `best()` de `main.js`.

## Términos y condiciones y proceso de compra (requisito del TPV)

Página `/condiciones/` (precios, pago, entrega/envíos, desistimiento de 14 días con formulario modelo, cancelaciones, devoluciones, reclamaciones). Enlazada desde el pie de todas las páginas (`lib/footer.php`), desde Dudas, desde el aviso legal y desde la casilla del formulario. PDF para adjuntar en emails: `assets/docs/condiciones-osten-academy.pdf` (regenerarlo si cambia la página).

Al integrar Redsys:
1. **Antes de pagar**: en `/inscripcion/` la casilla `#aceptoCondiciones` es obligatoria. `main.js` solo habilita `#payBtn` si está marcada y el botón tiene `data-ready="1"` (ponerlo cuando la pasarela funcione). Validarlo también en el servidor y guardar en el pedido fecha/hora de aceptación y versión de las condiciones (fecha de «Última actualización»).
2. **Resumen antes de pagar**: talleres, fechas, precio total (exento de IVA) y descuento aplicado, visibles junto al botón (ya está en «Tu selección»).
3. **Si el taller se celebra dentro de los 14 días** desde la compra: añadir una segunda casilla obligatoria solo en ese caso: «Solicito que el servicio se preste dentro del plazo de desistimiento y entiendo que, una vez asistido el taller, pierdo ese derecho» (art. 103.a TRLGDCU).
4. **Después de pagar**: email de confirmación con el detalle del pedido, el importe, la referencia de Redsys y las condiciones adjuntas en PDF (soporte duradero, art. 98.7 TRLGDCU).
5. Página de pago OK / KO con enlace a las condiciones y al email de contacto.

## Despliegue

1. WordPress en la raíz de `academy.osten.es` (las rutas internas `/cursos/`… son absolutas desde la raíz) con SSL.
2. Subir `dss-theme-core` y este theme a `wp-content/themes/` y activar **Osten Academy**: crea las páginas y pone Inicio como portada.
3. Ajustes → Enlaces permanentes: «Nombre de la entrada».
4. DSS Core → Datos: email `academy@osten.es` (destinatario del formulario); DSS Core → Correo: remitente. SMTP con un plugin (p. ej. WP Mail SMTP) y SPF/DKIM del dominio.
5. Probar un envío real desde `/inscripcion/`.
6. Search Console con `https://academy.osten.es/wp-sitemap.xml` y la Prueba de resultados enriquecidos.

En `localhost` el formulario muestra el aviso de vista previa y no envía nada (en un dominio `.local` sí envía).

## Pendiente antes de publicar

- **Textos legales**: hechos en `/aviso-legal/`, `/privacidad/` y `/cookies/` (noindex, fuera del sitemap), enlazados desde el pie de todas las páginas, con la información básica de protección de datos junto a la casilla del formulario. Titular: Fisiosten Recovery SL, CIF B55479349, Glorieta Plus Ultra 2, 41013 Sevilla, academy@osten.es. Falta confirmar con el cliente:
  - (Hecho) Registro Mercantil de Sevilla, hoja SE-144909, inscripción 1.ª (BORME 26/06/2024), añadido al aviso legal.
  - El plazo de conservación de preinscripciones no formalizadas (puesto a 12 meses).
- **Condiciones de inscripción**: hechas en `/condiciones/` (ver apartado anterior). Datos y condiciones validados por el cliente (4/12/2026).
- **Analítica**: si se añade Google Analytics u otra herramienta con cookies no técnicas, hay que poner un banner de consentimiento y actualizar `/cookies/`.
- **Pasarela BBVA (Redsys)**: la solicita Osten como titular. BBVA envía código de comercio (FUC), terminal y clave SHA-256 de pruebas (`https://sis-t.redsys.es:25443/sis/realizarPago`). Hacen falta un PHP que calcule el importe en servidor, firme el pedido (HMAC SHA-256) y redirija a Redsys, y una URL de notificación que verifique la firma. Tras las compras de prueba se pide el paso a real (claves distintas).
- **Escudos de clubes**: confirmar permiso de uso (Sevilla FC, CD Utrera, Euskadi Rugby, CD SADUS).
- Precios y fechas siguen marcados como provisionales en el pie.
