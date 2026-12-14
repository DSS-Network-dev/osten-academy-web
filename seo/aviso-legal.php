<?php
// SEO de la página (lo pinta inc/seo.php).
return array (
  'title' => 'Aviso legal | Osten Academy',
  'description' => 'Datos del titular de academy.osten.es y condiciones de uso de la web de Osten Academy.',
  'noindex' => false,
  'jsonld' => '{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "WebPage",
   "@id": "https://academy.osten.es/aviso-legal/#webpage",
   "url": "https://academy.osten.es/aviso-legal/",
   "name": "Aviso legal | Osten Academy",
   "description": "Datos del titular de academy.osten.es y condiciones de uso de la web de Osten Academy.",
   "inLanguage": "es-ES",
   "isPartOf": {
    "@id": "https://academy.osten.es/#website"
   },
   "publisher": {
    "@id": "https://academy.osten.es/#organizacion"
   },
   "breadcrumb": {
    "@id": "https://academy.osten.es/aviso-legal/#breadcrumb"
   }
  },
  {
   "@type": "BreadcrumbList",
   "@id": "https://academy.osten.es/aviso-legal/#breadcrumb",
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
     "name": "Aviso legal",
     "item": "https://academy.osten.es/aviso-legal/"
    }
   ]
  }
 ]
}',
);
