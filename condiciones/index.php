<?php
$baseDir = dirname(__DIR__);
$pageTitle = 'Términos y condiciones de inscripción | Osten Academy';
$pageDescription = 'Condiciones de inscripción en los talleres de Osten Academy: precios, pago, entrega, cancelaciones, devoluciones y derecho de desistimiento.';
$pageCanonical = '/condiciones/';
$pageActive = '';
$pageJsonLd = <<<'JSON'
{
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
}
JSON;
require "$baseDir/lib/head.php";
require "$baseDir/lib/header.php";
?>
<main id="contenido">
<div class="view is-on"><section class="page-head"><div class="wrap"><p class="eyebrow">Información legal</p><h1>Términos y condiciones de inscripción</h1><p class="lead">Precios, pago, entrega, cancelaciones, devoluciones y derecho de desistimiento.</p></div></section>
<section><div class="wrap"><div class="prose">
<p>Estas condiciones regulan la inscripción en los talleres y cursos de Osten Academy y se aplican a todas las reservas hechas a través de esta web. Te recomendamos leerlas antes de pagar; al completar el pago declaras que las has leído y aceptado.</p>

<h2>1. Quién presta el servicio</h2>
<table class="kv"><tbody>
<tr><th>Titular</th><td>FISIOSTEN RECOVERY SL (Osten Academy)</td></tr>
<tr><th>CIF</th><td>B55479349</td></tr>
<tr><th>Domicilio</th><td>Glorieta Plus Ultra, 2, 41013 Sevilla</td></tr>
<tr><th>Registro</th><td>Inscrita en el Registro Mercantil de Sevilla, hoja SE-144909, inscripción 1.ª</td></tr>
<tr><th>Email</th><td><a href="mailto:academy@osten.es">academy@osten.es</a></td></tr>
</tbody></table>

<h2>2. Qué se contrata</h2>
<p>Osten Academy ofrece talleres prácticos presenciales en Sevilla dirigidos a estudiantes de 3.º y 4.º de Fisioterapia y Medicina. La descripción, duración, fecha y docentes de cada taller están en la página <a href="/cursos/">Cursos</a>. Cada taller incluye el material y dossier, el café y el diploma de asistencia.</p>
<p>Los graduados pueden inscribirse si quedan plazas libres una semana antes del taller; los estudiantes tienen prioridad.</p>

<h2>3. Cómo se hace la inscripción</h2>
<ol>
<li>Eliges uno o varios talleres y envías tus datos en la página <a href="/inscripcion/">Inscripción y pago</a>.</li>
<li>Pagas con tarjeta a través de la pasarela segura de BBVA. Mientras el pago online no esté activo, te escribimos para confirmar plaza y forma de pago, y la reserva no es firme hasta que pagas.</li>
<li>Recibes por email la confirmación de tu inscripción con el detalle de los talleres, el importe y estas condiciones. En ese momento queda formalizado el contrato. Guarda ese email como justificante.</li>
</ol>
<p>El contrato se celebra en español. Si detectas un error en tus datos antes o después de pagar, escríbenos a <a href="mailto:academy@osten.es">academy@osten.es</a> y lo corregimos.</p>

<h2>4. Precios y descuentos</h2>
<ul>
<li>Los precios publicados en la web son finales, en euros, y están exentos de IVA. No se añade ningún impuesto al importe mostrado. No hay gastos de gestión ni de envío.</li>
<li>Taller de 6 h: 110 €. Taller de 8 h: 145 €. Ecografía (12 h): 255 €.</li>
<li>Packs: 3 talleres de 8 h por 390 € y los 6 talleres por 795 €. El sistema aplica automáticamente el pack más económico.</li>
<li>Grupos: un 10 % de descuento si os inscribís 4 o más alumnos de la misma clase, y plaza gratuita para el delegado o delegada que organice el grupo. El descuento de grupo se calcula al confirmar la inscripción.</li>
<li>Los descuentos no son acumulables entre sí.</li>
<li>El precio aplicable es el vigente en el momento de la inscripción. Las fechas y precios marcados como provisionales pueden cambiar antes de abrir la inscripción, nunca después de que hayas pagado.</li>
</ul>

