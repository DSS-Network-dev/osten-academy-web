<?php
/**
 * Páginas: Elementor si están maquetadas; si no, la sección del theme con su slug; si no hay, como en el core.
 */
defined( 'ABSPATH' ) || exit;

$osten_part = osten_part( get_post_field( 'post_name', get_queried_object_id() ) );

if ( ! $osten_part ) {
	require get_template_directory() . '/page.php';
	return;
}

get_header();
?>
<main id="main" class="site-main">
	<?php
	while ( have_posts() ) {
		the_post();
		if ( dss_use_elementor_content( get_the_ID() ) ) {
			the_content();
		} else {
			get_template_part( 'template-parts/home/' . $osten_part );
		}
	}
	?>
</main>
<?php
get_footer();
