<?php
/**
 * The template for displaying product content within loops
 *
 * Overrides WooCommerce's default content-product.php to render the
 * Sansaree theme's .card-product markup while preserving WooCommerce
 * product classes, pricing, stock, sale badges, Quick Add, and Quick View.
 *
 * @package sansaree-theme
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$product_id        = $product->get_id();
$product_title     = $product->get_name();
$product_permalink = get_permalink( $product_id );

$main_image_url = get_the_post_thumbnail_url( $product_id, 'woocommerce_thumbnail' );
if ( ! $main_image_url ) {
	$main_image_url = wc_placeholder_img_src( 'woocommerce_thumbnail' );
}

$gallery_image_ids = $product->get_gallery_image_ids();
$has_hover_img     = ! empty( $gallery_image_ids ) && ! empty( $gallery_image_ids[0] );
$hover_image_url   = $has_hover_img
	? wp_get_attachment_image_url( $gallery_image_ids[0], 'woocommerce_thumbnail' )
	: '';

$card_classes = array( 'card-product', 'fl-item' );
if ( ! $has_hover_img ) {
	$card_classes[] = 'none-hover';
}

// Calculate discount percentage for simple products on sale.
$discount_pct = 0;
if ( $product->is_on_sale() && $product->is_type( 'simple' ) ) {
	$regular_price = (float) $product->get_regular_price();
	$sale_price    = (float) $product->get_sale_price();
	if ( $regular_price > 0 && $sale_price < $regular_price ) {
		$discount_pct = (int) round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
	}
}

$can_quick_add = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
$short_desc    = $product->get_short_description();
if ( empty( $short_desc ) ) {
	$short_desc = wp_trim_words( wp_strip_all_tags( $product->get_description() ), 22, '...' );
} else {
	$short_desc = wp_trim_words( wp_strip_all_tags( $short_desc ), 22, '...' );
}
?>
<div <?php wc_product_class( $card_classes, $product ); ?>
	data-availability="<?php echo $product->is_in_stock() ? 'In stock' : 'Out of stock'; ?>">
	<div class="card-product-wrapper">
		<a href="<?php echo esc_url( $product_permalink ); ?>" class="product-img">
			<img class="img-product lazyload"
				data-src="<?php echo esc_url( $main_image_url ); ?>"
				src="<?php echo esc_url( $main_image_url ); ?>"
				alt="<?php echo esc_attr( $product_title ); ?>">
			<?php if ( $has_hover_img && $hover_image_url ) : ?>
				<img class="img-hover lazyload"
					data-src="<?php echo esc_url( $hover_image_url ); ?>"
					src="<?php echo esc_url( $hover_image_url ); ?>"
					alt="<?php echo esc_attr( $product_title ); ?>">
			<?php endif; ?>
		</a>

		<?php if ( ! $product->is_in_stock() ) : ?>
			<div class="on-sale-wrap text-end">
				<div class="on-sale-item sold-out-badge">
					<?php esc_html_e( 'Sold Out', 'sansaree-theme' ); ?>
				</div>
			</div>
		<?php elseif ( $product->is_on_sale() ) : ?>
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

		<div class="list-product-btn">
			<?php if ( $can_quick_add ) : ?>
				<a href="#quick_add"
					data-bs-toggle="modal"
					class="box-icon bg_white quick-add tf-btn-loading"
					data-product-id="<?php echo esc_attr( $product_id ); ?>"
					data-product-title="<?php echo esc_attr( $product_title ); ?>"
					data-product-price="<?php echo esc_attr( $product->get_price() ); ?>"
					data-product-image="<?php echo esc_url( $main_image_url ); ?>"
					data-product-url="<?php echo esc_url( $product_permalink ); ?>"
					data-product-stock="<?php echo esc_attr( $product->get_stock_quantity() ); ?>">
					<span class="icon icon-bag"></span>
					<span class="tooltip"><?php esc_html_e( 'Quick Add', 'sansaree-theme' ); ?></span>
				</a>
			<?php else : ?>
				<a href="<?php echo esc_url( $product_permalink ); ?>"
					class="box-icon bg_white tf-btn-loading">
					<span class="icon icon-bag"></span>
					<span class="tooltip">
						<?php echo $product->is_type( 'variable' ) ? esc_html__( 'Select Options', 'sansaree-theme' ) : esc_html__( 'View Product', 'sansaree-theme' ); ?>
					</span>
				</a>
			<?php endif; ?>

			<a href="#quick_view"
				data-bs-toggle="modal"
				class="box-icon bg_white quickview tf-btn-loading"
				data-product-id="<?php echo esc_attr( $product_id ); ?>">
				<span class="icon icon-view"></span>
				<span class="tooltip"><?php esc_html_e( 'Quick View', 'sansaree-theme' ); ?></span>
			</a>
		</div>
	</div>

	<div class="card-product-info">
		<a href="<?php echo esc_url( $product_permalink ); ?>" class="title link">
			<?php echo esc_html( $product_title ); ?>
		</a>

		<span class="price">
			<?php if ( $product->is_on_sale() && $product->is_type( 'simple' ) && $product->get_regular_price() ) : ?>
				<span class="old-price">
					<?php echo wp_kses_post( wc_price( $product->get_regular_price() ) ); ?>
				</span>
				<span class="current-price">
					<?php echo wp_kses_post( wc_price( $product->get_sale_price() ) ); ?>
				</span>
			<?php else : ?>
				<span class="current-price">
					<?php echo wp_kses_post( $product->get_price_html() ); ?>
				</span>
			<?php endif; ?>
		</span>

		<?php if ( ! empty( $short_desc ) ) : ?>
			<p class="description sansaree-list-only">
				<?php echo esc_html( $short_desc ); ?>
			</p>
		<?php endif; ?>

		<div class="sansaree-list-actions sansaree-list-only">
			<?php if ( $can_quick_add ) : ?>
				<a href="#quick_add"
					data-bs-toggle="modal"
					class="tf-btn btn-fill animate-hover-btn radius-3 quick-add"
					data-product-id="<?php echo esc_attr( $product_id ); ?>"
					data-product-title="<?php echo esc_attr( $product_title ); ?>"
					data-product-price="<?php echo esc_attr( $product->get_price() ); ?>"
					data-product-image="<?php echo esc_url( $main_image_url ); ?>"
					data-product-url="<?php echo esc_url( $product_permalink ); ?>"
					data-product-stock="<?php echo esc_attr( $product->get_stock_quantity() ); ?>">
					<span><?php esc_html_e( 'Quick Add', 'sansaree-theme' ); ?></span>
				</a>
			<?php else : ?>
				<a href="<?php echo esc_url( $product_permalink ); ?>"
					class="tf-btn btn-fill animate-hover-btn radius-3">
					<span><?php echo $product->is_type( 'variable' ) ? esc_html__( 'Select Options', 'sansaree-theme' ) : esc_html__( 'View Product', 'sansaree-theme' ); ?></span>
				</a>
			<?php endif; ?>
			<a href="#quick_view"
				data-bs-toggle="modal"
				class="tf-btn btn-outline radius-3 quickview"
				data-product-id="<?php echo esc_attr( $product_id ); ?>">
				<span><?php esc_html_e( 'Quick View', 'sansaree-theme' ); ?></span>
			</a>
		</div>
	</div>
</div>
<?php
// Keep $product global intact.
