<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<?php
$rows          = isset( $rows ) ? $rows : array();
$statuses      = isset( $statuses ) ? $statuses : RT_WA_Analytics_Leads::instance()->get_statuses();
$lead_currency = isset( $lead_currency ) ? $lead_currency : 'USD';
$leads_svc     = RT_WA_Analytics_Leads::instance();

if ( empty( $rows ) ) :
	rt_wa_render_empty( 8, __( 'No lead signals found.', 'zaaed-click2chat' ) );
else :
	foreach ( $rows as $lead ) :
		?>
		<tr data-lead-id="<?php echo esc_attr( $lead->id ); ?>">
			<td>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-leads&lead_id=' . $lead->id ) ); ?>" style="font-weight:500;color:var(--rt-primary);text-decoration:none;">
					<?php echo esc_html( $lead->name ?: '#' . $lead->id ); ?>
				</a>
				<div style="font-size:11px;color:var(--rt-secondary);margin-top:2px;">ID: <?php echo esc_html( $lead->id ); ?></div>
			</td>
			<td>
				<?php if ( $lead->wa_phone ) : ?>
					<div style="font-weight:500;"><?php echo esc_html( $leads_svc->mask_value( $lead->wa_phone ) ); ?></div>
				<?php endif; ?>
				<?php if ( $lead->phone ) : ?>
					<div style="font-size:11px;color:var(--rt-secondary);"><?php echo esc_html( $leads_svc->mask_value( $lead->phone ) ); ?></div>
				<?php endif; ?>
				<?php if ( $lead->email ) : ?>
					<div style="font-size:11px;color:var(--rt-secondary);"><?php echo esc_html( $lead->email ); ?></div>
				<?php endif; ?>
			</td>
			<td>
				<select class="rt-wa-form-control rt-wa-lead-status" data-lead-id="<?php echo esc_attr( $lead->id ); ?>" style="padding:4px 8px;font-size:12px;min-width:110px;">
					<?php foreach ( $statuses as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $lead->status, $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
			<td style="font-size:13px;"><?php echo esc_html( ucfirst( $lead->source ?: __( 'Direct', 'zaaed-click2chat' ) ) ); ?></td>
			<td style="font-size:13px;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo esc_html( $lead->campaign ?: '—' ); ?></td>
			<td style="text-align:right;font-weight:700;">
				<?php echo esc_html( number_format_i18n( (float) $lead->lead_value, 2 ) ); ?>
				<span style="font-size:11px;color:var(--rt-secondary);font-weight:400;"><?php echo esc_html( $lead->currency ?: $lead_currency ); ?></span>
			</td>
			<td style="font-size:13px;color:var(--rt-secondary);"><?php echo esc_html( date_i18n( 'M j, Y', strtotime( $lead->created_at ) ) ); ?></td>
			<td style="text-align:right;white-space:nowrap;">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-leads&lead_id=' . $lead->id ) ); ?>" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary" title="<?php esc_attr_e( 'Open Lead', 'zaaed-click2chat' ); ?>">
					<span class="dashicons dashicons-visibility" style="font-size:14px;width:14px;height:14px;"></span>
				</a>
				<button type="button" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary rt-wa-lead-delete" data-lead-id="<?php echo esc_attr( $lead->id ); ?>" data-name="<?php echo esc_attr( $lead->name ); ?>" title="<?php esc_attr_e( 'Delete Lead', 'zaaed-click2chat' ); ?>">
					<span class="dashicons dashicons-trash" style="font-size:14px;width:14px;height:14px;"></span>
				</button>
			</td>
		</tr>
		<?php
	endforeach;
endif;
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
