<?php
/**
 * Formulario de preinscripción (/inscripcion/): theme.js lo envía por fetch a admin-post.php?action=oa_preinscripcion
 * y espera JSON { ok, error }. Cada envío queda en DSS Core → Mensajes. Se manda con wp_mail al email de DSS Core (dss_form_recipient) y su remitente.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_oa_preinscripcion', 'osten_preinscripcion' );
add_action( 'admin_post_nopriv_oa_preinscripcion', 'osten_preinscripcion' );

function osten_preinscripcion() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		wp_send_json( [ 'ok' => false, 'error' => 'method' ], 405 );
	}

	// Honeypot antispam: los bots rellenan este campo oculto.
	if ( ! empty( $_POST['bot-field'] ) ) {
		wp_send_json( [ 'ok' => true ] );
	}

	// Límite simple: un envío cada 30 s por IP.
	$ip   = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$lock = 'osten_preins_' . md5( $ip );
	if ( get_transient( $lock ) ) {
		wp_send_json( [ 'ok' => false, 'error' => 'rate' ], 429 );
	}

	$field = function ( $key, $max = 300 ) {
		$v = wp_unslash( $_POST[ $key ] ?? '' );
		$v = is_array( $v ) ? implode( ', ', $v ) : (string) $v;
		return mb_substr( trim( sanitize_textarea_field( $v ) ), 0, $max );
	};

	$data = [
		'Nombre'      => $field( 'nombre', 120 ),
		'Email'       => $field( 'email', 160 ),
		'Teléfono'    => $field( 'telefono', 40 ),
		'Universidad' => $field( 'universidad', 160 ),
		'Grado'       => $field( 'grado', 40 ),
		'Curso'       => $field( 'curso', 40 ),
		'Compañeros'  => $field( 'grupo', 300 ),
		'Comentarios' => $field( 'comentarios', 2000 ),
	];

	// Talleres: llegan como varios campos "talleres" (sin []), así que PHP solo guarda el último: se leen del cuerpo.
	$talleres = [];
	foreach ( explode( '&', (string) file_get_contents( 'php://input' ) ) as $pair ) {
		[ $k, $v ] = array_pad( explode( '=', $pair, 2 ), 2, '' );
		if ( 'talleres' === urldecode( $k ) ) {
			$talleres[] = mb_substr( sanitize_text_field( urldecode( $v ) ), 0, 120 );
		}
	}
	$data['Talleres'] = $talleres ? implode( "\n  - ", array_merge( [ '' ], $talleres ) ) : '(ninguno)';

	foreach ( [ 'Nombre', 'Email', 'Teléfono', 'Universidad', 'Grado', 'Curso' ] as $r ) {
		if ( '' === $data[ $r ] ) {
			wp_send_json( [ 'ok' => false, 'error' => 'required', 'field' => $r ], 422 );
		}
	}
	if ( ! is_email( $data['Email'] ) ) {
		wp_send_json( [ 'ok' => false, 'error' => 'email' ], 422 );
	}
	if ( empty( $_POST['privacidad'] ) ) {
		wp_send_json( [ 'ok' => false, 'error' => 'privacidad' ], 422 );
	}

	$body = "Nueva preinscripción recibida desde la web de Osten Academy\n\n";
	foreach ( $data as $k => $v ) {
		$body .= $k . ': ' . ( '' === $v ? '—' : $v ) . "\n";
	}
	$body .= "\nAceptó la política de datos: sí\nFecha: " . wp_date( 'd/m/Y H:i' ) . "\nIP: $ip\n";

	// Copia en DSS Core → Mensajes antes de enviar: no se pierde aunque falle el correo.
	if ( function_exists( 'dss_save_message' ) ) {
		dss_save_message( 'preinscripcion', 'Preinscripción', $body, $data['Email'] );
	}

	// Nombre sin saltos ni comillas: va en una cabecera.
	$headers = [ 'Reply-To: ' . str_replace( [ '"', "\n", "\r", '<', '>' ], '', $data['Nombre'] ) . ' <' . $data['Email'] . '>' ];
	if ( dss_form_sender() ) {
		$headers[] = 'From: ' . dss_form_sender();
	}
	if ( ! wp_mail( dss_form_recipient(), 'Preinscripción Osten Academy · ' . $data['Nombre'], $body, $headers ) ) {
		wp_send_json( [ 'ok' => false, 'error' => 'mail' ], 500 );
	}

	set_transient( $lock, 1, 30 );
	wp_send_json( [ 'ok' => true ] );
}
