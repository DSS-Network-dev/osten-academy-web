<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="site-main">
<div class="view is-on"><section class="page-head"><div class="wrap"><p class="eyebrow">Error 404</p><h1>Esta página no existe</h1><p class="lead">Puede que el enlace esté mal escrito o que la página se haya movido.</p><p style="margin-top:24px"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Volver al inicio</a> <a class="btn btn-ghost" href="<?php echo esc_url( dss_page_url( 'cursos' ) ); ?>">Ver talleres</a></p></div></section></div>
</main>
<?php
get_footer();
