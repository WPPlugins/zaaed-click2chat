<?php
defined( 'ABSPATH' ) || exit;

/**
 * Shared admin date-range state (GET params -> cookie fallback -> normalized).
 *
 * Used by the admin shell (RT_WA_Analytics_Admin), the reports controller and
 * the leads controller so every screen renders against the same resolved range.
 */
trait RT_WA_Analytics_Date_Range {

	private $date_from          = '';
	private $date_to            = '';
	private $date_label         = '';
	private $has_explicit_range = false;

	/**
	 * Store an already-resolved date range.
	 *
	 * The admin shell resolves the request range once and pushes it to the
	 * feature controllers, which are separate objects with their own trait
	 * state. Without this each controller would render against all time.
	 *
	 * @param string   $date_from          Normalized Y-m-d start date.
	 * @param string   $date_to            Normalized Y-m-d end date.
	 * @param bool|null $has_explicit_range Whether the range came from the request (null keeps current value).
	 * @return void
	 */
	public function set_date_range( $date_from, $date_to, $has_explicit_range = null ) {
		$this->date_from  = (string) $date_from;
		$this->date_to    = (string) $date_to;
		$this->date_label = $date_from === $date_to
			? date_i18n( 'M j, Y', strtotime( $this->date_from ) )
			: date_i18n( 'M j', strtotime( $this->date_from ) ) . ' — ' . date_i18n( 'M j, Y', strtotime( $this->date_to ) );

		if ( null !== $has_explicit_range ) {
			$this->has_explicit_range = (bool) $has_explicit_range;
		}
	}

	private function resolve_date_range() {
		$date_from = isset( $_GET['date_from'] ) ? sanitize_text_field( wp_unslash( $_GET['date_from'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$date_to   = isset( $_GET['date_to'] ) ? sanitize_text_field( wp_unslash( $_GET['date_to'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date_from ) ) {
			$date_from = '';
		}
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date_to ) ) {
			$date_to = '';
		}

		if ( empty( $date_from ) || empty( $date_to ) ) {
			$cookie  = isset( $_COOKIE['rt_wa_admin_date_range'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['rt_wa_admin_date_range'] ) ) : '';
			$decoded = $cookie ? json_decode( $cookie, true ) : null;
			if ( is_array( $decoded ) && ! empty( $decoded['from'] ) && ! empty( $decoded['to'] ) ) {
				// Cookie contents are client-controlled. Require strings before
				// passing values to preg_match(); arrays/objects would throw a
				// TypeError on PHP 8 and take down the whole admin screen.
				if (
					is_string( $decoded['from'] ) && is_string( $decoded['to'] )
					&& preg_match( '/^\d{4}-\d{2}-\d{2}$/', $decoded['from'] )
					&& preg_match( '/^\d{4}-\d{2}-\d{2}$/', $decoded['to'] )
				) {
					if ( empty( $date_from ) ) {
						$date_from = $decoded['from'];
					}
					if ( empty( $date_to ) ) {
						$date_to = $decoded['to'];
					}
				}
			}
		}

		list($date_from, $date_to) = RT_WA_Analytics_DB::normalize_date_range( $date_from, $date_to );

		$this->set_date_range( $date_from, $date_to, isset( $_GET['date_from'] ) || isset( $_GET['date_to'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
}
