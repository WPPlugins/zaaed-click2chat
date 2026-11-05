<?php
defined( 'ABSPATH' ) || exit;

class RT_WA_Analytics_Demo {

	private $db;
	private $wpdb;

	public $leads_generated = 0;

	public function __construct() {
		global $wpdb;
		$this->wpdb = $wpdb;
		$this->db   = RT_WA_Analytics_DB::instance();
	}

	public function generate() {
		global $wpdb;
		$this->check_tables();

		$devices       = array( 'desktop', 'mobile', 'tablet' );
		$browsers      = array( 'Chrome', 'Firefox', 'Safari', 'Edge', 'Opera', 'Samsung Internet' );
		$oses          = array( 'Windows', 'macOS', 'Linux', 'iOS', 'Android', 'Chrome OS' );
		$countries     = array( 'Egypt', 'Saudi Arabia', 'United Arab Emirates', 'United States', 'United Kingdom', 'Germany', 'Canada', 'Australia', 'Kuwait', 'Qatar', 'France', 'Netherlands' );
		$sources       = array( 'google', 'facebook', 'instagram', 'twitter', 'linkedin', 'direct', 'whatsapp', 'youtube', 'tiktok', 'email', 'telegram', 'snapchat' );
		$campaigns     = array( 'spring_sale_2026', 'summer_promo', 'welcome_offer', 'free_consultation', 'download_ebook', 'webinar_signup', 'limited_time_deal', 'holiday_discount', 'referral_program', 'loyalty_reward', 'ramadan_promo', 'new_year_offer' );
		$mediums       = array( 'cpc', 'social', 'email', 'referral', 'organic', 'direct', 'display', 'whatsapp' );
		$landing_pages = array( '/', '/products', '/services', '/contact', '/about', '/pricing', '/blog', '/faq', '/portfolio', '/testimonials', '/get-started', '/demo' );

		$languages        = array( 'ar', 'en', 'en-US', 'en-GB', 'fr', 'de', 'es' );
		$whatsapp_numbers = array( '+201234567890', '+201098765432', '+201155667788', '+966512345678', '+966598765432', '+971501234567', '+971551234567', '+97412345678', '+96512345678', '+97312345678' );

		$visitors_count     = 75;
		$days_span          = 60;
		$generated_visitors = array();

		for ( $v = 0; $v < $visitors_count; $v++ ) {
			$uuid       = $this->generate_uuid();
			$start_time = $this->random_time( $days_span );

			$device_idx  = wp_rand( 0, count( $devices ) - 1 );
			$browser_idx = wp_rand( 0, count( $browsers ) - 1 );
			$os_idx      = wp_rand( 0, count( $oses ) - 1 );
			$country     = $countries[ wp_rand( 0, count( $countries ) - 1 ) ];
			$source      = $sources[ wp_rand( 0, count( $sources ) - 1 ) ];
			$campaign    = $campaigns[ wp_rand( 0, count( $campaigns ) - 1 ) ];
			$medium      = $mediums[ wp_rand( 0, count( $mediums ) - 1 ) ];
			$landing     = $landing_pages[ wp_rand( 0, count( $landing_pages ) - 1 ) ];
			$language    = $languages[ wp_rand( 0, count( $languages ) - 1 ) ];
			$ip          = $this->random_ip();

			$referrer = 'direct' === $source ? '' : ( 'https://' . $source . '.com/' );

			$sessions_for_visitor = wp_rand( 1, 5 );
			$wa_click_count       = 0;
			$sessions_inserted    = 0;

			$visitor_first_seen = $start_time;
			$visitor_last_seen  = $start_time;

			for ( $s = 0; $s < $sessions_for_visitor; $s++ ) {
				$session_id    = $this->generate_session_id();
				$session_start = $this->random_time_around( $start_time, 7 );

				if ( $session_start < $visitor_first_seen ) {
					$visitor_first_seen = $session_start;
				}

				$duration    = wp_rand( 30, 3600 );
				$session_end = gmdate( 'Y-m-d H:i:s', strtotime( $session_start ) + $duration );

				if ( $session_end > $visitor_last_seen ) {
					$visitor_last_seen = $session_end;
				}

				$page_views_for_session = wp_rand( 1, 8 );
				$nav_path               = array();

				for ( $p = 0; $p < $page_views_for_session; $p++ ) {
					$pv_page    = $landing_pages[ wp_rand( 0, count( $landing_pages ) - 1 ) ];
					$nav_path[] = $pv_page;
					$pv_time    = gmdate( 'Y-m-d H:i:s', strtotime( $session_start ) + ( $p * wp_rand( 10, 120 ) ) );

					$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- volatile analytics custom table; caching intentionally omitted
						$wpdb->prefix . 'rt_wa_page_views',
						array(
							'visitor_uuid' => $uuid,
							'session_id'   => $session_id,
							'page_url'     => $pv_page,
							'page_title'   => ucfirst( trim( $pv_page, '/' ) ) ?: 'Home',
							'time_on_page' => wp_rand( 5, 300 ),
							'timestamp'    => $pv_time,
						),
						array( '%s', '%s', '%s', '%s', '%d', '%s' )
					);

					$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- volatile analytics custom table; caching intentionally omitted
						$wpdb->prefix . 'rt_wa_events',
						array(
							'event_type'      => 'page_view',
							'visitor_uuid'    => $uuid,
							'session_id'      => $session_id,
							'page_url'        => $pv_page,
							'timestamp'       => $pv_time,
							'whatsapp_number' => '',
							'referrer'        => $referrer,
							'utm'             => $source !== 'direct' ? wp_json_encode(
								array(
									'utm_source'   => $source,
									'utm_medium'   => $medium,
									'utm_campaign' => $campaign,
								)
							) : '',
							'device'          => $devices[ $device_idx ],
							'browser'         => $browsers[ $browser_idx ],
							'os'              => $oses[ $os_idx ],
							'country'         => $country,
							'raw_data'        => null,
						),
						array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
					);

					if ( wp_rand( 1, 100 ) <= 25 ) {
						$click_number = $whatsapp_numbers[ wp_rand( 0, count( $whatsapp_numbers ) - 1 ) ];
						$encryption   = RT_WA_Analytics_Encryption::instance();
						$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- volatile analytics custom table; caching intentionally omitted
							$wpdb->prefix . 'rt_wa_events',
							array(
								'event_type'      => 'whatsapp_click',
								'visitor_uuid'    => $uuid,
								'session_id'      => $session_id,
								'page_url'        => $pv_page,
								'timestamp'       => $pv_time,
								'whatsapp_number' => $encryption->encrypt( $click_number ),
								'referrer'        => $referrer,
								'utm'             => $source !== 'direct' ? wp_json_encode(
									array(
										'utm_source'   => $source,
										'utm_medium'   => $medium,
										'utm_campaign' => $campaign,
									)
								) : '',
								'device'          => $devices[ $device_idx ],
								'browser'         => $browsers[ $browser_idx ],
								'os'              => $oses[ $os_idx ],
								'country'         => $country,
								'raw_data'        => wp_json_encode( array( 'page' => $pv_page ) ),
							),
							array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
						);
						++$wa_click_count;
					}
				}

