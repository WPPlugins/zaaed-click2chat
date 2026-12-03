<?php
defined( 'ABSPATH' ) || exit;

class RT_WA_Analytics_Privacy {

	private $settings;
	private $banner_printed = false;

	public function __construct() {
		$this->settings = RT_WA_Analytics_Settings::instance();

		add_filter( 'wp_privacy_personal_data_exporters', array( $this, 'register_exporter' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( $this, 'register_eraser' ) );
		add_action( 'admin_init', array( $this, 'add_privacy_policy_content' ) );

		if ( $this->settings->get( 'privacy_consent_enable' ) === 'yes' ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_consent_assets' ) );
			add_action( 'wp_body_open', array( $this, 'output_consent_banner' ) );
			// Fallback for themes that never call wp_body_open().
			add_action( 'wp_footer', array( $this, 'output_consent_banner' ) );
			add_action( 'wp_ajax_rt_wa_consent', array( $this, 'handle_consent' ) );
			add_action( 'wp_ajax_nopriv_rt_wa_consent', array( $this, 'handle_consent' ) );
		}
	}

	/**
	 * Whether the consent banner should be rendered for this request.
	 *
	 * @return bool
	 */
	private function should_display_banner() {
		if ( $this->settings->get( 'privacy_consent_enable' ) !== 'yes' ) {
			return false;
		}

		return ! isset( $_COOKIE['rt_wa_consent'] );
	}

	/**
	 * Load the consent banner styles and behaviour through the enqueue API.
	 */
	public function enqueue_consent_assets() {
		if ( ! $this->should_display_banner() ) {
			return;
		}

		wp_enqueue_style(
			'zaaecl_consent',
			RT_WA_ANALYTICS_URL . 'assets/css/consent.css',
			array(),
			ZAAECL_VERSION
		);

		wp_enqueue_script(
			'zaaecl_consent',
			RT_WA_ANALYTICS_URL . 'assets/js/consent.js',
			array(),
			ZAAECL_VERSION,
			true
		);

		wp_localize_script(
			'zaaecl_consent',
			'zaaeclConsent',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'rt_wa_tracker_nonce' ),
			)
		);
	}

	public function register_exporter( $exporters ) {
		$exporters['zaaed-click2chat'] = array(
			'exporter_friendly_name' => __( 'Zaaed Click2Chat Data', 'zaaed-click2chat' ),
			'callback'               => array( $this, 'export_data' ),
		);
		return $exporters;
	}

	public function register_eraser( $erasers ) {
		$erasers['zaaed-click2chat'] = array(
			'eraser_friendly_name' => __( 'Zaaed Click2Chat Data', 'zaaed-click2chat' ),
			'callback'             => array( $this, 'erase_data' ),
		);
		return $erasers;
	}

	/**
	 * Add the plugin's data collection details to the WordPress privacy policy
	 * guide (Tools → Privacy → Policy Guide).
	 */
	public function add_privacy_policy_content() {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}

		$content  = '<h3>' . esc_html__( 'What Zaaed Click2Chat collects', 'zaaed-click2chat' ) . '</h3>';
		$content .= '<p>' . esc_html__( 'When tracking is enabled, Zaaed Click2Chat records analytics data in your site database: a random visitor and session identifier, the pages viewed, the landing page and referrer, device type, browser, operating system, country, and any UTM or click identifier present in the URL. When a visitor clicks a WhatsApp link, the click, the destination URL and, when available, the WhatsApp phone number are recorded.', 'zaaed-click2chat' ) . '</p>';
		$content .= '<h3>' . esc_html__( 'Cookies', 'zaaed-click2chat' ) . '</h3>';
		$content .= '<p>' . esc_html__( 'The plugin uses the following first-party cookies: rt_wa_visitor (random visitor identifier), rt_wa_session (random session identifier) and, when the consent banner is enabled, rt_wa_consent (the visitor’s consent choice). These cookies contain no personal information beyond the random identifiers and the consent value.', 'zaaed-click2chat' ) . '</p>';
		$content .= '<h3>' . esc_html__( 'Retention and deletion', 'zaaed-click2chat' ) . '</h3>';
		$content .= '<p>' . esc_html__( 'Analytics data is kept for the retention period configured in the plugin settings. Cleanup is run manually from the plugin’s Settings screen using the “Clean Up” button; it is not scheduled automatically. Visitors can request an export or erasure of their data through the site’s privacy tools; the plugin registers a personal data exporter and eraser for this purpose.', 'zaaed-click2chat' ) . '</p>';
		$content .= '<h3>' . esc_html__( 'Third-party services', 'zaaed-click2chat' ) . '</h3>';
		$content .= '<p>' . esc_html__( 'If you enable the optional Google Tag Manager integration, the GTM container is loaded from Google and WhatsApp click events are sent to it. If other marketing tags are already present on the site, the plugin can forward WhatsApp click events to them. No data is sent to these services unless the corresponding integration is configured (and, when the consent banner is enabled, the visitor has accepted).', 'zaaed-click2chat' ) . '</p>';

		wp_add_privacy_policy_content(
			__( 'Zaaed Click2Chat', 'zaaed-click2chat' ),
			wp_kses_post( $content )
		);
	}

	public function export_data( $email, $page = 1 ) {
		global $wpdb;
		$visitors_table = $wpdb->prefix . 'rt_wa_visitors';
		$events_table   = $wpdb->prefix . 'rt_wa_events';

		// Match by legacy raw_data AND by leads identified by the same email,
		// so a visitor linked only through a lead is still exported.
		$uuids = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				'SELECT DISTINCT visitor_uuid FROM %i WHERE raw_data LIKE %s',
				$events_table,
				'%' . $wpdb->esc_like( $email ) . '%'
			)
		);
		$lead_uuids = wp_list_pluck( RT_WA_Analytics_Leads::instance()->get_leads_by_identity( $email ), 'visitor_uuid' );
		$uuids      = array_values( array_unique( array_filter( array_merge( (array) $uuids, (array) $lead_uuids ) ) ) );

		$visitors = array();
		if ( ! empty( $uuids ) ) {
			$placeholders = implode( ', ', array_fill( 0, count( $uuids ), '%s' ) );
			$visitors     = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
				$wpdb->prepare(
					"SELECT * FROM %i WHERE uuid IN ( $placeholders )", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- placeholders only
					array_merge( array( $visitors_table ), $uuids )
				)
			);
		}

		$data = array();
		foreach ( $visitors as $visitor ) {
			$data[] = array(
				'group_id'    => 'zaaed-click2chat',
				'group_label' => __( 'Zaaed Click2Chat Data', 'zaaed-click2chat' ),
				'item_id'     => 'visitor-' . $visitor->id,
				'data'        => array(
					array(
						'name'  => __( 'UUID', 'zaaed-click2chat' ),
						'value' => $visitor->uuid,
					),
					array(
						'name'  => __( 'First Seen', 'zaaed-click2chat' ),
						'value' => $visitor->first_seen,
					),
					array(
						'name'  => __( 'Last Seen', 'zaaed-click2chat' ),
						'value' => $visitor->last_seen,
					),
					array(
						'name'  => __( 'Device', 'zaaed-click2chat' ),
						'value' => $visitor->device,
					),
					array(
						'name'  => __( 'Browser', 'zaaed-click2chat' ),
						'value' => $visitor->browser,
					),
					array(
						'name'  => __( 'OS', 'zaaed-click2chat' ),
						'value' => $visitor->os,
					),
					array(
						'name'  => __( 'Country', 'zaaed-click2chat' ),
						'value' => $visitor->country,
					),
				),
			);
		}

		$lead_items = RT_WA_Analytics_Leads::instance()->get_export_items( $email );
		$data       = array_merge( $data, $lead_items );

		return array(
			'data' => $data,
			'done' => true,
		);
	}

	public function erase_data( $email, $page = 1 ) {
		global $wpdb;
		$events_table = $wpdb->prefix . 'rt_wa_events';

		$visitor_uuids = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
			$wpdb->prepare(
				'SELECT DISTINCT visitor_uuid FROM %i WHERE raw_data LIKE %s',
				$events_table,
				'%' . $wpdb->esc_like( $email ) . '%'
			)
		);

		// Also include visitors linked to leads matched by email/phone/name,
		// otherwise their sessions and events would survive an erasure request.
		$leads         = RT_WA_Analytics_Leads::instance();
		$lead_uuids    = wp_list_pluck( $leads->get_leads_by_identity( $email ), 'visitor_uuid' );
		$visitor_uuids = array_values( array_unique( array_filter( array_merge( (array) $visitor_uuids, (array) $lead_uuids ) ) ) );

		$db            = RT_WA_Analytics_DB::instance();
		$items_removed = 0;

		foreach ( $visitor_uuids as $uuid ) {
			$db->delete_visitor_data( $uuid );
			++$items_removed;
		}

		$items_removed += $leads->delete_leads_by_uuid( $visitor_uuids );
		$items_removed += $leads->delete_leads_by_identity( $email );

		return array(
			'items_removed'  => $items_removed > 0,
			'items_retained' => false,
			'messages'       => array(),
			'done'           => true,
		);
	}

	/**
	 * Render the consent banner. Hooked to wp_body_open() with a wp_footer()
	 * fallback so themes without wp_body_open() still display it.
	 */
	public function output_consent_banner() {
		if ( $this->banner_printed || ! $this->should_display_banner() ) {
			return;
		}

		$this->banner_printed = true;

		$privacy_url = $this->settings->get( 'privacy_policy_template', '' );
		?>
		<div id="zaaecl-consent-banner" class="zaaecl-consent-banner" role="dialog" aria-label="<?php esc_attr_e( 'Cookie consent', 'zaaed-click2chat' ); ?>">
			<div class="zaaecl-consent-text">
				<p>
					<?php esc_html_e( 'We use analytics to understand how you interact with our site.', 'zaaed-click2chat' ); ?>
					<?php if ( ! empty( $privacy_url ) ) : ?>
						<a href="<?php echo esc_url( $privacy_url ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Privacy Policy', 'zaaed-click2chat' ); ?>
						</a>
					<?php endif; ?>
				</p>
			</div>
			<div class="zaaecl-consent-actions">
				<button type="button" id="zaaecl-consent-accept" class="zaaecl-consent-accept">
					<?php esc_html_e( 'Accept', 'zaaed-click2chat' ); ?>
				</button>
				<button type="button" id="zaaecl-consent-decline" class="zaaecl-consent-decline">
					<?php esc_html_e( 'Decline', 'zaaed-click2chat' ); ?>
				</button>
			</div>
		</div>
		<?php
	}

	public function handle_consent() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'rt_wa_tracker_nonce' ) ) {
			wp_send_json_error( array( 'message' => 'Invalid nonce' ) );
		}

		$consent = isset( $_POST['consent'] ) ? sanitize_text_field( wp_unslash( $_POST['consent'] ) ) : '';
		if ( in_array( $consent, array( 'accepted', 'declined' ), true ) ) {
			setcookie( 'rt_wa_consent', $consent, time() + ( 365 * DAY_IN_SECONDS ), COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
			wp_send_json_success( array( 'message' => 'Consent saved' ) );
		}
		wp_send_json_error( array( 'message' => 'Invalid consent' ) );
	}
}
