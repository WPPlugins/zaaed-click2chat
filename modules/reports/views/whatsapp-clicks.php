<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<div class="rt-wa-page active" id="rt-wa-page-whatsapp-clicks">

	<div class="rt-wa-page-header">
		<h2 class="rt-wa-page-title"><?php esc_html_e( 'WhatsApp Signals', 'zaaed-click2chat' ); ?></h2>
		<p class="rt-wa-page-subtitle"><?php esc_html_e( 'Understand where WhatsApp engagement comes from, which pages generate conversations, and how visitors interact with your site.', 'zaaed-click2chat' ); ?></p>
	</div>

	<?php if ( $event_detail ) : ?>
		<div class="rt-wa-event-detail" id="event-detail" style="margin-top:0;margin-bottom:24px;">
			<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
				<h4 style="margin:0;font-size:18px;font-weight:600;"><?php esc_html_e( 'Click Details', 'zaaed-click2chat' ); ?></h4>
				<a href="<?php echo esc_url( remove_query_arg( 'event_id' ) ); ?>" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary">
					<span class="dashicons dashicons-no-alt" style="font-size:14px;width:14px;height:14px;"></span>
					<?php esc_html_e( 'Close', 'zaaed-click2chat' ); ?>
				</a>
			</div>

			<div class="rt-wa-event-detail-grid">
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Timestamp', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $event_detail->timestamp ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Visitor', 'zaaed-click2chat' ); ?></label>
					<span style="font-family:monospace;"><?php echo esc_html( $event_detail->visitor_uuid ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'WhatsApp Number', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( RT_WA_Analytics_Leads::instance()->mask_value( $event_detail->whatsapp_number ) ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Page', 'zaaed-click2chat' ); ?></label>
					<span style="word-break:break-all;"><?php echo esc_html( $event_detail->page_url ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Referrer', 'zaaed-click2chat' ); ?></label>
					<span style="word-break:break-all;"><?php echo esc_html( $event_detail->referrer ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Traffic Source', 'zaaed-click2chat' ); ?></label>
					<?php
					$event_utm = rt_wa_parse_meta( $event_detail->utm );
					?>
					<span><?php echo esc_html( $this->classify_traffic_source( $event_utm, $event_detail->referrer ) ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Device', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $event_detail->device ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Browser', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $event_detail->browser ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'OS', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $event_detail->os ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Country', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $event_detail->country ?: '—' ); ?></span>
				</div>
			</div>

			<div class="rt-wa-utm-block" style="margin-top:20px;">
				<label style="font-size:11px;color:var(--rt-secondary);text-transform:uppercase;letter-spacing:0.05em;font-weight:500;display:block;margin-bottom:8px;"><?php esc_html_e( 'UTM Breakdown', 'zaaed-click2chat' ); ?></label>
				<div class="rt-wa-event-detail-grid">
					<div class="rt-wa-event-detail-item">
						<label><?php esc_html_e( 'Source', 'zaaed-click2chat' ); ?></label>
						<span><?php echo esc_html( isset( $event_utm['utm_source'] ) && $event_utm['utm_source'] !== '' ? $event_utm['utm_source'] : '—' ); ?></span>
					</div>
					<div class="rt-wa-event-detail-item">
						<label><?php esc_html_e( 'Medium', 'zaaed-click2chat' ); ?></label>
						<span><?php echo esc_html( isset( $event_utm['utm_medium'] ) && $event_utm['utm_medium'] !== '' ? $event_utm['utm_medium'] : '—' ); ?></span>
					</div>
					<div class="rt-wa-event-detail-item">
						<label><?php esc_html_e( 'Campaign', 'zaaed-click2chat' ); ?></label>
						<span><?php echo esc_html( isset( $event_utm['utm_campaign'] ) && $event_utm['utm_campaign'] !== '' ? $event_utm['utm_campaign'] : '—' ); ?></span>
					</div>
					<div class="rt-wa-event-detail-item">
						<label><?php esc_html_e( 'Term', 'zaaed-click2chat' ); ?></label>
						<span><?php echo esc_html( isset( $event_utm['utm_term'] ) && $event_utm['utm_term'] !== '' ? $event_utm['utm_term'] : '—' ); ?></span>
					</div>
					<div class="rt-wa-event-detail-item">
						<label><?php esc_html_e( 'Content', 'zaaed-click2chat' ); ?></label>
						<span><?php echo esc_html( isset( $event_utm['utm_content'] ) && $event_utm['utm_content'] !== '' ? $event_utm['utm_content'] : '—' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $visitor_detail ) : ?>
		<div class="rt-wa-card" style="margin-bottom:24px;">
			<div class="rt-wa-card-header">
				<div>
					<h4 class="rt-wa-card-title"><?php esc_html_e( 'Visitor Profile', 'zaaed-click2chat' ); ?></h4>
					<p class="rt-wa-card-subtitle" style="font-family:monospace;"><?php echo esc_html( $visitor_detail['uuid'] ); ?></p>
				</div>
				<a href="<?php echo esc_url( remove_query_arg( 'visitor' ) ); ?>" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary">
					<span class="dashicons dashicons-no-alt" style="font-size:14px;width:14px;height:14px;"></span>
					<?php esc_html_e( 'Clear visitor filter', 'zaaed-click2chat' ); ?>
				</a>
			</div>
			<div class="rt-wa-card-body">
				<div class="rt-wa-kpi-grid" style="margin-bottom:24px;">
					<div class="rt-wa-kpi-card">
						<p class="rt-wa-kpi-label"><?php esc_html_e( 'Total Signals', 'zaaed-click2chat' ); ?></p>
						<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $visitor_detail['total_signals'] ) ); ?></h3>
					</div>
					<div class="rt-wa-kpi-card">
						<p class="rt-wa-kpi-label"><?php esc_html_e( 'Pages Visited', 'zaaed-click2chat' ); ?></p>
						<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $visitor_detail['pages_visited'] ) ); ?></h3>
					</div>
					<div class="rt-wa-kpi-card">
						<p class="rt-wa-kpi-label"><?php esc_html_e( 'Main Source', 'zaaed-click2chat' ); ?></p>
						<h3 class="rt-wa-kpi-value" style="font-size:22px;"><?php echo esc_html( $visitor_detail['main_source'] ); ?></h3>
					</div>
					<div class="rt-wa-kpi-card">
						<p class="rt-wa-kpi-label"><?php esc_html_e( 'First Seen', 'zaaed-click2chat' ); ?></p>
						<h3 class="rt-wa-kpi-value" style="font-size:22px;"><?php echo esc_html( $visitor_detail['first_seen'] ? date_i18n( get_option( 'date_format' ), strtotime( $visitor_detail['first_seen'] ) ) : '—' ); ?></h3>
					</div>
				</div>

				<?php if ( ! empty( $visitor_detail['signals'] ) ) : ?>
					<h5 style="margin:0 0 16px;font-size:14px;font-weight:600;"><?php esc_html_e( 'Signal Timeline', 'zaaed-click2chat' ); ?></h5>
					<ol class="rt-wa-signal-timeline" style="list-style:none;margin:0;padding:0;">
						<?php foreach ( $visitor_detail['signals'] as $signal ) : ?>
							<?php
							$sutm   = rt_wa_parse_meta( $signal->utm );
							$ssrc   = isset( $sutm['utm_source'] ) && $sutm['utm_source'] !== '' ? $sutm['utm_source'] : __( 'Direct', 'zaaed-click2chat' );
							$ptitle = isset( $page_titles[ $signal->page_url ] ) ? $page_titles[ $signal->page_url ] : $signal->page_url;
							$time   = $this->format_signal_time( $signal->timestamp );
							?>
							<li style="display:flex;gap:12px;padding:10px 0;border-bottom:1px solid var(--rt-border-subtle);align-items:baseline;">
								<time datetime="<?php echo esc_attr( $signal->timestamp ); ?>" title="<?php echo esc_attr( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $signal->timestamp ) ) ); ?>" style="font-size:12px;color:var(--rt-secondary);white-space:nowrap;width:90px;flex-shrink:0;"><?php echo esc_html( $time ); ?></time>
								<span style="font-size:13px;">
									<span class="rt-wa-source-badge rt-wa-source-<?php echo esc_attr( $this->source_badge_class( $ssrc ) ); ?>"><?php echo esc_html( $ssrc ); ?></span>
									<span class="dashicons dashicons-arrow-right-alt" style="font-size:14px;width:14px;height:14px;vertical-align:middle;"></span>
									<a href="<?php echo esc_url( $this->absolute_url( $signal->page_url ) ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--rt-primary);text-decoration:none;"><?php echo esc_html( $ptitle ); ?></a>
									<span class="dashicons dashicons-arrow-right-alt" style="font-size:14px;width:14px;height:14px;vertical-align:middle;"></span>
									<?php esc_html_e( 'WhatsApp Click', 'zaaed-click2chat' ); ?>
								</span>
							</li>
						<?php endforeach; ?>
					</ol>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<div class="rt-wa-filter-panel" style="display:block;margin-bottom:24px;">
		<form method="get" action="" class="rt-wa-filter-form">
			<input type="hidden" name="page" value="zaaed-wa-signal">
			<div class="rt-wa-filter-row">
				<div class="rt-wa-filter-field">
					<label for="rt-wa-filter-source"><?php esc_html_e( 'Source', 'zaaed-click2chat' ); ?></label>
					<select id="rt-wa-filter-source" name="source" class="rt-wa-form-control">
						<option value=""><?php esc_html_e( 'All sources', 'zaaed-click2chat' ); ?></option>
						<?php foreach ( $sources as $src ) : ?>
							<option value="<?php echo esc_attr( $src ); ?>" <?php selected( $source_filter, $src ); ?>><?php echo esc_html( ucfirst( $src ) ); ?></option>
						<?php endforeach; ?>
						<option value="Direct" <?php selected( $source_filter, 'Direct' ); ?>><?php esc_html_e( 'Direct (untracked)', 'zaaed-click2chat' ); ?></option>
					</select>
				</div>
				<div class="rt-wa-filter-field">
					<label for="rt-wa-filter-page"><?php esc_html_e( 'Page URL contains', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-filter-page" name="landing" class="rt-wa-form-control" placeholder="<?php esc_attr_e( '/services', 'zaaed-click2chat' ); ?>" value="<?php echo esc_attr( $page_filter ); ?>">
				</div>
				<div class="rt-wa-filter-field">
					<label for="rt-wa-filter-visitor"><?php esc_html_e( 'Visitor ID', 'zaaed-click2chat' ); ?></label>
					<input type="text" id="rt-wa-filter-visitor" name="visitor" class="rt-wa-form-control" placeholder="<?php esc_attr_e( 'e.g. 9a211455…', 'zaaed-click2chat' ); ?>" value="<?php echo esc_attr( $visitor_filter ); ?>">
				</div>
				<div class="rt-wa-filter-actions">
					<button type="submit" class="rt-wa-btn rt-wa-btn-primary"><?php esc_html_e( 'Apply', 'zaaed-click2chat' ); ?></button>
					<a href="<?php echo esc_url( remove_query_arg( array( 'source', 'landing', 'visitor', 'paged', 'per_page' ) ) ); ?>" class="rt-wa-btn rt-wa-btn-secondary"><?php esc_html_e( 'Clear', 'zaaed-click2chat' ); ?></a>
					<button type="button" class="rt-wa-btn rt-wa-btn-secondary rt-wa-export-btn" data-table="whatsapp-clicks">
						<span class="dashicons dashicons-download" style="font-size:16px;width:16px;height:16px;"></span>
						<?php esc_html_e( 'Export CSV', 'zaaed-click2chat' ); ?>
					</button>
				</div>
			</div>
		</form>
	</div>

	<div class="rt-wa-kpi-grid">
		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:var(--rt-primary-fixed);color:var(--rt-on-primary-fixed);">
					<span class="dashicons dashicons-format-chat"></span>
				</div>
				<span class="dashicons dashicons-info-outline rt-wa-tip" data-tip="<?php esc_attr_e( 'Total number of WhatsApp interactions recorded by the tracking system.', 'zaaed-click2chat' ); ?>" tabindex="0" aria-label="<?php esc_attr_e( 'What does Total Signals mean?', 'zaaed-click2chat' ); ?>" style="color:var(--rt-outline);cursor:help;"></span>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Total Signals', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $kpis['total_signals'] ) ); ?></h3>
		</div>
		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:var(--rt-tertiary-fixed);color:var(--rt-on-tertiary-fixed);">
					<span class="dashicons dashicons-groups"></span>
				</div>
				<span class="dashicons dashicons-info-outline rt-wa-tip" data-tip="<?php esc_attr_e( 'Number of individual visitors who generated at least one WhatsApp signal.', 'zaaed-click2chat' ); ?>" tabindex="0" aria-label="<?php esc_attr_e( 'What does Unique Visitors mean?', 'zaaed-click2chat' ); ?>" style="color:var(--rt-outline);cursor:help;"></span>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Unique Visitors', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $kpis['unique_visitors'] ) ); ?></h3>
		</div>
		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:var(--rt-secondary-fixed);color:var(--rt-on-secondary-fixed);">
					<span class="dashicons dashicons-repeat"></span>
				</div>
				<span class="dashicons dashicons-info-outline rt-wa-tip" data-tip="<?php esc_attr_e( 'Visitors who generated more than one WhatsApp signal in the selected period.', 'zaaed-click2chat' ); ?>" tabindex="0" aria-label="<?php esc_attr_e( 'What does Repeat Visitors mean?', 'zaaed-click2chat' ); ?>" style="color:var(--rt-outline);cursor:help;"></span>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Repeat Visitors', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value"><?php echo esc_html( number_format_i18n( $kpis['repeat_visitors'] ) ); ?></h3>
		</div>
		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(16,185,129,0.1);color:var(--rt-success);">
					<span class="dashicons dashicons-megaphone"></span>
				</div>
				<span class="dashicons dashicons-info-outline rt-wa-tip" data-tip="<?php esc_attr_e( 'Traffic source generating the highest number of WhatsApp signals.', 'zaaed-click2chat' ); ?>" tabindex="0" aria-label="<?php esc_attr_e( 'What does Top Source mean?', 'zaaed-click2chat' ); ?>" style="color:var(--rt-outline);cursor:help;"></span>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Top Source', 'zaaed-click2chat' ); ?></p>
			<?php if ( $kpis['top_source'] ) : ?>
				<h3 class="rt-wa-kpi-value" style="font-size:22px;"><?php echo esc_html( ucfirst( $kpis['top_source'] ) ); ?></h3>
				<p style="margin:4px 0 0;font-size:12px;color:var(--rt-secondary);">
					<?php
					// translators: %d: number of signals.
					printf( esc_html( _n( '%d signal', '%d signals', $kpis['top_source_count'], 'zaaed-click2chat' ) ), esc_html( number_format_i18n( $kpis['top_source_count'] ) ) );
					?>
				</p>
			<?php else : ?>
				<h3 class="rt-wa-kpi-value">—</h3>
			<?php endif; ?>
		</div>
		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(186,26,26,0.08);color:var(--rt-error);">
					<span class="dashicons dashicons-admin-page"></span>
				</div>
				<span class="dashicons dashicons-info-outline rt-wa-tip" data-tip="<?php esc_attr_e( 'Page that generated the highest number of WhatsApp signals.', 'zaaed-click2chat' ); ?>" tabindex="0" aria-label="<?php esc_attr_e( 'What does Top Page mean?', 'zaaed-click2chat' ); ?>" style="color:var(--rt-outline);cursor:help;"></span>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Top Page', 'zaaed-click2chat' ); ?></p>
			<?php if ( $kpis['top_page'] ) : ?>
				<?php $top_page_label = isset( $page_titles[ $kpis['top_page'] ] ) ? $page_titles[ $kpis['top_page'] ] : $kpis['top_page']; ?>
				<h3 class="rt-wa-kpi-value" style="font-size:20px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="<?php echo esc_attr( $top_page_label ); ?>"><?php echo esc_html( $top_page_label ); ?></h3>
				<p style="margin:4px 0 0;font-size:12px;color:var(--rt-secondary);">
					<?php
					// translators: %d: number of signals.
					printf( esc_html( _n( '%d signal', '%d signals', $kpis['top_page_count'], 'zaaed-click2chat' ) ), esc_html( number_format_i18n( $kpis['top_page_count'] ) ) );
					?>
				</p>
			<?php else : ?>
				<h3 class="rt-wa-kpi-value">—</h3>
			<?php endif; ?>
		</div>
	</div>

	<div class="rt-wa-grid-2" style="margin-bottom:32px;">
		<div class="rt-wa-card rt-wa-card-chart">
			<div class="rt-wa-card-header">
				<div>
					<h4 class="rt-wa-card-title"><?php esc_html_e( 'Signals by Source', 'zaaed-click2chat' ); ?></h4>
					<p class="rt-wa-card-subtitle"><?php esc_html_e( 'Which channels drive WhatsApp engagement.', 'zaaed-click2chat' ); ?></p>
				</div>
			</div>
			<div class="rt-wa-card-body">
				<?php if ( empty( $source_labels ) ) : ?>
					<div class="rt-wa-chart-placeholder"><?php esc_html_e( 'No WhatsApp signals yet.', 'zaaed-click2chat' ); ?></div>
				<?php else : ?>
					<div class="rt-wa-chart-container rt-wa-hbar"
						data-chart-type="hbar"
						data-labels='<?php echo esc_attr( wp_json_encode( $source_labels ) ); ?>'
						data-values='<?php echo esc_attr( wp_json_encode( $source_values ) ); ?>'
						data-label="<?php esc_attr_e( 'Signals', 'zaaed-click2chat' ); ?>">
						<canvas></canvas>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="rt-wa-card rt-wa-card-chart">
			<div class="rt-wa-card-header">
				<div>
					<h4 class="rt-wa-card-title"><?php esc_html_e( 'Signals by Page', 'zaaed-click2chat' ); ?></h4>
					<p class="rt-wa-card-subtitle"><?php esc_html_e( 'Where conversations start on your site.', 'zaaed-click2chat' ); ?></p>
				</div>
			</div>
			<div class="rt-wa-card-body">
				<?php if ( empty( $page_labels ) ) : ?>
					<div class="rt-wa-chart-placeholder"><?php esc_html_e( 'No WhatsApp signals yet.', 'zaaed-click2chat' ); ?></div>
				<?php else : ?>
					<div class="rt-wa-chart-container rt-wa-hbar rt-wa-hbar-pages"
						data-chart-type="hbar"
						data-labels='<?php echo esc_attr( wp_json_encode( $page_labels ) ); ?>'
						data-values='<?php echo esc_attr( wp_json_encode( $page_values ) ); ?>'
						data-urls='<?php echo esc_attr( wp_json_encode( $page_chart_urls ) ); ?>'
						data-label="<?php esc_attr_e( 'Signals', 'zaaed-click2chat' ); ?>">
						<canvas></canvas>
					</div>
					<p style="margin:8px 0 0;font-size:12px;color:var(--rt-secondary);"><?php esc_html_e( 'Click a bar to open the page.', 'zaaed-click2chat' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="rt-wa-card" style="margin-bottom:32px;">
		<div class="rt-wa-card-header">
			<div>
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Recent WhatsApp Signals', 'zaaed-click2chat' ); ?></h4>
				<p class="rt-wa-card-subtitle">
					<?php
					// translators: 1: start, 2: end, 3: total.
					echo esc_html( sprintf( __( 'Showing %1$d–%2$d of %3$s signals', 'zaaed-click2chat' ), $total > 0 ? ( $page - 1 ) * $per_page + 1 : 0, min( $total, $page * $per_page ), number_format_i18n( $total ) ) );
					?>
				</p>
			</div>
			<form method="get" action="" style="display:flex;align-items:center;gap:8px;">
				<?php foreach ( $_GET as $gk => $gv ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
					<?php if ( $gk !== 'per_page' && $gk !== 'paged' && is_string( $gv ) ) : ?>
						<input type="hidden" name="<?php echo esc_attr( $gk ); ?>" value="<?php echo esc_attr( $gv ); ?>">
					<?php endif; ?>
				<?php endforeach; ?>
				<label for="rt-wa-per-page" style="font-size:12px;color:var(--rt-secondary);"><?php esc_html_e( 'Per page', 'zaaed-click2chat' ); ?></label>
				<select id="rt-wa-per-page" name="per_page" class="rt-wa-form-control rt-wa-per-page" style="width:auto;padding:6px 28px 6px 10px;height:34px;">
					<option value="20" <?php selected( $per_page, 20 ); ?>>20</option>
					<option value="50" <?php selected( $per_page, 50 ); ?>>50</option>
					<option value="100" <?php selected( $per_page, 100 ); ?>>100</option>
				</select>
			</form>
		</div>

		<?php if ( empty( $clicks ) ) : ?>
			<div class="rt-wa-empty-state">
				<div class="rt-wa-empty-icon"><span class="dashicons dashicons-format-chat"></span></div>
				<h4><?php esc_html_e( 'No WhatsApp signals yet', 'zaaed-click2chat' ); ?></h4>
				<p><?php esc_html_e( 'When visitors tap your WhatsApp buttons, their signals will appear here — including the page, traffic source, and campaign that brought them.', 'zaaed-click2chat' ); ?></p>
				<?php if ( $has_active_filters ) : ?>
					<p style="font-size:13px;color:var(--rt-secondary);"><?php esc_html_e( 'Try clearing or widening the filters above to see more data.', 'zaaed-click2chat' ); ?></p>
					<a href="<?php echo esc_url( remove_query_arg( array( 'source', 'landing', 'visitor', 'paged', 'per_page' ) ) ); ?>" class="rt-wa-btn rt-wa-btn-secondary"><?php esc_html_e( 'Clear filters', 'zaaed-click2chat' ); ?></a>
				<?php else : ?>
					<p style="font-size:13px;color:var(--rt-secondary);"><?php esc_html_e( 'Make sure the tracking script is active on your site.', 'zaaed-click2chat' ); ?></p>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-settings' ) ); ?>" class="rt-wa-btn rt-wa-btn-secondary"><?php esc_html_e( 'Check tracking settings', 'zaaed-click2chat' ); ?></a>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<table class="rt-wa-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Visitor', 'zaaed-click2chat' ); ?></th>
						<th><?php esc_html_e( 'Page', 'zaaed-click2chat' ); ?></th>
						<th><?php esc_html_e( 'Source', 'zaaed-click2chat' ); ?></th>
						<th><?php esc_html_e( 'Event', 'zaaed-click2chat' ); ?></th>
						<th style="text-align:right;"><?php esc_html_e( 'Time', 'zaaed-click2chat' ); ?></th>
						<th style="width:44px;"></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $clicks as $event ) : ?>
						<?php
						$utm           = rt_wa_parse_meta( $event->utm );
						$source        = isset( $utm['utm_source'] ) && $utm['utm_source'] !== '' ? $utm['utm_source'] : __( 'Direct', 'zaaed-click2chat' );
						$has_utm       = ! empty( $utm['utm_source'] ) || ! empty( $utm['utm_medium'] ) || ! empty( $utm['utm_campaign'] ) || ! empty( $utm['utm_term'] ) || ! empty( $utm['utm_content'] );
						$page_label    = isset( $page_titles[ $event->page_url ] ) ? $page_titles[ $event->page_url ] : $event->page_url;
						$visitor_count = isset( $visitor_counts[ $event->visitor_uuid ] ) ? (int) $visitor_counts[ $event->visitor_uuid ] : 0;
						$time_label    = $this->format_signal_time( $event->timestamp );
						$time_exact    = date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $event->timestamp ) );
						?>
						<tr>
							<td>
								<?php if ( $event->visitor_uuid ) : ?>
									<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-signal&visitor=' . rawurlencode( $event->visitor_uuid ) ) ); ?>" class="rt-wa-visitor-link" title="<?php echo esc_attr( $event->visitor_uuid ); ?>">
										<span style="font-family:monospace;font-size:13px;color:var(--rt-primary);font-weight:600;"><?php echo esc_html( '#' . rt_wa_truncate( $event->visitor_uuid, 8 ) ); ?></span>
									</a>
									<span class="rt-wa-visitor-tag" style="display:block;font-size:11px;color:var(--rt-secondary);margin-top:2px;">
										<?php if ( $visitor_count > 1 ) : ?>
											<?php esc_html_e( 'Returning visitor', 'zaaed-click2chat' ); ?>
										<?php else : ?>
											<?php esc_html_e( 'First signal', 'zaaed-click2chat' ); ?>
										<?php endif; ?>
									</span>
								<?php else : ?>
									<span style="color:var(--rt-secondary);">—</span>
								<?php endif; ?>
							</td>
							<td>
								<?php if ( $event->page_url ) : ?>
									<a href="<?php echo esc_url( $this->absolute_url( $event->page_url ) ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--rt-primary);text-decoration:none;font-weight:500;">
										<?php echo esc_html( $page_label ); ?>
									</a>
									<span style="display:block;font-size:11px;color:var(--rt-secondary);font-family:monospace;margin-top:2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:280px;"><?php echo esc_html( $event->page_url ); ?></span>
								<?php else : ?>
									<span style="color:var(--rt-secondary);">—</span>
								<?php endif; ?>
							</td>
							<td>
								<span class="rt-wa-source-badge rt-wa-source-<?php echo esc_attr( $this->source_badge_class( $source ) ); ?>"><?php echo esc_html( ucfirst( $source ) ); ?></span>
							</td>
							<td>
								<span class="rt-wa-badge" style="background:var(--rt-primary-fixed);color:var(--rt-on-primary-fixed);">
									<span class="dashicons dashicons-format-chat" style="font-size:12px;width:12px;height:12px;"></span>
									<?php esc_html_e( 'WhatsApp Click', 'zaaed-click2chat' ); ?>
								</span>
							</td>
							<td style="text-align:right;white-space:nowrap;">
								<time datetime="<?php echo esc_attr( $event->timestamp ); ?>" title="<?php echo esc_attr( $time_exact ); ?>" style="font-size:13px;color:var(--rt-secondary);"><?php echo esc_html( $time_label ); ?></time>
							</td>
							<td style="text-align:right;">
								<?php if ( $has_utm ) : ?>
									<button type="button" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary rt-wa-utm-trigger"
										data-source="<?php echo esc_attr( isset( $utm['utm_source'] ) ? $utm['utm_source'] : '' ); ?>"
										data-medium="<?php echo esc_attr( isset( $utm['utm_medium'] ) ? $utm['utm_medium'] : '' ); ?>"
										data-campaign="<?php echo esc_attr( isset( $utm['utm_campaign'] ) ? $utm['utm_campaign'] : '' ); ?>"
										data-term="<?php echo esc_attr( isset( $utm['utm_term'] ) ? $utm['utm_term'] : '' ); ?>"
										data-content="<?php echo esc_attr( isset( $utm['utm_content'] ) ? $utm['utm_content'] : '' ); ?>"
										data-referrer="<?php echo esc_attr( $event->referrer ? $event->referrer : '' ); ?>"
										data-traffic="<?php echo esc_attr( $this->classify_traffic_source( $utm, $event->referrer ) ); ?>"
										title="<?php esc_attr_e( 'View UTM details', 'zaaed-click2chat' ); ?>">
										<span class="dashicons dashicons-info-outline" style="font-size:13px;width:13px;height:13px;"></span>
									</button>
								<?php endif; ?>
								<a href="<?php echo esc_url( add_query_arg( 'event_id', $event->id ) ); ?>" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary" title="<?php esc_attr_e( 'View click details', 'zaaed-click2chat' ); ?>">
									<span class="dashicons dashicons-visibility" style="font-size:14px;width:14px;height:14px;"></span>
								</a>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<?php if ( $total_pages > 1 ) : ?>
				<div class="rt-wa-pagination">
					<p>
						<?php
						// translators: 1: start, 2: end, 3: total.
						echo esc_html( sprintf( __( 'Showing %1$d–%2$d of %3$s signals', 'zaaed-click2chat' ), ( $page - 1 ) * $per_page + 1, min( $total, $page * $per_page ), number_format_i18n( $total ) ) );
						?>
					</p>
					<div class="rt-wa-pagination-pages">
						<?php if ( $page > 1 ) : ?>
							<a href="<?php echo esc_url( add_query_arg( 'paged', $page - 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Previous page', 'zaaed-click2chat' ); ?>">&laquo;</a>
						<?php endif; ?>
						<?php
						$start = max( 1, $page - 2 );
						$end   = min( $total_pages, $page + 2 );
						if ( $start > 1 ) :
							?>
							<a href="<?php echo esc_url( add_query_arg( 'paged', 1 ) ); ?>">1</a>
							<?php
							if ( $start > 2 ) :
								?>
								<span>&hellip;</span><?php endif; ?>
						<?php endif; ?>
						<?php for ( $i = $start; $i <= $end; $i++ ) : ?>
							<?php if ( $i === $page ) : ?>
								<span class="current" aria-current="page"><?php echo esc_html( $i ); ?></span>
							<?php else : ?>
								<a href="<?php echo esc_url( add_query_arg( 'paged', $i ) ); ?>"><?php echo esc_html( $i ); ?></a>
							<?php endif; ?>
						<?php endfor; ?>
						<?php if ( $end < $total_pages ) : ?>
							<?php
							if ( $end < $total_pages - 1 ) :
								?>
								<span>&hellip;</span><?php endif; ?>
							<a href="<?php echo esc_url( add_query_arg( 'paged', $total_pages ) ); ?>"><?php echo esc_html( $total_pages ); ?></a>
						<?php endif; ?>
						<?php if ( $page < $total_pages ) : ?>
							<a href="<?php echo esc_url( add_query_arg( 'paged', $page + 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Next page', 'zaaed-click2chat' ); ?>">&raquo;</a>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</div>