				$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- volatile analytics custom table; caching intentionally omitted
					$wpdb->prefix . 'rt_wa_sessions',
					array(
						'session_id'      => $session_id,
						'visitor_uuid'    => $uuid,
						'start_time'      => $session_start,
						'end_time'        => $session_end,
						'duration'        => $duration,
						'source'          => $source,
						'campaign'        => $campaign,
						'landing_page'    => $landing,
						'referrer'        => $referrer,
						'medium'          => $medium,
						'utm_source'      => $source !== 'direct' ? $source : '',
						'utm_medium'      => $source !== 'direct' ? $medium : '',
						'utm_campaign'    => $source !== 'direct' ? $campaign : '',
						'country'         => $country,
						'device'          => $devices[ $device_idx ],
						'os'              => $oses[ $os_idx ],
						'browser'         => $browsers[ $browser_idx ],
						'navigation_path' => implode( ' > ', $nav_path ),
					),
					array( '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
				);

				++$sessions_inserted;
			}

			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- volatile analytics custom table; caching intentionally omitted
				$wpdb->prefix . 'rt_wa_visitors',
				array(
					'uuid'           => $uuid,
					'first_seen'     => $visitor_first_seen,
					'last_seen'      => $visitor_last_seen,
					'sessions_count' => $sessions_inserted,
					'wa_clicks'      => $wa_click_count,
					'device'         => $devices[ $device_idx ],
					'os'             => $oses[ $os_idx ],
					'browser'        => $browsers[ $browser_idx ],
					'language'       => $language,
					'country'        => $country,
					'ip'             => $ip,
					'first_source'   => $source,
					'first_campaign' => $campaign,
					'referrer'       => $referrer,
					'landing_page'   => $landing,
				),
				array( '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
			);

			$generated_visitors[] = $uuid;
		}

		$this->clean_transients();

		$this->leads_generated = $this->generate_leads( $generated_visitors );

		return count( $generated_visitors );
	}

	private function generate_leads( array $visitor_uuids ) {
		global $wpdb;
		$leads_table = $wpdb->prefix . 'rt_wa_leads';

		$names      = array( 'Ahmed Hassan', 'Mohamed Ali', 'Sara Ibrahim', 'Fatima Zahra', 'Omar Khaled', 'Laila Mostafa', 'Youssef Adel', 'Nour Hassan', 'Khaled Samir', 'Mariam Tarek', 'Ali Fathy', 'Hana Sherif' );
		$lead_count = 0;

		foreach ( $visitor_uuids as $uuid ) {
			if ( wp_rand( 1, 100 ) > 65 ) {
				continue;
			}

			$clicks = $this->db->get_visitor_wa_clicks( $uuid );
			if ( empty( $clicks ) ) {
				continue;
			}
			$click   = $clicks[0];
			$visitor = $this->db->get_visitor( $uuid );

			$status_roll = wp_rand( 1, 100 );
			if ( $status_roll <= 30 ) {
				$status = 'new';
			} elseif ( $status_roll <= 55 ) {
				$status = 'contacted';
			} elseif ( $status_roll <= 75 ) {
				$status = 'qualified';
			} elseif ( $status_roll <= 90 ) {
				$status = 'won';
			} else {
				$status = 'lost';
			}

			$created_at = $click->timestamp;
			$value      = 0;
			if ( $status === 'won' ) {
				$value = wp_rand( 100, 10000 );
			} elseif ( $status === 'qualified' ) {
				$value = wp_rand( 0, 100 );
			}

			$utm      = rt_wa_parse_meta( $click->utm );
			$source   = isset( $utm['utm_source'] ) ? $utm['utm_source'] : '';
			$medium   = isset( $utm['utm_medium'] ) ? $utm['utm_medium'] : '';
			$campaign = isset( $utm['utm_campaign'] ) ? $utm['utm_campaign'] : '';
			if ( $source === '' && $visitor ) {
				$source = $visitor->first_source;
			}
			if ( $campaign === '' && $visitor ) {
				$campaign = $visitor->first_campaign;
			}

			$landing = $click->page_url;
			if ( $visitor && ! empty( $visitor->landing_page ) ) {
				$landing = $visitor->landing_page;
			}

			$encryption = RT_WA_Analytics_Encryption::instance();
			$leads_svc  = RT_WA_Analytics_Leads::instance();

			$raw_wa    = $encryption->is_encrypted( $click->whatsapp_number )
				? $leads_svc->reveal_value( $click->whatsapp_number )
				: $click->whatsapp_number;
			$wa_cipher = $leads_svc->encrypt_phone_value( $raw_wa );
			$raw_phone = '+2' . wp_rand( 1000000000, 1999999999 );
			$ph_cipher = $leads_svc->encrypt_phone_value( $raw_phone );

			$data = array(
				'visitor_uuid'    => $uuid,
				'session_id'      => $click->session_id,
				'event_id'        => $click->id,
				'wa_phone'        => $wa_cipher,
				'wa_phone_lookup' => $wa_cipher !== '' ? $encryption->lookup_token( $raw_wa ) : '',
				'name'            => $names[ wp_rand( 0, count( $names ) - 1 ) ],
				'phone'           => $ph_cipher,
				'phone_lookup'    => $ph_cipher !== '' ? $encryption->lookup_token( $raw_phone ) : '',
				'status'          => $status,
				'source'          => $source,
				'medium'          => $medium,
				'campaign'        => $campaign,
				'landing_page'    => $landing,
				'lead_value'      => $value,
				'currency'        => 'USD',
				'created_at'      => $created_at,
			);

			$inserted = $wpdb->insert( $leads_table, $data ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- volatile analytics custom table; caching intentionally omitted
			if ( $inserted === false ) {
				continue;
			}
			$lead_id = (int) $wpdb->insert_id;

			$order        = array( 'new', 'contacted', 'qualified', 'won', 'lost' );
			$status_index = array_search( $status, $order, true );
			if ( $status_index === 1 ) {
				$history_statuses = array( 'new', 'contacted' );
			} elseif ( $status_index === 2 ) {
				$history_statuses = array( 'new', 'contacted', 'qualified' );
			} elseif ( $status_index === 3 ) {
				$history_statuses = array( 'new', 'contacted', 'qualified', 'won' );
			} elseif ( $status_index === 4 ) {
				$history_statuses = array( 'new', 'contacted', 'lost' );
			} else {
				$history_statuses = array( 'new' );
			}

			$step_secs    = 0;
			$last_changed = $created_at;
			foreach ( $history_statuses as $hs ) {
				$changed_at   = gmdate( 'Y-m-d H:i:s', strtotime( $created_at ) + $step_secs );
				$last_changed = $changed_at;
				$leads_svc->log_status_change( $lead_id, $hs, '', $changed_at );
				$step_secs += wp_rand( 600, 86400 * 3 );
			}

			if ( $status === 'won' ) {
				$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
					$leads_table,
					array(
						'converted_at' => $last_changed,
						'updated_at'   => $last_changed,
					),
					array( 'id' => $lead_id )
				);
			}

			++$lead_count;
		}

		return $lead_count;
	}

	private function check_tables() {
		global $wpdb;
		$tables = array(
			$wpdb->prefix . 'rt_wa_visitors',
			$wpdb->prefix . 'rt_wa_sessions',
			$wpdb->prefix . 'rt_wa_events',
			$wpdb->prefix . 'rt_wa_page_views',
			$wpdb->prefix . 'rt_wa_leads',
			$wpdb->prefix . 'rt_wa_lead_status_history',
		);

		foreach ( $tables as $table ) {
			$found = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching

			if ( $found !== $table ) {
				wp_die( esc_html__( 'Database tables not found. Please deactivate and reactivate the plugin.', 'zaaed-click2chat' ) );
			}
		}
	}

	private function clean_transients() {
		delete_transient( 'rt_wa_dashboard_stats' );
		delete_transient( 'rt_wa_analytics_data' );
	}

	private function generate_uuid() {
		return RT_WA_Analytics_DB::generate_uuid();
	}

	private function generate_session_id() {
		return 'sess_' . bin2hex( random_bytes( 24 ) );
	}

	private function random_time( $days_back ) {
		$now      = time();
		$seconds  = $days_back * 86400;
		$rand_sec = wp_rand( 0, $seconds );
		return gmdate( 'Y-m-d H:i:s', $now - $rand_sec );
	}

	private function random_time_around( $base_time, $days_span ) {
		$base_ts = is_numeric( $base_time ) ? $base_time : strtotime( $base_time );
		$half    = ( $days_span * 86400 ) / 2;
		$offset  = wp_rand( -$half, $half );
		return gmdate( 'Y-m-d H:i:s', $base_ts + $offset );
	}

	private function random_ip() {
		return wp_rand( 10, 223 ) . '.' . wp_rand( 0, 255 ) . '.' . wp_rand( 0, 255 ) . '.' . wp_rand( 1, 254 );
	}
}
