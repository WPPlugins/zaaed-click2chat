<?php defined( 'ABSPATH' ) || exit; ?>
<?php // phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- View included inside a method; variables are function-local, never global. ?>
<?php
$current_page = isset( $page ) ? max( 1, (int) $page ) : 1;
$total_pages  = isset( $total_pages ) ? max( 1, (int) $total_pages ) : 1;

if ( $total_pages <= 1 ) {
	return;
}
?>
<nav class="rt-wa-pagination-nav" aria-label="<?php esc_attr_e( 'Pagination', 'zaaed-click2chat' ); ?>">
	<?php if ( $current_page > 1 ) : ?>
		<a href="#" class="rt-wa-page-link" data-page="<?php echo esc_attr( $current_page - 1 ); ?>"><?php esc_html_e( 'Prev', 'zaaed-click2chat' ); ?></a>
	<?php else : ?>
		<span class="rt-wa-page-link disabled"><?php esc_html_e( 'Prev', 'zaaed-click2chat' ); ?></span>
	<?php endif; ?>

	<span class="rt-wa-page-info">
	<?php
	echo esc_html(
		sprintf(
		/* translators: 1: current page number, 2: total number of pages. */
			__( 'Page %1$d of %2$d', 'zaaed-click2chat' ),
			$current_page,
			$total_pages
		)
	);
	?>
	</span>

	<?php if ( $current_page < $total_pages ) : ?>
		<a href="#" class="rt-wa-page-link" data-page="<?php echo esc_attr( $current_page + 1 ); ?>"><?php esc_html_e( 'Next', 'zaaed-click2chat' ); ?></a>
	<?php else : ?>
		<span class="rt-wa-page-link disabled"><?php esc_html_e( 'Next', 'zaaed-click2chat' ); ?></span>
	<?php endif; ?>
</nav>
<?php // phpcs:enable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
