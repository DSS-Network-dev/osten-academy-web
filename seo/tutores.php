<?php
// SEO de la página (lo pinta inc/seo.php).
return array (
  'title' => 'Tutores: traumatólogos y fisioterapeutas de Osten | Osten Academy',
  'description' => 'Aprende con los traumatólogos de Clínica Osten y los fisioterapeutas y la podóloga de Osten Recovery: deporte de élite, investigación y consulta diaria.',
  'noindex' => false,
  'jsonld' => '{
 "@context": "https://schema.org",
 "@graph": [
  {
   "@type": "WebSite",
   "@id": "https://academy.osten.es/#website",
   "url": "https://academy.osten.es/",
   "name": "Osten Academy",
   "inLanguage": "es-ES",
   "publisher": {
    "@id": "https://academy.osten.es/#organizacion"
   }
  },
  {
   "@type": "EducationalOrganization",
   "@id": "https://academy.osten.es/#organizacion",
   "name": "Osten Academy",
   "legalName": "Fisiosten Recovery SL",
   "taxID": "B55479349",
   "email": "academy@osten.es",
   "url": "https://academy.osten.es/",
   "logo": {
    "@type": "ImageObject",
    "url": "https://academy.osten.es/assets/img/logos/academy/osten-academy-logo.png",
    "width": 800,
    "height": 132
   },
   "description": "Formación práctica para estudiantes de Fisioterapia y Medicina impartida por los profesionales de Clínica Osten y Osten Recovery.",
   "address": {
    "@type": "PostalAddress",
    "streetAddress": "Glorieta Plus Ultra, 2",
    "postalCode": "41013",
    "addressLocality": "Sevilla",
    "addressRegion": "Andalucía",
    "addressCountry": "ES"
   },
   "parentOrganization": [
    {
     "@id": "https://osten.es/#organizacion"
    },
    {
     "@id": "https://ostenrecovery.es/#organizacion"
    }
   ]
  },
  {
   "@type": "MedicalClinic",
   "@id": "https://osten.es/#organizacion",
   "name": "Clínica Osten",
   "url": "https://osten.es/",
   "medicalSpecialty": "Musculoskeletal",
   "address": {
    "@type": "PostalAddress",
    "streetAddress": "Glorieta Plus Ultra, 2",
    "postalCode": "41013",
    "addressLocality": "Sevilla",
    "addressCountry": "ES"
   }
  },
  {
   "@type": "MedicalBusiness",
   "@id": "https://ostenrecovery.es/#organizacion",
   "name": "Osten Recovery",
   "url": "https://ostenrecovery.es/",
   "description": "Fisioterapia avanzada, readaptación y podología en Sevilla (Palmera, Nervión y Dos Hermanas).",
   "address": {
    "@type": "PostalAddress",
    "addressLocality": "Sevilla",
    "addressCountry": "ES"
   }
  },
  {
   "@type": "ImageObject",
   "@id": "https://academy.osten.es/#ogimage",
   "url": "https://academy.osten.es/assets/img/og/osten-academy.jpg",
   "width": 1200,
   "height": 630
  },
  {
   "@type": "CollectionPage",
   "@id": "https://academy.osten.es/tutores/#webpage",
   "url": "https://academy.osten.es/tutores/",
   "name": "Tutores: traumatólogos y fisioterapeutas de Osten | Osten Academy",
   "description": "Aprende con los traumatólogos de Clínica Osten y los fisioterapeutas y la podóloga de Osten Recovery: deporte de élite, investigación y consulta diaria.",
   "inLanguage": "es-ES",
   "isPartOf": {
    "@id": "https://academy.osten.es/#website"
   },
   "about": {
    "@id": "https://academy.osten.es/#organizacion"
   },
   "primaryImageOfPage": {
    "@id": "https://academy.osten.es/#ogimage"
   },
   "breadcrumb": {
    "@id": "https://academy.osten.es/tutores/#breadcrumb"
   },
   "mainEntity": {
    "@type": "ItemList",
    "itemListElement": [
     {
      "@type": "ListItem",
      "position": 1,
      "item": {
       "@id": "https://academy.osten.es/tutores/#ignacio-torrescusa"
      }
     },
     {
      "@type": "ListItem",
      "position": 2,
      "item": {
       "@id": "https://academy.osten.es/tutores/#jesus-jimenez"
      }
     },
     {
      "@type": "ListItem",
      "position": 3,
      "item": {
       "@id": "https://academy.osten.es/tutores/#pedro-morales"
      }
     },
     {
      "@type": "ListItem",
      "position": 4,
      "item": {
       "@id": "https://academy.osten.es/tutores/#boris-garcia"
      }
     },
     {
      "@type": "ListItem",
      "position": 5,
      "item": {
       "@id": "https://academy.osten.es/tutores/#andrea-antolin"
      }
     }
    ]
   }
  },
  {
   "@type": "BreadcrumbList",
   "@id": "https://academy.osten.es/tutores/#breadcrumb",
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
     "name": "Tutores",
     "item": "https://academy.osten.es/tutores/"
    }
   ]
  },
  {
   "@type": "Person",
   "@id": "https://academy.osten.es/tutores/#ignacio-torrescusa",
   "name": "Ignacio Torrescusa Buzo",
   "jobTitle": "Fisioterapeuta y graduado en CCAFYD",
   "description": "Fisioterapeuta de la Selección Vasca de Rugby; antes, en el Sevilla FC y el CD Utrera. Especialista en fisioterapia deportiva, traumatológica y readaptación. Investiga en hepatología (estudio EHmet-DIA).",
   "image": "https://academy.osten.es/assets/img/tutores/ignacio-torrescusa.jpg",
   "url": "https://academy.osten.es/tutores/#ignacio-torrescusa",
   "worksFor": [
    {
     "@id": "https://ostenrecovery.es/#organizacion"
    }
   ],
   "affiliation": {
    "@id": "https://academy.osten.es/#organizacion"
   }
  },
  {
   "@type": "Person",
   "@id": "https://academy.osten.es/tutores/#jesus-jimenez",
   "name": "Jesús Jiménez Méndez",
   "jobTitle": "Fisioterapeuta",
   "description": "Graduado en Fisioterapia por la Universidad de Sevilla y Máster en Atención Temprana por la Universidad CEU San Pablo. Dirige el área de fisioterapia y readaptación.",
   "image": "https://academy.osten.es/assets/img/tutores/jesus-jimenez.jpg",
   "url": "https://academy.osten.es/tutores/#jesus-jimenez",
   "worksFor": [
    {
     "@id": "https://ostenrecovery.es/#organizacion"
    }
   ],
   "affiliation": {
    "@id": "https://academy.osten.es/#organizacion"
   }
  },
  {
   "@type": "Person",
   "@id": "https://academy.osten.es/tutores/#pedro-morales",
   "name": "Dr. Pedro Morales Sánchez",
   "jobTitle": "Cirujano ortopédico y traumatólogo",
   "description": "Especialista en cirugía de cadera, rodilla y medicina deportiva, formado en Reino Unido, Francia, EE. UU. y Canadá, con más de 16 años de experiencia en artroscopia de cadera.",
   "image": "https://academy.osten.es/assets/img/tutores/pedro-morales.jpg",
   "url": "https://academy.osten.es/tutores/#pedro-morales",
   "worksFor": [
    {
     "@id": "https://osten.es/#organizacion"
    }
   ],
   "affiliation": {
    "@id": "https://academy.osten.es/#organizacion"
   }
  },
  {
   "@type": "Person",
   "@id": "https://academy.osten.es/tutores/#boris-garcia",
   "name": "Dr. Boris García Benítez",
   "jobTitle": "Traumatólogo",
   "description": "Más de 10 años dedicado a la cadera y la rodilla: prótesis y artroscopia. Una veintena de publicaciones científicas y ponente en el congreso mundial SICOT 2026 de Kioto.",
   "image": "https://academy.osten.es/assets/img/tutores/boris-garcia.jpg",
   "url": "https://academy.osten.es/tutores/#boris-garcia",
   "worksFor": [
    {
     "@id": "https://osten.es/#organizacion"
    }
   ],
   "affiliation": {
    "@id": "https://academy.osten.es/#organizacion"
   }
  },
  {
   "@type": "Person",
   "@id": "https://academy.osten.es/tutores/#andrea-antolin",
   "name": "Andrea Antolín Montero",
   "jobTitle": "Podóloga",
   "description": "Podóloga de Osten Recovery. Coordina la sede de Palmera y trabaja la exploración del pie y el estudio de la marcha.",
   "image": "https://academy.osten.es/assets/img/tutores/andrea-antolin.jpg",
   "url": "https://academy.osten.es/tutores/#andrea-antolin",
   "worksFor": [
    {
     "@id": "https://ostenrecovery.es/#organizacion"
    }
   ],
   "affiliation": {
    "@id": "https://academy.osten.es/#organizacion"
   }
  }
 ]
}',
);
