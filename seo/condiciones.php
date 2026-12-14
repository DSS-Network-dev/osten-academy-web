<?php
// SEO de la página (lo pinta inc/seo.php).
return array (
  'title' => 'Términos y condiciones de inscripción | Osten Academy',
  'description' => 'Condiciones de inscripción en los talleres de Osten Academy: precios, pago, entrega, cancelaciones, devoluciones y derecho de desistimiento.',
  'noindex' => false,
  'jsonld' => '{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "WebPage",
   "@id": "https://academy.osten.es/condiciones/#webpage",
   "url": "https://academy.osten.es/condiciones/",
   "name": "Términos y condiciones de inscripción | Osten Academy",
   "description": "Condiciones de inscripción en los talleres de Osten Academy: precios, pago, entrega, cancelaciones, devoluciones y derecho de desistimiento.",
   "inLanguage": "es-ES",
   "isPartOf": {
    "@id": "https://academy.osten.es/#website"
   },
   "publisher": {
    "@id": "https://academy.osten.es/#organizacion"
   },
   "breadcrumb": {
    "@id": "https://academy.osten.es/condiciones/#breadcrumb"
   }
  },
  {
   "@type": "BreadcrumbList",
   "@id": "https://academy.osten.es/condiciones/#breadcrumb",
   "itemListElement": [
    {
     "@type": "ListItem",
     "position": 1,
     "name": "Inicio",
     "item": "https://academy.osten.es/"
    },
    {
     "@type": "ListItem",
     "position": 2,
     "name": "Términos y condiciones",
     "item": "https://academy.osten.es/condiciones/"
    }
   ]
  }
 ]
}',
);
