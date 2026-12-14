<?php
/**
 * Osten Academy: theme hijo de DSS Theme Core.
 * Cada página es una sección del theme (template-parts/home/{slug}.php) con el HTML de la web original;
 * sus metas y JSON-LD están en seo/{slug}.php.
 */
defined( 'ABSPATH' ) || exit;

require __DIR__ . '/inc/seo.php';
require __DIR__ . '/inc/preinscripcion.php';
if ( class_exists( 'WooCommerce' ) ) {
	require __DIR__ . '/inc/compra.php';
	require __DIR__ . '/inc/pago.php';
}

// Páginas de la web (slug => título). Se crean al activar el theme; la portada es "inicio".
function osten_pages() {
	return [
		'inicio'        => __( 'Inicio', 'osten' ),
		'tutores'       => __( 'Tutores', 'osten' ),
		'cursos'        => __( 'Cursos', 'osten' ),
		'instalaciones' => __( 'Instalaciones', 'osten' ),
		'inscripcion'   => __( 'Inscripción y pago', 'osten' ),
		'dudas'         => __( 'Dudas', 'osten' ),
		'aviso-legal'   => __( 'Aviso legal', 'osten' ),
		'condiciones'   => __( 'Términos y condiciones', 'osten' ),
		'privacidad'    => __( 'Política de privacidad', 'osten' ),
		'cookies'       => __( 'Política de cookies', 'osten' ),
	];
}

add_filter( 'dss_config', fn( $c ) => array_merge( $c, [ 'brand' => 'Osten Academy' ] ) );

// Sin blog ni contacto: solo las páginas de la web.
add_filter( 'dss_required_pages', 'osten_pages' );

// Una sección del theme por página: sale en el widget "Sección del theme" de Elementor.
add_filter( 'dss_home_parts', function ( $parts ) {
	foreach ( osten_pages() as $slug => $title ) {
		$parts[ $slug ] = [ 'label' => $title ];
	}
	return $parts;
} );

// Portada sin Elementor: solo su sección.
add_filter( 'dss_home_sections', fn() => [ 'inicio' ] );

// Al abrir Elementor en una página sin maquetar, arranca con su sección.
add_filter( 'dss_elementor_seed_sections', function ( $sections, $post_id ) {
	$slug = get_post_field( 'post_name', $post_id );
	return osten_part( $slug ) ? [ $slug ] : $sections;
}, 10, 2 );

/**
 * Slug de la sección de una página, si existe su plantilla.
 */
function osten_part( $slug ) {
	return $slug && locate_template( 'template-parts/home/' . $slug . '.php' ) ? $slug : '';
}

/**
 * Atributos del enlace del menú: activo si es la página actual.
 */
function osten_nav_attr( $slug, $class = '' ) {
	$active = 'inicio' === $slug ? is_front_page() : is_page( $slug );
	$class  = trim( $class . ( $active ? ' is-active' : '' ) );
	echo ' href="' . esc_url( dss_page_url( $slug ) ) . '"';
	echo $class ? ' class="' . esc_attr( $class ) . '"' : '';
	echo $active ? ' aria-current="page"' : '';
}
