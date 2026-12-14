<?php
// SEO de la página (lo pinta inc/seo.php).
return array (
  'title' => 'Política de cookies | Osten Academy',
  'description' => 'Qué cookies usa la web de Osten Academy: solo una cookie técnica al enviar la preinscripción, sin analítica ni publicidad.',
  'noindex' => false,
  'jsonld' => '{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "WebPage",
   "@id": "https://academy.osten.es/cookies/#webpage",
   "url": "https://academy.osten.es/cookies/",
   "name": "Política de cookies | Osten Academy",
   "description": "Qué cookies usa la web de Osten Academy: solo una cookie técnica al enviar la preinscripción, sin analítica ni publicidad.",
   "inLanguage": "es-ES",
   "isPartOf": {
    "@id": "https://academy.osten.es/#website"
   },
   "publisher": {
    "@id": "https://academy.osten.es/#organizacion"
   },
   "breadcrumb": {
    "@id": "https://academy.osten.es/cookies/#breadcrumb"
   }
  },
  {
   "@type": "BreadcrumbList",
   "@id": "https://academy.osten.es/cookies/#breadcrumb",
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
     "name": "Política de cookies",
     "item": "https://academy.osten.es/cookies/"
    }
   ]
  }
 ]
}',
);
