<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<div class="rt-wa-page active" id="rt-wa-page-leads" data-currency="<?php echo esc_attr( $lead_currency ); ?>">
	<div class="rt-wa-page-header">
		<h2 class="rt-wa-page-title"><?php esc_html_e( 'Lead Pipeline', 'zaaed-click2chat' ); ?></h2>
		<p class="rt-wa-page-subtitle"><?php esc_html_e( 'Track your WhatsApp leads from first conversation signal to won opportunity.', 'zaaed-click2chat' ); ?></p>
	</div>

	<div class="rt-wa-kpi-grid">
		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(0,74,198,0.08);color:var(--rt-primary);">
					<span class="dashicons dashicons-megaphone"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Total Leads', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value" data-kpi="total-leads"><?php echo esc_html( number_format_i18n( $kpis['total_leads'] ) ); ?></h3>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(37,99,235,0.08);color:#2563eb;">
					<span class="dashicons dashicons-plus-alt2"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'New Signals', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value" data-kpi="new-leads"><?php echo esc_html( number_format_i18n( $kpis['new_leads'] ) ); ?></h3>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(245,158,11,0.1);color:#f59e0b;">
					<span class="dashicons dashicons-phone"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Contacted', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value" data-kpi="contacted-leads"><?php echo esc_html( number_format_i18n( $kpis['contacted_leads'] ) ); ?></h3>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(139,92,246,0.1);color:#8b5cf6;">
					<span class="dashicons dashicons-filter"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Qualified', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value" data-kpi="qualified-leads"><?php echo esc_html( number_format_i18n( $kpis['qualified_leads'] ) ); ?></h3>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(16,185,129,0.1);color:var(--rt-success);">
					<span class="dashicons dashicons-yes-alt"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Won Opportunities', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value" data-kpi="won-leads"><?php echo esc_html( number_format_i18n( $kpis['won_leads'] ) ); ?></h3>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(239,68,68,0.1);color:var(--rt-error);">
					<span class="dashicons dashicons-dismiss"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Lost', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value" data-kpi="lost-leads"><?php echo esc_html( number_format_i18n( $kpis['lost_leads'] ) ); ?></h3>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(0,74,198,0.08);color:var(--rt-primary);">
					<span class="dashicons dashicons-money-alt"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Won Value', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value" data-kpi="won-value"><?php echo esc_html( number_format_i18n( $kpis['won_value'], 2 ) . ' ' . $lead_currency ); ?></h3>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(86,94,116,0.08);color:var(--rt-secondary);">
					<span class="dashicons dashicons-randomize"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Signal → Lead Rate', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value" data-kpi="click-to-lead-rate"><?php echo esc_html( $kpis['click_to_lead_rate'] ); ?>%</h3>
		</div>

		<div class="rt-wa-kpi-card">
			<div class="rt-wa-kpi-header">
				<div class="rt-wa-kpi-icon" style="background:rgba(16,185,129,0.1);color:var(--rt-success);">
					<span class="dashicons dashicons-chart-line"></span>
				</div>
			</div>
			<p class="rt-wa-kpi-label"><?php esc_html_e( 'Lead → Won Rate', 'zaaed-click2chat' ); ?></p>
			<h3 class="rt-wa-kpi-value" data-kpi="lead-to-won-rate"><?php echo esc_html( $kpis['lead_to_won_rate'] ); ?>%</h3>
		</div>
	</div>

	<div class="rt-wa-toolbar" style="margin:24px 0 16px;">
		<form method="get" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
			<input type="hidden" name="page" value="zaaed-wa-leads">
			<input type="hidden" name="view" value="<?php echo esc_attr( $view ); ?>">
			<input type="text" name="search" class="rt-wa-form-control rt-wa-lead-search" style="width:220px;" placeholder="<?php esc_attr_e( 'Search lead signals...', 'zaaed-click2chat' ); ?>" value="<?php echo esc_attr( $search ); ?>">
			<select name="status" class="rt-wa-form-control rt-wa-lead-status-filter" style="width:150px;">
				<option value=""><?php esc_html_e( 'All Statuses', 'zaaed-click2chat' ); ?></option>
				<?php foreach ( $statuses as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $status_filter, $key ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
			<select name="campaign" class="rt-wa-form-control rt-wa-lead-campaign-filter" style="width:160px;">
				<option value=""><?php esc_html_e( 'All Campaigns', 'zaaed-click2chat' ); ?></option>
				<?php foreach ( $campaigns as $campaign ) : ?>
					<option value="<?php echo esc_attr( $campaign ); ?>" <?php selected( $campaign_filter, $campaign ); ?>><?php echo esc_html( $campaign ); ?></option>
				<?php endforeach; ?>
			</select>
			<select name="source" class="rt-wa-form-control rt-wa-lead-source-filter" style="width:150px;">
				<option value=""><?php esc_html_e( 'All Sources', 'zaaed-click2chat' ); ?></option>
				<?php foreach ( $sources as $source ) : ?>
					<option value="<?php echo esc_attr( $source ); ?>" <?php selected( $source_filter, $source ); ?>><?php echo esc_html( ucfirst( $source ) ); ?></option>
				<?php endforeach; ?>
			</select>
			<button type="submit" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-primary"><?php esc_html_e( 'Apply', 'zaaed-click2chat' ); ?></button>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=zaaed-wa-leads' ) ); ?>" class="rt-wa-btn rt-wa-btn-sm rt-wa-btn-secondary"><?php esc_html_e( 'Clear', 'zaaed-click2chat' ); ?></a>
		</form>
	</div>

	<div class="rt-wa-toolbar" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px;">
		<div class="rt-wa-chart-toggles" role="group" aria-label="<?php esc_attr_e( 'Lead view', 'zaaed-click2chat' ); ?>">
			<a href="<?php echo esc_url( add_query_arg( 'view', 'list' ) ); ?>" class="rt-wa-chart-toggle <?php echo esc_attr( $view === 'list' ? 'active' : '' ); ?>"><?php esc_html_e( 'List', 'zaaed-click2chat' ); ?></a>
			<a href="<?php echo esc_url( add_query_arg( 'view', 'kanban' ) ); ?>" class="rt-wa-chart-toggle <?php echo esc_attr( $view === 'kanban' ? 'active' : '' ); ?>"><?php esc_html_e( 'Kanban', 'zaaed-click2chat' ); ?></a>
		</div>
		<div style="display:flex;gap:8px;align-items:center;">
			<button type="button" class="rt-wa-btn rt-wa-btn-secondary rt-wa-export-btn" data-table="leads">
				<span class="dashicons dashicons-download" style="font-size:16px;width:16px;height:16px;"></span>
				<?php esc_html_e( 'Export CSV', 'zaaed-click2chat' ); ?>
			</button>
			<button type="button" class="rt-wa-btn rt-wa-btn-primary rt-wa-add-lead">
				<span class="dashicons dashicons-plus-alt2" style="font-size:16px;width:16px;height:16px;"></span>
				<?php esc_html_e( 'Add Lead', 'zaaed-click2chat' ); ?>
			</button>
		</div>
	</div>

	<?php if ( $view === 'kanban' ) : ?>
		<?php include RT_WA_ANALYTICS_PATH . 'modules/shared/views/parts/kanban.php'; ?>
	<?php else : ?>
		<div class="rt-wa-card rt-wa-table-panel" id="rt-wa-leads-list" data-rt-wa-table="leads">
			<div class="rt-wa-table-scroll">
				<table class="rt-wa-table">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Lead', 'zaaed-click2chat' ); ?></th>
							<th><?php esc_html_e( 'Contact', 'zaaed-click2chat' ); ?></th>
							<th><?php esc_html_e( 'Status', 'zaaed-click2chat' ); ?></th>
							<th><?php esc_html_e( 'Source', 'zaaed-click2chat' ); ?></th>
							<th><?php esc_html_e( 'Campaign', 'zaaed-click2chat' ); ?></th>
							<th style="text-align:right;"><?php esc_html_e( 'Value', 'zaaed-click2chat' ); ?></th>
							<th><?php esc_html_e( 'Created', 'zaaed-click2chat' ); ?></th>
							<th style="text-align:right;"><?php esc_html_e( 'Actions', 'zaaed-click2chat' ); ?></th>
						</tr>
					</thead>
					<tbody id="rt-wa-leads-tbody">
						<?php include RT_WA_ANALYTICS_PATH . 'modules/shared/views/parts/lead-rows.php'; ?>
					</tbody>
				</table>
			</div>
			<div class="rt-wa-table-controls">
				<div class="rt-wa-show-selector">
					<label class="rt-wa-show-label" for="rt-wa-show-leads"><?php esc_html_e( 'Rows per page', 'zaaed-click2chat' ); ?></label>
					<select id="rt-wa-show-leads" class="rt-wa-show-select" data-section="leads">
						<option value="10">10</option>
						<option value="20" selected>20</option>
						<option value="50">50</option>
						<option value="100">100</option>
					</select>
				</div>
				<div class="rt-wa-pagination" id="rt-wa-leads-pagination">
					<?php include RT_WA_ANALYTICS_PATH . 'modules/shared/views/parts/table-pagination.php'; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
</div>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
