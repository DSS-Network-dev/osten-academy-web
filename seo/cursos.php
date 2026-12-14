<?php
// SEO de la página (lo pinta inc/seo.php).
return array (
  'title' => 'Talleres para estudiantes de Fisioterapia y Medicina | Osten Academy',
  'description' => 'Seis talleres presenciales de sábado en Sevilla: vendaje, exploración clínica, ejercicio terapéutico, marcha, ecografía y pie de pista. Precios, packs y calendario 2027.',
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
   "@id": "https://academy.osten.es/cursos/#webpage",
   "url": "https://academy.osten.es/cursos/",
   "name": "Talleres para estudiantes de Fisioterapia y Medicina | Osten Academy",
   "description": "Seis talleres presenciales de sábado en Sevilla: vendaje, exploración clínica, ejercicio terapéutico, marcha, ecografía y pie de pista. Precios, packs y calendario 2027.",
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
    "@id": "https://academy.osten.es/cursos/#breadcrumb"
   },
   "mainEntity": {
    "@type": "ItemList",
    "itemListElement": [
     {
      "@type": "ListItem",
      "position": 1,
      "item": {
       "@id": "https://academy.osten.es/cursos/#taller-vendaje"
      }
     },
     {
      "@type": "ListItem",
      "position": 2,
      "item": {
       "@id": "https://academy.osten.es/cursos/#taller-exploracion"
      }
     },
     {
      "@type": "ListItem",
      "position": 3,
      "item": {
       "@id": "https://academy.osten.es/cursos/#taller-ejercicio"
      }
     },
     {
      "@type": "ListItem",
      "position": 4,
      "item": {
       "@id": "https://academy.osten.es/cursos/#taller-marcha"
      }
     },
     {
      "@type": "ListItem",
      "position": 5,
      "item": {
       "@id": "https://academy.osten.es/cursos/#taller-ecografia"
      }
     },
     {
      "@type": "ListItem",
      "position": 6,
      "item": {
       "@id": "https://academy.osten.es/cursos/#taller-pista"
      }
     }
    ]
   }
  },
  {
   "@type": "BreadcrumbList",
   "@id": "https://academy.osten.es/cursos/#breadcrumb",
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
     "name": "Cursos",
     "item": "https://academy.osten.es/cursos/"
    }
   ]
  },
  {
   "@type": "Course",
   "@id": "https://academy.osten.es/cursos/#taller-vendaje",
   "name": "Vendaje funcional y neuromuscular",
   "description": "Vendaje funcional rígido y neuromuscular de tobillo, rodilla, hombro, muñeca y dedos, y cuándo usar cada uno.",
   "url": "https://academy.osten.es/cursos/#taller-vendaje",
   "inLanguage": "es-ES",
   "provider": {
    "@id": "https://academy.osten.es/#organizacion"
   },
   "educationalLevel": "Estudiantes de 3.º y 4.º de Fisioterapia y Medicina",
   "teaches": "Vendaje funcional rígido y neuromuscular de tobillo, rodilla, hombro, muñeca y dedos, y cuándo usar cada uno.",
   "timeRequired": "PT8H",
   "offers": [
    {
     "@type": "Offer",
     "category": "Paid",
     "price": 145,
     "priceCurrency": "EUR",
     "availability": "https://schema.org/InStock",
     "url": "https://academy.osten.es/inscripcion/?taller=vendaje"
    }
   ],
   "hasCourseInstance": [
    {
     "@type": "CourseInstance",
     "courseMode": "Onsite",
     "startDate": "2027-02-27",
     "endDate": "2027-02-27",
     "courseWorkload": "PT8H",
     "instructor": [
      {
       "@id": "https://academy.osten.es/tutores/#ignacio-torrescusa"
      },
      {
       "@id": "https://academy.osten.es/tutores/#jesus-jimenez"
      }
     ],
     "location": {
      "@type": "Place",
      "name": "Aula de Osten Academy",
      "address": {
       "@type": "PostalAddress",
       "addressLocality": "Sevilla",
       "addressCountry": "ES"
      }
     }
    }
   ]
  },
  {
   "@type": "Course",
   "@id": "https://academy.osten.es/cursos/#taller-exploracion",
   "name": "Exploración clínica y test ortopédicos",
   "description": "Anamnesis y palpación, test de hombro, rodilla, tobillo y columna, banderas rojas y cuándo derivar.",
   "url": "https://academy.osten.es/cursos/#taller-exploracion",
   "inLanguage": "es-ES",
   "provider": {
    "@id": "https://academy.osten.es/#organizacion"
   },
   "educationalLevel": "Estudiantes de 3.º y 4.º de Fisioterapia y Medicina",
   "teaches": "Anamnesis y palpación, test de hombro, rodilla, tobillo y columna, banderas rojas y cuándo derivar.",
   "timeRequired": "PT8H",
   "offers": [
    {
     "@type": "Offer",
     "category": "Paid",
     "price": 145,
     "priceCurrency": "EUR",
     "availability": "https://schema.org/InStock",
     "url": "https://academy.osten.es/inscripcion/?taller=exploracion"
    }
   ],
   "hasCourseInstance": [
    {
     "@type": "CourseInstance",
     "courseMode": "Onsite",
     "startDate": "2027-03-13",
     "endDate": "2027-03-13",
     "courseWorkload": "PT8H",
     "instructor": [
      {
       "@id": "https://academy.osten.es/tutores/#pedro-morales"
      },
      {
       "@id": "https://academy.osten.es/tutores/#boris-garcia"
      }
     ],
     "location": {
      "@type": "Place",
      "name": "Aula de Osten Academy",
      "address": {
       "@type": "PostalAddress",
       "addressLocality": "Sevilla",
       "addressCountry": "ES"
      }
     }
    }
   ]
  },
  {
   "@type": "Course",
   "@id": "https://academy.osten.es/cursos/#taller-ejercicio",
   "name": "Ejercicio terapéutico y readaptación",
   "description": "Prescripción del ejercicio por fases, progresiones y control de carga (EVA, RPE) y criterios de vuelta al deporte.",
   "url": "https://academy.osten.es/cursos/#taller-ejercicio",
   "inLanguage": "es-ES",
   "provider": {
    "@id": "https://academy.osten.es/#organizacion"
   },
   "educationalLevel": "Estudiantes de 3.º y 4.º de Fisioterapia y Medicina",
   "teaches": "Prescripción del ejercicio por fases, progresiones y control de carga (EVA, RPE) y criterios de vuelta al deporte.",
   "timeRequired": "PT8H",
   "offers": [
    {
     "@type": "Offer",
     "category": "Paid",
     "price": 145,
     "priceCurrency": "EUR",
     "availability": "https://schema.org/InStock",
     "url": "https://academy.osten.es/inscripcion/?taller=ejercicio"
    }
   ],
   "hasCourseInstance": [
    {
     "@type": "CourseInstance",
     "courseMode": "Onsite",
     "startDate": "2027-04-03",
     "endDate": "2027-04-03",
     "courseWorkload": "PT8H",
     "instructor": [
      {
       "@id": "https://academy.osten.es/tutores/#ignacio-torrescusa"
      }
     ],
     "location": {
      "@type": "Place",
      "name": "Aula de Osten Academy",
      "address": {
       "@type": "PostalAddress",
       "addressLocality": "Sevilla",
       "addressCountry": "ES"
      }
     }
    }
   ]
  },
  {
   "@type": "Course",
   "@id": "https://academy.osten.es/cursos/#taller-marcha",
   "name": "Biomecánica de la marcha y el pie",
   "description": "Análisis de la marcha, exploración podológica, fascitis plantar y esguince de tobillo.",
   "url": "https://academy.osten.es/cursos/#taller-marcha",
   "inLanguage": "es-ES",
   "provider": {
    "@id": "https://academy.osten.es/#organizacion"
   },
   "educationalLevel": "Estudiantes de 3.º y 4.º de Fisioterapia y Medicina",
   "teaches": "Análisis de la marcha, exploración podológica, fascitis plantar y esguince de tobillo.",
   "timeRequired": "PT6H",
   "offers": [
    {
     "@type": "Offer",
     "category": "Paid",
     "price": 110,
     "priceCurrency": "EUR",
     "availability": "https://schema.org/InStock",
     "url": "https://academy.osten.es/inscripcion/?taller=marcha"
    }
   ],
   "hasCourseInstance": [
    {
     "@type": "CourseInstance",
     "courseMode": "Onsite",
     "startDate": "2027-04-24",
     "endDate": "2027-04-24",
     "courseWorkload": "PT6H",
     "instructor": [
      {
       "@id": "https://academy.osten.es/tutores/#andrea-antolin"
      }
     ],
     "location": {
      "@type": "Place",
      "name": "Aula de Osten Academy",
      "address": {
       "@type": "PostalAddress",
       "addressLocality": "Sevilla",
       "addressCountry": "ES"
      }
     }
    }
   ]
  },
  {
   "@type": "Course",
   "@id": "https://academy.osten.es/cursos/#taller-ecografia",
   "name": "Ecografía musculoesquelética básica",
   "description": "Manejo del ecógrafo y sonoanatomía de hombro, rodilla y tobillo, con un ecógrafo por cada 4 alumnos.",
   "url": "https://academy.osten.es/cursos/#taller-ecografia",
   "inLanguage": "es-ES",
   "provider": {
    "@id": "https://academy.osten.es/#organizacion"
   },
   "educationalLevel": "Estudiantes de 3.º y 4.º de Fisioterapia y Medicina",
   "teaches": "Manejo del ecógrafo y sonoanatomía de hombro, rodilla y tobillo, con un ecógrafo por cada 4 alumnos.",
   "timeRequired": "PT12H",
   "offers": [
    {
     "@type": "Offer",
     "category": "Paid",
     "price": 255,
     "priceCurrency": "EUR",
     "availability": "https://schema.org/InStock",
     "url": "https://academy.osten.es/inscripcion/?taller=ecografia"
    }
   ],
   "hasCourseInstance": [
    {
     "@type": "CourseInstance",
     "courseMode": "Onsite",
     "startDate": "2027-05-07",
     "endDate": "2027-05-08",
     "courseWorkload": "PT12H",
     "instructor": [
      {
       "@id": "https://academy.osten.es/tutores/#jesus-jimenez"
      }
     ],
     "location": {
      "@type": "Place",
      "name": "Aula de Osten Academy",
      "address": {
       "@type": "PostalAddress",
       "addressLocality": "Sevilla",
       "addressCountry": "ES"
      }
     }
    }
   ]
  },
  {
   "@type": "Course",
   "@id": "https://academy.osten.es/cursos/#taller-pista",
   "name": "Atención a pie de pista",
   "description": "Valoración inicial de la lesión deportiva, vendaje urgente e inmovilización, y soporte vital básico: RCP y DEA.",
   "url": "https://academy.osten.es/cursos/#taller-pista",
   "inLanguage": "es-ES",
   "provider": {
    "@id": "https://academy.osten.es/#organizacion"
   },
   "educationalLevel": "Estudiantes de 3.º y 4.º de Fisioterapia y Medicina",
   "teaches": "Valoración inicial de la lesión deportiva, vendaje urgente e inmovilización, y soporte vital básico: RCP y DEA.",
   "timeRequired": "PT8H",
   "offers": [
    {
     "@type": "Offer",
     "category": "Paid",
     "price": 145,
     "priceCurrency": "EUR",
     "availability": "https://schema.org/InStock",
     "url": "https://academy.osten.es/inscripcion/?taller=pista"
    }
   ],
   "hasCourseInstance": [
    {
     "@type": "CourseInstance",
     "courseMode": "Onsite",
     "startDate": "2027-05-22",
     "endDate": "2027-05-22",
     "courseWorkload": "PT8H",
     "instructor": [
      {
       "@id": "https://academy.osten.es/tutores/#boris-garcia"
      }
     ],
     "location": {
      "@type": "Place",
      "name": "Aula de Osten Academy",
      "address": {
       "@type": "PostalAddress",
       "addressLocality": "Sevilla",
       "addressCountry": "ES"
      }
     }
    }
   ]
  },
  {
   "@type": "Person",
   "@id": "https://academy.osten.es/tutores/#ignacio-torrescusa",
   "name": "Ignacio Torrescusa Buzo",
   "url": "https://academy.osten.es/tutores/#ignacio-torrescusa"
  },
  {
   "@type": "Person",
   "@id": "https://academy.osten.es/tutores/#jesus-jimenez",
   "name": "Jesús Jiménez Méndez",
   "url": "https://academy.osten.es/tutores/#jesus-jimenez"
  },
  {
   "@type": "Person",
   "@id": "https://academy.osten.es/tutores/#pedro-morales",
   "name": "Dr. Pedro Morales Sánchez",
   "url": "https://academy.osten.es/tutores/#pedro-morales"
  },
  {
   "@type": "Person",
   "@id": "https://academy.osten.es/tutores/#boris-garcia",
   "name": "Dr. Boris García Benítez",
   "url": "https://academy.osten.es/tutores/#boris-garcia"
  },
  {
   "@type": "Person",
   "@id": "https://academy.osten.es/tutores/#andrea-antolin",
   "name": "Andrea Antolín Montero",
   "url": "https://academy.osten.es/tutores/#andrea-antolin"
  }
 ]
}',
);
