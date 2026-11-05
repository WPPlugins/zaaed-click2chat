<?php
defined( 'ABSPATH' ) || exit;

class RT_WA_Analytics_Settings {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function get( $key, $default = '' ) {
		return get_option( 'rt_wa_' . $key, $default );
	}

	public function set( $key, $value ) {
		return update_option( 'rt_wa_' . $key, $value );
	}

	public function save_settings() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$fields = array(
			'enable_tracking'                 => 'sanitize_text_field',
			'cookie_lifetime'                 => 'absint',
			'session_timeout'                 => 'absint',
			'ignore_logged_in'                => 'sanitize_text_field',
			'ignore_admin'                    => 'sanitize_text_field',
			'excluded_pages'                  => 'sanitize_textarea_field',
			'whatsapp_link_patterns'          => 'sanitize_textarea_field',
			'excluded_roles'                  => array( $this, 'sanitize_array' ),
			'debug_mode'                      => 'sanitize_text_field',
			'integration_meta_enable'         => 'sanitize_text_field',
			'integration_meta_pixel_id'       => 'sanitize_text_field',
			'integration_meta_event_name'     => 'sanitize_text_field',
			'integration_ga4_enable'          => 'sanitize_text_field',
			'integration_ga4_id'              => 'sanitize_text_field',
			'integration_gtm_enable'          => 'sanitize_text_field',
			'integration_gtm_id'              => array( $this, 'sanitize_gtm_id' ),
			'integration_tiktok_pixel_id'     => 'sanitize_text_field',
			'integration_linkedin_insight_id' => 'sanitize_text_field',
			'integration_snapchat_pixel_id'   => 'sanitize_text_field',
			'integration_pinterest_tag_id'    => 'sanitize_text_field',
			'integration_twitter_pixel_id'    => 'sanitize_text_field',
			'integration_google_ads_id'       => 'sanitize_text_field',
			'integration_bing_uet_id'         => 'sanitize_text_field',
			'integration_clarity_project_id'  => 'sanitize_text_field',
			'integration_reddit_pixel_id'     => 'sanitize_text_field',
			'integration_quora_pixel_id'      => 'sanitize_text_field',
			'integration_yandex_metrika_id'   => 'sanitize_text_field',
			'integration_hubspot_id'          => 'sanitize_text_field',
			'integration_hotjar_id'           => 'sanitize_text_field',
			'privacy_consent_enable'          => 'sanitize_text_field',
			'privacy_gdpr_mode'               => 'sanitize_text_field',
			'privacy_mask_ip'                 => 'sanitize_text_field',
			'privacy_retention_days'          => 'absint',
			'privacy_policy_template'         => 'wp_kses_post',
			'api_rate_limit'                  => 'absint',
			'lead_auto_create'                => 'sanitize_text_field',
			'lead_currency'                   => 'sanitize_text_field',
			'utm_default_enable'              => 'sanitize_text_field',
			'utm_default_source'              => 'sanitize_text_field',
			'utm_default_medium'              => 'sanitize_text_field',
			'utm_default_campaign'            => 'sanitize_text_field',
			'utm_default_term'                => 'sanitize_text_field',
			'utm_default_content'             => 'sanitize_text_field',
		);

		foreach ( $fields as $key => $sanitizer ) {
			$field_name = 'rt_wa_' . $key;
            // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotValidated, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce verified in render_settings_content(); value sanitized below via whitelisted callback map.
			$raw_value = isset( $_POST[ $field_name ] ) ? wp_unslash( $_POST[ $field_name ] ) : null;
			if ( null !== $raw_value && is_callable( $sanitizer ) ) {
				update_option( $field_name, call_user_func( $sanitizer, $raw_value ) );
			}
		}

