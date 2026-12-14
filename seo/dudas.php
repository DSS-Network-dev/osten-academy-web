<?php
// SEO de la página (lo pinta inc/seo.php).
return array (
  'title' => 'Preguntas frecuentes | Osten Academy',
  'description' => 'Precio, pago, confirmación, cancelaciones, devoluciones, diploma y descuentos: todo lo que necesitas saber antes de apuntarte a Osten Academy.',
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
   "@type": "FAQPage",
   "@id": "https://academy.osten.es/dudas/#webpage",
   "url": "https://academy.osten.es/dudas/",
   "name": "Preguntas frecuentes | Osten Academy",
   "description": "Precio, pago, confirmación, cancelaciones, devoluciones, diploma y descuentos: todo lo que necesitas saber antes de apuntarte a Osten Academy.",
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
    "@id": "https://academy.osten.es/dudas/#breadcrumb"
   },
   "mainEntity": [
    {
     "@type": "Question",
     "name": "¿Necesito experiencia previa?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "No. Basta con estar en 3.º o 4.º de Fisioterapia o Medicina. Empezamos por la base y vamos subiendo de nivel en el mismo día."
     }
    },
    {
     "@type": "Question",
     "name": "¿Puedo ir si ya me he graduado?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Sí, si quedan plazas una semana antes del taller. Los estudiantes tienen prioridad."
     }
    },
    {
     "@type": "Question",
     "name": "¿Qué incluye el precio?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "El taller completo, el material y el dossier, el café y el diploma de asistencia. Los precios son finales y están exentos de IVA: no hay gastos de gestión ni de envío."
     }
    },
    {
     "@type": "Question",
     "name": "¿Hay descuentos?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Sí: el pack de 3 talleres de 8 h (390 €), el de los 6 talleres (795 €) y un 10 % si venís 4 o más de la misma clase. Si eres delegado o delegada y organizas el grupo, tu plaza es gratis. Los descuentos no se acumulan entre sí."
     }
    },
    {
     "@type": "Question",
     "name": "¿Cómo se paga?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Con tarjeta de débito o crédito, a través de la pasarela segura de BBVA. Introduces los datos de la tarjeta en la página del banco, así que nosotros no tenemos acceso a ellos. Antes de pagar tienes que aceptar los términos y condiciones."
     }
    },
    {
     "@type": "Question",
     "name": "¿Cuándo tengo la plaza confirmada?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Cuando pagas. En ese momento te llega un email con la confirmación, el detalle de los talleres y las condiciones. Unos días antes del taller te escribimos con el lugar exacto, el horario y lo que debes llevar."
     }
    },
    {
     "@type": "Question",
     "name": "¿Me enviáis algo a casa?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "No. Los talleres son presenciales en Sevilla y no hay envíos. El material, el dossier y el diploma se entregan en el propio taller; si no puedes recoger el diploma, te lo mandamos en PDF por email."
     }
    },
    {
     "@type": "Question",
     "name": "¿Me dan un diploma?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Sí. Al terminar el taller completo recibes un diploma de asistencia de Osten Academy con las horas y los contenidos."
     }
    },
    {
     "@type": "Question",
     "name": "¿Puedo cancelar y que me devuelvan el dinero?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Sí. Tienes 14 días desde la inscripción para desistir sin dar explicaciones y te devolvemos todo. Después, puedes cancelar con devolución completa hasta 7 días antes del taller. Escríbenos a academy@osten.es."
     }
    },
    {
     "@type": "Question",
     "name": "¿Y si no puedo ir y quedan menos de 7 días?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "No hay devolución, pero no pierdes la plaza: puedes cedérsela a otro estudiante avisándonos antes del taller, o pasarla a otra edición del mismo taller si hay sitio."
     }
    },
    {
     "@type": "Question",
     "name": "¿Cómo y cuándo se hace la devolución?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Al mismo medio de pago que usaste, sin ningún coste y en un máximo de 14 días. Si cancelas un taller de un pack, te devolvemos la diferencia entre lo que pagaste y el precio de los talleres que mantienes. Todo el detalle está en los términos y condiciones."
     }
    },
    {
     "@type": "Question",
     "name": "¿Y si no se llena el grupo?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "El taller se hace a partir de 8 alumnos. Si no se llega, te avisamos con al menos 7 días de antelación y eliges entre otra fecha o la devolución del importe completo."
     }
    },
    {
     "@type": "Question",
     "name": "¿Cuándo salen los cursos online?",
     "acceptedAnswer": {
      "@type": "Answer",
      "text": "Estamos preparando el temario. Si quieres que te avisemos, pulsa «Avisadme cuando estén» en la sección Online o indícalo en tu preinscripción."
     }
    }
   ]
  },
  {
   "@type": "BreadcrumbList",
   "@id": "https://academy.osten.es/dudas/#breadcrumb",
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
     "name": "Dudas",
     "item": "https://academy.osten.es/dudas/"
    }
   ]
  }
 ]
}',
);
