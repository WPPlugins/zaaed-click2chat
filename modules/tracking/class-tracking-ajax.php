<?php
defined( 'ABSPATH' ) || exit;

/**
 * Tracking feature AJAX controller.
 *
 * Public (nopriv) endpoints used by tracker.js: events, page views, session
 * start/end. Every endpoint verifies the dedicated rt_wa_tracker_nonce and is
 * IP rate-limited.
 */
class RT_WA_Analytics_Tracking_Ajax {

	use RT_WA_Analytics_Ajax_Helpers;

	private $db;
	private $settings;

	public function __construct() {
		$this->db       = RT_WA_Analytics_DB::instance();
		$this->settings = RT_WA_Analytics_Settings::instance();

		add_action( 'wp_ajax_rt_wa_track_event', array( $this, 'handle_track_event' ) );
		add_action( 'wp_ajax_nopriv_rt_wa_track_event', array( $this, 'handle_track_event' ) );

		add_action( 'wp_ajax_rt_wa_track_page_view', array( $this, 'handle_page_view' ) );
		add_action( 'wp_ajax_nopriv_rt_wa_track_page_view', array( $this, 'handle_page_view' ) );

		add_action( 'wp_ajax_rt_wa_track_session', array( $this, 'handle_session' ) );
		add_action( 'wp_ajax_nopriv_rt_wa_track_session', array( $this, 'handle_session' ) );

		add_action( 'wp_ajax_rt_wa_end_session', array( $this, 'handle_end_session' ) );
		add_action( 'wp_ajax_nopriv_rt_wa_end_session', array( $this, 'handle_end_session' ) );

		add_action( 'wp_ajax_rt_wa_get_tracker_nonce', array( $this, 'handle_get_tracker_nonce' ) );
		add_action( 'wp_ajax_nopriv_rt_wa_get_tracker_nonce', array( $this, 'handle_get_tracker_nonce' ) );
	}

	/**
	 * Return a fresh tracker nonce.
	 *
	 * Pages served from a full-page cache keep a nonce that eventually expires,
	 * which makes every tracking request fail with "Invalid nonce". tracker.js
	 * calls this endpoint on load (at most once every few hours) to replace the
	 * cached value with a valid one. It is public because it only issues the
	 * same nonce every page already exposes to anonymous visitors.
	 */
	public function handle_get_tracker_nonce() {
		$ip = RT_WA_Analytics_DB::get_client_ip();
		if ( empty( $ip ) ) {
			$ip = 'unknown';
		}

		if ( RT_WA_Analytics_DB::rate_limit_hit( 'rt_wa_nonce_' . md5( $ip ), 120 ) ) {
			wp_send_json_error( array( 'message' => __( 'Rate limit exceeded', 'zaaed-click2chat' ) ), 429 );
		}

		nocache_headers();

		wp_send_json_success(
			array(
				'nonce'   => wp_create_nonce( 'rt_wa_tracker_nonce' ),
				'expires' => time() + ( 12 * HOUR_IN_SECONDS ),
			)
		);
	}

	private function check_tracking_rate_limit() {
		$ip = RT_WA_Analytics_DB::get_client_ip();
		if ( empty( $ip ) ) {
			$ip = 'unknown';
		}
		if ( RT_WA_Analytics_DB::rate_limit_hit( 'rt_wa_track_' . md5( $ip ), 30 ) ) {
			wp_send_json_error( array( 'message' => __( 'Rate limit exceeded', 'zaaed-click2chat' ) ), 429 );
		}
	}