		add_settings_error(
			'rt_wa_messages',
			'rt_wa_saved',
			__( 'Settings saved successfully.', 'zaaed-click2chat' ),
			'success'
		);
	}

	private function sanitize_array( $value ) {
		if ( is_array( $value ) ) {
			return array_map( 'sanitize_text_field', $value );
		}
		return array();
	}

	/**
	 * Validate a Google Tag Manager container ID.
	 *
	 * @param string $value Raw value.
	 * @return string Valid GTM ID, or an empty string.
	 */
	public function sanitize_gtm_id( $value ) {
		$value = strtoupper( trim( sanitize_text_field( (string) $value ) ) );

		return preg_match( '/^GTM-[A-Z0-9]+$/', $value ) ? $value : '';
	}

	public function generate_api_key() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotValidated -- Nonce verified in render_settings_content().
		$description = isset( $_POST['key_description'] ) ? sanitize_text_field( wp_unslash( $_POST['key_description'] ) ) : '';

		if ( empty( $description ) ) {
			add_settings_error(
				'rt_wa_messages',
				'rt_wa_key_description_empty',
				__( 'Description is required.', 'zaaed-click2chat' ),
				'error'
			);
			return;
		}

        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotValidated, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce verified in render_settings_content(); sanitized below.
		$raw_permissions = isset( $_POST['key_permissions'] ) ? wp_unslash( $_POST['key_permissions'] ) : 'read';
		if ( ! is_string( $raw_permissions ) ) {
			$raw_permissions = 'read';
		}
		$permissions = sanitize_text_field( $raw_permissions );
		$permissions = in_array( $permissions, array( 'read', 'write' ), true ) ? $permissions : 'read';

		$api_key = 'rtwa_' . bin2hex( random_bytes( 20 ) );
		$data    = array(
			'api_key'     => $api_key,
			'description' => $description,
			'permissions' => $permissions,
			'rate_limit'  => $this->get( 'api_rate_limit', 60 ),
			'status'      => 'active',
		);

		$id = RT_WA_Analytics_DB::instance()->insert_api_key( $data );

		set_transient(
			'rt_wa_new_api_key_' . get_current_user_id(),
			array(
				'id'  => $id,
				'key' => $api_key,
			),
			30
		);

		add_settings_error(
			'rt_wa_messages',
			'rt_wa_key_generated',
			__( 'API Key generated successfully.', 'zaaed-click2chat' ),
			'success'
		);
	}

	public function delete_api_key( $id ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$keys = RT_WA_Analytics_DB::instance()->get_api_keys();
		$key  = null;
		foreach ( $keys as $k ) {
			if ( (int) $k->id === $id ) {
				$key = $k;
				break;
			}
		}

		if ( ! $key ) {
			add_settings_error(
				'rt_wa_messages',
				'rt_wa_key_not_found',
				__( 'API Key not found.', 'zaaed-click2chat' ),
				'error'
			);
			return;
		}

		if ( $key->status !== 'revoked' ) {
			add_settings_error(
				'rt_wa_messages',
				'rt_wa_key_not_revoked',
				__( 'You must revoke the API key before deleting it.', 'zaaed-click2chat' ),
				'error'
			);
			return;
		}

		RT_WA_Analytics_DB::instance()->delete_api_key( $id );

		add_settings_error(
			'rt_wa_messages',
			'rt_wa_key_deleted',
			__( 'API Key deleted.', 'zaaed-click2chat' ),
			'success'
		);
	}

	public function delete_revoked_api_keys() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$count = RT_WA_Analytics_DB::instance()->delete_revoked_api_keys();

		if ( $count > 0 ) {
			add_settings_error(
				'rt_wa_messages',
				'rt_wa_revoked_deleted',
				/* translators: %d: number of revoked API keys deleted. */
				sprintf( __( 'Deleted %d revoked API key(s).', 'zaaed-click2chat' ), $count ),
				'success'
			);
		} else {
			add_settings_error(
				'rt_wa_messages',
				'rt_wa_no_revoked',
				__( 'No revoked API keys to delete.', 'zaaed-click2chat' ),
				'info'
			);
		}
	}

	public function revoke_api_key( $id ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		RT_WA_Analytics_DB::instance()->revoke_api_key( $id );

		add_settings_error(
			'rt_wa_messages',
			'rt_wa_key_revoked',
			__( 'API Key revoked.', 'zaaed-click2chat' ),
			'success'
		);
	}

	public function reset_plugin() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		global $wpdb;
		$prefix = $wpdb->prefix;
		$tables = array(
			'rt_wa_visitors',
			'rt_wa_sessions',
			'rt_wa_events',
			'rt_wa_api_keys',
			'rt_wa_page_views',
			'rt_wa_leads',
			'rt_wa_lead_status_history',
			'rt_wa_utm_links',
		);

		foreach ( $tables as $table ) {
			$wpdb->query( $wpdb->prepare( 'TRUNCATE TABLE %i', $prefix . $table ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		}

		add_settings_error(
			'rt_wa_messages',
			'rt_wa_reset',
			__( 'All analytics data has been reset.', 'zaaed-click2chat' ),
			'success'
		);
	}

	public function cleanup_database() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$retention = $this->get( 'privacy_retention_days', 365 );
		RT_WA_Analytics_DB::instance()->cleanup_old_data( $retention );
		RT_WA_Analytics_Leads::instance()->cleanup_old_data( $retention );

		add_settings_error(
			'rt_wa_messages',
			'rt_wa_cleanup',
			/* translators: %d: number of retention days. */
			sprintf( __( 'Old data older than %d days has been removed.', 'zaaed-click2chat' ), $retention ),
			'success'
		);
	}

	public function detect_integrations() {
		$home_url = home_url( '/' );
		$response = wp_remote_get(
			$home_url,
			array(
				'timeout'    => 15,
				'user-agent' => 'Zaaed Click2Chat Integration Detector/1.0',
			)
		);

		if ( is_wp_error( $response ) ) {
			return new WP_Error( 'fetch_error', $response->get_error_message() );
		}

		$code = wp_remote_retrieve_response_code( $response );
		if ( $code !== 200 ) {
			/* translators: 1: HTTP response code, 2: home URL. */
			return new WP_Error( 'http_error', sprintf( __( 'HTTP %1$d returned from %2$s', 'zaaed-click2chat' ), $code, $home_url ) );
		}

		$html    = wp_remote_retrieve_body( $response );
		$results = array();

		$detectors = array(
			'ga4_id'              => array(
				'patterns' => array(
					"/googletagmanager\.com\/gtag\/js[^'\"]*[?&]id=(G-[A-Z0-9]+)/i",
					"/gtag\s*\(\s*(['\"])config\\1\s*,\s*(['\"])(G-[A-Z0-9]+)\\2/i",
					"/\bG-[A-Z0-9]{6,}\b/i",
				),
				'label'    => 'Google Analytics 4',
			),
			'gtm_id'              => array(
				'patterns' => array(
					"/(['\"])dataLayer\\1,\\s*['\"](GTM-[A-Z0-9]+)['\"]\\s*\\)/i",
					"/googletagmanager\\.com\\/gtm\\.js[^'\"]*[?&]id=(GTM-[A-Z0-9]+)/i",
					"/googletagmanager\\.com\\/ns\\.html[^'\"]*[?&]id=(GTM-[A-Z0-9]+)/i",
					"/googletagmanager\\.com\\/gtm[^'\"]*[?&]id=(GTM-[A-Z0-9]+)/i",
					"/googletagmanager\\.com\\/gtag[^'\"]*[?&]id=(GTM-[A-Z0-9]+)/i",
				),
				'label'    => 'Google Tag Manager',
			),
			'google_ads_id'       => array(
				'patterns' => array(
					"/gtag\s*\(\s*(['\"])config\\1\s*,\s*(['\"])(AW-\d+)\\2/i",
					"/googleads\.g\.doubleclick\.net[^'\"]*[?&]google_conversion_id=(\d+)/i",
					"/\bAW-\d{5,}\b/i",
				),
				'label'    => 'Google Ads',
			),
			'meta_pixel_id'       => array(
				'patterns' => array(
					"/fbq\s*\(\s*(['\"])init\\1\s*,\s*(['\"])(\d+)\\2/i",
					'/facebook\.com\/tr\?id=(\d+)/i',
					"/fbq\s*\(\s*(['\"])init\\1\s*,\s*(['\"])([a-zA-Z0-9_]+)\\2/i",
				),
				'label'    => 'Meta (Facebook) Pixel',
			),
			'tiktok_pixel_id'     => array(
				'patterns' => array(
					"/ttq\s*\.\s*load\s*\(\s*(['\"])([A-Z0-9]{6,})\\1/i",
					"/tiktok\.com\/analytics[^'\"]*pixel_id=([A-Z0-9]+)/i",
				),
				'label'    => 'TikTok Pixel',
			),
			'linkedin_insight_id' => array(
				'patterns' => array(
					"/_linkedin_partner_id\s*=\s*(['\"])(\d+)\\1/i",
					"/li\.lms-analytics\/insight\.min\.js[^'\"]*[?&]partnerId=(\d+)/i",
				),
				'label'    => 'LinkedIn Insight Tag',
			),
			'snapchat_pixel_id'   => array(
				'patterns' => array(
					"/snaptr\s*\(\s*(['\"])init\\1\s*,\s*(['\"])([a-f0-9\-]+)\\2/i",
					"/tr\.snapchat\.com[^'\"]*id=([a-f0-9\-]+)/i",
				),
				'label'    => 'Snapchat Pixel',
			),
			'pinterest_tag_id'    => array(
				'patterns' => array(
					"/pintrk\s*\(\s*(['\"])load\\1\s*,\s*(['\"])(\d+)\\2/i",
					"/pinterest\.com[^'\"]*pid=(\d+)/i",
				),
				'label'    => 'Pinterest Tag',
			),
			'twitter_pixel_id'    => array(
				'patterns' => array(
					"/twq\s*\(\s*(['\"])init\\1\s*,\s*(['\"])([a-z0-9]+)\\2/i",
					"/analytics\.twitter\.com[^'\"]*id=([a-z0-9]+)/i",
				),
				'label'    => 'Twitter/X Pixel',
			),
			'bing_uet_id'         => array(
				'patterns' => array(
					"/bat\.bing\.com\/bat\.js\s*['\"],\s*['\"](UET-[A-Z0-9]+)/i",
					"/bat\.bing\.com\/bat\.js[^'\"]*[?&]ti=(\d+)/i",
					"/\bUET-[A-Z0-9]{8,}\b/i",
				),
				'label'    => 'Microsoft UET (Bing)',
			),
			'clarity_project_id'  => array(
				'patterns' => array(
					"/www\.clarity\.ms\/tag[^'\"]*[?&]id=(\d+)/i",
					"/\(window,\s*document,\s*['\"]clarity['\"],\s*['\"]script['\"],\s*['\"](\d{6,})['\"]\s*\)/i",
					"/clarity\s*\(\s*(['\"])set\\1\s*,\s*(['\"])(\d+)\\2/i",
				),
				'label'    => 'Microsoft Clarity',
			),
			'reddit_pixel_id'     => array(
				'patterns' => array(
					"/rdt\s*\(\s*(['\"])init\\1\s*,\s*(['\"])(t2_[a-z0-9]+)\\2/i",
				),
				'label'    => 'Reddit Pixel',
			),
			'quora_pixel_id'      => array(
				'patterns' => array(
					"/qp\s*\(\s*(['\"])init\\1\s*,\s*(['\"])(\d+)\\2/i",
					"/q\.quora\.com[^'\"]*[?&]id=(\d+)/i",
				),
				'label'    => 'Quora Pixel',
			),
			'yandex_metrika_id'   => array(
				'patterns' => array(
					"/mc\.yandex\.ru\/metrika\/tag\.js[^'\"]*[?&]id=(\d+)/i",
					'/ym\s*\((\d+)[,)]/i',
				),
				'label'    => 'Yandex Metrika',
			),
			'hubspot_id'          => array(
				'patterns' => array(
					'/js\.hs-scripts\.com\/(\d+)\.js/i',
				),
				'label'    => 'HubSpot',
			),
			'hotjar_id'           => array(
				'patterns' => array(
					'/static\.hotjar\.com\/c\/hotjar-(\d+)\.js/i',
					'/hjid\s*[:=]\s*(\d+)/i',
				),
				'label'    => 'Hotjar',
			),
		);

		foreach ( $detectors as $key => $config ) {
			$value = '';
			foreach ( $config['patterns'] as $pattern ) {
				if ( preg_match( $pattern, $html, $matches ) ) {
					$value = $matches[ count( $matches ) - 1 ];
					break;
				}
			}
			$results[ $key ] = array(
				'id'    => $value,
				'label' => $config['label'],
			);
		}

		return $results;
	}
}
