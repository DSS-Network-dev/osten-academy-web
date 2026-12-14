<?php
/**
 * Pago directo desde /inscripcion/: "Pagar con tarjeta" envía el formulario a admin-post.php?action=oa_pagar,
 * se crea el pedido de WooCommerce (un producto por taller, SKU = data-id del checkbox) con el precio del pack
 * calculado aquí, y se redirige a Redsys sin pasar por el carrito ni el checkout.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_oa_pagar', 'osten_pagar' );
add_action( 'admin_post_nopriv_oa_pagar', 'osten_pagar' );

// Datos del alumno (meta del pedido) en los correos de WooCommerce, al admin y al cliente.
add_filter(
	'woocommerce_email_order_meta_fields',
	function ( $fields, $sent_to_admin, $order ) {
		foreach ( [ 'Universidad', 'Grado', 'Curso', 'Compañeros' ] as $key ) {
			$value = $order->get_meta( $key );
			if ( '' !== $value ) {
				$fields[ $key ] = [ 'label' => $key, 'value' => $value ];
			}
		}
		return $fields;
	},
	10,
	3
);

/**
 * Pasarela Redsys (redirección) activa: sin ella el botón de pago queda desactivado.
 */
function osten_pago_listo() {
	if ( ! function_exists( 'WC' ) ) {
		return false;
	}
	$gw = WC()->payment_gateways()->payment_gateways()['redsys'] ?? null;
	return $gw && 'yes' === $gw->enabled;
}

/**
 * Precio con packs; mismas reglas que best() de theme.js.
 *
 * @param array $items [ sku => precio ].
 * @return float Total a pagar.
 */
function osten_pack_total( array $items ) {
	$sum = array_sum( $items );
	if ( 6 === count( $items ) ) {
		return 795.0; // Pack completo.
	}
	// Talleres de 8 h: 3 por 390 €.
	$eight = array_values( array_intersect_key( $items, array_flip( [ 'vendaje', 'exploracion', 'ejercicio', 'pista' ] ) ) );
	if ( count( $eight ) >= 3 ) {
		return 390.0 + $sum - array_sum( array_slice( $eight, 0, 3 ) );
	}
	return (float) $sum;
}

function osten_pagar() {
	$back = home_url( '/inscripcion/' );
	$fail = function ( $code ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'pago', $code, $back ) . '#preinscripcion' );
		exit;
	};

	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! empty( $_POST['bot-field'] ) ) {
		$fail( 'error' );
	}
	if ( ! osten_pago_listo() ) {
		$fail( 'off' );
	}

	$field = fn( $key, $max = 160 ) => mb_substr( trim( sanitize_text_field( wp_unslash( $_POST[ $key ] ?? '' ) ) ), 0, $max );
	$d     = [
		'nombre'      => $field( 'nombre', 120 ),
		'email'       => $field( 'email' ),
		'telefono'    => $field( 'telefono', 40 ),
		'universidad' => $field( 'universidad' ),
		'grado'       => $field( 'grado', 40 ),
		'curso'       => $field( 'curso', 40 ),
	];
	if ( in_array( '', $d, true ) || ! is_email( $d['email'] ) || empty( $_POST['privacidad'] ) || empty( $_POST['acepto_condiciones'] ) ) {
		$fail( 'datos' );
	}

	// Talleres: precio y nombre salen del producto, nunca del navegador.
	$products = [];
	foreach ( array_unique( (array) ( $_POST['taller_ids'] ?? [] ) ) as $sku ) {
		$sku = sanitize_key( $sku );
		$p   = wc_get_product( wc_get_product_id_by_sku( $sku ) );
		if ( $p && $p->is_purchasable() ) {
			$products[ $sku ] = $p;
		}
	}
	if ( ! $products ) {
		$fail( 'talleres' );
	}

	$order = wc_create_order( [ 'created_via' => 'osten-inscripcion' ] );
	if ( is_wp_error( $order ) ) {
		$fail( 'error' );
	}
	foreach ( $products as $p ) {
		$order->add_product( $p, 1 );
	}
	$prices   = array_map( fn( $p ) => (float) $p->get_price(), $products );
	$discount = array_sum( $prices ) - osten_pack_total( $prices );
	if ( $discount > 0 ) {
		$fee = new WC_Order_Item_Fee();
		$fee->set_name( 6 === count( $prices ) ? 'Pack completo (6 talleres)' : 'Pack 3 talleres de 8 h' );
		$fee->set_tax_status( 'none' );
		$fee->set_total( -$discount );
		$order->add_item( $fee );
	}

	$order->set_billing_first_name( $d['nombre'] );
	$order->set_billing_email( $d['email'] );
	$order->set_billing_phone( $d['telefono'] );
	$order->set_customer_note( mb_substr( sanitize_textarea_field( wp_unslash( $_POST['comentarios'] ?? '' ) ), 0, 2000 ) );
	foreach ( [ 'universidad' => 'Universidad', 'grado' => 'Grado', 'curso' => 'Curso' ] as $k => $label ) {
		$order->update_meta_data( $label, $d[ $k ] );
	}
	$grupo = $field( 'grupo', 300 );
	if ( '' !== $grupo ) {
		$order->update_meta_data( 'Compañeros', $grupo );
	}
	$order->update_meta_data( 'Términos aceptados', wp_date( 'd/m/Y H:i' ) );
	$order->set_payment_method( 'redsys' );
	$order->set_payment_method_title( 'Tarjeta (Redsys)' );
	$order->calculate_totals( false );
	$order->save();

	// admin-post no carga la sesión de WC y el gateway la lee.
	if ( null === WC()->session ) {
		WC()->initialize_session();
	}
	$result = WC()->payment_gateways()->payment_gateways()['redsys']->process_payment( $order->get_id() );
	if ( 'success' !== ( $result['result'] ?? '' ) || empty( $result['redirect'] ) ) {
		$order->update_status( 'failed', 'No se pudo iniciar el pago con Redsys.' );
		$fail( 'error' );
	}
	wp_redirect( $result['redirect'] ); // URL de la pasarela en este mismo sitio (wc-api).
	exit;
}
