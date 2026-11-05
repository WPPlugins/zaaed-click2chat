<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<?php
$badge_clicks   = $this->delta_badge_parts( $delta_clicks );
$badge_visitors = $this->delta_badge_parts( $delta_visitors );
$badge_sessions = $this->delta_badge_parts( $delta_sessions );
$top_page_label = $signal_kpis['top_page'] ? ( isset( $page_titles[ $signal_kpis['top_page'] ] ) ? $page_titles[ $signal_kpis['top_page'] ] : $signal_kpis['top_page'] ) : '';
?>
<div class="rt-wa-page active" id="rt-wa-page-dashboard">

	<div class="rt-wa-page-header rt-wa-dashboard-header">
		<div class="rt-wa-page-heading">
			<span class="rt-wa-page-logo"><img src="<?php echo esc_url( RT_WA_ANALYTICS_URL . 'assets/images/zaaed-menu-icon.png' ); ?>" alt="Zaaed"></span>
			<div>
				<h2 class="rt-wa-page-title"><?php esc_html_e( 'Overview', 'zaaed-click2chat' ); ?></h2>
				<p class="rt-wa-page-subtitle">
					<?php
					printf(
						// translators: %s: date range label.
						esc_html__( 'WhatsApp conversation performance for %s.', 'zaaed-click2chat' ),
						'<strong>' . esc_html( $this->date_label ) . '</strong>'
					);
					?>
				</p>
			</div>
		</div>
		<div class="rt-wa-dashboard-actions">
			<button type="button" class="rt-wa-btn rt-wa-btn-secondary rt-wa-export-btn" data-table="whatsapp-clicks">
				<span class="dashicons dashicons-download" style="font-size:16px;width:16px;height:16px;"></span>
				<?php esc_html_e( 'Export CSV', 'zaaed-click2chat' ); ?>
			</button>
			<a href="<?php echo esc_url( remove_query_arg( array( 'date_from', 'date_to' ) ) ); ?>" class="rt-wa-btn rt-wa-btn-secondary" title="<?php esc_attr_e( 'Refresh dashboard', 'zaaed-click2chat' ); ?>">
				<span class="dashicons dashicons-update" style="font-size:16px;width:16px;height:16px;"></span>
				<?php esc_html_e( 'Refresh', 'zaaed-click2chat' ); ?>
			</a>
		</div>
	</div>

	<div class="rt-wa-kpi-grid">
		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:var(--rt-primary-fixed);color:var(--rt-on-primary-fixed);">
					<span class="dashicons dashicons-format-chat"></span>
				</div>
				<span class="rt-wa-kpi-badge <?php echo esc_attr( $badge_clicks['class'] ); ?>" title="<?php esc_attr_e( 'Compared with the previous period', 'zaaed-click2chat' ); ?>">
					<span class="dashicons dashicons-<?php echo esc_attr( $badge_clicks['icon'] ); ?>" style="font-size:12px;width:12px;height:12px;"></span>
					<?php echo esc_html( $badge_clicks['label'] ); ?>
				</span>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Total WhatsApp Clicks', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $total_clicks ) ); ?></h3>
			<p class="rt-wa-kpi-note"><?php echo esc_html( $this->date_label ); ?></p>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:var(--rt-tertiary-fixed);color:var(--rt-on-tertiary-fixed);">
					<span class="dashicons dashicons-groups"></span>
				</div>
				<span class="rt-wa-kpi-badge <?php echo esc_attr( $badge_visitors['class'] ); ?>" title="<?php esc_attr_e( 'Compared with the previous period', 'zaaed-click2chat' ); ?>">
					<span class="dashicons dashicons-<?php echo esc_attr( $badge_visitors['icon'] ); ?>" style="font-size:12px;width:12px;height:12px;"></span>
					<?php echo esc_html( $badge_visitors['label'] ); ?>
				</span>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Unique Visitors', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $unique_visitors ) ); ?></h3>
			<p class="rt-wa-kpi-note"><?php esc_html_e( 'Visitors with at least one signal', 'zaaed-click2chat' ); ?></p>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:var(--rt-secondary-fixed);color:var(--rt-on-secondary-fixed);">
					<span class="dashicons dashicons-format-chat"></span>
				</div>
				<span class="rt-wa-kpi-badge <?php echo esc_attr( $badge_sessions['class'] ); ?>" title="<?php esc_attr_e( 'Compared with the previous period', 'zaaed-click2chat' ); ?>">
					<span class="dashicons dashicons-<?php echo esc_attr( $badge_sessions['icon'] ); ?>" style="font-size:12px;width:12px;height:12px;"></span>
					<?php echo esc_html( $badge_sessions['label'] ); ?>
				</span>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Conversations', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $total_sessions ) ); ?></h3>
			<p class="rt-wa-kpi-note"><?php esc_html_e( 'Active sessions in period', 'zaaed-click2chat' ); ?></p>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(16,185,129,0.1);color:var(--rt-success);">
					<span class="dashicons dashicons-admin-page"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Top Page', 'zaaed-click2chat' ); ?></p>
			<?php if ( $top_page_label !== '' ) : ?>
				<h3 class="rt-wa-kpi-value" style="font-size:20px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?php echo esc_attr( $top_page_label ); ?>"><?php echo esc_html( $top_page_label ); ?></h3>
				<p class="rt-wa-kpi-note">
					<?php
					// translators: %d: number of signals.
					printf( esc_html( _n( '%d signal', '%d signals', $signal_kpis['top_page_count'], 'zaaed-click2chat' ) ), esc_html( number_format_i18n( $signal_kpis['top_page_count'] ) ) );
					?>
				</p>
			<?php else : ?>
				<h3 class="rt-wa-kpi-value">—</h3>
			<?php endif; ?>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(186,26,26,0.08);color:var(--rt-error);">
					<span class="dashicons dashicons-megaphone"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Campaigns', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $campaigns_count ) ); ?></h3>
			<p class="rt-wa-kpi-note"><?php esc_html_e( 'Active UTM campaigns in period', 'zaaed-click2chat' ); ?></p>
		</div>
	</div>

	<div class="rt-wa-card rt-wa-card-chart" style="margin-bottom:32px;">
		<div class="rt-wa-card-header">
			<div>
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'WhatsApp Activity', 'zaaed-click2chat' ); ?></h4>
				<p class="rt-wa-card-subtitle"><?php echo esc_html( $this->date_label ); ?></p>
			</div>
		</div>
		<div class="rt-wa-card-body">
			<?php if ( empty( $chart_dates ) ) : ?>
				<div class="rt-wa-chart-placeholder"><?php esc_html_e( 'No WhatsApp signals yet.', 'zaaed-click2chat' ); ?></div>
			<?php else : ?>
				<div class="rt-wa-chart-container rt-wa-dashboard-chart">
					<canvas id="rt-wa-dashboard-traffic-chart"
						data-labels='<?php echo esc_attr( wp_json_encode( $chart_dates ) ); ?>'
						data-values='<?php echo esc_attr( wp_json_encode( $chart_wa_values ) ); ?>'
						data-wa-values='<?php echo esc_attr( wp_json_encode( $chart_sessions_values ) ); ?>'></canvas>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="rt-wa-grid-2" style="margin-bottom:32px;">
		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<div>
					<h4 class="rt-wa-card-title"><?php esc_html_e( 'Top Performing Pages', 'zaaed-click2chat' ); ?></h4>
					<p class="rt-wa-card-subtitle"><?php esc_html_e( 'Pages generating the most conversations.', 'zaaed-click2chat' ); ?></p>
				</div>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-signal' ) ); ?>" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary"><?php esc_html_e( 'View All', 'zaaed-click2chat' ); ?></a>
			</div>
			<div class="rt-wa-table-scroll">
			<table class="rt-wa-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Page', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Clicks', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Visitors', 'zaaed-click2chat' ); ?></th>
						<th style="width:160px;"><?php esc_html_e( 'Share', 'zaaed-click2chat' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $top_pages ) ) : ?>
						<?php rt_wa_render_empty( 4, __( 'No WhatsApp signals yet.', 'zaaed-click2chat' ) ); ?>
					<?php else : ?>
						<?php foreach ( $top_pages as $row ) : ?>
							<?php
							$label = isset( $page_titles[ $row->page ] ) ? $page_titles[ $row->page ] : $row->page;
							$pct   = $total_clicks > 0 ? round( ( $row->clicks / $total_clicks ) * 100, 1 ) : 0;
							?>
							<tr>
								<td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
									<a href="<?php echo esc_url( $this->absolute_url( $row->page ) ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--rt-primary);text-decoration:none;font-weight:500;"><?php echo esc_html( $label ); ?></a>
									<span style="display:block;font-size:11px;color:var(--rt-secondary);font-family:monospace;"><?php echo esc_html( $row->page ); ?></span>
								</td>
								<td style="text-align:right;font-weight:600;"><?php echo esc_html( number_format_i18n( $row->clicks ) ); ?></td>
								<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $row->visitors ) ); ?></td>
								<td>
									<div style="display:flex;align-items:center;gap:8px;">
										<div class="rt-wa-progress-bar" style="flex:1;margin:0;">
											<div class="rt-wa-progress-fill" style="width:<?php echo esc_attr( $pct ); ?>%;background:var(--rt-primary);"></div>
										</div>
										<span style="font-size:12px;font-weight:600;color:var(--rt-secondary);width:44px;text-align:right;"><?php echo esc_html( $pct ); ?>%</span>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
			</div>
		</div>

		<div class="rt-wa-card">
			<div class="rt-wa-card-header">
				<div>
					<h4 class="rt-wa-card-title"><?php esc_html_e( 'Campaign Performance', 'zaaed-click2chat' ); ?></h4>
					<p class="rt-wa-card-subtitle"><?php esc_html_e( 'UTM campaigns driving WhatsApp signals.', 'zaaed-click2chat' ); ?></p>
				</div>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-analytics-page' ) ); ?>" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary"><?php esc_html_e( 'View All', 'zaaed-click2chat' ); ?></a>
			</div>
			<div class="rt-wa-table-scroll">
			<table class="rt-wa-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Campaign', 'zaaed-click2chat' ); ?></th>
						<th><?php esc_html_e( 'Source', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Clicks', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Visitors', 'zaaed-click2chat' ); ?></th>
						<th style="width:150px;"><?php esc_html_e( 'Share', 'zaaed-click2chat' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $campaigns ) ) : ?>
						<?php rt_wa_render_empty( 5, __( 'No campaign signals yet.', 'zaaed-click2chat' ) ); ?>
					<?php else : ?>
						<?php foreach ( $campaigns as $row ) : ?>
							<?php
							$pct = $total_clicks > 0 ? round( ( $row->clicks / $total_clicks ) * 100, 1 ) : 0;
							?>
							<tr>
								<td>
									<span style="font-weight:600;"><?php echo esc_html( $row->campaign ); ?></span>
									<?php if ( $row->medium ) : ?>
										<span style="display:block;font-size:11px;color:var(--rt-secondary);"><?php echo esc_html( $row->medium ); ?></span>
									<?php endif; ?>
								</td>
								<td>
									<span class="rt-wa-source-badge rt-wa-source-<?php echo esc_attr( $this->source_badge_class( $row->source ) ); ?>"><?php echo esc_html( ucfirst( $row->source ? $row->source : __( 'Direct', 'zaaed-click2chat' ) ) ); ?></span>
								</td>
								<td style="text-align:right;font-weight:600;"><?php echo esc_html( number_format_i18n( $row->clicks ) ); ?></td>
								<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $row->visitors ) ); ?></td>
								<td>
									<div style="display:flex;align-items:center;gap:8px;">
										<div class="rt-wa-progress-bar" style="flex:1;margin:0;">
											<div class="rt-wa-progress-fill" style="width:<?php echo esc_attr( $pct ); ?>%;background:var(--rt-tertiary);"></div>
										</div>
										<span style="font-size:12px;font-weight:600;color:var(--rt-secondary);width:44px;text-align:right;"><?php echo esc_html( $pct ); ?>%</span>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
			</div>
		</div>
	</div>

	<div class="rt-wa-card" style="margin-bottom:32px;">
		<div class="rt-wa-card-header">
			<div>
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Recent WhatsApp Activity', 'zaaed-click2chat' ); ?></h4>
				<p class="rt-wa-card-subtitle"><?php echo esc_html( $this->date_label ); ?></p>
			</div>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-signal' ) ); ?>" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary"><?php esc_html_e( 'View All', 'zaaed-click2chat' ); ?></a>
		</div>

		<?php if ( empty( $recent_events ) ) : ?>
			<div class="rt-wa-empty-state">
				<div class="rt-wa-empty-icon"><span class="dashicons dashicons-format-chat"></span></div>
				<h4><?php esc_html_e( 'No recent WhatsApp signals', 'zaaed-click2chat' ); ?></h4>
				<p><?php esc_html_e( 'When visitors tap your WhatsApp buttons, their signals will appear here — including the page, traffic source, and campaign that brought them.', 'zaaed-click2chat' ); ?></p>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-settings' ) ); ?>" class="rt-wa-btn rt-wa-btn-secondary"><?php esc_html_e( 'Check tracking settings', 'zaaed-click2chat' ); ?></a>
			</div>
		<?php else : ?>
			<div class="rt-wa-table-scroll">
			<table class="rt-wa-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Visitor', 'zaaed-click2chat' ); ?></th>
						<th><?php esc_html_e( 'Page', 'zaaed-click2chat' ); ?></th>
						<th><?php esc_html_e( 'Source', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Time', 'zaaed-click2chat' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $recent_events as $event ) : ?>
						<?php
						$utm        = rt_wa_parse_meta( $event->utm );
						$source     = isset( $utm['utm_source'] ) && $utm['utm_source'] !== '' ? $utm['utm_source'] : __( 'Direct', 'zaaed-click2chat' );
						$page_label = isset( $recent_titles[ $event->page_url ] ) ? $recent_titles[ $event->page_url ] : $event->page_url;
						$time_label = $this->format_signal_time( $event->timestamp );
						$time_exact = date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $event->timestamp ) );
						?>
						<tr>
							<td>
								<?php if ( $event->visitor_uuid ) : ?>
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-signal&visitor=' . rawurlencode( $event->visitor_uuid ) ) ); ?>" class="rt-wa-visitor-link" title="<?php echo esc_attr( $event->visitor_uuid ); ?>">
										<span style="font-family:monospace;font-size:13px;color:var(--rt-primary);font-weight:600;"><?php echo esc_html( '#' . rt_wa_truncate( $event->visitor_uuid, 8 ) ); ?></span>
									</a>
								<?php else : ?>
									<span style="color:var(--rt-secondary);">—</span>
								<?php endif; ?>
							</td>
							<td>
								<?php if ( $event->page_url ) : ?>
									<a href="<?php echo esc_url( $this->absolute_url( $event->page_url ) ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--rt-primary);text-decoration:none;font-weight:500;"><?php echo esc_html( $page_label ); ?></a>
									<span style="display:block;font-size:11px;color:var(--rt-secondary);font-family:monospace;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:280px;"><?php echo esc_html( $event->page_url ); ?></span>
								<?php else : ?>
									<span style="color:var(--rt-secondary);">—</span>
								<?php endif; ?>
							</td>
							<td>
								<span class="rt-wa-source-badge rt-wa-source-<?php echo esc_attr( $this->source_badge_class( $source ) ); ?>"><?php echo esc_html( ucfirst( $source ) ); ?></span>
							</td>
							<td style="text-align:right;white-space:nowrap;">
								<time datetime="<?php echo esc_attr( $event->timestamp ); ?>" title="<?php echo esc_attr( $time_exact ); ?>" style="font-size:13px;color:var(--rt-secondary);"><?php echo esc_html( $time_label ); ?></time>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			</div>
		<?php endif; ?>
	</div>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
