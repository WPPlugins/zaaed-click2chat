<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<div class="rt-wa-page active" id="rt-wa-page-lead-detail">
	<div class="rt-wa-page-header" style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;">
		<div>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-leads' ) ); ?>" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary" style="margin-bottom:12px;">
				<span class="dashicons dashicons-arrow-left-alt" style="font-size:16px;width:16px;height:16px;"></span>
				<?php esc_html_e( 'Back to Lead Pipeline', 'zaaed-click2chat' ); ?>
			</a>
			<h2 class="rt-wa-page-title" style="margin-bottom:4px;"><?php echo esc_html( $lead->name ?: '#' . $lead->id ); ?></h2>
			<p class="rt-wa-page-subtitle">
			<?php
			echo esc_html(
				sprintf(
				/* translators: %d: lead ID number. */
					__( 'Lead Signal #%d', 'zaaed-click2chat' ),
					$lead->id
				)
			);
			?>
			</p>
		</div>
		<div style="display:flex;gap:8px;align-items:center;">
			<span class="rt-wa-badge" style="background:rgba(0,74,198,0.1);color:var(--rt-primary);font-size:12px;font-weight:700;text-transform:uppercase;">
				<?php echo esc_html( $lead_statuses[ $lead->status ] ); ?>
			</span>
			<button type="button" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary rt-wa-lead-edit" data-lead-id="<?php echo esc_attr( $lead->id ); ?>">
				<span class="dashicons dashicons-edit" style="font-size:14px;width:14px;height:14px;"></span>
				<?php esc_html_e( 'Edit', 'zaaed-click2chat' ); ?>
			</button>
			<button type="button" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary rt-wa-lead-delete" data-lead-id="<?php echo esc_attr( $lead->id ); ?>" data-name="<?php echo esc_attr( $lead->name ); ?>">
				<span class="dashicons dashicons-trash" style="font-size:14px;width:14px;height:14px;"></span>
			</button>
		</div>
	</div>

	<div class="rt-wa-grid-2" style="gap:32px;align-items:start;">
		<div class="rt-wa-card" style="margin-top:8px;">
			<div class="rt-wa-card-header">
				<h4 class="rt-wa-card-title"><?php esc_html_e( 'Lead Signal Details', 'zaaed-click2chat' ); ?></h4>
			</div>
			<div class="rt-wa-event-detail-grid">
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Name', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $lead->name ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Phone', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $lead->phone ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'WhatsApp Number', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $lead->wa_phone ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Email', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $lead->email ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Opportunity Value', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( number_format_i18n( (float) $lead->lead_value, 2 ) . ' ' . ( $lead->currency ?: $lead_currency ) ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Source', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( ucfirst( $lead->source ?: __( 'Direct', 'zaaed-click2chat' ) ) ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Medium', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $lead->medium ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Campaign', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $lead->campaign ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Term', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $lead->term ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Content', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $lead->content ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Created', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $lead->created_at ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Updated', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $lead->updated_at ?: '—' ); ?></span>
				</div>
				<div class="rt-wa-event-detail-item">
					<label><?php esc_html_e( 'Converted', 'zaaed-click2chat' ); ?></label>
					<span><?php echo esc_html( $lead->converted_at ?: '—' ); ?></span>
				</div>
			</div>

			<?php if ( $lead->landing_page ) : ?>
				<div style="margin-top:16px;">
					<label style="font-size:11px;color:var(--rt-secondary);text-transform:uppercase;letter-spacing:0.05em;font-weight:500;display:block;margin-bottom:8px;"><?php esc_html_e( 'Signal Entry Page', 'zaaed-click2chat' ); ?></label>
					<p style="margin:0;word-break:break-all;font-size:13px;"><?php echo esc_html( $lead->landing_page ); ?></p>
				</div>
			<?php endif; ?>

			<?php if ( $lead->notes ) : ?>
				<div style="margin-top:16px;">
					<label style="font-size:11px;color:var(--rt-secondary);text-transform:uppercase;letter-spacing:0.05em;font-weight:500;display:block;margin-bottom:8px;"><?php esc_html_e( 'Notes', 'zaaed-click2chat' ); ?></label>
					<p style="margin:0;font-size:13px;white-space:pre-wrap;"><?php echo esc_html( $lead->notes ); ?></p>
				</div>
			<?php endif; ?>
		</div>

		<div style="display:flex;flex-direction:column;gap:32px;margin-top:8px;">
			<div class="rt-wa-card">
				<div class="rt-wa-card-header">
					<h4 class="rt-wa-card-title"><?php esc_html_e( 'Update Signal Status', 'zaaed-click2chat' ); ?></h4>
				</div>
				<form class="rt-wa-lead-status-form" data-lead-id="<?php echo esc_attr( $lead->id ); ?>" style="display:flex;gap:8px;align-items:flex-start;flex-wrap:wrap;">
					<?php wp_nonce_field( 'rt_wa_analytics_nonce', 'rt_wa_lead_status_nonce' ); ?>
					<div style="flex:1;min-width:180px;">
						<select name="status" class="rt-wa-form-control" style="width:100%;">
							<?php foreach ( $lead_statuses as $key => $label ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $lead->status, $key ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div style="flex:2;min-width:240px;">
						<input type="text" name="note" class="rt-wa-form-control" style="width:100%;" placeholder="<?php esc_attr_e( 'Note (optional)', 'zaaed-click2chat' ); ?>">
					</div>
					<button type="submit" class="rt-wa-btn rt-wa-btn-primary"><?php esc_html_e( 'Update Pipeline Status', 'zaaed-click2chat' ); ?></button>
				</form>
			</div>

			<div class="rt-wa-card">
				<div class="rt-wa-card-header">
					<h4 class="rt-wa-card-title"><?php esc_html_e( 'Attribution', 'zaaed-click2chat' ); ?></h4>
				</div>
				<div class="rt-wa-event-detail-grid">
					<div class="rt-wa-event-detail-item">
						<label><?php esc_html_e( 'Visitor', 'zaaed-click2chat' ); ?></label>
						<span>
							<?php if ( $visitor ) : ?>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-signal&visitor=' . rawurlencode( $visitor->uuid ) ) ); ?>" style="color:var(--rt-primary);text-decoration:none;font-family:monospace;font-size:12px;">
									<?php echo esc_html( $visitor->uuid ); ?>
								</a>
							<?php else : ?>
								<?php echo esc_html( $lead->visitor_uuid ?: '—' ); ?>
							<?php endif; ?>
						</span>
					</div>
					<div class="rt-wa-event-detail-item">
						<label><?php esc_html_e( 'Session', 'zaaed-click2chat' ); ?></label>
						<span>
							<?php if ( $session ) : ?>
								<span style="font-family:monospace;font-size:12px;"><?php echo esc_html( $session->session_id ); ?></span>
							<?php else : ?>
								<?php echo esc_html( $lead->session_id ?: '—' ); ?>
							<?php endif; ?>
						</span>
					</div>
					<div class="rt-wa-event-detail-item">
						<label><?php esc_html_e( 'Triggering Signal', 'zaaed-click2chat' ); ?></label>
						<span>
							<?php if ( $event ) : ?>
								<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-signal&event_id=' . $event->id ) ); ?>" style="color:var(--rt-primary);text-decoration:none;font-family:monospace;font-size:12px;">
									<?php echo esc_html( $event->event_type . ' #' . $event->id ); ?>
								</a>
							<?php else : ?>
								<?php echo $lead->event_id ? esc_html( '#' . $lead->event_id ) : esc_html( '—' ); ?>
							<?php endif; ?>
						</span>
					</div>
				</div>
			</div>

			<div class="rt-wa-card">
				<div class="rt-wa-card-header">
					<h4 class="rt-wa-card-title"><?php esc_html_e( 'Pipeline Journey', 'zaaed-click2chat' ); ?></h4>
				</div>
				<div class="rt-wa-timeline">
					<?php if ( empty( $history ) ) : ?>
						<p style="color:var(--rt-secondary);font-size:13px;margin:0;"><?php esc_html_e( 'No pipeline movement recorded yet.', 'zaaed-click2chat' ); ?></p>
					<?php else : ?>
						<?php foreach ( $history as $entry ) : ?>
							<div class="rt-wa-timeline-item" style="border-left:2px solid var(--rt-outline-variant);padding-left:16px;margin-bottom:16px;position:relative;">
								<span class="rt-wa-timeline-dot" style="position:absolute;left:-5px;top:4px;width:8px;height:8px;border-radius:50%;background:var(--rt-primary);"></span>
								<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
									<strong style="font-size:13px;"><?php echo esc_html( isset( $lead_statuses[ $entry->status ] ) ? $lead_statuses[ $entry->status ] : ucfirst( $entry->status ) ); ?></strong>
									<span style="font-size:12px;color:var(--rt-secondary);"><?php echo esc_html( $entry->changed_at ); ?></span>
								</div>
								<?php if ( $entry->note ) : ?>
									<p style="margin:4px 0 0;font-size:13px;color:var(--rt-secondary);"><?php echo esc_html( $entry->note ); ?></p>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