<div id="rt-wa-utm-modal" class="rt-wa-modal-overlay" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'UTM Breakdown', 'zaaed-click2chat' ); ?>">
	<div class="rt-wa-modal">
		<h3 class="rt-wa-modal-title"><?php esc_html_e( 'UTM Breakdown', 'zaaed-click2chat' ); ?></h3>
		<div class="rt-wa-modal-body">
			<div class="rt-wa-event-detail-grid">
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Traffic Source', 'zaaed-click2chat' ); ?></label>
					<span class="rt-wa-utm-traffic">—</span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Source', 'zaaed-click2chat' ); ?></label>
					<span class="rt-wa-utm-source">—</span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Medium', 'zaaed-click2chat' ); ?></label>
					<span class="rt-wa-utm-medium">—</span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Campaign', 'zaaed-click2chat' ); ?></label>
					<span class="rt-wa-utm-campaign">—</span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Term', 'zaaed-click2chat' ); ?></label>
					<span class="rt-wa-utm-term">—</span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Content', 'zaaed-click2chat' ); ?></label>
					<span class="rt-wa-utm-content">—</span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Referrer', 'zaaed-click2chat' ); ?></label>
					<span class="rt-wa-utm-referrer" style="word-break:break-all;">—</span>
				</div>
			</div>
		</div>
		<div class="rt-wa-modal-actions">
			<button type="button" class="rt-wa-btn rt-wa-btn-secondary rt-wa-utm-close"><?php esc_html_e( 'Close', 'zaaed-click2chat' ); ?></button>
		</div>
	</div>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
