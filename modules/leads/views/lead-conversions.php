<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<div class="rt-wa-page active" id="rt-wa-page-conversions">
	<div class="rt-wa-page-header">
		<h2 class="rt-wa-page-title"><?php esc_html_e( 'Conversion Outcomes', 'zaaed-click2chat' ); ?></h2>
		<p class="rt-wa-page-subtitle"><?php esc_html_e( 'See how conversation signals become qualified leads and won opportunities.', 'zaaed-click2chat' ); ?></p>
	</div>

	<div class="rt-wa-kpi-grid">
		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(0,74,198,0.08);color:var(--rt-primary);">
					<span class="dashicons dashicons-marker"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'WA Signals', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $funnel['wa_clicks'] ) ); ?></h3>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(0,74,198,0.08);color:var(--rt-primary);">
					<span class="dashicons dashicons-megaphone"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Lead Signals', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $funnel['leads'] ) ); ?></h3>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(139,92,246,0.1);color:#8b5cf6;">
					<span class="dashicons dashicons-filter"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Qualified Leads', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $funnel['qualified'] ) ); ?></h3>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(16,185,129,0.1);color:var(--rt-success);">
					<span class="dashicons dashicons-yes-alt"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Won Opportunities', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $funnel['won'] ) ); ?></h3>
		</div>
	</div>

	<div class="rt-wa-card" style="margin-top:8px;">
		<div class="rt-wa-card-header">
			<h4 class="rt-wa-card-title"><?php esc_html_e( 'Signal → Won Funnel', 'zaaed-click2chat' ); ?></h4>
		</div>
		<div class="rt-wa-funnel" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;padding:16px;">
			<div class="rt-wa-funnel-stage" style="flex:1;min-width:140px;text-align:center;">
				<p style="margin:0 0 4px;font-size:12px;color:var(--rt-secondary);text-transform:uppercase;letter-spacing:0.05em;"><?php esc_html_e( 'WA Signals', 'zaaed-click2chat' ); ?></p>
				<h3 style="margin:0;font-size:28px;"><?php echo esc_html( number_format_i18n( $funnel['wa_clicks'] ) ); ?></h3>
			</div>
			<span class="dashicons dashicons-arrow-right-alt2" style="font-size:20px;color:var(--rt-secondary);"></span>
			<div class="rt-wa-funnel-stage" style="flex:1;min-width:140px;text-align:center;">
				<p style="margin:0 0 4px;font-size:12px;color:var(--rt-secondary);text-transform:uppercase;letter-spacing:0.05em;"><?php esc_html_e( 'Leads', 'zaaed-click2chat' ); ?></p>
				<h3 style="margin:0;font-size:28px;"><?php echo esc_html( number_format_i18n( $funnel['leads'] ) ); ?></h3>
				<p style="margin:4px 0 0;font-size:12px;color:var(--rt-primary);font-weight:700;"><?php echo esc_html( $funnel['click_to_lead'] ); ?>%</p>
			</div>
			<span class="dashicons dashicons-arrow-right-alt2" style="font-size:20px;color:var(--rt-secondary);"></span>
			<div class="rt-wa-funnel-stage" style="flex:1;min-width:140px;text-align:center;">
				<p style="margin:0 0 4px;font-size:12px;color:var(--rt-secondary);text-transform:uppercase;letter-spacing:0.05em;"><?php esc_html_e( 'Qualified', 'zaaed-click2chat' ); ?></p>
				<h3 style="margin:0;font-size:28px;"><?php echo esc_html( number_format_i18n( $funnel['qualified'] ) ); ?></h3>
				<p style="margin:4px 0 0;font-size:12px;color:var(--rt-primary);font-weight:700;"><?php echo esc_html( $funnel['lead_to_qualified'] ); ?>%</p>
			</div>
			<span class="dashicons dashicons-arrow-right-alt2" style="font-size:20px;color:var(--rt-secondary);"></span>
			<div class="rt-wa-funnel-stage" style="flex:1;min-width:140px;text-align:center;">
				<p style="margin:0 0 4px;font-size:12px;color:var(--rt-secondary);text-transform:uppercase;letter-spacing:0.05em;"><?php esc_html_e( 'Won', 'zaaed-click2chat' ); ?></p>
				<h3 style="margin:0;font-size:28px;"><?php echo esc_html( number_format_i18n( $funnel['won'] ) ); ?></h3>
				<p style="margin:4px 0 0;font-size:12px;color:var(--rt-success);font-weight:700;"><?php echo esc_html( $funnel['qualified_to_won'] ); ?>%</p>
			</div>
		</div>
		<div style="padding:0 16px 16px;display:flex;gap:24px;flex-wrap:wrap;font-size:13px;color:var(--rt-secondary);">
			<span><strong style="color:var(--rt-primary);"><?php echo esc_html( $kpis['click_to_lead_rate'] ); ?>%</strong> <?php esc_html_e( 'Signal → Lead', 'zaaed-click2chat' ); ?></span>
			<span><strong style="color:var(--rt-primary);"><?php echo esc_html( $kpis['lead_to_won_rate'] ); ?>%</strong> <?php esc_html_e( 'Lead → Won', 'zaaed-click2chat' ); ?></span>
			<span><strong style="color:var(--rt-primary);"><?php echo esc_html( $kpis['qualification_rate'] ); ?>%</strong> <?php esc_html_e( 'Qualification Rate', 'zaaed-click2chat' ); ?></span>
			<span><strong style="color:var(--rt-success);"><?php echo esc_html( $kpis['overall_rate'] ); ?>%</strong> <?php esc_html_e( 'Overall Signal → Won', 'zaaed-click2chat' ); ?></span>
			<span><strong style="color:var(--rt-success);"><?php echo esc_html( number_format_i18n( $kpis['won_value'], 2 ) . ' ' . $lead_currency ); ?></strong> <?php esc_html_e( 'Won Value', 'zaaed-click2chat' ); ?></span>
		</div>
	</div>

	<div class="rt-wa-grid-2" style="gap:32px;margin-top:32px;">
		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Lead Signals by Campaign', 'zaaed-click2chat' ); ?></h4>
			</div>
			<table class="rt-wa-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Campaign', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Leads', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Won', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Won Value', 'zaaed-click2chat' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $campaign_report ) ) : ?>
						<?php rt_wa_render_empty( 4, __( 'No campaign signals yet.', 'zaaed-click2chat' ) ); ?>
					<?php else : ?>
						<?php foreach ( $campaign_report as $campaign ) : ?>
							<tr>
								<td style="font-weight:500;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo esc_html( $campaign->campaign ); ?></td>
								<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $campaign->leads ) ); ?></td>
								<td style="text-align:right;color:var(--rt-success);font-weight:700;"><?php echo esc_html( number_format_i18n( $campaign->won ) ); ?></td>
								<td style="text-align:right;font-weight:700;"><?php echo esc_html( number_format_i18n( (float) $campaign->won_value, 2 ) . ' ' . $lead_currency ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
			<?php if ( $campaign_pages > 1 ) : ?>
				<div class="rt-wa-pagination" style="padding:12px 16px;border-top:1px solid var(--rt-outline-variant);">
					<?php
					$total_pages = $campaign_pages;
					include RT_WA_ANALYTICS_PATH . 'modules/shared/views/parts/table-pagination.php';
					?>
				</div>
			<?php endif; ?>
		</div>

		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Lead Signals by Entry Page', 'zaaed-click2chat' ); ?></h4>
			</div>
			<table class="rt-wa-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Signal Entry Page', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Leads', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Won', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Won Value', 'zaaed-click2chat' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $landing_report ) ) : ?>
						<?php rt_wa_render_empty( 4, __( 'No entry page signals yet.', 'zaaed-click2chat' ) ); ?>
					<?php else : ?>
						<?php foreach ( $landing_report as $landing ) : ?>
							<tr>
								<td style="max-width:240px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo esc_html( $landing->landing_page ); ?></td>
								<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $landing->leads ) ); ?></td>
								<td style="text-align:right;color:var(--rt-success);font-weight:700;"><?php echo esc_html( number_format_i18n( $landing->won ) ); ?></td>
								<td style="text-align:right;font-weight:700;"><?php echo esc_html( number_format_i18n( (float) $landing->won_value, 2 ) . ' ' . $lead_currency ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
			<?php if ( $landing_pages > 1 ) : ?>
				<div class="rt-wa-pagination" style="padding:12px 16px;border-top:1px solid var(--rt-outline-variant);">
					<?php
					$total_pages = $landing_pages;
					include RT_WA_ANALYTICS_PATH . 'modules/shared/views/parts/table-pagination.php';
					?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
