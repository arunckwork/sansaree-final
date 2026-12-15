<?php
/**
 * Related Products
 *
 * Overrides WooCommerce's single-product/related.php for the Sansaree theme.
 * Renders related products with thumbnail, badge, product name, and price
 * below the thumbnail — without Quick Add or Quick View buttons.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     sansaree-theme
 * @version     10.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( $related_products ) :
	if ( function_exists( 'wp_increase_content_media_count' ) ) {
		$content_media_count = wp_increase_content_media_count( 0 );
		if ( $content_media_count < wp_omit_loading_attr_threshold() ) {
			wp_increase_content_media_count( wp_omit_loading_attr_threshold() - $content_media_count );
		}
	}
	?>

	<section class="related products">

		<?php
		$heading = apply_filters( 'woocommerce_product_related_products_heading', __( 'Related products', 'woocommerce' ) );

		if ( $heading ) :
			?>
			<h2><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>

		<?php woocommerce_product_loop_start(); ?>

			<?php foreach ( $related_products as $related_product ) : ?>
				<?php
				if ( ! is_a( $related_product, WC_Product::class ) || ! $related_product->is_visible() ) {
					continue;
				}

				$post_object = get_post( $related_product->get_id() );
				setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited, Squiz.PHP.DisallowMultipleAssignments.Found

				$rel_id        = $related_product->get_id();
				$rel_title     = $related_product->get_name();
				$rel_permalink = get_permalink( $rel_id );

				$main_image_url = get_the_post_thumbnail_url( $rel_id, 'woocommerce_thumbnail' );
				if ( ! $main_image_url ) {
					$main_image_url = wc_placeholder_img_src( 'woocommerce_thumbnail' );
				}

				$gallery_image_ids = $related_product->get_gallery_image_ids();
				$has_hover_img     = ! empty( $gallery_image_ids ) && ! empty( $gallery_image_ids[0] );
				$hover_image_url   = $has_hover_img
					? wp_get_attachment_image_url( $gallery_image_ids[0], 'woocommerce_thumbnail' )
					: '';

				$card_classes = array( 'card-product', 'sansaree-related-card' );
				if ( ! $has_hover_img ) {
					$card_classes[] = 'none-hover';
				}

				$discount_pct = 0;
				if ( $related_product->is_on_sale() && $related_product->is_type( 'simple' ) ) {
					$regular_price = (float) $related_product->get_regular_price();
					$sale_price    = (float) $related_product->get_sale_price();
					if ( $regular_price > 0 && $sale_price < $regular_price ) {
						$discount_pct = (int) round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
					}
				}
				?>
				<div <?php wc_product_class( $card_classes, $related_product ); ?>>
					<div class="card-product-wrapper">
						<a href="<?php echo esc_url( $rel_permalink ); ?>" class="product-img">
							<img class="img-product lazyload"
								data-src="<?php echo esc_url( $main_image_url ); ?>"
								src="<?php echo esc_url( $main_image_url ); ?>"
								alt="<?php echo esc_attr( $rel_title ); ?>">
							<?php if ( $has_hover_img && $hover_image_url ) : ?>
								<img class="img-hover lazyload"
									data-src="<?php echo esc_url( $hover_image_url ); ?>"
									src="<?php echo esc_url( $hover_image_url ); ?>"
									alt="<?php echo esc_attr( $rel_title ); ?>">
							<?php endif; ?>
						</a>

						<?php if ( ! $related_product->is_in_stock() ) : ?>
							<div class="on-sale-wrap text-end">
								<div class="on-sale-item sold-out-badge">
									<?php esc_html_e( 'Sold Out', 'sansaree-theme' ); ?>
								</div>
							</div>
						<?php elseif ( $related_product->is_on_sale() ) : ?>
							<div class="on-sale-wrap text-end">
								<div class="on-sale-item">
									<?php
									if ( $discount_pct > 0 ) {
										echo esc_html( '-' . $discount_pct . '%' );
									} else {
										esc_html_e( 'Sale', 'sansaree-theme' );
									}
									?>
								</div>
							</div>
						<?php endif; ?>
					</div>

					<div class="card-product-info">
						<a href="<?php echo esc_url( $rel_permalink ); ?>" class="title link">
							<?php echo esc_html( $rel_title ); ?>
						</a>

						<span class="price">
							<?php if ( $related_product->is_on_sale() && $related_product->is_type( 'simple' ) && $related_product->get_regular_price() ) : ?>
								<span class="old-price">
									<?php echo wp_kses_post( wc_price( $related_product->get_regular_price() ) ); ?>
								</span>
								<span class="current-price">
									<?php echo wp_kses_post( wc_price( $related_product->get_sale_price() ) ); ?>
								</span>
							<?php else : ?>
								<span class="current-price">
									<?php echo wp_kses_post( $related_product->get_price_html() ); ?>
								</span>
							<?php endif; ?>
						</span>
					</div>
				</div>
			<?php endforeach; ?>

		<?php woocommerce_product_loop_end(); ?>

	</section>
	<?php
endif;

wp_reset_postdata();
