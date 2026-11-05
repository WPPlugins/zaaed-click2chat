<?php
defined( 'ABSPATH' ) || exit;

/**
 * Reports feature AJAX controller.
 *
 * Admin endpoints for analytics data delivery, drill-down tables, audience
 * toggling, integration auto-detection, global search and UTM link
 * management. All endpoints require manage_options plus the
 * rt_wa_analytics_nonce.
 */
class RT_WA_Analytics_Reports_Ajax {

	use RT_WA_Analytics_Ajax_Helpers;

	private $db;
	private $settings;

	public function __construct() {
		$this->db       = RT_WA_Analytics_DB::instance();
		$this->settings = RT_WA_Analytics_Settings::instance();

		add_action( 'wp_ajax_rt_wa_get_analytics_data', array( $this, 'get_analytics_data' ) );
		add_action( 'wp_ajax_rt_wa_get_table', array( $this, 'get_table_rows' ) );
		add_action( 'wp_ajax_rt_wa_toggle_audience', array( $this, 'toggle_audience' ) );
		add_action( 'wp_ajax_rt_wa_auto_detect', array( $this, 'auto_detect' ) );
		add_action( 'wp_ajax_rt_wa_search_data', array( $this, 'search_data' ) );

		add_action( 'wp_ajax_rt_wa_save_utm_link', array( $this, 'handle_save_utm_link' ) );
		add_action( 'wp_ajax_rt_wa_delete_utm_link', array( $this, 'handle_delete_utm_link' ) );
		add_action( 'wp_ajax_rt_wa_save_utm_defaults', array( $this, 'handle_save_utm_defaults' ) );
	}

	/**
	 * Encrypt a phone value for storage; fail closed (store '') if encryption
	 * is unavailable rather than writing plaintext.
	 */
	private function encrypt_phone( $value ) {
		if ( $value === '' ) {
			return '';
		}
		$cipher = RT_WA_Analytics_Encryption::instance()->encrypt( $value );
		return $cipher === false ? '' : $cipher;
	}