<h2>5. Forma de pago</h2>
<p>El pago se hace con tarjeta de débito o crédito a través del TPV virtual de BBVA. Introduces los datos de tu tarjeta directamente en la pasarela segura del banco, por lo que Osten Academy no tiene acceso a ellos. El cargo se hace en el momento de la compra.</p>

<h2 id="envios">6. Entrega del servicio y envíos</h2>
<p>Osten Academy no vende productos físicos ni realiza envíos. Lo que se contrata es la asistencia a un taller presencial:</p>
<ul>
<li>La confirmación de la inscripción se envía por email en el momento del pago, o como máximo en 2 días laborables si la inscripción se tramita fuera de la pasarela.</li>
<li>Unos días antes del taller te enviamos por email el lugar exacto, el horario y lo que debes llevar.</li>
<li>El material, el dossier y el diploma de asistencia se entregan en el propio taller. Si no puedes recoger el diploma, te lo enviamos en PDF por email sin coste.</li>
<li>Cuando estén disponibles los cursos online, el acceso se facilitará por email; no habrá ningún envío físico.</li>
</ul>

<h2 id="desistimiento">7. Derecho de desistimiento</h2>
<p>Como consumidor, tienes derecho a desistir del contrato en un plazo de <strong>14 días naturales</strong> desde la confirmación de tu inscripción, sin necesidad de justificación y sin ningún coste, según los artículos 102 y siguientes del Real Decreto Legislativo 1/2007 (Ley General para la Defensa de los Consumidores y Usuarios).</p>
<p>Para ejercerlo, envía una declaración clara a <a href="mailto:academy@osten.es">academy@osten.es</a> o por correo postal a la dirección del apartado 1. Puedes usar el modelo de formulario que hay al final de estas condiciones, aunque no es obligatorio. Basta con que la comunicación se envíe antes de que acabe el plazo.</p>
<p>Te devolveremos todo lo que hayas pagado en un máximo de 14 días naturales desde que recibamos tu comunicación, por el mismo medio de pago que usaste, salvo que acuerdes expresamente otro, y sin ningún coste para ti.</p>
<p>Si el taller se celebra dentro de esos 14 días porque así lo elegiste al inscribirte y asistes a él, el servicio se habrá prestado por completo y ya no podrás desistir de ese taller, como prevé el artículo 103.a) de la misma ley. Si desistes antes de que se celebre, te devolvemos el importe completo.</p>

<h2 id="cancelacion">8. Cancelación por tu parte después del plazo de desistimiento</h2>
<p>Pasados los 14 días de desistimiento, puedes cancelar tu plaza en estas condiciones:</p>
<table class="kv"><thead><tr><th>Cuándo cancelas</th><th>Qué recibes</th></tr></thead><tbody>
<tr><td>Hasta 7 días naturales antes del taller</td><td>Devolución del 100 % del importe del taller.</td></tr>
<tr><td>Menos de 7 días antes del taller, o si no te presentas</td><td>No hay devolución, pero puedes ceder tu plaza a otro estudiante (avisándonos antes del taller) o pasarla a otra edición del mismo taller si hay plazas.</td></tr>
</tbody></table>
<p>Si cancelas uno o varios talleres de un pack, la devolución es la diferencia entre lo que pagaste por el pack y el precio individual de los talleres que mantienes. Si esa diferencia es cero o negativa, no hay devolución por los talleres cancelados.</p>
<p>Para cancelar, escribe a <a href="mailto:academy@osten.es">academy@osten.es</a> indicando tu nombre y el taller. La fecha que cuenta es la de recepción de tu email.</p>

