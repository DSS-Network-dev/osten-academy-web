<?php
/**
 * Compra sin carrito (solo con WooCommerce): cada pedido es un taller. Al pulsar el botón se vacía el carrito,
 * se añade el taller y se va directo a finalizar compra. La página del carrito redirige.
 */
defined( 'ABSPATH' ) || exit;

// Un taller por pedido: lo que hubiera antes se descarta.
add_filter( 'woocommerce_add_to_cart_validation', function ( $valid ) {
	if ( $valid && WC()->cart ) {
		WC()->cart->empty_cart();
	}
	return $valid;
} );

add_filter( 'woocommerce_add_to_cart_redirect', 'wc_get_checkout_url' );

// Sin AJAX en los listados: así también redirigen a finalizar compra.
add_filter( 'option_woocommerce_enable_ajax_add_to_cart', fn() => 'no' );
add_filter( 'option_woocommerce_cart_redirect_after_add', fn() => 'yes' );

// Sin aviso "Ver carrito" ni selector de cantidad (una plaza por compra).
add_filter( 'wc_add_to_cart_message_html', '__return_empty_string' );
add_filter( 'woocommerce_is_sold_individually', '__return_true' );

add_filter( 'woocommerce_product_single_add_to_cart_text', fn() => __( 'Reservar plaza', 'osten' ) );
add_filter( 'woocommerce_product_add_to_cart_text', fn() => __( 'Reservar plaza', 'osten' ) );

// El carrito no existe: con taller va a finalizar compra; vacío, a los cursos (finalizar compra vacío manda al carrito).
add_action( 'template_redirect', function () {
	if ( is_cart() ) {
		wp_safe_redirect( WC()->cart->is_empty() ? home_url( '/cursos/' ) : wc_get_checkout_url() );
		exit;
	}
} );

// Botón "Pagar con tarjeta" de /inscripcion/: /?oa_reservar=vendaje,ecografia (SKU = id del taller) rehace el pedido con esos talleres.
add_action( 'wp_loaded', function () {
	if ( empty( $_GET['oa_reservar'] ) || ! WC()->cart ) {
		return;
	}
	WC()->cart->empty_cart();
	foreach ( explode( ',', sanitize_text_field( wp_unslash( $_GET['oa_reservar'] ) ) ) as $sku ) {
		$id = wc_get_product_id_by_sku( sanitize_key( $sku ) );
		if ( $id ) {
			WC()->cart->add_to_cart( $id );
		}
	}
	wp_safe_redirect( WC()->cart->is_empty() ? home_url( '/inscripcion/' ) : wc_get_checkout_url() );
	exit;
}, 30 );

// Packs (mismas reglas que best() de theme.js): los 6 talleres, 795 €; 3 talleres de 8 h, 390 € + el resto. Descuento como tarifa negativa.
add_action( 'woocommerce_cart_calculate_fees', function ( $cart ) {
	$items = [];
	foreach ( $cart->get_cart() as $line ) {
		$items[] = [ (float) $line['data']->get_price(), (int) $line['data']->get_attribute( 'Duración' ) ];
	}
	$sum   = array_sum( array_column( $items, 0 ) );
	$all   = count( wc_get_products( [ 'category' => [ 'talleres' ], 'status' => 'publish', 'limit' => -1, 'return' => 'ids' ] ) );
	$eight = array_keys( array_filter( $items, fn( $i ) => 8 === $i[1] ) );
	if ( $all && count( $items ) === $all ) {
		$total = 795;
		$label = __( 'Pack completo (6 talleres)', 'osten' );
	} elseif ( count( $eight ) >= 3 ) {
		$rest  = array_diff_key( $items, array_flip( array_slice( $eight, 0, 3 ) ) );
		$total = 390 + array_sum( array_column( $rest, 0 ) );
		$label = __( 'Pack 3 talleres de 8 h', 'osten' );
	} else {
		return;
	}
	if ( $total < $sum ) {
		$cart->add_fee( $label, $total - $sum );
	}
} );