	public function get_table_rows() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'zaaed-click2chat' ) ) );
		}

		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'rt_wa_analytics_nonce' ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}

		$section = isset( $_POST['section'] ) ? sanitize_key( wp_unslash( $_POST['section'] ) ) : '';
		$allowed = array( 'landing_pages', 'campaigns', 'events', 'sources' );
		if ( ! in_array( $section, $allowed, true ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid section', 'zaaed-click2chat' ) ) );
		}

		$limit = isset( $_POST['limit'] ) ? absint( wp_unslash( $_POST['limit'] ) ) : 10;
		if ( ! in_array( $limit, array( 5, 10, 25, 50, 100 ), true ) ) {
			$limit = 10;
		}

		list($date_from, $date_to) = $this->resolve_ajax_date_range();

		$total_wa_clicks = $this->db->get_total_wa_clicks( $date_from, $date_to );

		switch ( $section ) {
			case 'landing_pages':
				$total = $this->db->get_top_landing_pages_count( $date_from, $date_to );
				break;
			case 'campaigns':
				$total = $this->db->get_top_campaigns_count( $date_from, $date_to );
				break;
			case 'sources':
				$total = $this->db->get_top_sources_count( $date_from, $date_to );
				break;
			default:
				$total = $this->db->get_recent_events_count( $date_from, $date_to );
		}

		$total_pages = max( 1, (int) ceil( $total / $limit ) );
		$page        = isset( $_POST['page'] ) ? max( 1, absint( wp_unslash( $_POST['page'] ) ) ) : 1;
		$page        = min( $page, $total_pages );
		$offset      = ( $page - 1 ) * $limit;

		switch ( $section ) {
			case 'landing_pages':
				$rows = $this->db->get_top_landing_pages( $limit, $date_from, $date_to, $offset );
				break;
			case 'campaigns':
				$rows = $this->db->get_top_campaigns( $limit, $date_from, $date_to, $offset );
				break;
			case 'sources':
				$rows = $this->db->get_top_sources( $limit, $date_from, $date_to, $offset );
				break;
			default:
				$rows = $this->db->get_recent_events( $limit, $date_from, $date_to, $offset );
		}

		ob_start();
		include RT_WA_ANALYTICS_PATH . 'modules/shared/views/parts/table-rows.php';
		$rows_html = ob_get_clean();

		ob_start();
		include RT_WA_ANALYTICS_PATH . 'modules/shared/views/parts/table-pagination.php';
		$pagination_html = ob_get_clean();

		wp_send_json_success(
			array(
				'rows_html'       => $rows_html,
				'pagination_html' => $pagination_html,
				'total'           => (int) $total,
				'total_pages'     => $total_pages,
				'page'            => $page,
				'limit'           => $limit,
			)
		);
	}

	public function get_analytics_data() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'zaaed-click2chat' ) ) );
		}

		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'rt_wa_analytics_nonce' ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}

		list($date_from, $date_to) = $this->resolve_ajax_date_range();

		wp_send_json_success(
			array(
				'total_visitors'       => $this->db->get_total_visitors( $date_from, $date_to ),
				'total_sessions'       => $this->db->get_total_sessions( $date_from, $date_to ),
				'total_wa_clicks'      => $this->db->get_total_wa_clicks( $date_from, $date_to ),
				'conversion_rate'      => $this->db->get_conversion_rate( $date_from, $date_to ),
				'sources_report'       => $this->db->get_sources_report( $date_from, $date_to ),
				'campaign_report'      => $this->db->get_campaign_report( $date_from, $date_to ),
				'landing_pages_report' => $this->db->get_landing_pages_report( $date_from, $date_to ),
				'device_report'        => $this->db->get_device_report( $date_from, $date_to ),
				'browser_report'       => $this->db->get_browser_report( $date_from, $date_to ),
				'os_report'            => $this->db->get_os_report( $date_from, $date_to ),
				'hourly_report'        => $this->db->get_hourly_report( $date_from, $date_to ),
				'weekly_report'        => $this->db->get_weekly_report( $date_from, $date_to ),
				'monthly_report'       => $this->db->get_monthly_report( $date_from, $date_to ),
				'funnel_data'          => $this->db->get_funnel_data( $date_from, $date_to ),
				'wa_clicks_chart'      => $this->db->get_wa_clicks_chart( $date_from, $date_to ),
			)
		);
	}

	public function auto_detect() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'zaaed-click2chat' ) ) );
		}

		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'rt_wa_analytics_nonce' ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}

		$results = $this->settings->detect_integrations();

		if ( is_wp_error( $results ) ) {
			wp_send_json_error( array( 'message' => $results->get_error_message() ) );
		}

		$detected_count = 0;
		foreach ( $results as $key => $result ) {
			if ( ! empty( $result['id'] ) ) {
				$option_key = 'integration_' . $key;
				$existing   = $this->settings->get( $option_key, '' );
				if ( empty( $existing ) ) {
					$this->settings->set( $option_key, $result['id'] );
				}
				$results[ $key ]['overwritten'] = ! empty( $existing );
				++$detected_count;
			}
		}

		wp_send_json_success(
			array(
				'results'  => $results,
				'detected' => $detected_count,
				'total'    => count( $results ),
				/* translators: %d: number of integrations detected. */
				'message'  => sprintf( __( 'Scan complete. %d integration(s) detected.', 'zaaed-click2chat' ), $detected_count ),
			)
		);
	}

	public function toggle_audience() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'zaaed-click2chat' ) ) );
		}

		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'rt_wa_analytics_nonce' ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}

		$uuid = isset( $_POST['uuid'] ) ? sanitize_text_field( wp_unslash( $_POST['uuid'] ) ) : '';
		if ( empty( $uuid ) ) {
			wp_send_json_error( array( 'message' => __( 'UUID is required', 'zaaed-click2chat' ) ) );
		}
		if ( ! $this->is_valid_uuid( $uuid ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid UUID', 'zaaed-click2chat' ) ) );
		}

		$result = $this->db->toggle_audience( $uuid );
		wp_send_json_success( $result );
	}

	public function search_data() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'zaaed-click2chat' ) ) );
		}

		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'rt_wa_analytics_nonce' ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}

		$rate_key = 'rt_wa_search_rate_' . md5(
			! empty( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown'
		);
		if ( RT_WA_Analytics_DB::rate_limit_hit( $rate_key, 30 ) ) {
			wp_send_json_error( array( 'message' => __( 'Rate limit exceeded', 'zaaed-click2chat' ) ) );
		}

		$query = isset( $_POST['query'] ) ? sanitize_text_field( wp_unslash( $_POST['query'] ) ) : '';
		if ( strlen( $query ) < 2 ) {
			wp_send_json_error( array( 'message' => __( 'Query too short', 'zaaed-click2chat' ) ) );
		}

		global $wpdb;
		$like = '%' . $wpdb->esc_like( $query ) . '%';

		$visitors = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				'SELECT uuid, device, country, first_seen FROM %i WHERE uuid LIKE %s OR country LIKE %s OR ip LIKE %s OR browser LIKE %s LIMIT 20',
				$wpdb->prefix . 'rt_wa_visitors',
				$like,
				$like,
				$like,
				$like
			)
		);

		$sessions = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				'SELECT session_id, visitor_uuid, start_time, source FROM %i WHERE session_id LIKE %s OR source LIKE %s LIMIT 10',
				$wpdb->prefix . 'rt_wa_sessions',
				$like,
				$like
			)
		);

		$events = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				'SELECT event_type, visitor_uuid, timestamp, page_url FROM %i WHERE page_url LIKE %s OR event_type LIKE %s LIMIT 10',
				$wpdb->prefix . 'rt_wa_events',
				$like,
				$like
			)
		);

		wp_send_json_success(
			array(
				'visitors' => $visitors,
				'sessions' => $sessions,
				'events'   => $events,
			)
		);
	}

	private function verify_utm_ajax() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'zaaed-click2chat' ) ) );
		}
	}

	public function handle_save_utm_link() {
		if ( ! check_ajax_referer( 'rt_wa_analytics_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->verify_utm_ajax();

		$name         = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$base_url     = isset( $_POST['base_url'] ) ? trim( esc_url_raw( wp_unslash( $_POST['base_url'] ) ) ) : '';
		$wa_number    = isset( $_POST['wa_number'] ) ? sanitize_text_field( wp_unslash( $_POST['wa_number'] ) ) : '';
		$utm_source   = isset( $_POST['utm_source'] ) ? sanitize_text_field( wp_unslash( $_POST['utm_source'] ) ) : '';
		$utm_medium   = isset( $_POST['utm_medium'] ) ? sanitize_text_field( wp_unslash( $_POST['utm_medium'] ) ) : '';
		$utm_campaign = isset( $_POST['utm_campaign'] ) ? sanitize_text_field( wp_unslash( $_POST['utm_campaign'] ) ) : '';
		$utm_term     = isset( $_POST['utm_term'] ) ? sanitize_text_field( wp_unslash( $_POST['utm_term'] ) ) : '';
		$utm_content  = isset( $_POST['utm_content'] ) ? sanitize_text_field( wp_unslash( $_POST['utm_content'] ) ) : '';

		$name         = $this->limit_str( $name, 200 );
		$base_url     = $this->limit_str( $base_url, 500 );
		$wa_number    = $this->limit_str( $wa_number, 50 );
		$utm_source   = $this->limit_str( $utm_source, 150 );
		$utm_medium   = $this->limit_str( $utm_medium, 150 );
		$utm_campaign = $this->limit_str( $utm_campaign, 200 );
		$utm_term     = $this->limit_str( $utm_term, 150 );
		$utm_content  = $this->limit_str( $utm_content, 200 );

		if ( $name === '' || $base_url === '' ) {
			wp_send_json_error( array( 'message' => __( 'Name and base URL are required.', 'zaaed-click2chat' ) ) );
		}

		$scheme = wp_parse_url( $base_url, PHP_URL_SCHEME );
		if ( ! in_array( strtolower( (string) $scheme ), array( 'http', 'https' ), true ) || ! wp_http_validate_url( $base_url ) ) {
			wp_send_json_error( array( 'message' => __( 'Please enter a valid http(s) URL.', 'zaaed-click2chat' ) ) );
		}

		$utm_params = array();
		foreach ( array(
			'utm_source'   => $utm_source,
			'utm_medium'   => $utm_medium,
			'utm_campaign' => $utm_campaign,
			'utm_term'     => $utm_term,
			'utm_content'  => $utm_content,
		) as $key => $value ) {
			if ( $value !== '' ) {
				$utm_params[ $key ] = $value;
			}
		}

		$final_url = rt_wa_build_utm_url( $base_url, $utm_params );

		$existing = $this->db->utm_link_exists( $final_url );
		if ( $existing > 0 ) {
			wp_send_json_error(
				array(
					'message'  => __( 'A saved link with this exact URL already exists.', 'zaaed-click2chat' ),
					'existing' => $existing,
				)
			);
		}

		$link_id = $this->db->insert_utm_link(
			array(
				'name'         => $name,
				'base_url'     => $base_url,
				'wa_number'    => $this->encrypt_phone( $wa_number ),
				'utm_source'   => $utm_source,
				'utm_medium'   => $utm_medium,
				'utm_campaign' => $utm_campaign,
				'utm_term'     => $utm_term,
				'utm_content'  => $utm_content,
				'final_url'    => $final_url,
			)
		);

		if ( ! $link_id ) {
			wp_send_json_error( array( 'message' => __( 'Failed to save the link.', 'zaaed-click2chat' ) ) );
		}

		wp_send_json_success(
			array(
				'message' => __( 'Link saved.', 'zaaed-click2chat' ),
				'link'    => array(
					'id'         => $link_id,
					'name'       => $name,
					'final_url'  => $final_url,
					'created_at' => current_time( 'mysql' ),
				),
			)
		);
	}

	public function handle_delete_utm_link() {
		if ( ! check_ajax_referer( 'rt_wa_analytics_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->verify_utm_ajax();

		$link_id = isset( $_POST['link_id'] ) ? absint( wp_unslash( $_POST['link_id'] ) ) : 0;
		if ( $link_id <= 0 ) {
			wp_send_json_error( array( 'message' => __( 'Invalid link.', 'zaaed-click2chat' ) ) );
		}

		if ( $this->db->delete_utm_link( $link_id ) ) {
			wp_send_json_success( array( 'message' => __( 'Link deleted.', 'zaaed-click2chat' ) ) );
		}
		wp_send_json_error( array( 'message' => __( 'Failed to delete the link.', 'zaaed-click2chat' ) ) );
	}

	public function handle_save_utm_defaults() {
		if ( ! check_ajax_referer( 'rt_wa_analytics_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->verify_utm_ajax();

		$enable = isset( $_POST['enable'] ) ? sanitize_text_field( wp_unslash( $_POST['enable'] ) ) : 'no';
		$this->settings->set( 'utm_default_enable', ( $enable === 'yes' ) ? 'yes' : 'no' );

		$fields = array(
			'source'   => 150,
			'medium'   => 150,
			'campaign' => 200,
			'term'     => 150,
			'content'  => 200,
		);
		foreach ( $fields as $key => $maxlen ) {
			$value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
			$this->settings->set( 'utm_default_' . $key, $this->limit_str( $value, $maxlen ) );
		}

		wp_send_json_success( array( 'message' => __( 'UTM defaults saved.', 'zaaed-click2chat' ) ) );
	}
}
