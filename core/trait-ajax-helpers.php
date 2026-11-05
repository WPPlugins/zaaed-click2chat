<?php
defined( 'ABSPATH' ) || exit;

/**
 * Shared AJAX request helpers (input limiting, identifier validation,
 * UTM parameter capture and date-range resolution).
 *
 * Used by the tracking, leads and reports AJAX controllers.
 */
trait RT_WA_Analytics_Ajax_Helpers {

	private function limit_str( $value, $max ) {
		$value = (string) $value;
		if ( function_exists( 'mb_substr' ) ) {
			return mb_substr( $value, 0, $max );
		}
		return substr( $value, 0, $max );
	}

	private function is_valid_uuid( $uuid ) {
		return (bool) preg_match( '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $uuid );
	}

	private function is_valid_session_id( $session_id ) {
		return (bool) preg_match( '/^[a-zA-Z0-9\-]{16,64}$/', $session_id );
	}

	private function get_click_id_keys() {
		return array( 'gclid', 'fbclid', 'msclkid', 'ttclid', 'gbraid', 'wbraid', 'twclid', 'yclid', 'dclid', 'li_fat_id', 'srsltid', 'igshid' );
	}

	private function get_utm_param( $param ) {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended -- Nonce is verified by the calling AJAX handlers.
		if ( isset( $_POST[ $param ] ) ) {
			return $this->limit_str( sanitize_text_field( wp_unslash( $_POST[ $param ] ) ), 100 ); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended -- Nonce verified by calling AJAX handlers.
		}
        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended -- Nonce is verified by the calling AJAX handlers.
		if ( isset( $_GET[ $param ] ) ) {
			return $this->limit_str( sanitize_text_field( wp_unslash( $_GET[ $param ] ) ), 100 ); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended -- Nonce verified by calling AJAX handlers.
		}
		return '';
	}

	private function resolve_ajax_date_range() {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended -- Nonce is verified by the calling AJAX handlers.
		$date_from = isset( $_POST['date_from'] ) ? sanitize_text_field( wp_unslash( $_POST['date_from'] ) ) : '';
        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended -- Nonce is verified by the calling AJAX handlers.
		$date_to = isset( $_POST['date_to'] ) ? sanitize_text_field( wp_unslash( $_POST['date_to'] ) ) : '';

		return RT_WA_Analytics_DB::normalize_date_range( $date_from, $date_to );
	}
}
