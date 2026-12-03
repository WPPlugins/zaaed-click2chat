<?php
defined( 'ABSPATH' ) || exit;

/**
 * Leads feature AJAX controller.
 *
 * Admin endpoints for the lead pipeline (list, get, save, delete, status
 * change). Every endpoint verifies the rt_wa_analytics_nonce and requires the
 * zaaed_manage_leads capability.
 */
class RT_WA_Analytics_Leads_Ajax {

	use RT_WA_Analytics_Ajax_Helpers;

	public function __construct() {
		add_action( 'wp_ajax_rt_wa_get_leads_table', array( $this, 'handle_get_leads_table' ) );
		add_action( 'wp_ajax_rt_wa_get_lead', array( $this, 'handle_get_lead' ) );
		add_action( 'wp_ajax_rt_wa_save_lead', array( $this, 'handle_save_lead' ) );
		add_action( 'wp_ajax_rt_wa_delete_lead', array( $this, 'handle_delete_lead' ) );
		add_action( 'wp_ajax_rt_wa_update_lead_status', array( $this, 'handle_update_lead_status' ) );
	}

	private function verify_lead_ajax() {
		if ( ! current_user_can( 'zaaed_manage_leads' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'zaaed-click2chat' ) ) );
		}
	}

	public function handle_get_leads_table() {
		if ( ! check_ajax_referer( 'rt_wa_analytics_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->verify_lead_ajax();

		$leads = RT_WA_Analytics_Leads::instance();
		$page  = isset( $_POST['page'] ) ? max( 1, absint( wp_unslash( $_POST['page'] ) ) ) : 1;
		$limit = isset( $_POST['limit'] ) ? absint( wp_unslash( $_POST['limit'] ) ) : 20;
		if ( ! in_array( $limit, array( 10, 20, 50, 100 ), true ) ) {
			$limit = 20;
		}

		$filters = array();
		if ( isset( $_POST['status'] ) && $_POST['status'] !== '' ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended -- Verified in verify_lead_ajax().
			$filters['status'] = sanitize_key( wp_unslash( $_POST['status'] ) );
		}
		if ( isset( $_POST['search'] ) && $_POST['search'] !== '' ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended -- Verified in verify_lead_ajax().
			$filters['search'] = sanitize_text_field( wp_unslash( $_POST['search'] ) );
		}
		if ( isset( $_POST['campaign'] ) && $_POST['campaign'] !== '' ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended -- Verified in verify_lead_ajax().
			$filters['campaign'] = sanitize_text_field( wp_unslash( $_POST['campaign'] ) );
		}
		if ( isset( $_POST['source'] ) && $_POST['source'] !== '' ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended -- Verified in verify_lead_ajax().
			$filters['source'] = sanitize_text_field( wp_unslash( $_POST['source'] ) );
		}
		list($date_from, $date_to) = $this->resolve_ajax_date_range();
		$filters['date_from']      = $date_from;
		$filters['date_to']        = $date_to;

		$total       = $leads->get_leads_count( $filters );
		$total_pages = max( 1, (int) ceil( $total / $limit ) );
		$page        = min( $page, $total_pages );
		$offset      = ( $page - 1 ) * $limit;

		$rows          = $leads->get_leads( $limit, $offset, $filters );
		$statuses      = $leads->get_statuses();
		$lead_currency = RT_WA_Analytics_Settings::instance()->get( 'lead_currency', 'USD' );

		ob_start();
		include RT_WA_ANALYTICS_PATH . 'modules/shared/views/parts/lead-rows.php';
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
				'kpis'            => $leads->get_kpis( $date_from, $date_to ),
			)
		);
	}

	public function handle_get_lead() {
		if ( ! check_ajax_referer( 'rt_wa_analytics_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->verify_lead_ajax();

		$lead_id = isset( $_POST['lead_id'] ) ? absint( wp_unslash( $_POST['lead_id'] ) ) : 0;
		$leads   = RT_WA_Analytics_Leads::instance();
		$lead    = $leads->get_lead( $lead_id );
		if ( ! $lead ) {
			wp_send_json_error( array( 'message' => __( 'Lead not found.', 'zaaed-click2chat' ) ) );
		}

		$leads->prepare_lead_for_display( $lead );

		wp_send_json_success( array( 'lead' => $lead ) );
	}

	public function handle_save_lead() {
		if ( ! check_ajax_referer( 'rt_wa_analytics_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->verify_lead_ajax();

		$leads   = RT_WA_Analytics_Leads::instance();
		$lead_id = isset( $_POST['lead_id'] ) ? absint( wp_unslash( $_POST['lead_id'] ) ) : 0;

		// $_POST is slashed by WordPress; unslash before sanitizing so names,
		// notes and phone numbers are not stored with stray backslashes.
		$data = $leads->sanitize_lead_data( wp_unslash( $_POST ) );
		if ( empty( $data['status'] ) ) {
			$data['status'] = $leads->get_default_status();
		}

		if ( $lead_id > 0 ) {
			$existing = $leads->get_lead( $lead_id );
			if ( ! $existing ) {
				wp_send_json_error( array( 'message' => __( 'Lead not found.', 'zaaed-click2chat' ) ) );
			}
			if ( isset( $data['status'] ) && $data['status'] !== $existing->status ) {
				$leads->change_status( $lead_id, $data['status'], '' );
			}
			$leads->update_lead( $lead_id, $data );
			wp_send_json_success(
				array(
					'message' => __( 'Lead updated.', 'zaaed-click2chat' ),
					'lead_id' => $lead_id,
				)
			);
		}

		$data['created_at'] = current_time( 'mysql' );
		$new_id             = $leads->insert_lead( $data );
		if ( ! $new_id ) {
			wp_send_json_error( array( 'message' => __( 'Failed to save lead.', 'zaaed-click2chat' ) ) );
		}

		$leads->log_status_change( $new_id, $data['status'] );

		wp_send_json_success(
			array(
				'message' => __( 'Lead created.', 'zaaed-click2chat' ),
				'lead_id' => $new_id,
			)
		);
	}

	public function handle_delete_lead() {
		if ( ! check_ajax_referer( 'rt_wa_analytics_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->verify_lead_ajax();

		$lead_id = isset( $_POST['lead_id'] ) ? absint( wp_unslash( $_POST['lead_id'] ) ) : 0;
		if ( $lead_id <= 0 ) {
			wp_send_json_error( array( 'message' => __( 'Invalid lead.', 'zaaed-click2chat' ) ) );
		}

		if ( RT_WA_Analytics_Leads::instance()->delete_lead( $lead_id ) ) {
			wp_send_json_success( array( 'message' => __( 'Lead deleted.', 'zaaed-click2chat' ) ) );
		}
		wp_send_json_error( array( 'message' => __( 'Failed to delete lead.', 'zaaed-click2chat' ) ) );
	}

	public function handle_update_lead_status() {
		if ( ! check_ajax_referer( 'rt_wa_analytics_nonce', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid nonce', 'zaaed-click2chat' ) ) );
		}
		$this->verify_lead_ajax();

		$lead_id = isset( $_POST['lead_id'] ) ? absint( wp_unslash( $_POST['lead_id'] ) ) : 0;
		$status  = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';
		$note    = isset( $_POST['note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['note'] ) ) : '';

		$result = RT_WA_Analytics_Leads::instance()->change_status( $lead_id, $status, $note );
		if ( $result ) {
			wp_send_json_success( array( 'message' => __( 'Lead status updated.', 'zaaed-click2chat' ) ) );
		}
		wp_send_json_error( array( 'message' => __( 'Invalid status or lead.', 'zaaed-click2chat' ) ) );
	}
}
