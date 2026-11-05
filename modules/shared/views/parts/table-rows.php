<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<?php
$rows            = isset( $rows ) ? $rows : array();
$total_wa_clicks = isset( $total_wa_clicks ) ? (int) $total_wa_clicks : 0;

$empty_messages = array(
	'landing_pages' => __( 'No signal data yet.', 'zaaed-click2chat' ),
	'campaigns'     => __( 'No campaign signals yet.', 'zaaed-click2chat' ),
	'events'        => __( 'No recent WhatsApp signals.', 'zaaed-click2chat' ),
	'sources'       => __( 'No signal data yet.', 'zaaed-click2chat' ),
);

if ( empty( $rows ) ) :
	$colspan = in_array( $section, array( 'landing_pages', 'sources' ), true ) ? 3 : 4;
	$message = isset( $empty_messages[ $section ] ) ? $empty_messages[ $section ] : __( 'No data yet.', 'zaaed-click2chat' );
	rt_wa_render_empty( $colspan, $message );
elseif ( $section === 'landing_pages' ) :
	foreach ( $rows as $row_page ) :
		?>
		<tr>
			<td style="font-weight:500;color:var(--rt-primary);max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo esc_html( $row_page->landing_page ); ?></td>
			<td><?php echo esc_html( number_format_i18n( $row_page->visitors ) ); ?></td>
			<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $row_page->wa_clicks ) ); ?></td>
		</tr>
		<?php
	endforeach;
elseif ( $section === 'campaigns' ) :
	foreach ( $rows as $campaign ) :
		?>
		<tr>
			<td style="font-weight:500;"><?php echo esc_html( $campaign->campaign ); ?></td>
			<td><?php echo esc_html( $campaign->source ); ?></td>
			<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $campaign->clicks ) ); ?></td>
			<td style="text-align:right;font-weight:700;">
				<?php
				$total_c = $total_wa_clicks > 0 ? round( ( $campaign->clicks / $total_wa_clicks ) * 100, 1 ) : 0;
				echo esc_html( $total_c ) . '%';
				?>
			</td>
		</tr>
		<?php
	endforeach;
elseif ( $section === 'events' ) :
	foreach ( $rows as $event ) :
		?>
		<tr>
			<td style="font-size:13px;color:var(--rt-secondary);"><?php echo esc_html( human_time_diff( strtotime( $event->timestamp ), time() + (int) ( get_option( 'gmt_offset' ) * HOUR_IN_SECONDS ) ) . ' ' . __( 'ago', 'zaaed-click2chat' ) ); ?></td>
			<td>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-signal&visitor=' . rawurlencode( $event->visitor_uuid ) ) ); ?>" style="font-weight:500;color:var(--rt-primary);text-decoration:none;">
					<?php echo esc_html( rt_wa_truncate( $event->visitor_uuid, 8 ) ); ?>
				</a>
			</td>
			<td>
			<?php
				$utm_campaign = '';
			if ( $event->utm ) {
				$utm_data     = rt_wa_parse_meta( $event->utm );
				$utm_campaign = isset( $utm_data['utm_campaign'] ) ? $utm_data['utm_campaign'] : __( 'Direct', 'zaaed-click2chat' );
			}
				echo esc_html( $utm_campaign !== '' ? $utm_campaign : __( 'Direct', 'zaaed-click2chat' ) );
			?>
			</td>
			<td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo esc_html( $event->page_url ); ?></td>
		</tr>
		<?php
	endforeach;
elseif ( $section === 'sources' ) :
	foreach ( $rows as $source ) :
		?>
		<tr>
			<td style="font-weight:500;"><?php echo esc_html( ucfirst( $source->source ?: __( 'Direct', 'zaaed-click2chat' ) ) ); ?></td>
			<td><?php echo esc_html( number_format_i18n( $source->visitors ) ); ?></td>
			<td style="text-align:right;"><?php echo esc_html( number_format_i18n( $source->wa_clicks ) ); ?></td>
		</tr>
		<?php
	endforeach;
endif;
// phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
