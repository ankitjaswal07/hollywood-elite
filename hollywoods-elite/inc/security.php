<?php
/**
 * Security layer: contact form processing (nonce, validation, sanitization,
 * honeypot + timing spam protection, per-IP rate limiting) and conservative
 * security headers.
 *
 * @package HollywoodsElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Honeypot field. Visually hidden, off the tab order, hidden from assistive
 * technology — accessible users never interact with it, bots usually do.
 */
function hollywoods_honeypot_field() {
	echo '<div class="he-hp" aria-hidden="true">' . "\n";
	echo '<label for="he_website">' . esc_html__( 'Leave this field empty', 'hollywoods-elite' ) . "\n";
	echo '<input type="text" id="he_website" name="he_website" tabindex="-1" autocomplete="off" value=""></label>' . "\n";
	echo '</div>' . "\n";
	// Timestamp field: submissions faster than 3 s are almost certainly bots.
	echo '<input type="hidden" name="he_time" value="' . esc_attr( (string) time() ) . '">' . "\n";
}

/**
 * Spam checks that do not rely on visual puzzles (accessibility friendly).
 *
 * @return true|string True when clean, otherwise an error status key.
 */
function hollywoods_spam_check() {
	if ( ! empty( $_POST['he_website'] ) ) {
		return 'hp';
	}
	$started = isset( $_POST['he_time'] ) ? absint( $_POST['he_time'] ) : 0;
	if ( ! $started || ( time() - $started ) < 3 ) {
		return 'hp';
	}
	return true;
}

/**
 * Per-IP rate limit using transients (no custom tables).
 *
 * @param string $action Action name.
 * @param int    $max    Maximum attempts per window.
 * @param int    $window Window in seconds.
 * @return bool True when the attempt is allowed.
 */
function hollywoods_rate_limit( $action, $max = 5, $window = HOUR_IN_SECONDS ) {
	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key  = 'he_rl_' . md5( $action . '|' . $ip );
	$data = get_transient( $key );

	if ( false === $data || ! is_array( $data ) ) {
		$data = array(
			'count'   => 0,
			'reset'   => time() + $window,
		);
	}

	if ( $data['reset'] < time() ) {
		$data = array(
			'count' => 0,
			'reset' => time() + $window,
		);
	}

	if ( $data['count'] >= $max ) {
		return false;
	}

	$data['count']++;
	set_transient( $key, $data, $window );
	return true;
}

/**
 * Builds the redirect URL back to the submitting form.
 *
 * @param string $status Status key.
 * @return string
 */
function hollywoods_form_redirect( $status ) {
	$back = wp_get_referer();
	if ( ! $back ) {
		$back = home_url( '/' );
	}
	$back = remove_query_arg( 'he_status', $back );
	$url  = add_query_arg( 'he_status', rawurlencode( $status ), $back );
	return esc_url_raw( $url . '#he-contact' );
}

/**
 * Contact form handler (logged in + logged out visitors).
 */
function hollywoods_handle_contact() {
	$nonce_ok = isset( $_POST['he_contact_nonce'] )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['he_contact_nonce'] ) ), 'he_contact' );

	if ( ! $nonce_ok ) {
		wp_safe_redirect( hollywoods_form_redirect( 'error' ) );
		exit;
	}

	$spam = hollywoods_spam_check();
	if ( true !== $spam ) {
		wp_safe_redirect( hollywoods_form_redirect( $spam ) );
		exit;
	}

	if ( ! hollywoods_rate_limit( 'contact', 5, HOUR_IN_SECONDS ) ) {
		wp_safe_redirect( hollywoods_form_redirect( 'rate' ) );
		exit;
	}

	$name    = isset( $_POST['he_name'] ) ? sanitize_text_field( wp_unslash( $_POST['he_name'] ) ) : '';
	$email   = isset( $_POST['he_email'] ) ? sanitize_email( wp_unslash( $_POST['he_email'] ) ) : '';
	$phone   = isset( $_POST['he_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['he_phone'] ) ) : '';
	$date    = isset( $_POST['he_date'] ) ? sanitize_text_field( wp_unslash( $_POST['he_date'] ) ) : '';
	$location_id = isset( $_POST['he_location'] ) ? absint( $_POST['he_location'] ) : 0;
	$message = isset( $_POST['he_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['he_message'] ) ) : '';
	$consent = ! empty( $_POST['he_consent'] );

	$errors = array();
	if ( strlen( $name ) < 2 || strlen( $name ) > 100 ) {
		$errors[] = 'name';
	}
	if ( ! is_email( $email ) ) {
		$errors[] = 'email';
	}
	if ( strlen( $message ) < 10 || strlen( $message ) > 3000 ) {
		$errors[] = 'message';
	}
	if ( ! $consent ) {
		$errors[] = 'consent';
	}
	if ( $location_id && 'elite_location' !== get_post_type( $location_id ) ) {
		$errors[] = 'location';
	}

	if ( ! empty( $errors ) ) {
		wp_safe_redirect( hollywoods_form_redirect( in_array( 'consent', $errors, true ) ? 'consent' : 'error' ) );
		exit;
	}

	$contact   = hollywoods_contact();
	$to        = $contact['notify_email'] ? $contact['notify_email'] : get_option( 'admin_email' );
	$to        = is_email( $to ) ? $to : get_option( 'admin_email' );
	$location  = $location_id ? get_the_title( $location_id ) : __( 'General enquiry', 'hollywoods-elite' );
	$subject   = sprintf(
		/* translators: 1: visitor name, 2: location or general */
		__( 'Website enquiry from %1$s (%2$s)', 'hollywoods-elite' ),
		$name,
		$location
	);

	$body  = __( 'New enquiry from the website contact form:', 'hollywoods-elite' ) . "\n\n";
	$body .= sprintf( __( 'Name: %s', 'hollywoods-elite' ), $name ) . "\n";
	$body .= sprintf( __( 'Email: %s', 'hollywoods-elite' ), $email ) . "\n";
	$body .= sprintf( __( 'Phone: %s', 'hollywoods-elite' ), $phone ? $phone : '—' ) . "\n";
	$body .= sprintf( __( 'Preferred date: %s', 'hollywoods-elite' ), $date ? $date : '—' ) . "\n";
	$body .= sprintf( __( 'Location: %s', 'hollywoods-elite' ), $location ) . "\n\n";
	$body .= __( 'Message:', 'hollywoods-elite' ) . "\n" . $message . "\n";

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = wp_mail( $to, $subject, $body, $headers );
	wp_safe_redirect( hollywoods_form_redirect( $sent ? 'sent' : 'error' ) );
	exit;
}
add_action( 'admin_post_nopriv_hollywoods_contact', 'hollywoods_handle_contact' );
add_action( 'admin_post_hollywoods_contact', 'hollywoods_handle_contact' );

/**
 * Conservative security headers on front-end responses.
 */
function hollywoods_security_headers() {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
}
add_action( 'send_headers', 'hollywoods_security_headers' );


