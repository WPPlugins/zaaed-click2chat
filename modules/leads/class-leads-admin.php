<?php
defined( 'ABSPATH' ) || exit;

/**
 * Leads feature admin controller.
 *
 * Renders the leads list/kanban screen and the conversion outcomes screen.
 */
class RT_WA_Analytics_Leads_Admin {

	use RT_WA_Analytics_Date_Range;

	private $db;
	private $settings;

	public function __construct() {
		$this->db       = RT_WA_Analytics_DB::instance();
		$this->settings = RT_WA_Analytics_Settings::instance();
	}

	public function render_leads_content() {
		$leads    = RT_WA_Analytics_Leads::instance();
		$statuses = $leads->get_statuses();

		if ( isset( $_GET['lead_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$lead_id = absint( wp_unslash( $_GET['lead_id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$lead    = $leads->get_lead( $lead_id );
			if ( $lead ) {
				$leads->prepare_lead_for_display( $lead );
				$history       = $leads->get_status_history( $lead_id );
				$lead_statuses = $statuses;
				$visitor       = ! empty( $lead->visitor_uuid ) ? $this->db->get_visitor( $lead->visitor_uuid ) : null;
				$session       = ! empty( $lead->session_id ) ? $this->db->get_session( $lead->session_id ) : null;
				$event         = ! empty( $lead->event_id ) ? $this->db->get_event( $lead->event_id ) : null;
				$lead_currency = $this->settings->get( 'lead_currency', 'USD' );
				include RT_WA_ANALYTICS_PATH . 'modules/leads/views/lead-detail.php';
				return;
			}
		}

		$page   = isset( $_GET['paged'] ) ? max( 1, absint( wp_unslash( $_GET['paged'] ) ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$limit  = 20;
		$offset = ( $page - 1 ) * $limit;

		$filters = array();
		if ( isset( $_GET['search'] ) && $_GET['search'] !== '' ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$filters['search'] = sanitize_text_field( wp_unslash( $_GET['search'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin render context; capability-gated by add_menu_page.
		}
		if ( isset( $_GET['status'] ) && $_GET['status'] !== '' ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$filters['status'] = sanitize_key( wp_unslash( $_GET['status'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin render context; capability-gated by add_menu_page.
		}
		if ( isset( $_GET['campaign'] ) && $_GET['campaign'] !== '' ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$filters['campaign'] = sanitize_text_field( wp_unslash( $_GET['campaign'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin render context; capability-gated by add_menu_page.
		}
		if ( isset( $_GET['source'] ) && $_GET['source'] !== '' ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$filters['source'] = sanitize_text_field( wp_unslash( $_GET['source'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Admin render context; capability-gated by add_menu_page.
		}
		if ( $this->has_explicit_range ) {
			$filters['date_from'] = $this->date_from;
			$filters['date_to']   = $this->date_to;
		}

		$rows        = $leads->get_leads( $limit, $offset, $filters );
		$total       = $leads->get_leads_count( $filters );
		$total_pages = ceil( $total / $limit );

		$kpis            = $leads->get_kpis( $this->date_from, $this->date_to );
		$campaigns       = $leads->get_distinct_campaigns();
		$sources         = $leads->get_distinct_sources();
		$search          = isset( $filters['search'] ) ? $filters['search'] : '';
		$status_filter   = isset( $filters['status'] ) ? $filters['status'] : '';
		$campaign_filter = isset( $filters['campaign'] ) ? $filters['campaign'] : '';
		$source_filter   = isset( $filters['source'] ) ? $filters['source'] : '';
		$date_from_val   = $this->date_from;
		$date_to_val     = $this->date_to;
		$lead_currency   = $this->settings->get( 'lead_currency', 'USD' );

		$view           = isset( $_GET['view'] ) && $_GET['view'] === 'kanban' ? 'kanban' : 'list'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$kanban_columns = array();
		if ( $view === 'kanban' ) {
			$kanban_columns = $leads->get_kanban_columns( $this->date_from, $this->date_to );
		}

		include RT_WA_ANALYTICS_PATH . 'modules/leads/views/leads.php';
	}

	public function render_conversions_content() {
		$leads     = RT_WA_Analytics_Leads::instance();
		$date_from = $this->date_from;
		$date_to   = $this->date_to;

		$funnel = $leads->get_conversion_funnel( $date_from, $date_to );
		$kpis   = $leads->get_kpis( $date_from, $date_to );

		$page   = isset( $_GET['paged'] ) ? max( 1, absint( wp_unslash( $_GET['paged'] ) ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$limit  = 10;
		$offset = ( $page - 1 ) * $limit;

		$campaign_report = $leads->get_campaign_report( $limit, $offset, $date_from, $date_to );
		$campaign_total  = $leads->get_campaign_report_count( $date_from, $date_to );
		$campaign_pages  = max( 1, (int) ceil( $campaign_total / $limit ) );

		$landing_report = $leads->get_landing_page_report( $limit, $offset, $date_from, $date_to );
		$landing_total  = $leads->get_landing_page_report_count( $date_from, $date_to );
		$landing_pages  = max( 1, (int) ceil( $landing_total / $limit ) );

		$lead_currency = $this->settings->get( 'lead_currency', 'USD' );

		include RT_WA_ANALYTICS_PATH . 'modules/leads/views/lead-conversions.php';
	}
}