	public function handle_track_event() {
		if ( ! check_ajax_referer( 'rt_wa_tracker_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->check_tracking_rate_limit();

		$event_type      = isset( $_POST['event_type'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['event_type'] ) ), 50 ) : '';
		$visitor_uuid    = isset( $_POST['visitor_uuid'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['visitor_uuid'] ) ), 64 ) : '';
		$session_id      = isset( $_POST['session_id'] ) ? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : '';
		$page_url        = isset( $_POST['page_url'] ) ? $this->limit_str( esc_url_raw( wp_unslash( $_POST['page_url'] ) ), 500 ) : '';
		$whatsapp_number = isset( $_POST['whatsapp_number'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['whatsapp_number'] ) ), 50 ) : '';
		if ( $whatsapp_number !== '' ) {
			$cipher          = RT_WA_Analytics_Encryption::instance()->encrypt( $whatsapp_number );
			$whatsapp_number = $cipher === false ? '' : $cipher;
		}
		$referrer = isset( $_POST['referrer'] ) ? $this->limit_str( esc_url_raw( wp_unslash( $_POST['referrer'] ) ), 500 ) : '';
		$device   = isset( $_POST['device'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['device'] ) ), 50 ) : '';
		$browser  = isset( $_POST['browser'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['browser'] ) ), 50 ) : '';
		$os       = isset( $_POST['os'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['os'] ) ), 50 ) : '';
		$country  = isset( $_POST['country'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['country'] ) ), 100 ) : '';

		if ( $visitor_uuid !== '' && ! $this->is_valid_uuid( $visitor_uuid ) ) {
			$visitor_uuid = '';
		}
		if ( $session_id !== '' && ! $this->is_valid_session_id( $session_id ) ) {
			$session_id = '';
		}

		$utm_data = array();
		if ( isset( $_POST['utm_source'] ) ) {
			$utm_data['utm_source'] = $this->limit_str( sanitize_text_field( wp_unslash( $_POST['utm_source'] ) ), 200 );
		}
		if ( isset( $_POST['utm_medium'] ) ) {
			$utm_data['utm_medium'] = $this->limit_str( sanitize_text_field( wp_unslash( $_POST['utm_medium'] ) ), 200 );
		}
		if ( isset( $_POST['utm_campaign'] ) ) {
			$utm_data['utm_campaign'] = $this->limit_str( sanitize_text_field( wp_unslash( $_POST['utm_campaign'] ) ), 200 );
		}
		if ( isset( $_POST['utm_content'] ) ) {
			$utm_data['utm_content'] = $this->limit_str( sanitize_text_field( wp_unslash( $_POST['utm_content'] ) ), 200 );
		}
		if ( isset( $_POST['utm_term'] ) ) {
			$utm_data['utm_term'] = $this->limit_str( sanitize_text_field( wp_unslash( $_POST['utm_term'] ) ), 200 );
		}
		foreach ( $this->get_click_id_keys() as $key ) {
			if ( isset( $_POST[ $key ] ) ) {
				$utm_data[ $key ] = $this->limit_str( sanitize_text_field( wp_unslash( $_POST[ $key ] ) ), 200 );
			}
		}

		if ( $event_type === 'whatsapp_click' && $this->settings->get( 'utm_default_enable' ) === 'yes' ) {
			$utm_defaults = array(
				'utm_source'   => $this->settings->get( 'utm_default_source' ),
				'utm_medium'   => $this->settings->get( 'utm_default_medium' ),
				'utm_campaign' => $this->settings->get( 'utm_default_campaign' ),
				'utm_term'     => $this->settings->get( 'utm_default_term' ),
				'utm_content'  => $this->settings->get( 'utm_default_content' ),
			);
			foreach ( $utm_defaults as $key => $value ) {
				$value = is_string( $value ) ? sanitize_text_field( $value ) : '';
				if ( $value !== '' && ( empty( $utm_data[ $key ] ) || ( is_string( $utm_data[ $key ] ) && $utm_data[ $key ] === '' ) ) ) {
					$utm_data[ $key ] = $this->limit_str( $value, 200 );
				}
			}
		}

		$raw_data = array(
			'user_agent' => isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '',
		);

		$event_data = array(
			'event_type'      => $event_type,
			'visitor_uuid'    => $visitor_uuid,
			'session_id'      => $session_id,
			'page_url'        => $page_url,
			'timestamp'       => current_time( 'mysql' ),
			'whatsapp_number' => $whatsapp_number,
			'referrer'        => $referrer,
			'utm'             => wp_json_encode( $utm_data ),
			'device'          => $device,
			'browser'         => $browser,
			'os'              => $os,
			'country'         => $country,
			'raw_data'        => wp_json_encode( $raw_data ),
		);

		$inserted = $this->db->insert_event( $event_data );
		if ( $inserted === false ) {
			wp_send_json_error( array( 'message' => __( 'Failed to track event', 'zaaed-click2chat' ) ) );
		}

		if ( $event_type === 'whatsapp_click' && ! empty( $visitor_uuid ) ) {
			$visitor = $this->db->get_visitor( $visitor_uuid );
			if ( $visitor ) {
				$this->db->update_visitor(
					$visitor_uuid,
					array(
						'wa_clicks' => $visitor->wa_clicks + 1,
						'last_seen' => current_time( 'mysql' ),
					)
				);
			}

			if ( $inserted ) {
				RT_WA_Analytics_Leads::instance()->maybe_create_lead_from_click( $inserted );
			}
		}

		if ( $event_type === 'session_start' && ! empty( $visitor_uuid ) ) {
			$mask_ip = $this->settings->get( 'privacy_mask_ip' ) === 'yes';
			$visitor = $this->db->get_visitor( $visitor_uuid );
			if ( $visitor ) {
				$this->db->update_visitor(
					$visitor_uuid,
					array(
						'sessions_count' => $visitor->sessions_count + 1,
						'last_seen'      => current_time( 'mysql' ),
					)
				);
			} else {
				$this->db->insert_visitor(
					array(
						'uuid'           => $visitor_uuid,
						'first_seen'     => current_time( 'mysql' ),
						'last_seen'      => current_time( 'mysql' ),
						'device'         => $device,
						'os'             => $os,
						'browser'        => $browser,
						'country'        => $country,
						'ip'             => $mask_ip ? $this->mask_ip( $this->get_client_ip() ) : $this->get_client_ip(),
						'first_source'   => $this->get_utm_param( 'utm_source' ),
						'first_campaign' => $this->get_utm_param( 'utm_campaign' ),
						'referrer'       => $referrer,
						'landing_page'   => $page_url,
						'sessions_count' => 1,
					)
				);
			}
		}

		wp_send_json_success( array( 'message' => __( 'Event tracked', 'zaaed-click2chat' ) ) );
	}

	public function handle_page_view() {
		if ( ! check_ajax_referer( 'rt_wa_tracker_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->check_tracking_rate_limit();

		$visitor_uuid = isset( $_POST['visitor_uuid'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['visitor_uuid'] ) ), 64 ) : '';
		$session_id   = isset( $_POST['session_id'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['session_id'] ) ), 64 ) : '';
		$page_url     = isset( $_POST['page_url'] ) ? $this->limit_str( esc_url_raw( wp_unslash( $_POST['page_url'] ) ), 500 ) : '';
		$page_title   = isset( $_POST['page_title'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['page_title'] ) ), 500 ) : '';

		if ( $visitor_uuid !== '' && ! $this->is_valid_uuid( $visitor_uuid ) ) {
			$visitor_uuid = '';
		}
		if ( $session_id !== '' && ! $this->is_valid_session_id( $session_id ) ) {
			$session_id = '';
		}

		global $wpdb;
		$pv_result = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- insert() auto-prepares; analytics write, caching not applicable.
			$wpdb->prefix . 'rt_wa_page_views',
			array(
				'visitor_uuid' => $visitor_uuid,
				'session_id'   => $session_id,
				'page_url'     => $page_url,
				'page_title'   => $page_title,
				'timestamp'    => current_time( 'mysql' ),
			)
		);
		if ( $pv_result === false ) {
			wp_send_json_error( array( 'message' => __( 'Failed to track page view', 'zaaed-click2chat' ) ) );
		}

		$ev_result = $this->db->insert_event(
			array(
				'event_type'   => 'page_view',
				'visitor_uuid' => $visitor_uuid,
				'session_id'   => $session_id,
				'page_url'     => $page_url,
				'timestamp'    => current_time( 'mysql' ),
			)
		);
		if ( $ev_result === false ) {
			wp_send_json_error( array( 'message' => __( 'Failed to log page view event', 'zaaed-click2chat' ) ) );
		}

		wp_send_json_success( array( 'message' => __( 'Page view tracked', 'zaaed-click2chat' ) ) );
	}

	public function handle_session() {
		if ( ! check_ajax_referer( 'rt_wa_tracker_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->check_tracking_rate_limit();

		$session_id   = isset( $_POST['session_id'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['session_id'] ) ), 64 ) : '';
		$visitor_uuid = isset( $_POST['visitor_uuid'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['visitor_uuid'] ) ), 64 ) : '';
		$landing_page = isset( $_POST['landing_page'] ) ? $this->limit_str( esc_url_raw( wp_unslash( $_POST['landing_page'] ) ), 500 ) : '';
		$referrer     = isset( $_POST['referrer'] ) ? $this->limit_str( esc_url_raw( wp_unslash( $_POST['referrer'] ) ), 500 ) : '';

		if ( $session_id !== '' && ! $this->is_valid_session_id( $session_id ) ) {
			$session_id = '';
		}
		if ( $visitor_uuid !== '' && ! $this->is_valid_uuid( $visitor_uuid ) ) {
			$visitor_uuid = '';
		}

		$existing = $this->db->get_session( $session_id );
		if ( $existing ) {
			wp_send_json_success( array( 'message' => __( 'Session already exists', 'zaaed-click2chat' ) ) );
			return;
		}

		$source = 'direct';
		if ( ! empty( $referrer ) ) {
			$parsed = wp_parse_url( $referrer );
			if ( isset( $parsed['host'] ) ) {
				$source = $this->limit_str( $parsed['host'], 100 );
			}
		}

		$utm_source   = $this->get_utm_param( 'utm_source' );
		$utm_medium   = $this->get_utm_param( 'utm_medium' );
		$utm_campaign = $this->get_utm_param( 'utm_campaign' );
		$utm_content  = $this->get_utm_param( 'utm_content' );
		$utm_term     = $this->get_utm_param( 'utm_term' );

		if ( ! empty( $utm_source ) ) {
			$source = $utm_source;
		}

		$click_ids = array();
		foreach ( $this->get_click_id_keys() as $key ) {
			$val = $this->get_utm_param( $key );
			if ( $val !== '' ) {
				$click_ids[] = $key . '=' . $val;
			}
		}

		$session_data = array(
			'session_id'   => $session_id,
			'visitor_uuid' => $visitor_uuid,
			'start_time'   => current_time( 'mysql' ),
			'source'       => $source,
			'campaign'     => $utm_campaign,
			'landing_page' => $landing_page,
			'referrer'     => $referrer,
			'medium'       => $utm_medium,
			'utm_source'   => $utm_source,
			'utm_medium'   => $utm_medium,
			'utm_campaign' => $utm_campaign,
			'utm_content'  => $utm_content,
			'utm_term'     => $utm_term,
			'click_ids'    => implode( ',', $click_ids ),
		);

		$s_result = $this->db->insert_session( $session_data );
		if ( $s_result === false ) {
			wp_send_json_error( array( 'message' => __( 'Failed to create session', 'zaaed-click2chat' ) ) );
		}

		$e_result = $this->db->insert_event(
			array(
				'event_type'   => 'session_start',
				'visitor_uuid' => $visitor_uuid,
				'session_id'   => $session_id,
				'page_url'     => $landing_page,
				'timestamp'    => current_time( 'mysql' ),
			)
		);
		if ( $e_result === false ) {
			wp_send_json_error( array( 'message' => __( 'Failed to log session event', 'zaaed-click2chat' ) ) );
		}

		wp_send_json_success( array( 'message' => __( 'Session started', 'zaaed-click2chat' ) ) );
	}

	public function handle_end_session() {
		if ( ! check_ajax_referer( 'rt_wa_tracker_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->check_tracking_rate_limit();

		$session_id = isset( $_POST['session_id'] ) ? $this->limit_str( sanitize_text_field( wp_unslash( $_POST['session_id'] ) ), 64 ) : '';
		$end_time   = current_time( 'mysql' );

		if ( ! $this->is_valid_session_id( $session_id ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid session', 'zaaed-click2chat' ) ) );
		}

		$session = $this->db->get_session( $session_id );
		if ( $session ) {
			$start_t      = strtotime( $session->start_time );
			$end_t        = strtotime( $end_time );
			$duration_val = max( 0, $end_t - $start_t );

			$update_data = array(
				'end_time' => $end_time,
				'duration' => $duration_val,
			);
			$this->db->update_session( $session_id, $update_data );

			$event_data = array(
				'event_type'   => 'session_end',
				'visitor_uuid' => $session->visitor_uuid,
				'session_id'   => $session_id,
				'timestamp'    => $end_time,
			);
			$ev_result  = $this->db->insert_event( $event_data );
			if ( $ev_result === false ) {
				wp_send_json_error( array( 'message' => __( 'Failed to log session end', 'zaaed-click2chat' ) ) );
			}
		}

		wp_send_json_success( array( 'message' => __( 'Session ended', 'zaaed-click2chat' ) ) );
	}

	private function get_client_ip() {
		return RT_WA_Analytics_DB::get_client_ip();
	}

	private function mask_ip( $ip ) {
		if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 ) ) {
			$parts                        = explode( '.', $ip );
			$parts[ count( $parts ) - 1 ] = '0';
			return implode( '.', $parts );
		}
		if ( filter_var( $ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6 ) ) {
			$binary = inet_pton( $ip );
			if ( $binary !== false ) {
				$bytes = unpack( 'C*', $binary );
				for ( $i = 9; $i <= 16; $i++ ) {
					$bytes[ $i ] = 0;
				}
				$masked = pack( 'C*', ...array_values( $bytes ) );
				return inet_ntop( $masked );
			}
		}
		return $ip;
	}
}
