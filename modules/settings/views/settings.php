<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<div class="rt-wa-page active" id="rt-wa-page-settings">
	<div class="rt-wa-page-header">
		<h2 class="rt-wa-page-title"><?php esc_html_e( 'Zaaed Click2Chat Settings', 'zaaed-click2chat' ); ?></h2>
		<p class="rt-wa-page-subtitle"><?php esc_html_e( 'Configure WhatsApp intelligence, tracking, and security protocols.', 'zaaed-click2chat' ); ?></p>
	</div>

	<?php settings_errors( 'rt_wa_messages' ); ?>

	<div class="rt-wa-settings-layout">
		<div class="rt-wa-settings-nav">
			<a href="<?php echo esc_url( add_query_arg( 'tab', 'general' ) ); ?>" class="<?php echo esc_attr( $active_tab === 'general' ? 'active' : '' ); ?>">
				<span class="dashicons dashicons-admin-generic"></span>
				<?php esc_html_e( 'General', 'zaaed-click2chat' ); ?>
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'tab', 'integrations' ) ); ?>" class="<?php echo esc_attr( $active_tab === 'integrations' ? 'active' : '' ); ?>">
				<span class="dashicons dashicons-plugins-checked"></span>
				<?php esc_html_e( 'Integrations', 'zaaed-click2chat' ); ?>
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'tab', 'privacy' ) ); ?>" class="<?php echo esc_attr( $active_tab === 'privacy' ? 'active' : '' ); ?>">
				<span class="dashicons dashicons-shield"></span>
				<?php esc_html_e( 'Privacy & GDPR', 'zaaed-click2chat' ); ?>
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'tab', 'api' ) ); ?>" class="<?php echo esc_attr( $active_tab === 'api' ? 'active' : '' ); ?>">
				<span class="dashicons dashicons-editor-code"></span>
				<?php esc_html_e( 'API Keys', 'zaaed-click2chat' ); ?>
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'tab', 'advanced' ) ); ?>" class="<?php echo esc_attr( $active_tab === 'advanced' ? 'active' : '' ); ?>">
				<span class="dashicons dashicons-admin-tools"></span>
				<?php esc_html_e( 'Advanced', 'zaaed-click2chat' ); ?>
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'tab', 'about' ) ); ?>" class="<?php echo esc_attr( $active_tab === 'about' ? 'active' : '' ); ?>">
				<span class="dashicons dashicons-info-outline"></span>
				<?php esc_html_e( 'About', 'zaaed-click2chat' ); ?>
			</a>
		</div>

		<div>
			<form method="post" action="">
				<?php wp_nonce_field( 'rt_wa_settings' ); ?>

				<?php if ( $active_tab === 'general' ) : ?>
					<div class="rt-wa-setting-section">
						<h3 class="rt-wa-setting-header"><?php esc_html_e( 'Tracking Configuration', 'zaaed-click2chat' ); ?></h3>

						<div class="rt-wa-grid-2">
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Cookie Lifetime (days)', 'zaaed-click2chat' ); ?></label>
								<input type="number" name="rt_wa_cookie_lifetime" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'cookie_lifetime', '30' ) ); ?>" min="1" max="365">
							</div>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Session Timeout (minutes)', 'zaaed-click2chat' ); ?></label>
								<input type="number" name="rt_wa_session_timeout" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'session_timeout', '30' ) ); ?>" min="1" max="1440">
							</div>
						</div>

						<div class="rt-wa-form-group">
							<label><?php esc_html_e( 'Excluded Pages (one per line)', 'zaaed-click2chat' ); ?></label>
							<textarea name="rt_wa_excluded_pages" class="rt-wa-form-control" rows="3"><?php echo esc_textarea( $settings->get( 'excluded_pages', '' ) ); ?></textarea>
						</div>

						<div class="rt-wa-form-group" style="margin-top:16px;">
							<label><?php esc_html_e( 'WhatsApp Link Patterns (Optional)', 'zaaed-click2chat' ); ?></label>
							<textarea name="rt_wa_whatsapp_link_patterns" class="rt-wa-form-control" rows="3" placeholder="/go/whatsapp"><?php echo esc_textarea( $settings->get( 'whatsapp_link_patterns', '' ) ); ?></textarea>
							<p class="rt-wa-toggle-desc" style="margin:6px 0 0;font-size:13px;"><?php esc_html_e( 'If you use custom links that redirect users to WhatsApp, add each link on a separate line.', 'zaaed-click2chat' ); ?></p>
							<p class="rt-wa-toggle-desc" style="margin:4px 0 0;font-size:13px;"><?php esc_html_e( 'You can enter either a full URL or a URL path, for example:', 'zaaed-click2chat' ); ?></p>
							<p class="rt-wa-toggle-desc" style="margin:4px 0 0;font-size:13px;"><code>/contact</code> · <code>/chat</code> · <code>/go/whatsapp</code> · <code>/redirect/wa</code></p>
							<p class="rt-wa-toggle-desc" style="margin:4px 0 0;font-size:13px;"><?php esc_html_e( 'Any link whose href or URL path contains one of the patterns you specify will be automatically tracked as a WhatsApp click.', 'zaaed-click2chat' ); ?></p>
						</div>

						<div class="rt-wa-toggle-wrap">
							<div>
								<p class="rt-wa-toggle-text"><?php esc_html_e( 'Enable Signal Tracking', 'zaaed-click2chat' ); ?></p>
								<p class="rt-wa-toggle-desc"><?php esc_html_e( 'Collect visitor activity and WhatsApp conversation signals.', 'zaaed-click2chat' ); ?></p>
							</div>
							<label class="rt-wa-toggle">
								<input type="hidden" name="rt_wa_enable_tracking" value="no">
								<input type="checkbox" name="rt_wa_enable_tracking" value="yes" <?php checked( $settings->get( 'enable_tracking' ), 'yes' ); ?>>
								<span class="rt-wa-toggle-slider"></span>
							</label>
						</div>

						<div class="rt-wa-toggle-wrap" style="margin-top:12px;">
							<div>
								<p class="rt-wa-toggle-text"><?php esc_html_e( 'Ignore Logged-in Users', 'zaaed-click2chat' ); ?></p>
								<p class="rt-wa-toggle-desc"><?php esc_html_e( 'Do not track authenticated users.', 'zaaed-click2chat' ); ?></p>
							</div>
							<label class="rt-wa-toggle">
								<input type="hidden" name="rt_wa_ignore_logged_in" value="no">
								<input type="checkbox" name="rt_wa_ignore_logged_in" value="yes" <?php checked( $settings->get( 'ignore_logged_in' ), 'yes' ); ?>>
								<span class="rt-wa-toggle-slider"></span>
							</label>
						</div>

						<div class="rt-wa-toggle-wrap" style="margin-top:12px;">
							<div>
								<p class="rt-wa-toggle-text"><?php esc_html_e( 'Ignore Admin Users', 'zaaed-click2chat' ); ?></p>
								<p class="rt-wa-toggle-desc"><?php esc_html_e( 'Do not track administrators.', 'zaaed-click2chat' ); ?></p>
							</div>
							<label class="rt-wa-toggle">
								<input type="hidden" name="rt_wa_ignore_admin" value="no">
								<input type="checkbox" name="rt_wa_ignore_admin" value="yes" <?php checked( $settings->get( 'ignore_admin' ), 'yes' ); ?>>
								<span class="rt-wa-toggle-slider"></span>
							</label>
						</div>

						<div class="rt-wa-toggle-wrap" style="margin-top:12px;">
							<div>
								<p class="rt-wa-toggle-text"><?php esc_html_e( 'Debug Mode', 'zaaed-click2chat' ); ?></p>
								<p class="rt-wa-toggle-desc"><?php esc_html_e( 'Log tracking data to browser console.', 'zaaed-click2chat' ); ?></p>
							</div>
							<label class="rt-wa-toggle">
								<input type="hidden" name="rt_wa_debug_mode" value="no">
								<input type="checkbox" name="rt_wa_debug_mode" value="yes" <?php checked( $settings->get( 'debug_mode' ), 'yes' ); ?>>
								<span class="rt-wa-toggle-slider"></span>
							</label>
						</div>

						<div style="margin-top:24px;padding-top:24px;border-top:1px solid var(--rt-outline-variant);">
							<h4 style="margin:0 0 4px;font-size:15px;font-weight:600;"><?php esc_html_e( 'Lead Pipeline', 'zaaed-click2chat' ); ?></h4>
							<p style="margin:0 0 16px;font-size:13px;color:var(--rt-secondary);"><?php esc_html_e( 'Configure how lead signals are captured and valued.', 'zaaed-click2chat' ); ?></p>

							<div class="rt-wa-toggle-wrap">
								<div>
									<p class="rt-wa-toggle-text"><?php esc_html_e( 'Auto-create leads from conversation signals', 'zaaed-click2chat' ); ?></p>
									<p class="rt-wa-toggle-desc"><?php esc_html_e( 'Create a New lead automatically when a visitor clicks a WhatsApp number that contains a phone number.', 'zaaed-click2chat' ); ?></p>
								</div>
								<label class="rt-wa-toggle">
									<input type="hidden" name="rt_wa_lead_auto_create" value="no">
									<input type="checkbox" name="rt_wa_lead_auto_create" value="yes" <?php checked( $settings->get( 'lead_auto_create' ), 'yes' ); ?>>
									<span class="rt-wa-toggle-slider"></span>
								</label>
							</div>

							<div class="rt-wa-form-group" style="margin-top:16px;">
								<label><?php esc_html_e( 'Default Lead Currency', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_lead_currency" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'lead_currency', 'USD' ) ); ?>" maxlength="10" placeholder="USD">
							</div>
						</div>

						<div class="rt-wa-actions-bar">
							<button type="submit" name="save_settings" class="rt-wa-btn rt-wa-btn-primary"><?php esc_html_e( 'Save Changes', 'zaaed-click2chat' ); ?></button>
						</div>
					</div>

				<?php elseif ( $active_tab === 'integrations' ) : ?>
					<div class="rt-wa-setting-section">
						<h3 class="rt-wa-setting-header"><?php esc_html_e( 'Integrations', 'zaaed-click2chat' ); ?></h3>

						<div style="padding:16px;background:rgba(0,74,198,0.06);border-radius:12px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;">
							<div>
								<p class="rt-wa-toggle-text" style="margin:0;font-weight:600;"><?php esc_html_e( 'Auto Detect Tracking IDs', 'zaaed-click2chat' ); ?></p>
								<p class="rt-wa-toggle-desc" style="margin:4px 0 0;font-size:13px;"><?php esc_html_e( 'Scan your website for existing tracking scripts and auto-fill the fields below.', 'zaaed-click2chat' ); ?></p>
							</div>
							<button type="button" class="rt-wa-btn rt-wa-btn-primary rt-wa-auto-detect-btn">
								<span class="dashicons dashicons-search" style="font-size:16px;width:16px;height:16px;"></span>
								<?php esc_html_e( 'Auto Detect', 'zaaed-click2chat' ); ?>
							</button>
						</div>

						<div style="display:none;" class="rt-wa-auto-detect-results">
							<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
								<div class="rt-wa-auto-detect-loading" style="text-align:center;padding:24px;">
									<span class="dashicons dashicons-update" style="font-size:24px;width:24px;height:24px;color:var(--rt-primary);"></span>
									<p style="margin:12px 0 0;font-size:14px;color:var(--rt-secondary);"><?php esc_html_e( 'Scanning your website for tracking scripts...', 'zaaed-click2chat' ); ?></p>
								</div>
								<div class="rt-wa-auto-detect-summary" style="display:none;"></div>
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Meta (Facebook)', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-toggle-wrap" style="margin-bottom:16px;">
								<div>
									<p class="rt-wa-toggle-text"><?php esc_html_e( 'Enable Meta Pixel', 'zaaed-click2chat' ); ?></p>
								</div>
								<label class="rt-wa-toggle">
									<input type="hidden" name="rt_wa_integration_meta_enable" value="no">
									<input type="checkbox" name="rt_wa_integration_meta_enable" value="yes" <?php checked( $settings->get( 'integration_meta_enable' ), 'yes' ); ?>>
									<span class="rt-wa-toggle-slider"></span>
								</label>
							</div>
							<div class="rt-wa-grid-2">
								<div class="rt-wa-form-group">
									<label><?php esc_html_e( 'Pixel ID', 'zaaed-click2chat' ); ?></label>
									<input type="text" name="rt_wa_integration_meta_pixel_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_meta_pixel_id' ) ); ?>">
								</div>
								<div class="rt-wa-form-group">
									<label><?php esc_html_e( 'Event Name', 'zaaed-click2chat' ); ?></label>
									<input type="text" name="rt_wa_integration_meta_event_name" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_meta_event_name', 'Lead' ) ); ?>">
								</div>
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Google Analytics 4', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-toggle-wrap" style="margin-bottom:16px;">
								<div>
									<p class="rt-wa-toggle-text"><?php esc_html_e( 'Enable GA4', 'zaaed-click2chat' ); ?></p>
								</div>
								<label class="rt-wa-toggle">
									<input type="hidden" name="rt_wa_integration_ga4_enable" value="no">
									<input type="checkbox" name="rt_wa_integration_ga4_enable" value="yes" <?php checked( $settings->get( 'integration_ga4_enable' ), 'yes' ); ?>>
									<span class="rt-wa-toggle-slider"></span>
								</label>
							</div>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Measurement ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_ga4_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_ga4_id' ) ); ?>" placeholder="G-XXXXXXXXXX">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Google Tag Manager', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-toggle-wrap" style="margin-bottom:16px;">
								<div>
									<p class="rt-wa-toggle-text"><?php esc_html_e( 'Enable GTM', 'zaaed-click2chat' ); ?></p>
								</div>
								<label class="rt-wa-toggle">
									<input type="hidden" name="rt_wa_integration_gtm_enable" value="no">
									<input type="checkbox" name="rt_wa_integration_gtm_enable" value="yes" <?php checked( $settings->get( 'integration_gtm_enable' ), 'yes' ); ?>>
									<span class="rt-wa-toggle-slider"></span>
								</label>
							</div>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'GTM ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_gtm_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_gtm_id' ) ); ?>" placeholder="GTM-XXXXXXX">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'TikTok', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Pixel ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_tiktok_pixel_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_tiktok_pixel_id' ) ); ?>">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Snapchat', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Pixel ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_snapchat_pixel_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_snapchat_pixel_id' ) ); ?>">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Pinterest', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Tag ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_pinterest_tag_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_pinterest_tag_id' ) ); ?>">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Twitter/X', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Pixel ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_twitter_pixel_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_twitter_pixel_id' ) ); ?>">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'LinkedIn Insight Tag', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Partner ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_linkedin_insight_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_linkedin_insight_id' ) ); ?>" placeholder="1234567">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Google Ads', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Conversion ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_google_ads_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_google_ads_id' ) ); ?>" placeholder="AW-XXXXXXXXX">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Microsoft Clarity', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Project ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_clarity_project_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_clarity_project_id' ) ); ?>" placeholder="XXXXXXXX">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Microsoft UET (Bing)', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Tag ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_bing_uet_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_bing_uet_id' ) ); ?>" placeholder="UET-XXXXXXXX">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Reddit Pixel', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Pixel ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_reddit_pixel_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_reddit_pixel_id' ) ); ?>" placeholder="t2_XXXXXX">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Quora Pixel', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Pixel ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_quora_pixel_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_quora_pixel_id' ) ); ?>" placeholder="XXXXXXXXX">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Yandex Metrika', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Counter ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_yandex_metrika_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_yandex_metrika_id' ) ); ?>" placeholder="XXXXXXXXX">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'HubSpot', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Tracking ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_hubspot_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_hubspot_id' ) ); ?>" placeholder="XXXXXXX">
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 16px;font-size:16px;font-weight:600;"><?php esc_html_e( 'Hotjar', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-form-group">
								<label><?php esc_html_e( 'Site ID', 'zaaed-click2chat' ); ?></label>
								<input type="text" name="rt_wa_integration_hotjar_id" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'integration_hotjar_id' ) ); ?>" placeholder="XXXXXXX">
							</div>
						</div>

						<div class="rt-wa-actions-bar">
							<button type="submit" name="save_settings" class="rt-wa-btn rt-wa-btn-primary"><?php esc_html_e( 'Save Changes', 'zaaed-click2chat' ); ?></button>
						</div>
					</div>

				<?php elseif ( $active_tab === 'privacy' ) : ?>
					<div class="rt-wa-setting-section">
						<h3 class="rt-wa-setting-header"><?php esc_html_e( 'Privacy & GDPR', 'zaaed-click2chat' ); ?></h3>

						<div class="rt-wa-toggle-wrap" style="margin-bottom:12px;">
							<div>
								<p class="rt-wa-toggle-text"><?php esc_html_e( 'Enable Cookie Consent', 'zaaed-click2chat' ); ?></p>
								<p class="rt-wa-toggle-desc"><?php esc_html_e( 'Show cookie consent banner to visitors.', 'zaaed-click2chat' ); ?></p>
							</div>
							<label class="rt-wa-toggle">
								<input type="hidden" name="rt_wa_privacy_consent_enable" value="no">
								<input type="checkbox" name="rt_wa_privacy_consent_enable" value="yes" <?php checked( $settings->get( 'privacy_consent_enable' ), 'yes' ); ?>>
								<span class="rt-wa-toggle-slider"></span>
							</label>
						</div>

						<div class="rt-wa-toggle-wrap" style="margin-bottom:12px;">
							<div>
								<p class="rt-wa-toggle-text"><?php esc_html_e( 'GDPR Mode', 'zaaed-click2chat' ); ?></p>
								<p class="rt-wa-toggle-desc"><?php esc_html_e( 'Strict GDPR compliance with consent settings.', 'zaaed-click2chat' ); ?></p>
							</div>
							<label class="rt-wa-toggle">
								<input type="hidden" name="rt_wa_privacy_gdpr_mode" value="no">
								<input type="checkbox" name="rt_wa_privacy_gdpr_mode" value="yes" <?php checked( $settings->get( 'privacy_gdpr_mode' ), 'yes' ); ?>>
								<span class="rt-wa-toggle-slider"></span>
							</label>
						</div>

						<div class="rt-wa-toggle-wrap" style="margin-bottom:12px;">
							<div>
								<p class="rt-wa-toggle-text"><?php esc_html_e( 'Mask IP Addresses', 'zaaed-click2chat' ); ?></p>
								<p class="rt-wa-toggle-desc"><?php esc_html_e( 'Anonymize IPs before storage.', 'zaaed-click2chat' ); ?></p>
							</div>
							<label class="rt-wa-toggle">
								<input type="hidden" name="rt_wa_privacy_mask_ip" value="no">
								<input type="checkbox" name="rt_wa_privacy_mask_ip" value="yes" <?php checked( $settings->get( 'privacy_mask_ip' ), 'yes' ); ?>>
								<span class="rt-wa-toggle-slider"></span>
							</label>
						</div>

						<div class="rt-wa-form-group">
							<label><?php esc_html_e( 'Data Retention Period (days)', 'zaaed-click2chat' ); ?></label>
							<input type="number" name="rt_wa_privacy_retention_days" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'privacy_retention_days', '365' ) ); ?>" min="1" max="3650">
						</div>

						<div class="rt-wa-form-group">
							<label><?php esc_html_e( 'Privacy Policy Page URL', 'zaaed-click2chat' ); ?></label>
							<input type="text" name="rt_wa_privacy_policy_template" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'privacy_policy_template' ) ); ?>" placeholder="https://example.com/privacy-policy">
						</div>

						<div class="rt-wa-actions-bar">
							<button type="submit" name="save_settings" class="rt-wa-btn rt-wa-btn-primary"><?php esc_html_e( 'Save Changes', 'zaaed-click2chat' ); ?></button>
						</div>
					</div>

				<?php elseif ( $active_tab === 'api' ) : ?>
					<div class="rt-wa-setting-section">
						<h3 class="rt-wa-setting-header"><?php esc_html_e( 'API Keys', 'zaaed-click2chat' ); ?></h3>

						<?php
						$new_key_data = get_transient( 'rt_wa_new_api_key_' . get_current_user_id() );
						if ( $new_key_data ) :
							delete_transient( 'rt_wa_new_api_key_' . get_current_user_id() );
							?>
							<div class="rt-wa-new-api-key-box" id="rt-wa-new-api-key-box">
								<div style="display:flex;align-items:flex-start;gap:12px;">
									<span class="dashicons dashicons-yes" style="font-size:24px;width:24px;height:24px;color:var(--rt-success);margin-top:2px;"></span>
									<div style="flex:1;">
										<p style="font-weight:600;margin:0 0 4px;"><?php esc_html_e( 'API Key Generated', 'zaaed-click2chat' ); ?></p>
										<p style="font-size:13px;color:var(--rt-secondary);margin:0 0 12px;"><?php esc_html_e( 'Copy your API key now. For security, it will be hidden after copying.', 'zaaed-click2chat' ); ?></p>
										<div class="rt-wa-api-key-display">
											<input type="text" id="rt-wa-new-api-key" class="rt-wa-form-control" value="<?php echo esc_attr( $new_key_data['key'] ); ?>" readonly style="font-family:monospace;font-size:13px;width:100%;max-width:400px;direction:ltr;text-align:left;">
											<button type="button" class="rt-wa-btn rt-wa-btn-secondary rt-wa-toggle-key-btn">
												<span class="dashicons dashicons-hidden" style="font-size:14px;width:14px;height:14px;"></span>
												<?php esc_html_e( 'Hide', 'zaaed-click2chat' ); ?>
											</button>
											<button type="button" class="rt-wa-btn rt-wa-btn-primary rt-wa-copy-new-key" data-key="<?php echo esc_attr( $new_key_data['key'] ); ?>">
												<span class="dashicons dashicons-clipboard" style="font-size:16px;width:16px;height:16px;"></span>
												<?php esc_html_e( 'Copy', 'zaaed-click2chat' ); ?>
											</button>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<div class="rt-wa-form-group">
							<label><?php esc_html_e( 'Rate Limit (requests per minute)', 'zaaed-click2chat' ); ?></label>
							<input type="number" name="rt_wa_api_rate_limit" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'api_rate_limit', '60' ) ); ?>" min="1" max="1000">
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:24px;">
							<h4 style="margin:0 0 12px;font-size:15px;font-weight:600;"><?php esc_html_e( 'Generate New API Key', 'zaaed-click2chat' ); ?></h4>
							<div class="rt-wa-grid-2" style="margin-bottom:12px;">
								<div class="rt-wa-form-group" style="margin:0;">
									<label for="key_description"><?php esc_html_e( 'Description', 'zaaed-click2chat' ); ?> <span style="color:var(--rt-error);">*</span></label>
									<input type="text" name="key_description" id="key_description" class="rt-wa-form-control" placeholder="e.g., My App">
									<span id="key-description-error" class="rt-wa-field-error" style="display:none;color:var(--rt-error);font-size:12px;margin-top:4px;"><?php esc_html_e( 'Please enter a description for this API key.', 'zaaed-click2chat' ); ?></span>
								</div>
								<div class="rt-wa-form-group" style="margin:0;">
									<label for="key_permissions"><?php esc_html_e( 'Permissions', 'zaaed-click2chat' ); ?></label>
									<select name="key_permissions" id="key_permissions" class="rt-wa-form-control">
										<option value="read" selected><?php esc_html_e( 'Read Only', 'zaaed-click2chat' ); ?></option>
										<option value="write"><?php esc_html_e( 'Read & Write', 'zaaed-click2chat' ); ?></option>
									</select>
								</div>
							</div>
							<button type="submit" name="generate_api_key" id="generate-api-key-btn" class="rt-wa-btn rt-wa-btn-primary"><?php esc_html_e( 'Generate API Key', 'zaaed-click2chat' ); ?></button>
						</div>

						<h4 style="font-size:15px;font-weight:600;margin:0 0 12px;"><?php esc_html_e( 'Existing API Keys', 'zaaed-click2chat' ); ?></h4>
						<div style="display:flex;gap:8px;margin-bottom:16px;">
							<button type="button" id="delete-selected-keys-btn" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary" disabled style="color:var(--rt-error);border-color:rgba(186,26,26,0.3);">
								<span class="dashicons dashicons-trash" style="font-size:14px;width:14px;height:14px;"></span>
								<?php esc_html_e( 'Delete Selected', 'zaaed-click2chat' ); ?>
							</button>
							<button type="button" id="delete-revoked-keys-btn" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary">
								<span class="dashicons dashicons-cleaning" style="font-size:14px;width:14px;height:14px;"></span>
								<?php esc_html_e( 'Delete All Revoked APIs', 'zaaed-click2chat' ); ?>
							</button>
						</div>
						<table class="rt-wa-table">
							<thead>
								<tr>
									<th style="width:32px;">
										<input type="checkbox" id="rt-wa-select-all-keys" style="accent-color:var(--rt-primary);">
									</th>
									<th><?php esc_html_e( 'API Key', 'zaaed-click2chat' ); ?></th>
									<th><?php esc_html_e( 'Description', 'zaaed-click2chat' ); ?></th>
									<th><?php esc_html_e( 'Permissions', 'zaaed-click2chat' ); ?></th>
									<th><?php esc_html_e( 'Status', 'zaaed-click2chat' ); ?></th>
									<th><?php esc_html_e( 'Last Used', 'zaaed-click2chat' ); ?></th>
									<th style="text-align:right;"><?php esc_html_e( 'Actions', 'zaaed-click2chat' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php if ( empty( $api_keys ) ) : ?>
									<?php rt_wa_render_empty( 7, __( 'No API keys generated yet.', 'zaaed-click2chat' ) ); ?>
								<?php else : ?>
									<?php foreach ( $api_keys as $key ) : ?>
										<tr data-key-id="<?php echo esc_attr( $key->id ); ?>" data-key-status="<?php echo esc_attr( $key->status ); ?>">
											<td>
												<input type="checkbox" class="rt-wa-key-cb" value="<?php echo esc_attr( $key->id ); ?>" style="accent-color:var(--rt-primary);">
											</td>
											<td style="font-family:monospace;font-size:13px;">
												<code><?php echo esc_html( substr( $key->api_key, 0, 3 ) ) . '*****'; ?></code>
												<?php if ( ! RT_WA_Analytics_DB::instance()->is_hashed_key( $key->api_key ) ) : ?>
													<button type="button" class="rt-wa-copy-key-btn" data-key="<?php echo esc_attr( $key->api_key ); ?>" title="<?php esc_attr_e( 'Copy full key', 'zaaed-click2chat' ); ?>" style="background:none;border:none;cursor:pointer;color:var(--rt-secondary);padding:2px;vertical-align:middle;">
														<span class="dashicons dashicons-clipboard" style="font-size:12px;width:12px;height:12px;"></span>
													</button>
												<?php endif; ?>
											</td>
											<td><?php echo esc_html( $key->description ?: '—' ); ?></td>
											<td><?php echo esc_html( $key->permissions ); ?></td>
											<td>
												<span class="rt-wa-badge" style="background:<?php echo esc_attr( $key->status === 'active' ? 'rgba(16,185,129,0.1)' : 'rgba(186,26,26,0.1)' ); ?>;color:<?php echo esc_attr( $key->status === 'active' ? 'var(--rt-success)' : 'var(--rt-error)' ); ?>;">
													<?php echo esc_html( ucfirst( $key->status ) ); ?>
												</span>
											</td>
											<td style="font-size:13px;color:var(--rt-secondary);"><?php echo esc_html( $key->last_used ?: __( 'Never', 'zaaed-click2chat' ) ); ?></td>
											<td style="text-align:right;white-space:nowrap;">
												<?php if ( $key->status === 'active' ) : ?>
													<button type="button" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary rt-wa-revoke-key-btn" data-key-id="<?php echo esc_attr( $key->id ); ?>">
														<?php esc_html_e( 'Revoke', 'zaaed-click2chat' ); ?>
													</button>
												<?php else : ?>
													<button type="button" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary rt-wa-delete-single-key" data-key-id="<?php echo esc_attr( $key->id ); ?>" style="color:var(--rt-error);border-color:rgba(186,26,26,0.3);">
														<span class="dashicons dashicons-trash" style="font-size:12px;width:12px;height:12px;"></span>
														<?php esc_html_e( 'Delete', 'zaaed-click2chat' ); ?>
													</button>
												<?php endif; ?>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php endif; ?>
							</tbody>
						</table>

						<div class="rt-wa-actions-bar">
							<button type="submit" name="save_settings" class="rt-wa-btn rt-wa-btn-primary"><?php esc_html_e( 'Save Changes', 'zaaed-click2chat' ); ?></button>
						</div>
					</div>

				<?php elseif ( $active_tab === 'advanced' ) : ?>
					<div class="rt-wa-setting-section">
						<h3 class="rt-wa-setting-header"><?php esc_html_e( 'Advanced', 'zaaed-click2chat' ); ?></h3>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:16px;">
							<div style="display:flex;justify-content:space-between;align-items:center;">
								<div>
									<p class="rt-wa-toggle-text" style="margin:0;"><?php esc_html_e( 'Database Cleanup', 'zaaed-click2chat' ); ?></p>
									<p class="rt-wa-toggle-desc" style="margin:4px 0 0;"><?php esc_html_e( 'Remove old data based on retention period.', 'zaaed-click2chat' ); ?></p>
								</div>
								<button type="button" name="cleanup_database" class="rt-wa-btn rt-wa-btn-secondary rt-wa-confirm-action"
									data-confirm-title="<?php esc_attr_e( 'Database Cleanup', 'zaaed-click2chat' ); ?>"
									data-confirm-message="<?php esc_attr_e( 'Remove old data based on the retention period? This action cannot be undone.', 'zaaed-click2chat' ); ?>"
									data-confirm-text="<?php esc_attr_e( 'Clean Up', 'zaaed-click2chat' ); ?>"
									data-confirm-destructive="true">
									<?php esc_html_e( 'Clean Up', 'zaaed-click2chat' ); ?>
								</button>
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:16px;">
							<div style="display:flex;justify-content:space-between;align-items:center;">
								<div>
									<p class="rt-wa-toggle-text" style="margin:0;"><?php esc_html_e( 'Generate Demo Data', 'zaaed-click2chat' ); ?></p>
									<p class="rt-wa-toggle-desc" style="margin:4px 0 0;"><?php esc_html_e( 'Populate the plugin with sample visitors, sessions, events, and page views for testing.', 'zaaed-click2chat' ); ?></p>
								</div>
								<button type="button" name="generate_demo_data" class="rt-wa-btn rt-wa-btn-primary rt-wa-confirm-action"
									data-confirm-title="<?php esc_attr_e( 'Generate Demo Data', 'zaaed-click2chat' ); ?>"
									data-confirm-message="<?php esc_attr_e( 'Generate sample visitors, sessions, events, and page views for testing. Existing data will be preserved.', 'zaaed-click2chat' ); ?>"
									data-confirm-text="<?php esc_attr_e( 'Generate', 'zaaed-click2chat' ); ?>">
									<?php esc_html_e( 'Generate Demo Data', 'zaaed-click2chat' ); ?>
								</button>
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:16px;">
							<div style="display:flex;justify-content:space-between;align-items:center;">
								<div>
									<p class="rt-wa-toggle-text" style="margin:0;color:var(--rt-error);"><?php esc_html_e( 'Reset Plugin', 'zaaed-click2chat' ); ?></p>
									<p class="rt-wa-toggle-desc" style="margin:4px 0 0;"><?php esc_html_e( 'Delete all analytics data. This cannot be undone!', 'zaaed-click2chat' ); ?></p>
								</div>
								<button type="button" name="reset_plugin" class="rt-wa-btn rt-wa-btn-primary rt-wa-confirm-action" style="background:var(--rt-error);"
									data-confirm-title="<?php esc_attr_e( 'Reset Plugin', 'zaaed-click2chat' ); ?>"
									data-confirm-message="<?php esc_attr_e( 'Delete all analytics data including visitors, sessions, events, and page views. This action cannot be undone!', 'zaaed-click2chat' ); ?>"
									data-confirm-text="<?php esc_attr_e( 'Delete All', 'zaaed-click2chat' ); ?>"
									data-confirm-destructive="true">
									<?php esc_html_e( 'Reset Plugin', 'zaaed-click2chat' ); ?>
								</button>
							</div>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;">
							<h4 style="margin:0 0 12px;font-size:15px;font-weight:600;"><?php esc_html_e( 'System Information', 'zaaed-click2chat' ); ?></h4>
							<div style="font-size:13px;line-height:1.8;">
								<div><strong><?php esc_html_e( 'Plugin Version:', 'zaaed-click2chat' ); ?></strong> <?php echo esc_html( RT_WA_ANALYTICS_VERSION ); ?></div>
								<div><strong><?php esc_html_e( 'WordPress Version:', 'zaaed-click2chat' ); ?></strong> <?php echo esc_html( get_bloginfo( 'version' ) ); ?></div>
								<div><strong><?php esc_html_e( 'PHP Version:', 'zaaed-click2chat' ); ?></strong> <?php echo esc_html( PHP_VERSION ); ?></div>
								<div><strong><?php esc_html_e( 'Database Tables:', 'zaaed-click2chat' ); ?></strong> <?php esc_html_e( 'visitors, sessions, events, api_keys, page_views', 'zaaed-click2chat' ); ?></div>
								<div><strong><?php esc_html_e( 'Total Visitors:', 'zaaed-click2chat' ); ?></strong> <?php echo esc_html( number_format_i18n( $total_visitors ) ); ?></div>
								<div><strong><?php esc_html_e( 'Total Events:', 'zaaed-click2chat' ); ?></strong> <?php echo esc_html( number_format_i18n( $total_events ) ); ?></div>
							</div>
						</div>
					</div>

				<?php elseif ( $active_tab === 'about' ) : ?>
					<div class="rt-wa-setting-section">
						<h3 class="rt-wa-setting-header"><?php esc_html_e( 'About', 'zaaed-click2chat' ); ?></h3>

						<div style="padding:24px;background:var(--rt-surface-container-low);border-radius:12px;text-align:center;margin-bottom:16px;">
							<div style="width:64px;height:64px;margin:0 auto 12px;border-radius:14px;background:var(--rt-primary);display:flex;align-items:center;justify-content:center;">
								<img src="<?php echo esc_url( RT_WA_ANALYTICS_URL . 'assets/images/zaaed-menu-icon.png' ); ?>" alt="Zaaed" style="width:40px;height:40px;display:block;">
							</div>
							<h4 style="margin:0 0 4px;font-size:18px;font-weight:700;"><?php esc_html_e( 'Zaaed Click2Chat', 'zaaed-click2chat' ); ?></h4>
							<p style="margin:0;font-size:13px;color:var(--rt-secondary);"><?php esc_html_e( 'Click Tracking & Lead Pipeline', 'zaaed-click2chat' ); ?></p>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:16px;font-size:13px;line-height:1.8;">
							<p style="margin:0 0 12px;">
								<?php esc_html_e( 'Zaaed Click2Chat turns your website visitors into measurable WhatsApp conversations. It captures every visitor, WhatsApp click signal, and lead across your site and surfaces them in one clear analytics center.', 'zaaed-click2chat' ); ?>
							</p>
							<ul style="margin:0 0 12px;padding-left:20px;">
								<li><?php esc_html_e( 'Live visitor activity with device, location, and source attribution.', 'zaaed-click2chat' ); ?></li>
								<li><?php esc_html_e( 'Conversation signal tracking for every WhatsApp touchpoint.', 'zaaed-click2chat' ); ?></li>
								<li><?php esc_html_e( 'A full lead pipeline from first signal to won opportunity.', 'zaaed-click2chat' ); ?></li>
								<li><?php esc_html_e( 'Attribution insights across campaigns, sources, and entry pages.', 'zaaed-click2chat' ); ?></li>
								<li><?php esc_html_e( 'Privacy-first tracking with GDPR-ready tools.', 'zaaed-click2chat' ); ?></li>
							</ul>
							<p style="margin:0;"><?php esc_html_e( 'Built for Zaaed.com', 'zaaed-click2chat' ); ?></p>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;margin-bottom:16px;font-size:13px;line-height:1.8;">
							<h4 style="margin:0 0 8px;font-size:15px;font-weight:600;"><?php esc_html_e( 'Credits', 'zaaed-click2chat' ); ?></h4>
							<p style="margin:0;">&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <a href="https://Zaaed.com" target="_blank" rel="noopener" style="color:var(--rt-primary);text-decoration:none;">Zaaed.com</a></p>
							<p style="margin:8px 0 0;">
								<?php esc_html_e( 'Programming:', 'zaaed-click2chat' ); ?>
								<a href="https://rattb.com" target="_blank" rel="noopener" style="color:var(--rt-primary);text-decoration:none;">Hisham Mohamed</a>
							</p>
							<p style="margin:8px 0 0;font-size:12px;color:var(--rt-secondary);">
								<?php esc_html_e( 'Zaaed Click2Chat is licensed under the GNU General Public License v2 or later.', 'zaaed-click2chat' ); ?>
							</p>
						</div>

						<div style="padding:16px;background:var(--rt-surface-container-low);border-radius:12px;font-size:13px;line-height:1.8;">
							<h4 style="margin:0 0 8px;font-size:15px;font-weight:600;"><?php esc_html_e( 'Resources', 'zaaed-click2chat' ); ?></h4>
							<p style="margin:0;">
								<a href="https://zaaed.com/" target="_blank" rel="noopener" style="color:var(--rt-primary);text-decoration:none;"><?php esc_html_e( 'Visit Zaaed.com', 'zaaed-click2chat' ); ?></a>
							</p>
						</div>
					</div>
				<?php endif; ?>

				<input type="hidden" name="delete_api_key" value="">
				<input type="hidden" name="delete_key_id" value="">
			</form>
		</div>
	</div>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
