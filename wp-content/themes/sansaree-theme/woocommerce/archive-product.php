<?php
/**
 * The Template for displaying product archives, including the main shop page
 *
 * Overrides WooCommerce's default archive-product.php to match the Sansaree
 * theme layout while retaining all native WooCommerce functionality (sorting,
 * pagination, notices, category/attribute/price/stock filtering, Quick Add,
 * Quick View, and Cart Drawer integration).
 *
 * @package sansaree-theme
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

// Determine clean base URL (without /page/N/) for filter form & reset links.
$base_shop_url = wc_get_page_permalink( 'shop' );
if ( is_product_taxonomy() ) {
	$queried = get_queried_object();
	if ( $queried instanceof WP_Term ) {
		$term_link = get_term_link( $queried );
		if ( ! is_wp_error( $term_link ) ) {
			$base_shop_url = $term_link;
		}
	}
}

// Active filter values from query string.
$current_orderby = isset( $_GET['orderby'] ) ? sanitize_text_field( wp_unslash( $_GET['orderby'] ) ) : apply_filters( 'woocommerce_default_catalog_orderby', get_option( 'woocommerce_default_catalog_orderby', 'menu_order' ) );
$active_cats     = isset( $_GET['filter_cat'] ) ? array_filter( array_map( 'sanitize_title', (array) wp_unslash( $_GET['filter_cat'] ) ) ) : array();
$active_stock    = isset( $_GET['filter_stock'] ) ? sanitize_key( wp_unslash( $_GET['filter_stock'] ) ) : '';
$active_on_sale  = ! empty( $_GET['on_sale'] );
$active_search   = get_search_query();

// Price bounds across published products.
$price_bounds = function_exists( 'sansaree_get_shop_price_bounds' )
	? sansaree_get_shop_price_bounds()
	: array( 'min' => 0, 'max' => 50000 );

$range_min = (int) $price_bounds['min'];
$range_max = max( $range_min + 1, (int) $price_bounds['max'] );

$req_min_price = isset( $_GET['min_price'] ) && '' !== $_GET['min_price'] ? max( $range_min, (int) $_GET['min_price'] ) : $range_min;
$req_max_price = isset( $_GET['max_price'] ) && '' !== $_GET['max_price'] ? min( $range_max, (int) $_GET['max_price'] ) : $range_max;
$has_price_filter = ( isset( $_GET['min_price'] ) && '' !== $_GET['min_price'] && $req_min_price > $range_min )
	|| ( isset( $_GET['max_price'] ) && '' !== $_GET['max_price'] && $req_max_price < $range_max );

// Registered WooCommerce product attributes.
$attribute_taxonomies = function_exists( 'wc_get_attribute_taxonomies' ) ? wc_get_attribute_taxonomies() : array();
$active_attributes    = array();
if ( ! empty( $attribute_taxonomies ) ) {
	foreach ( $attribute_taxonomies as $tax ) {
		$param_key = 'filter_' . $tax->attribute_name;
		if ( ! empty( $_GET[ $param_key ] ) ) {
			$raw_vals = is_array( $_GET[ $param_key ] )
				? wp_unslash( $_GET[ $param_key ] )
				: explode( ',', sanitize_text_field( wp_unslash( $_GET[ $param_key ] ) ) );
			$vals = array_filter( array_map( 'sanitize_title', (array) $raw_vals ) );
			if ( ! empty( $vals ) ) {
				$active_attributes[ $tax->attribute_name ] = $vals;
			}
		}
	}
}

$has_any_filter = ! empty( $active_cats ) || ! empty( $active_stock ) || $active_on_sale || $has_price_filter || ! empty( $active_attributes ) || ! empty( $active_search );

// Sorting options matching WooCommerce catalog ordering.
$catalog_orderby_options = apply_filters(
	'woocommerce_catalog_orderby',
	array(
		'menu_order' => __( 'Default sorting', 'woocommerce' ),
		'popularity' => __( 'Sort by popularity', 'woocommerce' ),
		'rating'     => __( 'Sort by average rating', 'woocommerce' ),
		'date'       => __( 'Sort by latest', 'woocommerce' ),
		'price'      => __( 'Sort by price: low to high', 'woocommerce' ),
		'price-desc' => __( 'Sort by price: high to low', 'woocommerce' ),
	)
);
$current_orderby_label = isset( $catalog_orderby_options[ $current_orderby ] )
	? $catalog_orderby_options[ $current_orderby ]
	: reset( $catalog_orderby_options );

$total_products  = (int) wc_get_loop_prop( 'total' );
$currency_symbol = html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' );
?>

<!-- page-title -->
<div class="tf-page-title sansaree-shop-page-title">
	<div class="container-full">
		<div class="heading text-center"><?php woocommerce_page_title(); ?></div>
		<?php
		woocommerce_breadcrumb(
			array(
				'delimiter'   => '<li aria-hidden="true"><i class="icon-arrow-right"></i></li>',
				'wrap_before' => '<ul class="breadcrumbs d-flex align-items-center justify-content-center">',
				'wrap_after'  => '</ul>',
				'before'      => '<li>',
				'after'       => '</li>',
				'home'        => esc_html__( 'Home', 'sansaree-theme' ),
			)
		);
		?>
		<?php if ( apply_filters( 'woocommerce_show_page_description', true ) ) : ?>
			<div class="sansaree-archive-description text-center mt_10">
				<?php do_action( 'woocommerce_archive_description' ); ?>
			</div>
		<?php endif; ?>
	</div>
</div>
<!-- /page-title -->

<!-- Section Product -->
<section class="flat-spacing-2 sansaree-shop-section">
	<div class="container">
		<?php
		/**
		 * Hook: woocommerce_before_main_content (custom wrapper kept minimal; breadcrumb already rendered above).
		 */
		if ( function_exists( 'woocommerce_output_all_notices' ) ) {
			woocommerce_output_all_notices();
		}
		?>

		<!-- Shop Controls -->
		<div class="tf-shop-control grid-3 align-items-center">
			<div class="tf-control-filter">
				<a href="#filterShop"
					data-bs-toggle="offcanvas"
					aria-controls="filterShop"
					class="tf-btn-filter">
					<span class="icon icon-filter"></span>
					<span class="text"><?php esc_html_e( 'Filter', 'sansaree-theme' ); ?></span>
				</a>
			</div>

			<ul class="tf-control-layout d-flex justify-content-center">
				<li class="tf-view-layout-switch sw-layout-list" data-value-layout="list" title="<?php esc_attr_e( 'List View', 'sansaree-theme' ); ?>">
					<div class="item"><span class="icon icon-list"></span></div>
				</li>
				<li class="tf-view-layout-switch sw-layout-2" data-value-layout="tf-col-2" title="<?php esc_attr_e( '2 Columns', 'sansaree-theme' ); ?>">
					<div class="item"><span class="icon icon-grid-2"></span></div>
				</li>
				<li class="tf-view-layout-switch sw-layout-3" data-value-layout="tf-col-3" title="<?php esc_attr_e( '3 Columns', 'sansaree-theme' ); ?>">
					<div class="item"><span class="icon icon-grid-3"></span></div>
				</li>
				<li class="tf-view-layout-switch sw-layout-4 active" data-value-layout="tf-col-4" title="<?php esc_attr_e( '4 Columns', 'sansaree-theme' ); ?>">
					<div class="item"><span class="icon icon-grid-4"></span></div>
				</li>
				<li class="tf-view-layout-switch sw-layout-5" data-value-layout="tf-col-5" title="<?php esc_attr_e( '5 Columns', 'sansaree-theme' ); ?>">
					<div class="item"><span class="icon icon-grid-5"></span></div>
				</li>
				<li class="tf-view-layout-switch sw-layout-6" data-value-layout="tf-col-6" title="<?php esc_attr_e( '6 Columns', 'sansaree-theme' ); ?>">
					<div class="item"><span class="icon icon-grid-6"></span></div>
				</li>
			</ul>

			<div class="tf-control-sorting d-flex justify-content-end">
				<div class="tf-dropdown-sort" data-bs-toggle="dropdown" aria-expanded="false">
					<div class="btn-select">
						<span class="text-sort-value"><?php echo esc_html( $current_orderby_label ); ?></span>
						<span class="icon icon-arrow-down"></span>
					</div>
					<div class="dropdown-menu">
						<?php foreach ( $catalog_orderby_options as $id => $name ) : ?>
							<?php
							$sort_url = add_query_arg( 'orderby', $id, remove_query_arg( 'paged' ) );
							?>
							<a href="<?php echo esc_url( $sort_url ); ?>"
								class="select-item <?php echo ( $current_orderby === $id ) ? 'active' : ''; ?>"
								data-sort-value="<?php echo esc_attr( $id ); ?>">
								<span class="text-value-item"><?php echo esc_html( $name ); ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
		<!-- /Shop Controls -->

		<!-- Meta Filter & Product Count -->
		<div class="wrapper-control-shop gridLayout-wrapper">
			<div class="meta-filter-shop">
				<div id="product-count-grid" class="count-text">
					<span class="count"><?php echo esc_html( $total_products ); ?></span>
					<?php echo esc_html( _n( 'Product Found', 'Products Found', $total_products, 'sansaree-theme' ) ); ?>
				</div>

				<?php if ( $has_any_filter ) : ?>
					<div id="applied-filters">
						<?php if ( ! empty( $active_search ) ) : ?>
							<a href="<?php echo esc_url( remove_query_arg( 's' ) ); ?>" class="filter-tag">
								<?php echo esc_html( sprintf( __( 'Search: "%s"', 'sansaree-theme' ), $active_search ) ); ?>
								<span class="remove-tag icon-close"></span>
							</a>
						<?php endif; ?>

						<?php foreach ( $active_cats as $cat_slug ) : ?>
							<?php
							$cat_term = get_term_by( 'slug', $cat_slug, 'product_cat' );
							$cat_name = $cat_term ? $cat_term->name : $cat_slug;
							$remaining = array_values( array_diff( $active_cats, array( $cat_slug ) ) );
							$remove_url = empty( $remaining )
								? remove_query_arg( 'filter_cat' )
								: add_query_arg( 'filter_cat', $remaining );
							?>
							<a href="<?php echo esc_url( $remove_url ); ?>" class="filter-tag">
								<?php echo esc_html( $cat_name ); ?>
								<span class="remove-tag icon-close"></span>
							</a>
						<?php endforeach; ?>

						<?php if ( $has_price_filter ) : ?>
							<a href="<?php echo esc_url( remove_query_arg( array( 'min_price', 'max_price' ) ) ); ?>" class="filter-tag">
								<?php echo esc_html( $currency_symbol . $req_min_price . ' - ' . $currency_symbol . $req_max_price ); ?>
								<span class="remove-tag icon-close"></span>
							</a>
						<?php endif; ?>

						<?php if ( ! empty( $active_stock ) ) : ?>
							<a href="<?php echo esc_url( remove_query_arg( 'filter_stock' ) ); ?>" class="filter-tag">
								<?php echo ( 'instock' === $active_stock ) ? esc_html__( 'In Stock', 'sansaree-theme' ) : esc_html__( 'Out of Stock', 'sansaree-theme' ); ?>
								<span class="remove-tag icon-close"></span>
							</a>
						<?php endif; ?>

						<?php if ( $active_on_sale ) : ?>
							<a href="<?php echo esc_url( remove_query_arg( 'on_sale' ) ); ?>" class="filter-tag on-sale">
								<?php esc_html_e( 'On Sale', 'sansaree-theme' ); ?>
								<span class="remove-tag icon-close"></span>
							</a>
						<?php endif; ?>

						<?php foreach ( $active_attributes as $attr_name => $slugs ) : ?>
							<?php
							$taxonomy = wc_attribute_taxonomy_name( $attr_name );
							$param    = 'filter_' . $attr_name;
							foreach ( $slugs as $slug ) :
								$term      = get_term_by( 'slug', $slug, $taxonomy );
								$term_name = $term ? $term->name : $slug;
								$remaining = array_values( array_diff( $slugs, array( $slug ) ) );
								$remove_url = empty( $remaining )
									? remove_query_arg( $param )
									: add_query_arg( $param, implode( ',', $remaining ) );
								?>
								<a href="<?php echo esc_url( $remove_url ); ?>" class="filter-tag">
									<?php echo esc_html( $term_name ); ?>
									<span class="remove-tag icon-close"></span>
								</a>
							<?php endforeach; ?>
						<?php endforeach; ?>
					</div>

					<a href="<?php echo esc_url( $base_shop_url ); ?>" id="remove-all" class="remove-all-filters">
						<?php esc_html_e( 'Remove All', 'sansaree-theme' ); ?>
						<i class="icon icon-close"></i>
					</a>
				<?php endif; ?>
			</div>

			<?php if ( woocommerce_product_loop() ) : ?>
				<?php do_action( 'woocommerce_before_shop_loop' ); ?>

				<div class="wrapper-shop tf-grid-layout tf-col-4" id="gridLayout">
					<?php
					if ( wc_get_loop_prop( 'total' ) ) {
						while ( have_posts() ) {
							the_post();
							do_action( 'woocommerce_shop_loop' );
							wc_get_template_part( 'content', 'product' );
						}
					}
					?>
				</div>

				<?php do_action( 'woocommerce_after_shop_loop' ); ?>
			<?php else : ?>
				<div class="sansaree-no-products text-center py-5">
					<?php do_action( 'woocommerce_no_products_found' ); ?>
					<?php if ( $has_any_filter ) : ?>
						<a href="<?php echo esc_url( $base_shop_url ); ?>" class="tf-btn btn-fill animate-hover-btn radius-3 mt_20">
							<span><?php esc_html_e( 'Reset All Filters', 'sansaree-theme' ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<!-- /Section Product -->

<!-- Filter Offcanvas -->
<div class="offcanvas offcanvas-start canvas-filter" id="filterShop" tabindex="-1" aria-labelledby="filterShopLabel">
	<div class="canvas-wrapper">
		<header class="canvas-header">
			<div class="filter-icon">
				<span class="icon icon-filter"></span>
				<span id="filterShopLabel"><?php esc_html_e( 'Filter', 'sansaree-theme' ); ?></span>
			</div>
			<span class="icon-close icon-close-popup" data-bs-dismiss="offcanvas" aria-label="<?php esc_attr_e( 'Close', 'sansaree-theme' ); ?>"></span>
		</header>

		<div class="canvas-body">
			<form method="get" action="<?php echo esc_url( $base_shop_url ); ?>" id="sansaree-shop-filter-form">
				<?php if ( ! empty( $current_orderby ) ) : ?>
					<input type="hidden" name="orderby" value="<?php echo esc_attr( $current_orderby ); ?>">
				<?php endif; ?>
				<?php if ( ! empty( $active_search ) ) : ?>
					<input type="hidden" name="s" value="<?php echo esc_attr( $active_search ); ?>">
					<input type="hidden" name="post_type" value="product">
				<?php endif; ?>

				<!-- Categories -->
				<?php
				$product_categories = get_terms(
					array(
						'taxonomy'   => 'product_cat',
						'hide_empty' => true,
						'orderby'    => 'name',
						'order'      => 'ASC',
					)
				);
				if ( ! is_wp_error( $product_categories ) && ! empty( $product_categories ) ) :
					?>
					<div class="widget-facet wd-categories">
						<div class="facet-title" data-bs-target="#filter-categories" data-bs-toggle="collapse" aria-expanded="true" aria-controls="filter-categories">
							<span><?php esc_html_e( 'Product Categories', 'sansaree-theme' ); ?></span>
							<span class="icon icon-arrow-up"></span>
						</div>
						<div id="filter-categories" class="collapse show">
							<ul class="list-categoris current-scrollbar mb_36">
								<?php foreach ( $product_categories as $cat ) : ?>
									<?php
									if ( 'uncategorized' === $cat->slug && 0 === (int) $cat->count ) {
										continue;
									}
									$is_checked = in_array( $cat->slug, $active_cats, true ) || is_product_category( $cat->slug );
									?>
									<li class="list-item d-flex gap-12 align-items-center">
										<input type="checkbox"
											name="filter_cat[]"
											value="<?php echo esc_attr( $cat->slug ); ?>"
											id="cat-<?php echo esc_attr( $cat->slug ); ?>"
											class="tf-check"
											<?php checked( $is_checked ); ?>>
										<label for="cat-<?php echo esc_attr( $cat->slug ); ?>" class="label">
											<span><?php echo esc_html( $cat->name ); ?></span>
											&nbsp;<span>(<?php echo esc_html( $cat->count ); ?>)</span>
										</label>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endif; ?>

				<!-- Price Range -->
				<div class="widget-facet">
					<div class="facet-title" data-bs-target="#filter-price" data-bs-toggle="collapse" aria-expanded="true" aria-controls="filter-price">
						<span><?php esc_html_e( 'Price', 'sansaree-theme' ); ?></span>
						<span class="icon icon-arrow-up"></span>
					</div>
					<div id="filter-price" class="collapse show">
						<div class="widget-price filter-price">
							<div class="price-val-range"
								id="price-value-range"
								data-min="<?php echo esc_attr( $range_min ); ?>"
								data-max="<?php echo esc_attr( $range_max ); ?>"
								data-start-min="<?php echo esc_attr( $req_min_price ); ?>"
								data-start-max="<?php echo esc_attr( $req_max_price ); ?>"></div>
							<div class="box-title-price">
								<span class="title-price"><?php esc_html_e( 'Price :', 'sansaree-theme' ); ?></span>
								<div class="price-val">
									<?php echo esc_html( $currency_symbol ); ?><span id="price-min-value"><?php echo esc_html( $req_min_price ); ?></span>
									-
									<?php echo esc_html( $currency_symbol ); ?><span id="price-max-value"><?php echo esc_html( $req_max_price ); ?></span>
								</div>
							</div>
							<input type="hidden" name="min_price" id="input-min-price" value="<?php echo $has_price_filter ? esc_attr( $req_min_price ) : ''; ?>">
							<input type="hidden" name="max_price" id="input-max-price" value="<?php echo $has_price_filter ? esc_attr( $req_max_price ) : ''; ?>">
						</div>
					</div>
				</div>

				<!-- Availability & Sale -->
				<div class="widget-facet">
					<div class="facet-title" data-bs-target="#filter-availability" data-bs-toggle="collapse" aria-expanded="true" aria-controls="filter-availability">
						<span><?php esc_html_e( 'Availability', 'sansaree-theme' ); ?></span>
						<span class="icon icon-arrow-up"></span>
					</div>
					<div id="filter-availability" class="collapse show">
						<ul class="tf-filter-group current-scrollbar mb_36">
							<li class="list-item d-flex gap-12 align-items-center">
								<input type="radio"
									name="filter_stock"
									value="instock"
									id="filter-instock"
									class="tf-check"
									<?php checked( $active_stock, 'instock' ); ?>>
								<label for="filter-instock" class="label">
									<span><?php esc_html_e( 'In stock', 'sansaree-theme' ); ?></span>
								</label>
							</li>
							<li class="list-item d-flex gap-12 align-items-center">
								<input type="radio"
									name="filter_stock"
									value="outofstock"
									id="filter-outofstock"
									class="tf-check"
									<?php checked( $active_stock, 'outofstock' ); ?>>
								<label for="filter-outofstock" class="label">
									<span><?php esc_html_e( 'Out of stock', 'sansaree-theme' ); ?></span>
								</label>
							</li>
							<li class="list-item d-flex gap-12 align-items-center">
								<input type="checkbox"
									name="on_sale"
									value="1"
									id="filter-onsale"
									class="tf-check"
									<?php checked( $active_on_sale ); ?>>
								<label for="filter-onsale" class="label">
									<span><?php esc_html_e( 'On Sale', 'sansaree-theme' ); ?></span>
								</label>
							</li>
						</ul>
					</div>
				</div>

				<!-- Dynamic Product Attributes -->
				<?php if ( ! empty( $attribute_taxonomies ) ) : ?>
					<?php foreach ( $attribute_taxonomies as $tax ) : ?>
						<?php
						$taxonomy_name = wc_attribute_taxonomy_name( $tax->attribute_name );
						$terms         = get_terms(
							array(
								'taxonomy'   => $taxonomy_name,
								'hide_empty' => true,
							)
						);
						if ( is_wp_error( $terms ) || empty( $terms ) ) {
							continue;
						}
						$selected_terms = isset( $active_attributes[ $tax->attribute_name ] ) ? $active_attributes[ $tax->attribute_name ] : array();
						$collapse_id    = 'filter-attr-' . esc_attr( $tax->attribute_name );
						?>
						<div class="widget-facet">
							<div class="facet-title" data-bs-target="#<?php echo esc_attr( $collapse_id ); ?>" data-bs-toggle="collapse" aria-expanded="true" aria-controls="<?php echo esc_attr( $collapse_id ); ?>">
								<span><?php echo esc_html( $tax->attribute_label ); ?></span>
								<span class="icon icon-arrow-up"></span>
							</div>
							<div id="<?php echo esc_attr( $collapse_id ); ?>" class="collapse show">
								<ul class="tf-filter-group current-scrollbar mb_36">
									<?php foreach ( $terms as $term ) : ?>
										<li class="list-item d-flex gap-12 align-items-center">
											<input type="checkbox"
												name="filter_<?php echo esc_attr( $tax->attribute_name ); ?>[]"
												value="<?php echo esc_attr( $term->slug ); ?>"
												id="attr-<?php echo esc_attr( $tax->attribute_name . '-' . $term->slug ); ?>"
												class="tf-check"
												<?php checked( in_array( $term->slug, $selected_terms, true ) ); ?>>
											<label for="attr-<?php echo esc_attr( $tax->attribute_name . '-' . $term->slug ); ?>" class="label">
												<span><?php echo esc_html( $term->name ); ?></span>
												&nbsp;<span>(<?php echo esc_html( $term->count ); ?>)</span>
											</label>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>

				<div class="sansaree-filter-actions d-flex gap-10 mt_20">
					<button type="submit" class="tf-btn btn-fill animate-hover-btn radius-3 w-100 justify-content-center">
						<span><?php esc_html_e( 'Apply Filters', 'sansaree-theme' ); ?></span>
					</button>
					<a href="<?php echo esc_url( $base_shop_url ); ?>" class="tf-btn btn-outline radius-3 w-100 justify-content-center">
						<span><?php esc_html_e( 'Reset', 'sansaree-theme' ); ?></span>
					</a>
				</div>
			</form>
		</div>
	</div>
</div>
<!-- /Filter Offcanvas -->

<?php
get_footer( 'shop' );
