<?php
/**
 * Plugin Name: Zaaed Click2Chat
 * Plugin URI: https://zaaed.com/click2chat/
 * Description: WhatsApp click tracking & lead pipeline for WordPress. Track WhatsApp clicks, visitors, sessions, UTM campaigns, and manage leads with a built-in CRM.
 * Version: 1.7.4
 * Author: Zaaed
 * Author URI: https://zaaed.com/
 * Text Domain: zaaed-click2chat
 * Requires at least: 6.7
 * Requires PHP: 7.4
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @copyright 2026 Zaaed.com
 * @license   GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

/*
 * Backward-compatibility guard: refuse to load alongside the legacy
 * pre-rename build of this plugin (folder "RT-WA-Analytics", file
 * "rt-wa-analytics.php"). Both builds share the same data identifiers, so
 * running them side by side would double-track visitors and duplicate the
 * admin menu. The legacy build defines RT_WA_ANALYTICS_VERSION first
 * (plugin basenames sort before this one), so its presence here is a
 * reliable detection signal.
 */
if ( defined( 'RT_WA_ANALYTICS_VERSION' ) ) {
	add_action( 'admin_notices', 'rt_wa_legacy_conflict_notice' );
	return;
}

function rt_wa_legacy_conflict_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__( 'Zaaed Click2Chat was not loaded: the legacy “Zaaed WhatsApp Analytics” plugin is still active. Deactivate it — all data is shared and will remain intact.', 'zaaed-click2chat' )
	);
}

define( 'RT_WA_ANALYTICS_VERSION', '1.7.4' );
// DB schema unchanged by the rebrand; keeping 1.6.0 avoids re-running
// idempotent upgrade routines on existing installs.
define( 'RT_WA_ANALYTICS_DB_VERSION', '1.6.0' );
define( 'RT_WA_ANALYTICS_FILE', __FILE__ );
define( 'RT_WA_ANALYTICS_PATH', plugin_dir_path( __FILE__ ) );
define( 'RT_WA_ANALYTICS_URL', plugin_dir_url( __FILE__ ) );
define( 'RT_WA_ANALYTICS_BASENAME', plugin_basename( __FILE__ ) );

// Asset version used by all enqueued front-end/admin handles.
define( 'ZAAECL_VERSION', RT_WA_ANALYTICS_VERSION );

require_once RT_WA_ANALYTICS_PATH . 'core/class-encryption.php';
require_once RT_WA_ANALYTICS_PATH . 'core/trait-date-range.php';
require_once RT_WA_ANALYTICS_PATH . 'core/trait-ajax-helpers.php';
require_once RT_WA_ANALYTICS_PATH . 'core/class-install.php';
require_once RT_WA_ANALYTICS_PATH . 'core/class-db.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/leads/class-leads.php';
require_once RT_WA_ANALYTICS_PATH . 'core/class-main.php';
require_once RT_WA_ANALYTICS_PATH . 'core/class-admin.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/reports/class-reports-admin.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/leads/class-leads-admin.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/settings/class-settings-admin.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/settings/class-settings.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/tracking/class-tracker.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/tracking/class-tracking-ajax.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/leads/class-leads-ajax.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/reports/class-reports-ajax.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/tracking/class-rest-api.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/privacy/class-privacy.php';
require_once RT_WA_ANALYTICS_PATH . 'modules/demo/class-demo.php';

register_activation_hook( __FILE__, array( 'RT_WA_Analytics_Install', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'RT_WA_Analytics_Install', 'deactivate' ) );

function rt_wa_analytics() {
	return RT_WA_Analytics_Main::instance();
}

add_action( 'plugins_loaded', array( 'RT_WA_Analytics_Main', 'instance' ) );
add_action( 'plugins_loaded', array( 'RT_WA_Analytics_Install', 'maybe_upgrade' ) );

/**
 * Register the dedicated capability used to view/manage full lead contact
 * data. Granted to administrators once; kept idempotent.
 */
function rt_wa_register_capabilities() {
	if ( get_option( 'rt_wa_caps_registered' ) ) {
		return;
	}
	$role = get_role( 'administrator' );
	if ( $role ) {
		$role->add_cap( 'zaaed_manage_leads' );
	}
	update_option( 'rt_wa_caps_registered', 1 );
}
add_action( 'plugins_loaded', 'rt_wa_register_capabilities' );

/**
 * Safely parse stored UTM or navigation path data that may be JSON or serialized.
 */
function rt_wa_parse_meta( $data ) {
	if ( empty( $data ) || ! is_string( $data ) ) {
		return array();
	}
	$decoded = json_decode( $data, true );
	if ( is_array( $decoded ) ) {
		return $decoded;
	}
	// Legacy fallback for pre-JSON rows. Instantiate no classes: prevents PHP
	// object injection if a serialized payload is ever influenced by input.
	$unserialized = @unserialize( $data, array( 'allowed_classes' => false ) );
	return is_array( $unserialized ) ? $unserialized : array();
}

/**
 * Build a final UTM URL by appending UTM parameters to a base URL.
 * Existing query string parameters on the base URL are preserved.
 */
function rt_wa_build_utm_url( $base_url, $params = array() ) {
	if ( ! is_string( $base_url ) || trim( $base_url ) === '' ) {
		return '';
	}

	$base_url = trim( $base_url );
	$pairs    = array();

	if ( is_array( $params ) ) {
		foreach ( $params as $key => $value ) {
			if ( ! is_string( $value ) || trim( $value ) === '' ) {
				continue;
			}
			$pairs[ $key ] = trim( $value );
		}
	}

	if ( empty( $pairs ) ) {
		return $base_url;
	}

	$url = $base_url . ( strpos( $base_url, '?' ) === false ? '?' : '&' );
	foreach ( $pairs as $key => $value ) {
		$url .= rawurlencode( $key ) . '=' . rawurlencode( $value ) . '&';
	}

	return rtrim( $url, '&' );
}

function rt_wa_get_event_label( $type ) {
	switch ( $type ) {
		case 'whatsapp_click':
			return __( 'WA Signal', 'zaaed-click2chat' );
		case 'session_start':
			return __( 'Start', 'zaaed-click2chat' );
		case 'session_end':
			return __( 'End', 'zaaed-click2chat' );
		case 'page_view':
			return __( 'Page', 'zaaed-click2chat' );
		case 'visitor_created':
			return __( 'New Signal Visitor', 'zaaed-click2chat' );
		default:
			return ucfirst( str_replace( '_', ' ', $type ) );
	}
}

function rt_wa_truncate( $str, $len = 8 ) {
	if ( empty( $str ) ) {
		return '';
	}
	return substr( $str, 0, $len ) . '...';
}

function rt_wa_render_empty( $colspan, $message = '' ) {
	if ( empty( $message ) ) {
		$message = __( 'No data yet.', 'zaaed-click2chat' );
	}
	echo '<tr><td colspan="' . esc_attr( $colspan ) . '" style="text-align:center;padding:32px;color:var(--rt-secondary);">' . esc_html( $message ) . '</td></tr>';
}
