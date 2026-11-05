<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<div class="rt-wa-page active" id="rt-wa-page-utm-links">
	<div class="rt-wa-page-header">
		<h2 class="rt-wa-page-title"><?php esc_html_e( 'UTM Links', 'zaaed-click2chat' ); ?></h2>
		<p class="rt-wa-page-subtitle"><?php esc_html_e( 'Build trackable campaign links with UTM parameters so every WhatsApp signal can be attributed to the right source, medium, and campaign.', 'zaaed-click2chat' ); ?></p>
	</div>

	<div class="rt-wa-grid-2 rt-wa-utm-options">
		<div class="rt-wa-card rt-wa-utm-option" data-mode="manual">
			<div class="rt-wa-utm-option-icon"><span class="dashicons dashicons-admin-links"></span></div>
			<h3 class="rt-wa-utm-option-title"><?php esc_html_e( 'Manual UTM Link', 'zaaed-click2chat' ); ?></h3>
			<p class="rt-wa-utm-option-desc"><?php esc_html_e( 'Build a link by hand with full control over every UTM parameter. Ideal when you already know your exact values.', 'zaaed-click2chat' ); ?></p>
			<button type="button" class="rt-wa-btn rt-wa-btn-primary rt-wa-utm-option-btn" data-mode="manual"><?php esc_html_e( 'Open Builder', 'zaaed-click2chat' ); ?></button>
		</div>
		<div class="rt-wa-card rt-wa-utm-option" data-mode="auto">
			<div class="rt-wa-utm-option-icon"><span class="dashicons dashicons-megaphone"></span></div>
			<h3 class="rt-wa-utm-option-title"><?php esc_html_e( 'Automatic UTM Generator', 'zaaed-click2chat' ); ?></h3>
			<p class="rt-wa-utm-option-desc"><?php esc_html_e( 'Describe your campaign and let the generator apply a consistent naming convention automatically, then review before saving.', 'zaaed-click2chat' ); ?></p>
			<button type="button" class="rt-wa-btn rt-wa-btn-primary rt-wa-utm-option-btn" data-mode="auto"><?php esc_html_e( 'Open Generator', 'zaaed-click2chat' ); ?></button>
		</div>
	</div>

	<div class="rt-wa-card rt-wa-utm-panel" data-panel="manual" style="display:none;">
		<div class="rt-wa-card-header">
			<div>
				<h3 class="rt-wa-card-title"><?php esc_html_e( 'Manual UTM Builder', 'zaaed-click2chat' ); ?></h3>
				<p class="rt-wa-card-subtitle"><?php esc_html_e( 'Enter your destination and UTM values. The final URL updates live as you type.', 'zaaed-click2chat' ); ?></p>
			</div>
		</div>
		<div class="rt-wa-card-body">
			<div class="rt-wa-grid-2">
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'Link Name', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-utm-manual-name" class="rt-wa-form-control" maxlength="200" placeholder="<?php esc_attr_e( 'e.g. Facebook – Summer Sale', 'zaaed-click2chat' ); ?>">
				</div>
			</div>

			<div class="rt-wa-form-group" style="margin-top:16px;">
				<label><?php esc_html_e( 'Destination', 'zaaed-click2chat' ); ?></label>
				<div class="rt-wa-utm-linktype" role="tablist" aria-label="<?php esc_attr_e( 'Destination type', 'zaaed-click2chat' ); ?>">
					<button type="button" class="rt-wa-utm-linktype-btn active" data-linktype="url"><?php esc_html_e( 'Custom URL', 'zaaed-click2chat' ); ?></button>
					<button type="button" class="rt-wa-utm-linktype-btn" data-linktype="wa"><?php esc_html_e( 'WhatsApp Number', 'zaaed-click2chat' ); ?></button>
				</div>
				<div class="rt-wa-utm-fields rt-wa-utm-fields-url" style="margin-top:12px;">
					<input type="url" id="rt-wa-utm-manual-url" class="rt-wa-form-control" placeholder="https://zaaed.com/contact" maxlength="500">
				</div>
				<div class="rt-wa-utm-fields rt-wa-utm-fields-wa" style="display:none;margin-top:12px;">
					<div class="rt-wa-grid-2">
						<div class="rt-wa-form-group">
							<label><?php esc_html_e( 'WhatsApp Number', 'zaaed-click2chat' ); ?></label>
							<input type="text" id="rt-wa-utm-manual-wa-number" class="rt-wa-form-control" placeholder="15551234567" maxlength="50">
						</div>
						<div class="rt-wa-form-group">
							<label><?php esc_html_e( 'Prefill Message (optional)', 'zaaed-click2chat' ); ?></label>
							<input type="text" id="rt-wa-utm-manual-wa-text" class="rt-wa-form-control" maxlength="300">
						</div>
					</div>
					<p class="rt-wa-toggle-desc" style="margin:8px 0 0;"><?php esc_html_e( 'A wa.me link will be built from the number. UTM parameters are appended automatically.', 'zaaed-click2chat' ); ?></p>
				</div>
			</div>

			<div class="rt-wa-grid-2" style="margin-top:16px;">
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'UTM Source', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-utm-manual-source" class="rt-wa-form-control" placeholder="facebook" maxlength="150">
				</div>
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'UTM Medium', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-utm-manual-medium" class="rt-wa-form-control" placeholder="social" maxlength="150">
				</div>
			</div>
			<div class="rt-wa-grid-2" style="margin-top:16px;">
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'UTM Campaign', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-utm-manual-campaign" class="rt-wa-form-control" placeholder="summer-sale" maxlength="200">
				</div>
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'UTM Term (optional)', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-utm-manual-term" class="rt-wa-form-control" placeholder="retargeting" maxlength="150">
				</div>
			</div>
			<div class="rt-wa-form-group" style="margin-top:16px;">
				<label><?php esc_html_e( 'UTM Content (optional)', 'zaaed-click2chat' ); ?></label>
				<input type="text" id="rt-wa-utm-manual-content" class="rt-wa-form-control" placeholder="hero-banner" maxlength="200">
			</div>

			<div class="rt-wa-utm-preview">
				<label><?php esc_html_e( 'Generated URL preview', 'zaaed-click2chat' ); ?></label>
				<div class="rt-wa-utm-preview-row">
					<input type="text" id="rt-wa-utm-manual-preview" class="rt-wa-form-control" readonly>
					<button type="button" class="rt-wa-btn rt-wa-btn-secondary rt-wa-utm-copy-preview" disabled><?php esc_html_e( 'Copy', 'zaaed-click2chat' ); ?></button>
				</div>
			</div>

			<div class="rt-wa-actions-bar">
				<div class="rt-wa-utm-status" style="display:none;margin-right:auto;"></div>
				<button type="button" class="rt-wa-btn rt-wa-btn-primary rt-wa-utm-save" data-panel="manual"><?php esc_html_e( 'Save Link', 'zaaed-click2chat' ); ?></button>
			</div>
		</div>
	</div>

	<div class="rt-wa-card rt-wa-utm-panel" data-panel="auto" data-home-url="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:none;">
		<div class="rt-wa-card-header">
			<div>
				<h3 class="rt-wa-card-title"><?php esc_html_e( 'Automatic UTM Generator', 'zaaed-click2chat' ); ?></h3>
				<p class="rt-wa-card-subtitle"><?php esc_html_e( 'Pick a platform and describe the campaign. Values are normalized to a consistent lowercase-hyphen naming convention.', 'zaaed-click2chat' ); ?></p>
			</div>
		</div>
		<div class="rt-wa-card-body">
			<div class="rt-wa-grid-2">
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'Link Name (optional)', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-utm-auto-name" class="rt-wa-form-control" maxlength="200" placeholder="<?php esc_attr_e( 'Defaults to the campaign name', 'zaaed-click2chat' ); ?>">
				</div>
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'Platform', 'zaaed-click2chat' ); ?></label>
					<select id="rt-wa-utm-auto-platform" class="rt-wa-form-control">
						<option value="facebook"><?php esc_html_e( 'Facebook', 'zaaed-click2chat' ); ?></option>
						<option value="instagram"><?php esc_html_e( 'Instagram', 'zaaed-click2chat' ); ?></option>
						<option value="google"><?php esc_html_e( 'Google', 'zaaed-click2chat' ); ?></option>
						<option value="google-display"><?php esc_html_e( 'Google Display', 'zaaed-click2chat' ); ?></option>
						<option value="twitter"><?php esc_html_e( 'Twitter / X', 'zaaed-click2chat' ); ?></option>
						<option value="linkedin"><?php esc_html_e( 'LinkedIn', 'zaaed-click2chat' ); ?></option>
						<option value="tiktok"><?php esc_html_e( 'TikTok', 'zaaed-click2chat' ); ?></option>
						<option value="pinterest"><?php esc_html_e( 'Pinterest', 'zaaed-click2chat' ); ?></option>
						<option value="youtube"><?php esc_html_e( 'YouTube', 'zaaed-click2chat' ); ?></option>
						<option value="whatsapp"><?php esc_html_e( 'WhatsApp', 'zaaed-click2chat' ); ?></option>
						<option value="email"><?php esc_html_e( 'Email', 'zaaed-click2chat' ); ?></option>
						<option value="sms"><?php esc_html_e( 'SMS', 'zaaed-click2chat' ); ?></option>
						<option value="other"><?php esc_html_e( 'Other', 'zaaed-click2chat' ); ?></option>
					</select>
				</div>
			</div>
			<div class="rt-wa-form-group rt-wa-utm-auto-other" style="margin-top:16px;display:none;">
				<label><?php esc_html_e( 'Custom UTM Source', 'zaaed-click2chat' ); ?></label>
				<input type="text" id="rt-wa-utm-auto-source-custom" class="rt-wa-form-control" maxlength="150" placeholder="my-platform">
			</div>

			<div class="rt-wa-form-group" style="margin-top:16px;">
				<label><?php esc_html_e( 'Campaign Name', 'zaaed-click2chat' ); ?></label>
				<input type="text" id="rt-wa-utm-auto-campaign" class="rt-wa-form-control" maxlength="200" placeholder="<?php esc_attr_e( 'e.g. Black Friday 2026', 'zaaed-click2chat' ); ?>">
				<p class="rt-wa-toggle-desc" style="margin:6px 0 0;"><?php esc_html_e( 'Automatically converted to: black-friday-2026', 'zaaed-click2chat' ); ?></p>
			</div>

			<div class="rt-wa-form-group" style="margin-top:16px;">
				<label><?php esc_html_e( 'Destination', 'zaaed-click2chat' ); ?></label>
				<div class="rt-wa-utm-linktype" role="tablist" aria-label="<?php esc_attr_e( 'Destination type', 'zaaed-click2chat' ); ?>">
					<button type="button" class="rt-wa-utm-linktype-btn active" data-linktype="url"><?php esc_html_e( 'Custom URL', 'zaaed-click2chat' ); ?></button>
					<button type="button" class="rt-wa-utm-linktype-btn" data-linktype="wa"><?php esc_html_e( 'WhatsApp Number', 'zaaed-click2chat' ); ?></button>
				</div>
				<div class="rt-wa-utm-fields rt-wa-utm-fields-url" style="margin-top:12px;">
					<input type="url" id="rt-wa-utm-auto-url" class="rt-wa-form-control" placeholder="https://zaaed.com/contact" maxlength="500">
				</div>
				<div class="rt-wa-utm-fields rt-wa-utm-fields-wa" style="display:none;margin-top:12px;">
					<div class="rt-wa-grid-2">
						<div class="rt-wa-form-group">
							<label><?php esc_html_e( 'WhatsApp Number', 'zaaed-click2chat' ); ?></label>
							<input type="text" id="rt-wa-utm-auto-wa-number" class="rt-wa-form-control" placeholder="15551234567" maxlength="50">
						</div>
						<div class="rt-wa-form-group">
							<label><?php esc_html_e( 'Prefill Message (optional)', 'zaaed-click2chat' ); ?></label>
							<input type="text" id="rt-wa-utm-auto-wa-text" class="rt-wa-form-control" maxlength="300">
						</div>
					</div>
					<p class="rt-wa-toggle-desc" style="margin:8px 0 0;"><?php esc_html_e( 'A wa.me link will be built from the number. UTM parameters are appended automatically.', 'zaaed-click2chat' ); ?></p>
				</div>
			</div>

			<div class="rt-wa-grid-2" style="margin-top:16px;">
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'Medium', 'zaaed-click2chat' ); ?></label>
					<select id="rt-wa-utm-auto-medium" class="rt-wa-form-control">
						<option value="social"><?php esc_html_e( 'Social', 'zaaed-click2chat' ); ?></option>
						<option value="cpc"><?php esc_html_e( 'CPC (Paid)', 'zaaed-click2chat' ); ?></option>
						<option value="cpm"><?php esc_html_e( 'CPM', 'zaaed-click2chat' ); ?></option>
						<option value="email"><?php esc_html_e( 'Email', 'zaaed-click2chat' ); ?></option>
						<option value="sms"><?php esc_html_e( 'SMS', 'zaaed-click2chat' ); ?></option>
						<option value="organic"><?php esc_html_e( 'Organic', 'zaaed-click2chat' ); ?></option>
						<option value="referral"><?php esc_html_e( 'Referral', 'zaaed-click2chat' ); ?></option>
						<option value="push"><?php esc_html_e( 'Push', 'zaaed-click2chat' ); ?></option>
					</select>
				</div>
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'UTM Term (optional)', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-utm-auto-term" class="rt-wa-form-control" placeholder="retargeting" maxlength="150">
				</div>
			</div>
			<div class="rt-wa-form-group" style="margin-top:16px;">
				<label><?php esc_html_e( 'UTM Content (optional)', 'zaaed-click2chat' ); ?></label>
				<input type="text" id="rt-wa-utm-auto-content" class="rt-wa-form-control" placeholder="hero-banner" maxlength="200">
			</div>

			<div class="rt-wa-utm-preview">
				<label><?php esc_html_e( 'Generated URL preview', 'zaaed-click2chat' ); ?></label>
				<div class="rt-wa-utm-preview-row">
					<input type="text" id="rt-wa-utm-auto-preview" class="rt-wa-form-control" readonly>
					<button type="button" class="rt-wa-btn rt-wa-btn-secondary rt-wa-utm-copy-preview" disabled><?php esc_html_e( 'Copy', 'zaaed-click2chat' ); ?></button>
				</div>
			</div>

			<div class="rt-wa-actions-bar">
				<div class="rt-wa-utm-status" style="display:none;margin-right:auto;"></div>
				<button type="button" class="rt-wa-btn rt-wa-btn-secondary rt-wa-utm-generate" data-panel="auto"><?php esc_html_e( 'Generate Link', 'zaaed-click2chat' ); ?></button>
				<button type="button" class="rt-wa-btn rt-wa-btn-primary rt-wa-utm-save" data-panel="auto"><?php esc_html_e( 'Review & Save', 'zaaed-click2chat' ); ?></button>
			</div>
		</div>
	</div>

	<div class="rt-wa-card rt-wa-utm-saved">
		<div class="rt-wa-card-header">
			<div>
				<h3 class="rt-wa-card-title"><?php esc_html_e( 'Saved UTM Links', 'zaaed-click2chat' ); ?></h3>
				<p class="rt-wa-card-subtitle"><?php echo esc_html( sprintf( /* translators: %d: number of saved links. */ __( '%d saved links, newest first.', 'zaaed-click2chat' ), count( $utm_links ) ) ); ?></p>
			</div>
		</div>
		<div class="rt-wa-card-body">
			<?php if ( empty( $utm_links ) ) : ?>
				<div class="rt-wa-empty-state">
					<div class="rt-wa-empty-icon"><span class="dashicons dashicons-admin-links"></span></div>
					<h4><?php esc_html_e( 'No UTM links yet', 'zaaed-click2chat' ); ?></h4>
					<p><?php esc_html_e( 'Create your first trackable link above to start attributing WhatsApp signals to campaigns.', 'zaaed-click2chat' ); ?></p>
				</div>
			<?php else : ?>
				<div class="rt-wa-table-scroll">
					<table class="rt-wa-table rt-wa-utm-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Name', 'zaaed-click2chat' ); ?></th>
								<th><?php esc_html_e( 'Final URL', 'zaaed-click2chat' ); ?></th>
								<th><?php esc_html_e( 'UTM', 'zaaed-click2chat' ); ?></th>
								<th><?php esc_html_e( 'Created', 'zaaed-click2chat' ); ?></th>
								<th style="width:90px;"><?php esc_html_e( 'Actions', 'zaaed-click2chat' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $utm_links as $utm_link ) : ?>
								<tr class="rt-wa-utm-row" data-id="<?php echo esc_attr( (int) $utm_link->id ); ?>">
									<td>
										<strong style="font-weight:600;"><?php echo esc_html( $utm_link->name ); ?></strong>
									</td>
									<td>
										<div class="rt-wa-utm-url-cell">
											<a href="<?php echo esc_url( $utm_link->final_url ); ?>" target="_blank" rel="noopener noreferrer" class="rt-wa-utm-url-link"><?php echo esc_html( $utm_link->final_url ); ?></a>
											<button type="button" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary rt-wa-utm-copy" data-url="<?php echo esc_attr( $utm_link->final_url ); ?>"><?php esc_html_e( 'Copy', 'zaaed-click2chat' ); ?></button>
										</div>
									</td>
									<td>
										<div class="rt-wa-utm-badges">
											<?php if ( $utm_link->utm_source ) : ?>
												<span class="rt-wa-badge"><?php echo esc_html( $utm_link->utm_source ); ?></span>
											<?php endif; ?>
											<?php if ( $utm_link->utm_medium ) : ?>
												<span class="rt-wa-badge"><?php echo esc_html( $utm_link->utm_medium ); ?></span>
											<?php endif; ?>
											<?php if ( $utm_link->utm_campaign ) : ?>
												<span class="rt-wa-badge rt-wa-badge-accent"><?php echo esc_html( $utm_link->utm_campaign ); ?></span>
											<?php endif; ?>
											<?php if ( empty( $utm_link->utm_source ) && empty( $utm_link->utm_medium ) && empty( $utm_link->utm_campaign ) ) : ?>
												<span class="rt-wa-toggle-desc"><?php esc_html_e( 'No UTM parameters', 'zaaed-click2chat' ); ?></span>
											<?php endif; ?>
										</div>
									</td>
									<td><span class="rt-wa-toggle-desc"><?php echo esc_html( date_i18n( 'M j, Y', strtotime( $utm_link->created_at ) ) ); ?></span></td>
									<td>
										<button type="button" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-destructive rt-wa-utm-delete" data-id="<?php echo esc_attr( (int) $utm_link->id ); ?>" title="<?php esc_attr_e( 'Delete link', 'zaaed-click2chat' ); ?>">
											<span class="dashicons dashicons-trash" style="font-size:14px;width:14px;height:14px;"></span>
										</button>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="rt-wa-card rt-wa-utm-defaults">
		<div class="rt-wa-card-header">
			<div>
				<h3 class="rt-wa-card-title"><?php esc_html_e( 'UTM Attribution Defaults', 'zaaed-click2chat' ); ?></h3>
				<p class="rt-wa-card-subtitle"><?php esc_html_e( 'When a WhatsApp click arrives without any UTM parameters (not via a saved UTM link), attribute it to these default values instead of Direct.', 'zaaed-click2chat' ); ?></p>
			</div>
		</div>
		<div class="rt-wa-card-body">
			<div class="rt-wa-toggle-wrap">
				<div>
					<p class="rt-wa-toggle-text"><?php esc_html_e( 'Apply UTM defaults to untagged WhatsApp clicks', 'zaaed-click2chat' ); ?></p>
					<p class="rt-wa-toggle-desc"><?php esc_html_e( 'Fills in missing utm_source, utm_medium, utm_campaign, utm_term, and utm_content. Real UTM values always win.', 'zaaed-click2chat' ); ?></p>
				</div>
				<label class="rt-wa-toggle">
					<input type="checkbox" id="rt-wa-utm-defaults-enable" <?php checked( $settings->get( 'utm_default_enable' ), 'yes' ); ?>>
					<span class="rt-wa-toggle-slider"></span>
				</label>
			</div>

			<div class="rt-wa-grid-2" style="margin-top:16px;">
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'Default UTM Source', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-utm-defaults-source" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'utm_default_source' ) ); ?>" maxlength="150" placeholder="whatsapp">
				</div>
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'Default UTM Medium', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-utm-defaults-medium" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'utm_default_medium' ) ); ?>" maxlength="150" placeholder="social">
				</div>
			</div>
			<div class="rt-wa-grid-2" style="margin-top:16px;">
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'Default UTM Campaign', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-utm-defaults-campaign" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'utm_default_campaign' ) ); ?>" maxlength="200" placeholder="general">
				</div>
				<div class="rt-wa-form-group">
					<label><?php esc_html_e( 'Default UTM Term (optional)', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-utm-defaults-term" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'utm_default_term' ) ); ?>" maxlength="150" placeholder="warm">
				</div>
			</div>
			<div class="rt-wa-form-group" style="margin-top:16px;">
				<label><?php esc_html_e( 'Default UTM Content (optional)', 'zaaed-click2chat' ); ?></label>
				<input type="text" id="rt-wa-utm-defaults-content" class="rt-wa-form-control" value="<?php echo esc_attr( $settings->get( 'utm_default_content' ) ); ?>" maxlength="200" placeholder="whatsapp-button">
			</div>

			<div class="rt-wa-actions-bar">
				<div class="rt-wa-utm-status rt-wa-utm-defaults-status" style="display:none;margin-right:auto;"></div>
				<button type="button" class="rt-wa-btn rt-wa-btn-primary rt-wa-utm-defaults-save"><?php esc_html_e( 'Save Defaults', 'zaaed-click2chat' ); ?></button>
			</div>
		</div>
	</div>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
