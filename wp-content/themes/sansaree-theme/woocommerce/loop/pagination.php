<?php
/**
 * Pagination - Show numbered pagination for catalog pages
 *
 * Overrides WooCommerce's default loop/pagination.php to use the
 * Sansaree theme's .tf-pagination-wrap and .tf-pagination-list markup.
 *
 * @package sansaree-theme
 * @version 9.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$total   = isset( $total ) ? $total : wc_get_loop_prop( 'total_pages' );
$current = isset( $current ) ? $current : wc_get_loop_prop( 'current_page' );
$base    = isset( $base ) ? $base : esc_url_raw( str_replace( 999999999, '%#%', remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) ) ) );
$format  = isset( $format ) ? $format : '';

if ( $total <= 1 ) {
	return;
}

$links = paginate_links(
	apply_filters(
		'woocommerce_pagination_args',
		array(
			'base'      => $base,
			'format'    => $format,
			'add_args'  => false,
			'current'   => max( 1, $current ),
			'total'     => $total,
			'prev_text' => '<span class="icon icon-arrow-left"></span>',
			'next_text' => '<span class="icon icon-arrow-right"></span>',
			'type'      => 'array',
			'end_size'  => 2,
			'mid_size'  => 2,
		)
	)
);

if ( empty( $links ) || ! is_array( $links ) ) {
	return;
}
?>
<nav class="woocommerce-pagination tf-pagination-wrap" aria-label="<?php esc_attr_e( 'Product Pagination', 'woocommerce' ); ?>">
	<ul class="tf-pagination-list">
		<?php foreach ( $links as $link ) : ?>
			<?php
			$is_current = strpos( $link, 'current' ) !== false;
			$link       = str_replace( 'page-numbers', 'pagination-link animate-hover-btn', $link );
			?>
			<li class="<?php echo $is_current ? 'active' : ''; ?>">
				<?php echo wp_kses_post( $link ); ?>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