<h2>9. Cancelación o cambios por parte de Osten Academy</h2>
<ul>
<li><strong>Grupo mínimo:</strong> cada taller se celebra a partir de 8 alumnos. Si no se alcanza, te avisamos con al menos 7 días de antelación y eliges entre pasar tu plaza a otra fecha o la devolución íntegra del importe.</li>
<li><strong>Causas ajenas:</strong> si un taller tiene que cancelarse o aplazarse por causas de fuerza mayor (por ejemplo, enfermedad del docente o cierre del centro), te ofrecemos una nueva fecha o la devolución íntegra, a tu elección.</li>
<li><strong>Cambios de docente o de horario:</strong> si cambia el docente por otro de cualificación equivalente o el horario dentro del mismo día, te avisamos con antelación. Si cambia la fecha y no te viene bien la nueva, te devolvemos el importe completo.</li>
</ul>
<p>Las devoluciones por cancelación de Osten Academy se hacen en un máximo de 14 días naturales, por el mismo medio de pago y sin coste. Osten Academy no se hace cargo de otros gastos en que hayas incurrido, como desplazamientos o alojamiento.</p>

<h2 id="devoluciones">10. Devoluciones: resumen</h2>
<ul>
<li>Todas las devoluciones se hacen al mismo medio de pago usado en la compra, salvo que acordemos otro, y sin coste para ti.</li>
<li>Plazo máximo: 14 días naturales desde que se aprueba la devolución.</li>
<li>Al no haber productos físicos, no hay que devolver nada por tu parte.</li>
</ul>

<h2>11. Asistencia y diploma</h2>
<p>El diploma de asistencia indica las horas y contenidos del taller y se entrega a quienes asisten al taller completo. Te pedimos puntualidad y seguir las indicaciones del docente durante las prácticas. Osten Academy puede no admitir o pedir que abandone el taller a quien ponga en riesgo la seguridad de los demás o el desarrollo de la sesión, sin derecho a devolución.</p>
<p>Los contenidos tienen finalidad formativa. No habilitan para el ejercicio profesional ni sustituyen a la formación reglada.</p>

<h2>12. Atención al cliente y reclamaciones</h2>
<p>Para cualquier duda, incidencia o reclamación sobre tu inscripción, escríbenos a <a href="mailto:academy@osten.es">academy@osten.es</a> o por correo postal a la dirección del apartado 1. Respondemos en un plazo máximo de 7 días laborables.</p>
<p>Tienes a tu disposición hojas de quejas y reclamaciones de la Junta de Andalucía, que puedes solicitar por email o presentar a través de los servicios de consumo de la Junta de Andalucía.</p>

<h2>13. Protección de datos</h2>
<p>Los datos que nos das para la inscripción se tratan según la <a href="/privacidad/">política de privacidad</a>.</p>

<h2>14. Legislación aplicable</h2>
<p>Estas condiciones se rigen por la legislación española. Si eres consumidor, para cualquier controversia son competentes los juzgados y tribunales de tu domicilio.</p>

<h2>Modelo de formulario de desistimiento</h2>
<p>Solo debes rellenar y enviar este formulario si quieres desistir del contrato:</p>
<div class="modelo">
<p>A la atención de FISIOSTEN RECOVERY SL (Osten Academy), Glorieta Plus Ultra, 2, 41013 Sevilla · academy@osten.es:</p>
<p>Por la presente le comunico que desisto de mi contrato de prestación del siguiente servicio: ______________________</p>
<p>Inscrito el: ______________</p>
<p>Nombre del consumidor: ______________________</p>
<p>Domicilio del consumidor: ______________________</p>
<p>Firma del consumidor (solo si el formulario se presenta en papel): ______________</p>
<p>Fecha: ______________</p>
</div>
<p class="upd">Última actualización: 4 de diciembre de 2026.</p></div></div></section></div>
</main>
<?php
require "$baseDir/lib/footer.php";
require "$baseDir/lib/foot.php";
?>
