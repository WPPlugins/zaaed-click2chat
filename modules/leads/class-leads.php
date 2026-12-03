<?php
defined( 'ABSPATH' ) || exit;

class RT_WA_Analytics_Leads {

	private static $instance = null;

	private $wpdb;
	private $leads_table;
	private $history_table;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		global $wpdb;
		$this->wpdb          = $wpdb;
		$this->leads_table   = $wpdb->prefix . 'rt_wa_leads';
		$this->history_table = $wpdb->prefix . 'rt_wa_lead_status_history';
	}

	public function leads_table() {
		return $this->leads_table;
	}

	public function history_table() {
		return $this->history_table;
	}

	/**
	 * Available pipeline statuses. Extensible via filter.
	 */
	public function get_statuses() {
		return apply_filters(
			'rt_wa_lead_statuses',
			array(
				'new'       => __( 'New', 'zaaed-click2chat' ),
				'contacted' => __( 'Contacted', 'zaaed-click2chat' ),
				'qualified' => __( 'Qualified', 'zaaed-click2chat' ),
				'won'       => __( 'Won', 'zaaed-click2chat' ),
				'lost'      => __( 'Lost', 'zaaed-click2chat' ),
			)
		);
	}

	public function get_default_status() {
		return 'new';
	}

	public function is_valid_status( $status ) {
		// Status arrives from AJAX/REST input and may be an array. PHP 8
		// throws a TypeError for array keys, so validate the type first.
		return ( is_string( $status ) || is_int( $status ) ) && array_key_exists( $status, $this->get_statuses() );
	}

	public function get_status_label( $status ) {
		$statuses = $this->get_statuses();
		if ( ! is_string( $status ) && ! is_int( $status ) ) {
			return '';
		}
		return isset( $statuses[ $status ] ) ? $statuses[ $status ] : ucfirst( str_replace( '_', ' ', $status ) );
	}

	public function get_lead( $id ) {
		global $wpdb;
		$id = (int) $id;
		if ( $id <= 0 ) {
			return null;
		}
		return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM %i WHERE id = %d', $this->leads_table, $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
	}

	public function get_status_history( $lead_id ) {
		global $wpdb;
		$lead_id = (int) $lead_id;
		if ( $lead_id <= 0 ) {
			return array();
		}
		return $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
			$wpdb->prepare(
				'SELECT * FROM %i WHERE lead_id = %d ORDER BY changed_at DESC, id DESC LIMIT 100',
				$this->history_table,
				$lead_id
			)
		);
	}

	public function insert_lead( $data ) {
		global $wpdb;
		if ( empty( $data['created_at'] ) ) {
			$data['created_at'] = current_time( 'mysql' );
		}
		$inserted = $wpdb->insert( $this->leads_table, $data ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- volatile analytics custom table; caching intentionally omitted
		if ( $inserted === false ) {
			return false;
		}
		return (int) $wpdb->insert_id;
	}

	public function update_lead( $id, $data ) {
		global $wpdb;
		$id = (int) $id;
		if ( $id <= 0 ) {
			return false;
		}
		if ( empty( $data['updated_at'] ) ) {
			$data['updated_at'] = current_time( 'mysql' );
		}
		return $wpdb->update( $this->leads_table, $data, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
	}

	public function delete_lead( $id ) {
		global $wpdb;
		$id = (int) $id;
		if ( $id <= 0 ) {
			return false;
		}
		$wpdb->delete( $this->history_table, array( 'lead_id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
		return $wpdb->delete( $this->leads_table, array( 'id' => $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
	}

	/**
	 * Move a lead to a new status, log the transition and timestamp conversion.
	 */
	public function change_status( $lead_id, $status, $note = '' ) {
		global $wpdb;
		$lead_id = (int) $lead_id;
		if ( $lead_id <= 0 || ! $this->is_valid_status( $status ) ) {
			return false;
		}

		$lead = $this->get_lead( $lead_id );
		if ( ! $lead ) {
			return false;
		}

		if ( $lead->status === $status ) {
			return true;
		}

		$now    = current_time( 'mysql' );
		$update = array(
			'status'     => $status,
			'updated_at' => $now,
		);
		if ( $status === 'won' ) {
			$update['converted_at'] = $now;
		}

		$wpdb->update( $this->leads_table, $update, array( 'id' => $lead_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
		$this->log_status_change( $lead_id, $status, $note, $now );

		return true;
	}

	/**
	 * Insert a lead status-history row.
	 *
	 * @param int         $lead_id    Lead ID.
	 * @param string      $status     Valid lead status.
	 * @param string      $note       Optional note.
	 * @param string|null $changed_at MySQL datetime; defaults to now.
	 * @return bool
	 */
	public function log_status_change( $lead_id, $status, $note = '', $changed_at = null ) {
		global $wpdb;
		$lead_id = (int) $lead_id;
		if ( $lead_id <= 0 || ! $this->is_valid_status( $status ) ) {
			return false;
		}
		if ( ! $changed_at ) {
			$changed_at = current_time( 'mysql' );
		}
		$result = $wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter
			$this->history_table,
			array(
				'lead_id'    => $lead_id,
				'status'     => $status,
				'changed_at' => $changed_at,
				'note'       => $note,
			),
			array( '%d', '%s', '%s', '%s' )
		);
		return $result !== false;
	}

	/**
	 * Normalize and whitelist lead input before persistence.
	 */
	public function sanitize_lead_data( $input ) {
		$data = array();

		if ( isset( $input['visitor_uuid'] ) ) {
			$uuid                 = sanitize_text_field( $input['visitor_uuid'] );
			$data['visitor_uuid'] = preg_match( '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $uuid ) ? $uuid : '';
		}
		if ( isset( $input['session_id'] ) ) {
			$sid                = sanitize_text_field( $input['session_id'] );
			$data['session_id'] = preg_match( '/^[a-zA-Z0-9\-]{16,64}$/', $sid ) ? $sid : '';
		}
		if ( isset( $input['event_id'] ) ) {
			$data['event_id'] = (int) $input['event_id'];
		}
		if ( isset( $input['wa_phone'] ) ) {
			$raw                     = substr( sanitize_text_field( $input['wa_phone'] ), 0, 50 );
			$cipher                  = $this->encrypt_phone_value( $raw );
			$data['wa_phone']        = $cipher;
			$data['wa_phone_lookup'] = $cipher !== '' ? RT_WA_Analytics_Encryption::instance()->lookup_token( $raw ) : '';
		}
		if ( isset( $input['name'] ) ) {
			$data['name'] = substr( sanitize_text_field( $input['name'] ), 0, 200 );
		}
		if ( isset( $input['phone'] ) ) {
			$raw                  = substr( sanitize_text_field( $input['phone'] ), 0, 50 );
			$cipher               = $this->encrypt_phone_value( $raw );
			$data['phone']        = $cipher;
			$data['phone_lookup'] = $cipher !== '' ? RT_WA_Analytics_Encryption::instance()->lookup_token( $raw ) : '';
		}
		if ( isset( $input['email'] ) ) {
			$data['email'] = substr( sanitize_email( $input['email'] ), 0, 200 );
		}
		if ( isset( $input['notes'] ) ) {
			$data['notes'] = sanitize_textarea_field( $input['notes'] );
		}
		if ( isset( $input['status'] ) && $this->is_valid_status( $input['status'] ) ) {
			$data['status'] = $input['status'];
		}
		foreach ( array( 'source', 'medium', 'term', 'content' ) as $key ) {
			if ( isset( $input[ $key ] ) ) {
				$data[ $key ] = substr( sanitize_text_field( $input[ $key ] ), 0, 200 );
			}
		}
		if ( isset( $input['campaign'] ) ) {
			$data['campaign'] = substr( sanitize_text_field( $input['campaign'] ), 0, 200 );
		}
		if ( isset( $input['landing_page'] ) ) {
			$data['landing_page'] = substr( esc_url_raw( $input['landing_page'] ), 0, 500 );
		}
		if ( isset( $input['lead_value'] ) ) {
			$value              = (float) $input['lead_value'];
			$data['lead_value'] = max( 0, round( $value, 2 ) );
		}
		if ( isset( $input['currency'] ) ) {
			$data['currency'] = strtoupper( substr( sanitize_text_field( $input['currency'] ), 0, 10 ) );
		}

		return $data;
	}

	/**
	 * Encrypt a phone value for storage. Fails closed: an empty result or an
	 * unavailable OpenSSL extension stores an empty value rather than
	 * plaintext. Already-encrypted input is rejected to avoid double encryption.
	 *
	 * @param string $value
	 * @return string
	 */
	public function encrypt_phone_value( $value ) {
		$value = (string) $value;
		if ( $value === '' ) {
			return '';
		}
		$encryption = RT_WA_Analytics_Encryption::instance();
		if ( $encryption->is_encrypted( $value ) ) {
			return '';
		}
		$cipher = $encryption->encrypt( $value );
		return $cipher === false ? '' : $cipher;
	}

	/**
	 * Decrypt a stored phone value for display. Legacy plaintext (if any)
	 * passes through untouched. Corrupted ciphertext yields ''.
	 *
	 * @param string $value
	 * @return string
	 */
	public function reveal_value( $value ) {
		$value = (string) $value;
		if ( $value === '' ) {
			return '';
		}
		$encryption = RT_WA_Analytics_Encryption::instance();
		if ( ! $encryption->is_encrypted( $value ) ) {
			return $value;
		}
		return $encryption->decrypt( $value );
	}

	/**
	 * Masked phone value for default (non-privileged) display, e.g.
	 * "+20 ******1234". Decrypts server-side, never sends the full number.
	 *
	 * @param string $value
	 * @return string
	 */
	public function mask_value( $value ) {
		return RT_WA_Analytics_Encryption::instance()->mask_phone( $this->reveal_value( $value ) );
	}

	/**
	 * Prepare a lead object for display: reveal phone numbers for privileged
	 * viewers, mask them for everyone else, and strip internal lookup tokens.
	 *
	 * @param object $lead Lead row (mutable, returned by reference value).
	 * @return object
	 */
	public function prepare_lead_for_display( $lead ) {
		if ( ! is_object( $lead ) ) {
			return $lead;
		}
		if ( RT_WA_Analytics_Encryption::instance()->can_manage_leads() ) {
			$lead->phone    = $this->reveal_value( $lead->phone );
			$lead->wa_phone = $this->reveal_value( $lead->wa_phone );
		} else {
			$lead->phone    = $this->mask_value( $lead->phone );
			$lead->wa_phone = $this->mask_value( $lead->wa_phone );
		}
		unset( $lead->phone_lookup, $lead->wa_phone_lookup );
		return $lead;
	}

	public function get_leads( $limit = 20, $offset = 0, $filters = array(), $orderby = 'created_at', $order = 'DESC' ) {
		global $wpdb;
		$limit  = max( 1, (int) $limit );
		$offset = max( 0, (int) $offset );

		$orderby_whitelist = array( 'created_at', 'updated_at', 'lead_value', 'name', 'status', 'id' );
		if ( ! in_array( $orderby, $orderby_whitelist, true ) ) {
			$orderby = 'created_at';
		}
		$order = strtoupper( $order ) === 'ASC' ? 'ASC' : 'DESC';

		$sql                = 'SELECT * FROM %i WHERE 1 = 1';
		$params             = array( $this->leads_table );
		list($sql, $params) = $this->build_lead_filters( $sql, $params, $filters );
		$sql               .= ' ORDER BY ' . $orderby . ' ' . $order . ' LIMIT %d OFFSET %d';
		$params[]           = $limit;
		$params[]           = $offset;

		return $wpdb->get_results( $wpdb->prepare( $sql, $params ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- $sql assembled from allowlisted fragments; values bound by prepare().; volatile analytics custom table; caching intentionally omitted
	}

	public function get_leads_count( $filters = array() ) {
		global $wpdb;
		$sql                = 'SELECT COUNT(*) FROM %i WHERE 1 = 1';
		$params             = array( $this->leads_table );
		list($sql, $params) = $this->build_lead_filters( $sql, $params, $filters );

		return (int) $wpdb->get_var( $wpdb->prepare( $sql, $params ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- dynamic $sql assembled from allowlisted fragments; values bound by prepare().
	}

	private function build_lead_filters( $sql, $params, $filters ) {
		global $wpdb;
		if ( ! empty( $filters['search'] ) ) {
			$like     = '%' . $wpdb->esc_like( $filters['search'] ) . '%';
			$token    = RT_WA_Analytics_Encryption::instance()->lookup_token( $filters['search'] );
			$sql     .= ' AND (name LIKE %s OR email LIKE %s';
			$params[] = $like;
			$params[] = $like;
			if ( $token !== '' ) {
				$sql     .= ' OR phone_lookup = %s OR wa_phone_lookup = %s';
				$params[] = $token;
				$params[] = $token;
			}
			$sql .= ')';
		}
		if ( ! empty( $filters['status'] ) && $this->is_valid_status( $filters['status'] ) ) {
			$sql     .= ' AND status = %s';
			$params[] = $filters['status'];
		}
		if ( ! empty( $filters['campaign'] ) ) {
			$sql     .= ' AND campaign = %s';
			$params[] = $filters['campaign'];
		}
		if ( ! empty( $filters['source'] ) ) {
			$sql     .= ' AND source = %s';
			$params[] = $filters['source'];
		}
		if ( ! empty( $filters['date_from'] ) ) {
			$sql     .= ' AND created_at >= %s';
			$params[] = $filters['date_from'] . ' 00:00:00';
		}
		if ( ! empty( $filters['date_to'] ) ) {
			$sql     .= ' AND created_at <= %s';
			$params[] = $filters['date_to'] . ' 23:59:59';
		}
		return array( $sql, $params );
	}

	public function get_distinct_campaigns() {
		global $wpdb;
		return $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
			$wpdb->prepare(
				"SELECT DISTINCT campaign FROM %i WHERE campaign != '' ORDER BY campaign ASC",
				$this->leads_table
			)
		);
	}

	public function get_distinct_sources() {
		global $wpdb;
		return $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
			$wpdb->prepare(
				"SELECT DISTINCT source FROM %i WHERE source != '' ORDER BY source ASC",
				$this->leads_table
			)
		);
	}

	/**
	 * Nine lead summary cards for the dashboard.
	 */
	public function get_kpis( $date_from = null, $date_to = null ) {
		global $wpdb;
		$sql                = 'SELECT status, COUNT(*) AS count, SUM(CASE WHEN status = %s THEN lead_value ELSE 0 END) AS won_value FROM %i WHERE 1 = 1';
		$params             = array( 'won', $this->leads_table );
		list($sql, $params) = $this->build_date_clause( $sql, $params, $date_from, $date_to );
		$sql               .= ' GROUP BY status';

		$rows = $wpdb->get_results( $wpdb->prepare( $sql, $params ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- dynamic $sql assembled from allowlisted fragments; values bound by prepare().

		$counts    = array(
			'new'       => 0,
			'contacted' => 0,
			'qualified' => 0,
			'won'       => 0,
			'lost'      => 0,
		);
		$won_value = 0;
		$total     = 0;
		foreach ( $rows as $row ) {
			if ( isset( $counts[ $row->status ] ) ) {
				$counts[ $row->status ] = (int) $row->count;
			}
			if ( $row->status === 'won' ) {
				$won_value = (float) $row->won_value;
			}
			$total += (int) $row->count;
		}

		$db          = RT_WA_Analytics_DB::instance();
		$wa_clicks   = $db->get_total_wa_clicks( $date_from, $date_to );
		$total_leads = $total;

		return array(
			'total_leads'        => $total_leads,
			'new_leads'          => $counts['new'],
			'contacted_leads'    => $counts['contacted'],
			'qualified_leads'    => $counts['qualified'],
			'won_leads'          => $counts['won'],
			'lost_leads'         => $counts['lost'],
			'won_value'          => $won_value,
			'click_to_lead_rate' => $wa_clicks > 0 ? round( ( $total_leads / $wa_clicks ) * 100, 2 ) : 0,
			'lead_to_won_rate'   => $total_leads > 0 ? round( ( $counts['won'] / $total_leads ) * 100, 2 ) : 0,
			'qualification_rate' => $total_leads > 0 ? round( ( $counts['qualified'] / $total_leads ) * 100, 2 ) : 0,
			'overall_rate'       => $wa_clicks > 0 ? round( ( $counts['won'] / $wa_clicks ) * 100, 2 ) : 0,
		);
	}

	public function get_conversion_funnel( $date_from = null, $date_to = null ) {
		$kpis      = $this->get_kpis( $date_from, $date_to );
		$db        = RT_WA_Analytics_DB::instance();
		$wa_clicks = $db->get_total_wa_clicks( $date_from, $date_to );

		$funnel = array(
			'wa_clicks' => (int) $wa_clicks,
			'leads'     => (int) $kpis['total_leads'],
			'qualified' => (int) $kpis['qualified_leads'],
			'won'       => (int) $kpis['won_leads'],
		);

		$funnel['click_to_lead']     = $funnel['wa_clicks'] > 0 ? round( ( $funnel['leads'] / $funnel['wa_clicks'] ) * 100, 2 ) : 0;
		$funnel['lead_to_qualified'] = $funnel['leads'] > 0 ? round( ( $funnel['qualified'] / $funnel['leads'] ) * 100, 2 ) : 0;
		$funnel['qualified_to_won']  = $funnel['qualified'] > 0 ? round( ( $funnel['won'] / $funnel['qualified'] ) * 100, 2 ) : 0;

		return $funnel;
	}

	public function get_campaign_report( $limit = 10, $offset = 0, $date_from = null, $date_to = null ) {
		global $wpdb;
		$limit  = max( 1, (int) $limit );
		$offset = max( 0, (int) $offset );

		$sql                = "SELECT CASE WHEN campaign IS NULL OR campaign = '' THEN 'Direct' ELSE campaign END AS campaign, COUNT(*) AS leads, SUM(CASE WHEN status = %s THEN 1 ELSE 0 END) AS won, ROUND(SUM(lead_value), 2) AS won_value FROM %i WHERE 1 = 1";
		$params             = array( 'won', $this->leads_table );
		list($sql, $params) = $this->build_date_clause( $sql, $params, $date_from, $date_to );
		$sql               .= ' GROUP BY campaign ORDER BY leads DESC LIMIT %d OFFSET %d';
		$params[]           = $limit;
		$params[]           = $offset;

		return $wpdb->get_results( $wpdb->prepare( $sql, $params ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- $sql assembled from allowlisted fragments; values bound by prepare().; volatile analytics custom table; caching intentionally omitted
	}

	public function get_landing_page_report( $limit = 10, $offset = 0, $date_from = null, $date_to = null ) {
		global $wpdb;
		$limit  = max( 1, (int) $limit );
		$offset = max( 0, (int) $offset );

		$sql                = "SELECT CASE WHEN landing_page IS NULL OR landing_page = '' THEN 'Direct' ELSE landing_page END AS landing_page, COUNT(*) AS leads, SUM(CASE WHEN status = %s THEN 1 ELSE 0 END) AS won, ROUND(SUM(lead_value), 2) AS won_value FROM %i WHERE 1 = 1";
		$params             = array( 'won', $this->leads_table );
		list($sql, $params) = $this->build_date_clause( $sql, $params, $date_from, $date_to );
		$sql               .= ' GROUP BY landing_page ORDER BY leads DESC LIMIT %d OFFSET %d';
		$params[]           = $limit;
		$params[]           = $offset;

		return $wpdb->get_results( $wpdb->prepare( $sql, $params ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- $sql assembled from allowlisted fragments; values bound by prepare().; volatile analytics custom table; caching intentionally omitted
	}

	public function get_campaign_report_count( $date_from = null, $date_to = null ) {
		global $wpdb;
		$sql                = 'SELECT COUNT(DISTINCT campaign) FROM %i WHERE 1 = 1';
		$params             = array( $this->leads_table );
		list($sql, $params) = $this->build_date_clause( $sql, $params, $date_from, $date_to );

		return (int) $wpdb->get_var( $wpdb->prepare( $sql, $params ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- dynamic $sql assembled from allowlisted fragments; values bound by prepare().
	}

	public function get_landing_page_report_count( $date_from = null, $date_to = null ) {
		global $wpdb;
		$sql                = 'SELECT COUNT(DISTINCT landing_page) FROM %i WHERE 1 = 1';
		$params             = array( $this->leads_table );
		list($sql, $params) = $this->build_date_clause( $sql, $params, $date_from, $date_to );

		return (int) $wpdb->get_var( $wpdb->prepare( $sql, $params ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- dynamic $sql assembled from allowlisted fragments; values bound by prepare().
	}

	public function get_kanban_columns( $date_from = null, $date_to = null, $per_column = 50 ) {
		global $wpdb;
		$statuses = array_keys( $this->get_statuses() );
		$columns  = array();

		foreach ( $statuses as $status ) {
			$sql                = 'SELECT * FROM %i WHERE status = %s';
			$params             = array( $this->leads_table, $status );
			list($sql, $params) = $this->build_date_clause( $sql, $params, $date_from, $date_to );
			$sql               .= ' ORDER BY updated_at DESC, id DESC LIMIT %d';
			$params[]           = max( 1, (int) $per_column );

			$columns[ $status ] = $wpdb->get_results( $wpdb->prepare( $sql, $params ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter -- dynamic $sql assembled from allowlisted fragments; values bound by prepare().
		}

		return $columns;
	}

	private function build_date_clause( $sql, $params, $date_from, $date_to ) {
		if ( $date_from && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date_from ) ) {
			$sql     .= ' AND created_at >= %s';
			$params[] = $date_from . ' 00:00:00';
		}
		if ( $date_to && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date_to ) ) {
			$sql     .= ' AND created_at <= %s';
			$params[] = $date_to . ' 23:59:59';
		}
		return array( $sql, $params );
	}

	/**
	 * Conservative auto-lead creation from a tracked WhatsApp click.
	 * Only runs when the setting is enabled and the click carries a phone number.
	 */
	public function maybe_create_lead_from_click( $event_id ) {
		global $wpdb;
		$settings = RT_WA_Analytics_Settings::instance();
		if ( $settings->get( 'lead_auto_create' ) !== 'yes' ) {
			return false;
		}

		$event_id = (int) $event_id;
		if ( $event_id <= 0 ) {
			return false;
		}

		$db    = RT_WA_Analytics_DB::instance();
		$event = $db->get_event( $event_id );
		if ( ! $event || $event->event_type !== 'whatsapp_click' || empty( $event->whatsapp_number ) ) {
			return false;
		}

		if ( ! empty( $event->visitor_uuid ) ) {
			$existing = $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
				$wpdb->prepare(
					'SELECT id FROM %i WHERE wa_phone_lookup = %s AND visitor_uuid = %s AND status != %s LIMIT 1',
					$this->leads_table,
					RT_WA_Analytics_Encryption::instance()->lookup_token( $this->reveal_value( $event->whatsapp_number ) ),
					$event->visitor_uuid,
					'lost'
				)
			); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching

			if ( $existing ) {
				return false;
			}
		}

		$visitor = ! empty( $event->visitor_uuid ) ? $db->get_visitor( $event->visitor_uuid ) : null;
		$session = ! empty( $event->session_id ) ? $db->get_session( $event->session_id ) : null;
		$utm     = rt_wa_parse_meta( $event->utm );

		$source   = ! empty( $utm['utm_source'] ) ? $utm['utm_source'] : '';
		$medium   = ! empty( $utm['utm_medium'] ) ? $utm['utm_medium'] : '';
		$campaign = ! empty( $utm['utm_campaign'] ) ? $utm['utm_campaign'] : '';
		$term     = ! empty( $utm['utm_term'] ) ? $utm['utm_term'] : '';
		$content  = ! empty( $utm['utm_content'] ) ? $utm['utm_content'] : '';

		if ( $source === '' && $session && ! empty( $session->source ) ) {
			$source = $session->source;
		}
		if ( $campaign === '' && $session && ! empty( $session->campaign ) ) {
			$campaign = $session->campaign;
		}
		if ( $source === '' && $visitor && ! empty( $visitor->first_source ) ) {
			$source = $visitor->first_source;
		}
		if ( $campaign === '' && $visitor && ! empty( $visitor->first_campaign ) ) {
			$campaign = $visitor->first_campaign;
		}

		$landing_page = $event->page_url;
		if ( $visitor && ! empty( $visitor->landing_page ) ) {
			$landing_page = $visitor->landing_page;
		}

		$raw_wa_phone    = $this->reveal_value( $event->whatsapp_number );
		$wa_phone_cipher = $this->encrypt_phone_value( $raw_wa_phone );

		$data = array(
			'visitor_uuid'    => $event->visitor_uuid,
			'session_id'      => $event->session_id,
			'event_id'        => $event_id,
			'wa_phone'        => $wa_phone_cipher,
			'wa_phone_lookup' => $wa_phone_cipher !== '' ? RT_WA_Analytics_Encryption::instance()->lookup_token( $raw_wa_phone ) : '',
			'status'          => $this->get_default_status(),
			'source'          => substr( $source, 0, 100 ),
			'medium'          => substr( $medium, 0, 100 ),
			'campaign'        => substr( $campaign, 0, 200 ),
			'term'            => substr( $term, 0, 200 ),
			'content'         => substr( $content, 0, 200 ),
			'landing_page'    => $landing_page,
			'lead_value'      => 0,
			'currency'        => strtoupper( (string) $settings->get( 'lead_currency', 'USD' ) ),
			'created_at'      => $event->timestamp,
		);

		$lead_id = $this->insert_lead( $data );
		if ( ! $lead_id ) {
			return false;
		}

		$this->log_status_change( $lead_id, $data['status'], '', $event->timestamp );

		return $lead_id;
	}

	/**
	 * Lead rows for CSV export.
	 */
	public function get_export_rows( $limit = 10000 ) {
		global $wpdb;
		return $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
			$wpdb->prepare(
				'SELECT id, name, phone, wa_phone, email, status, source, medium, campaign, term, content, landing_page, lead_value, currency, created_at, updated_at FROM %i ORDER BY created_at DESC LIMIT %d',
				$this->leads_table,
				(int) $limit
			)
		);
	}

	/**
	 * GDPR: match leads by email, name, phone or WhatsApp number.
	 * Phone fields are matched via their HMAC lookup tokens (exact, keyed);
	 * email and name fall back to a LIKE search.
	 */
	public function get_leads_by_identity( $email ) {
		global $wpdb;
		if ( empty( $email ) ) {
			return array();
		}
		$like  = '%' . $wpdb->esc_like( $email ) . '%';
		$token = RT_WA_Analytics_Encryption::instance()->lookup_token( $email );
		return $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
			$wpdb->prepare(
				'SELECT id, visitor_uuid, name, phone, wa_phone, email FROM %i WHERE email LIKE %s OR name LIKE %s OR phone_lookup = %s OR wa_phone_lookup = %s',
				$this->leads_table,
				$like,
				$like,
				$token,
				$token
			)
		);
	}

	public function delete_leads_by_uuid( $uuids ) {
		global $wpdb;
		if ( empty( $uuids ) ) {
			return 0;
		}
		$uuids = array_filter( array_map( 'sanitize_text_field', (array) $uuids ) );
		if ( empty( $uuids ) ) {
			return 0;
		}

		$placeholders = implode( ', ', array_fill( 0, count( $uuids ), '%s' ) );
        // phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- Dynamic fragments hold placeholders only (or allowlisted key); values bound by prepare().
		$ids = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
			$wpdb->prepare(
				"SELECT id FROM %i WHERE visitor_uuid IN ($placeholders)",
				array_merge( array( $this->leads_table ), $uuids )
			)
		); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        // phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber

		return $this->delete_lead_ids( $ids );
	}

	public function delete_leads_by_identity( $email ) {
		$ids = array();
		foreach ( $this->get_leads_by_identity( $email ) as $lead ) {
			$ids[] = $lead->id;
		}
		return $this->delete_lead_ids( $ids );
	}

	/**
	 * Delete leads and their status history in bulk.
	 */
	private function delete_lead_ids( $ids ) {
		global $wpdb;
		$ids = array_values( array_filter( array_map( 'intval', (array) $ids ) ) );
		if ( empty( $ids ) ) {
			return 0;
		}

		$placeholders = implode( ', ', array_fill( 0, count( $ids ), '%d' ) );
        // phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- Dynamic fragments hold placeholders only (or allowlisted key); values bound by prepare().
		$wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
			$wpdb->prepare(
				"DELETE FROM %i WHERE lead_id IN ($placeholders)",
				array_merge( array( $this->history_table ), $ids )
			)
		); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        // phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber

        // phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- Dynamic fragments hold placeholders only (or allowlisted key); values bound by prepare().
		return (int) $wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
			$wpdb->prepare(
				"DELETE FROM %i WHERE id IN ($placeholders)",
				array_merge( array( $this->leads_table ), $ids )
			)
		); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
        // phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
	}

	/**
	 * GDPR: export lead items for the privacy exporter.
	 */
	public function get_export_items( $email ) {
		$items = array();
		foreach ( $this->get_leads_by_identity( $email ) as $lead ) {
			$items[] = array(
				'group_id'    => 'zaaed-click2chat',
				'group_label' => __( 'Zaaed Click2Chat Data', 'zaaed-click2chat' ),
				'item_id'     => 'lead-' . $lead->id,
				'data'        => array(
					array(
						'name'  => __( 'Lead ID', 'zaaed-click2chat' ),
						'value' => $lead->id,
					),
					array(
						'name'  => __( 'Name', 'zaaed-click2chat' ),
						'value' => $lead->name,
					),
					array(
						'name'  => __( 'Phone', 'zaaed-click2chat' ),
						'value' => $this->reveal_value( $lead->phone ),
					),
					array(
						'name'  => __( 'WhatsApp Number', 'zaaed-click2chat' ),
						'value' => $this->reveal_value( $lead->wa_phone ),
					),
					array(
						'name'  => __( 'Email', 'zaaed-click2chat' ),
						'value' => $lead->email,
					),
				),
			);
		}
		return $items;
	}

	/**
	 * Retention cleanup for leads and their status history.
	 */
	public function cleanup_old_data( $retention_days = 365 ) {
		global $wpdb;
		$retention_days = max( 1, (int) $retention_days );
		$cutoff         = wp_date( 'Y-m-d H:i:s', time() - ( $retention_days * DAY_IN_SECONDS ) );

		$deleted = $wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
			$wpdb->prepare(
				'DELETE FROM %i WHERE changed_at < %s',
				$this->history_table,
				$cutoff
			)
		); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching

		$ids = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- volatile analytics custom table; caching intentionally omitted
			$wpdb->prepare(
				'SELECT id FROM %i WHERE COALESCE(updated_at, created_at) < %s',
				$this->leads_table,
				$cutoff
			)
		); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching

		$leads_deleted = $this->delete_lead_ids( $ids );

		return array(
			'history_deleted' => (int) $deleted,
			'leads_deleted'   => $leads_deleted,
		);
	}
}
