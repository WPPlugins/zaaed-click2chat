<?php
defined( 'ABSPATH' ) || exit;

final class RT_WA_Analytics_Main {

	private static $instance = null;

	public $db;
	public $admin;
	public $settings;
	public $tracker;
	public $tracking_ajax;
	public $leads_ajax;
	public $reports_ajax;
	public $rest_api;
	public $privacy;
	public $leads;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->init_hooks();
	}

	private function init_hooks() {
		add_action( 'init', array( $this, 'init_components' ), 0 );
	}

	public function init_components() {
		$this->db            = RT_WA_Analytics_DB::instance();
		$this->settings      = new RT_WA_Analytics_Settings();
		$this->leads         = RT_WA_Analytics_Leads::instance();
		$this->privacy       = new RT_WA_Analytics_Privacy();
		$this->tracker       = new RT_WA_Analytics_Tracker();
		$this->tracking_ajax = new RT_WA_Analytics_Tracking_Ajax();
		$this->leads_ajax    = new RT_WA_Analytics_Leads_Ajax();
		$this->reports_ajax  = new RT_WA_Analytics_Reports_Ajax();
		$this->rest_api      = new RT_WA_Analytics_REST_API();
		$this->admin         = new RT_WA_Analytics_Admin();
	}
}
