<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<div class="rt-wa-page active" id="rt-wa-page-analytics">
	<div class="rt-wa-page-header">
		<h2 class="rt-wa-page-title"><?php esc_html_e( 'Attribution Insights', 'zaaed-click2chat' ); ?></h2>
		<p class="rt-wa-page-subtitle"><?php esc_html_e( 'Cross-tabulate your sources, campaigns, and entry pages to see exactly where WhatsApp conversation signals originate.', 'zaaed-click2chat' ); ?></p>
	</div>

	<div class="rt-wa-kpi-grid">
		<div class="rt-wa-kpi-card">
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Signal Visitors', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $total_visitors ) ); ?></h3>
		</div>
		<div class="rt-wa-kpi-card">
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Active Conversations', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $total_sessions ) ); ?></h3>
		</div>
		<div class="rt-wa-kpi-card">
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'WA Signals', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $total_wa_clicks ) ); ?></h3>
		</div>
		<div class="rt-wa-kpi-card">
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Signal → Lead Rate', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( $conversion_rate ); ?>%</h3>
		</div>
	</div>

	<div style="margin-bottom:32px;">
		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<div>
					<h4 class="rt-wa-card-title"><?php esc_html_e( 'Visitor Flow & Conversation Signals', 'zaaed-click2chat' ); ?></h4>
					<p class="rt-wa-card-subtitle"><?php echo esc_html( $this->date_label ); ?></p>
				</div>
				<div class="rt-wa-chart-toggles" role="group" aria-label="<?php esc_attr_e( 'Chart data', 'zaaed-click2chat' ); ?>" data-chart-target="rt-wa-analytics-traffic-chart">
					<button type="button" class="rt-wa-chart-toggle" data-chart-toggle="traffic"><?php esc_html_e( 'Visitor Flow', 'zaaed-click2chat' ); ?></button>
					<button type="button" class="rt-wa-chart-toggle" data-chart-toggle="wa"><?php esc_html_e( 'WA Signals', 'zaaed-click2chat' ); ?></button>
					<button type="button" class="rt-wa-chart-toggle active" data-chart-toggle="both"><?php esc_html_e( 'Both', 'zaaed-click2chat' ); ?></button>
				</div>
			</div>
			<div class="rt-wa-card-body">
				<div class="rt-wa-chart-container">
					<canvas id="rt-wa-analytics-traffic-chart"
						data-labels='<?php echo esc_attr( wp_json_encode( $traffic_chart_dates ) ); ?>'
						data-values='<?php echo esc_attr( wp_json_encode( $traffic_chart_values ) ); ?>'
						data-wa-values='<?php echo esc_attr( wp_json_encode( $wa_chart_values ) ); ?>'></canvas>
				</div>
			</div>
		</div>
	</div>

	<div class="rt-wa-grid-2" style="margin-bottom:32px;">
		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Source Attribution', 'zaaed-click2chat' ); ?></h4>
			</div>
			<table class="rt-wa-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Source', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Visitors', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Signals', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Signal Rate', 'zaaed-click2chat' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $sources_report ) ) : ?>
						<?php rt_wa_render_empty( 4, __( 'No source data yet.', 'zaaed-click2chat' ) ); ?>
					<?php else : ?>
						<?php foreach ( $sources_report as $source ) : ?>
							<tr>
								<td style="font-weight:500;"><?php echo esc_html( ucfirst( $source->source ) ); ?></td>
								<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $source->visitors ) ); ?></td>
								<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $source->clicks ) ); ?></td>
								<td style="text-align:right;font-weight:700;"><?php echo esc_html( $source->conversion ); ?>%</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Campaign Attribution', 'zaaed-click2chat' ); ?></h4>
			</div>
			<table class="rt-wa-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Campaign', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Visitors', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Signals', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Signal Rate', 'zaaed-click2chat' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $campaign_report ) ) : ?>
						<?php rt_wa_render_empty( 4, __( 'No campaign signals yet.', 'zaaed-click2chat' ) ); ?>
					<?php else : ?>
						<?php foreach ( $campaign_report as $campaign ) : ?>
							<tr>
								<td style="font-weight:500;"><?php echo esc_html( $campaign->campaign ); ?></td>
								<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $campaign->visitors ) ); ?></td>
								<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $campaign->clicks ) ); ?></td>
								<td style="text-align:right;font-weight:700;"><?php echo esc_html( $campaign->conversion ); ?>%</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>

	<div class="rt-wa-grid-2" style="margin-bottom:32px;">
		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Signal Entry Pages', 'zaaed-click2chat' ); ?></h4>
			</div>
			<table class="rt-wa-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Entry Page', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Visitors', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'WA Signals', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Signal Rate', 'zaaed-click2chat' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $landing_pages_report ) ) : ?>
						<?php rt_wa_render_empty( 4, __( 'No entry page data yet.', 'zaaed-click2chat' ) ); ?>
					<?php else : ?>
						<?php foreach ( $landing_pages_report as $landing_row ) : ?>
							<tr>
								<td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo esc_html( $landing_row->page ); ?></td>
								<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $landing_row->visitors ) ); ?></td>
								<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $landing_row->wa_clicks ) ); ?></td>
								<td style="text-align:right;font-weight:700;"><?php echo esc_html( $landing_row->rate ); ?>%</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Device Report', 'zaaed-click2chat' ); ?></h4>
			</div>
			<div class="rt-wa-card-body">
				<?php if ( empty( $device_report ) ) : ?>
					<p style="color:var(--rt-secondary);text-align:center;padding:24px;"><?php esc_html_e( 'No device data yet.', 'zaaed-click2chat' ); ?></p>
				<?php else : ?>
					<?php foreach ( $device_report as $device ) : ?>
						<div class="rt-wa-legend-item">
							<span><span class="rt-wa-legend-dot" style="background:var(--rt-primary);"></span> <?php echo esc_html( $device->device ); ?></span>
							<span style="font-weight:600;"><?php echo esc_html( number_format_i18n( $device->count ) ); ?></span>
						</div>
						<div class="rt-wa-progress-bar" style="margin-bottom:12px;">
							<?php $pct = $total_visitors > 0 ? round( ( $device->count / $total_visitors ) * 100 ) : 0; ?>
							<div class="rt-wa-progress-fill" style="width:<?php echo esc_attr( $pct ); ?>%;background:var(--rt-primary);"></div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="rt-wa-grid-3" style="margin-bottom:32px;">
		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Browser Report', 'zaaed-click2chat' ); ?></h4>
			</div>
			<div class="rt-wa-card-body">
				<?php if ( empty( $browser_report ) ) : ?>
					<p style="color:var(--rt-secondary);text-align:center;padding:24px;"><?php esc_html_e( 'No browser data yet.', 'zaaed-click2chat' ); ?></p>
				<?php else : ?>
					<?php foreach ( $browser_report as $browser ) : ?>
						<div class="rt-wa-legend-item">
							<span><span class="rt-wa-legend-dot" style="background:var(--rt-primary-container);"></span> <?php echo esc_html( $browser->browser ); ?></span>
							<span style="font-weight:600;"><?php echo esc_html( number_format_i18n( $browser->count ) ); ?></span>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>

		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Operating System', 'zaaed-click2chat' ); ?></h4>
			</div>
			<div class="rt-wa-card-body">
				<?php if ( empty( $os_report ) ) : ?>
					<p style="color:var(--rt-secondary);text-align:center;padding:24px;"><?php esc_html_e( 'No OS data yet.', 'zaaed-click2chat' ); ?></p>
				<?php else : ?>
					<?php foreach ( $os_report as $os ) : ?>
						<div class="rt-wa-legend-item">
							<span><span class="rt-wa-legend-dot" style="background:var(--rt-tertiary);"></span> <?php echo esc_html( $os->os ); ?></span>
							<span style="font-weight:600;"><?php echo esc_html( number_format_i18n( $os->count ) ); ?></span>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>

		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Signal Funnel', 'zaaed-click2chat' ); ?></h4>
			</div>
			<div class="rt-wa-card-body">
				<div style="text-align:center;padding:8px 0;">
					<div style="padding:12px;background:var(--rt-surface-container-low);border-radius:8px;margin-bottom:4px;">
						<strong style="font-size:18px;"><?php echo esc_html( number_format_i18n( $funnel_data['visitors'] ) ); ?></strong>
						<div style="font-size:11px;color:var(--rt-secondary);"><?php esc_html_e( 'Signal Visitors', 'zaaed-click2chat' ); ?></div>
					</div>
					<span class="dashicons dashicons-arrow-down-alt" style="color:var(--rt-secondary);font-size:20px;width:20px;height:20px;"></span>
					<div style="padding:12px;background:var(--rt-surface-container-low);border-radius:8px;margin-bottom:4px;">
						<strong style="font-size:18px;"><?php echo esc_html( number_format_i18n( $funnel_data['sessions'] ) ); ?></strong>
						<div style="font-size:11px;color:var(--rt-secondary);"><?php esc_html_e( 'Conversations', 'zaaed-click2chat' ); ?></div>
					</div>
					<span class="dashicons dashicons-arrow-down-alt" style="color:var(--rt-secondary);font-size:20px;width:20px;height:20px;"></span>
					<div style="padding:12px;background:var(--rt-surface-container-low);border-radius:8px;margin-bottom:4px;">
						<strong style="font-size:18px;"><?php echo esc_html( number_format_i18n( $funnel_data['page_views'] ) ); ?></strong>
						<div style="font-size:11px;color:var(--rt-secondary);"><?php esc_html_e( 'Page Views', 'zaaed-click2chat' ); ?></div>
					</div>
					<span class="dashicons dashicons-arrow-down-alt" style="color:var(--rt-secondary);font-size:20px;width:20px;height:20px;"></span>
					<div style="padding:12px;background:var(--rt-primary);border-radius:8px;color:white;">
						<strong style="font-size:18px;"><?php echo esc_html( number_format_i18n( $funnel_data['wa_clicks'] ) ); ?></strong>
						<div style="font-size:11px;opacity:0.8;"><?php esc_html_e( 'Conversation Signals', 'zaaed-click2chat' ); ?></div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="rt-wa-grid-3" style="margin-bottom:32px;">
		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Hourly Signals', 'zaaed-click2chat' ); ?></h4>
				<p class="rt-wa-card-subtitle"><?php esc_html_e( 'Peak conversation hours', 'zaaed-click2chat' ); ?></p>
			</div>
			<div class="rt-wa-card-body">
				<?php if ( empty( $hourly_report ) ) : ?>
					<p style="color:var(--rt-secondary);text-align:center;padding:16px;"><?php esc_html_e( 'No data.', 'zaaed-click2chat' ); ?></p>
				<?php else : ?>
					<?php
					$max_hour = max( array_column( $hourly_report, 'count' ) );
					foreach ( $hourly_report as $h ) :
						?>
						<div style="margin-bottom:8px;">
							<div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:2px;">
								<span><?php echo esc_html( sprintf( '%02d:00', $h->hour ) ); ?></span>
								<span style="font-weight:600;"><?php echo esc_html( $h->count ); ?></span>
							</div>
							<div class="rt-wa-progress-bar">
								<div class="rt-wa-progress-fill" style="width:<?php echo $max_hour > 0 ? esc_attr( ( $h->count / $max_hour ) * 100 ) : 0; ?>%;background:var(--rt-primary-container);"></div>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>

		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Weekly Signals', 'zaaed-click2chat' ); ?></h4>
				<p class="rt-wa-card-subtitle"><?php esc_html_e( 'Peak conversation days', 'zaaed-click2chat' ); ?></p>
			</div>
			<div class="rt-wa-card-body">
				<?php if ( empty( $weekly_report ) ) : ?>
					<p style="color:var(--rt-secondary);text-align:center;padding:16px;"><?php esc_html_e( 'No data.', 'zaaed-click2chat' ); ?></p>
				<?php else : ?>
					<?php
					$max_day = max( array_column( $weekly_report, 'count' ) );
					$days    = array(
						1 => __( 'Sun', 'zaaed-click2chat' ),
						__( 'Mon', 'zaaed-click2chat' ),
						__( 'Tue', 'zaaed-click2chat' ),
						__( 'Wed', 'zaaed-click2chat' ),
						__( 'Thu', 'zaaed-click2chat' ),
						__( 'Fri', 'zaaed-click2chat' ),
						__( 'Sat', 'zaaed-click2chat' ),
					);
					foreach ( $weekly_report as $d ) :
						?>
						<div style="margin-bottom:8px;">
							<div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:2px;">
								<span><?php echo esc_html( $days[ $d->day ] ?? $d->day ); ?></span>
								<span style="font-weight:600;"><?php echo esc_html( $d->count ); ?></span>
							</div>
							<div class="rt-wa-progress-bar">
								<div class="rt-wa-progress-fill" style="width:<?php echo $max_day > 0 ? esc_attr( ( $d->count / $max_day ) * 100 ) : 0; ?>%;background:var(--rt-tertiary);"></div>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>

		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Monthly Signals', 'zaaed-click2chat' ); ?></h4>
				<p class="rt-wa-card-subtitle"><?php esc_html_e( 'Monthly signal trends', 'zaaed-click2chat' ); ?></p>
			</div>
			<div class="rt-wa-card-body">
				<?php if ( empty( $monthly_report ) ) : ?>
					<p style="color:var(--rt-secondary);text-align:center;padding:16px;"><?php esc_html_e( 'No data.', 'zaaed-click2chat' ); ?></p>
				<?php else : ?>
					<?php
					$max_month = max( array_column( $monthly_report, 'count' ) );
					foreach ( $monthly_report as $month_row ) :
						?>
						<div style="margin-bottom:8px;">
							<div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:2px;">
								<span><?php echo esc_html( $month_row->month ); ?></span>
								<span style="font-weight:600;"><?php echo esc_html( $month_row->count ); ?></span>
							</div>
							<div class="rt-wa-progress-bar">
								<div class="rt-wa-progress-fill" style="width:<?php echo $max_month > 0 ? esc_attr( ( $month_row->count / $max_month ) * 100 ) : 0; ?>%;background:var(--rt-primary);"></div>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
