<?php
/**
 * SEO de la web original: título, description, noindex, Open Graph y JSON-LD por página (seo/{slug}.php).
 * shortcut: si se instala un plugin SEO (Yoast, Rank Math…), duplicará estas metas; quitar este archivo entonces.
 */
defined( 'ABSPATH' ) || exit;

/**
 * Datos SEO de la página actual ([] si no tiene archivo).
 */
function osten_seo() {
	static $seo = null;
	if ( null === $seo ) {
		$slug = is_404() ? '404' : ( is_front_page() ? 'inicio' : ( is_page() ? get_post_field( 'post_name', get_queried_object_id() ) : '' ) );
		$file = $slug ? locate_template( 'seo/' . sanitize_file_name( $slug ) . '.php' ) : '';
		$seo  = $file ? (array) include $file : [];
	}
	return $seo;
}

add_filter( 'pre_get_document_title', fn( $title ) => osten_seo()['title'] ?? $title );

add_filter( 'wp_robots', fn( $robots ) => empty( osten_seo()['noindex'] ) ? $robots : wp_robots_no_robots( $robots ) );

add_action( 'wp_head', function () {
	$seo    = osten_seo();
	$assets = get_stylesheet_directory_uri() . '/assets';
	$title  = $seo['title'] ?? wp_get_document_title();
	$desc   = $seo['description'] ?? '';
	$url    = is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink() : '' );

	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#003B4D">' . "\n";
	echo '<meta property="og:type" content="website"><meta property="og:locale" content="es_ES"><meta property="og:site_name" content="Osten Academy">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $url ) {
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	}
	echo '<meta property="og:image" content="' . esc_url( $assets . '/img/og/osten-academy.jpg' ) . '"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">' . "\n";
	echo '<meta property="og:image:alt" content="Osten Academy · Talleres prácticos en una clínica real"><meta name="twitter:card" content="summary_large_image">' . "\n";

	if ( ! empty( $seo['jsonld'] ) ) {
		// Las imágenes del schema apuntaban a /assets/ de la web estática: ahora están en el theme.
		echo '<script type="application/ld+json">' . str_replace( 'https://academy.osten.es/assets/', $assets . '/', $seo['jsonld'] ) . "</script>\n";
	}

	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( $assets . '/img/favicon.svg' ) . '" type="image/svg+xml"><link rel="icon" type="image/png" href="' . esc_url( $assets . '/img/favicon.png' ) . '"><link rel="apple-touch-icon" href="' . esc_url( $assets . '/img/apple-touch-icon.png' ) . '">' . "\n";
	}
	foreach ( [ 400, 800 ] as $w ) {
		echo '<link rel="preload" href="' . esc_url( "$assets/fonts/figtree-latin-$w-normal.woff2" ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
}, 1 );
