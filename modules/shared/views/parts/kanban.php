<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<?php
$kanban_columns = isset( $kanban_columns ) ? $kanban_columns : array();
$statuses       = isset( $statuses ) ? $statuses : RT_WA_Analytics_Leads::instance()->get_statuses();
$lead_currency  = isset( $lead_currency ) ? $lead_currency : 'USD';
$leads_svc      = RT_WA_Analytics_Leads::instance();

$status_colors = array(
	'new'       => '#2563eb',
	'contacted' => '#f59e0b',
	'qualified' => '#8b5cf6',
	'won'       => '#10b981',
	'lost'      => '#ef4444',
);
?>
<div class="rt-wa-kanban" id="rt-wa-kanban">
	<?php foreach ( $statuses as $status_key => $status_label ) : ?>
		<?php $column_leads = isset( $kanban_columns[ $status_key ] ) ? $kanban_columns[ $status_key ] : array(); ?>
		<div class="rt-wa-kanban-column" data-status="<?php echo esc_attr( $status_key ); ?>">
			<div class="rt-wa-kanban-header">
				<span class="rt-wa-kanban-dot" style="background:<?php echo esc_attr( isset( $status_colors[ $status_key ] ) ? $status_colors[ $status_key ] : '#64748b' ); ?>;"></span>
				<strong><?php echo esc_html( $status_label ); ?></strong>
				<span class="rt-wa-kanban-count"><?php echo esc_html( count( $column_leads ) ); ?></span>
			</div>
			<div class="rt-wa-kanban-body">
				<?php if ( empty( $column_leads ) ) : ?>
					<p class="rt-wa-kanban-empty"><?php esc_html_e( 'No signals here yet', 'zaaed-click2chat' ); ?></p>
				<?php else : ?>
					<?php foreach ( $column_leads as $lead ) : ?>
						<div class="rt-wa-kanban-card" data-lead-id="<?php echo esc_attr( $lead->id ); ?>">
							<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-leads&lead_id=' . $lead->id ) ); ?>" class="rt-wa-kanban-card-title">
								<?php echo esc_html( $lead->name ?: '#' . $lead->id ); ?>
							</a>
							<div class="rt-wa-kanban-card-meta">
								<?php if ( $lead->wa_phone ) : ?>
									<span><?php echo esc_html( $leads_svc->mask_value( $lead->wa_phone ) ); ?></span>
								<?php endif; ?>
								<?php if ( (float) $lead->lead_value > 0 ) : ?>
									<span style="font-weight:700;"><?php echo esc_html( number_format_i18n( (float) $lead->lead_value, 2 ) . ' ' . ( $lead->currency ?: $lead_currency ) ); ?></span>
								<?php endif; ?>
							</div>
							<div class="rt-wa-kanban-card-meta" style="font-size:11px;color:var(--rt-secondary);">
								<?php if ( $lead->campaign ) : ?>
									<span><?php echo esc_html( $lead->campaign ); ?></span>
								<?php endif; ?>
								<span><?php echo esc_html( date_i18n( 'M j', strtotime( $lead->created_at ) ) ); ?></span>
							</div>
							<div class="rt-wa-kanban-actions">
								<?php foreach ( $statuses as $move_key => $move_label ) : ?>
									<?php
									if ( $move_key === $status ) {
										continue;}
									?>
									<button type="button" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary rt-wa-lead-move" data-lead-id="<?php echo esc_attr( $lead->id ); ?>" data-status="<?php echo esc_attr( $move_key ); ?>">
										<?php echo esc_html( $move_label ); ?>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	<?php endforeach; ?>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
