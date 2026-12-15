<?php
/**
 * Dynamic WooCommerce Shopping Cart Drawer helpers & AJAX handlers.
 *
 * @package sansaree-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Determine the Free Shipping threshold amount from WooCommerce shipping zones.
 *
 * Falls back to a filterable default (999) when no Free Shipping method with a
 * minimum order amount is configured in WooCommerce.
 *
 * @return float
 */
function sansaree_get_free_shipping_threshold() {
	$threshold = 0.0;

	if ( class_exists( 'WC_Shipping_Zones' ) ) {
		$zones   = WC_Shipping_Zones::get_zones();
		$zones[] = array( 'zone_id' => 0 ); // Rest of the World zone.

		foreach ( $zones as $zone_data ) {
			$zone = isset( $zone_data['zone_id'] ) ? new WC_Shipping_Zone( $zone_data['zone_id'] ) : null;
			if ( ! $zone ) {
				continue;
			}
			foreach ( $zone->get_shipping_methods( true ) as $method ) {
				if ( 'free_shipping' === $method->id && isset( $method->min_amount ) && (float) $method->min_amount > 0 ) {
					$threshold = (float) $method->min_amount;
					break 2;
				}
			}
		}
	}

	if ( $threshold <= 0 ) {
		$threshold = 999.0;
	}

	return (float) apply_filters( 'sansaree_free_shipping_threshold', $threshold );
}

/**
 * Render the Free Shipping threshold progress bar and message.
 *
 * @return void
 */
function sansaree_render_cart_threshold_html() {
	$threshold = sansaree_get_free_shipping_threshold();
	$subtotal  = ( function_exists( 'WC' ) && WC()->cart ) ? (float) WC()->cart->get_displayed_subtotal() : 0.0;
	$remaining = max( 0.0, $threshold - $subtotal );
	$percent   = ( $threshold > 0 ) ? min( 100, (int) round( ( $subtotal / $threshold ) * 100 ) ) : 100;
	?>
	<div class="tf-mini-cart-threshold">
		<div class="tf-progress-bar">
			<span style="width: <?php echo esc_attr( $percent ); ?>%;">
				<div class="progress-car">
					<svg xmlns="http://www.w3.org/2000/svg" width="21" height="14" viewBox="0 0 21 14" fill="currentColor">
						<path fill-rule="evenodd" clip-rule="evenodd"
							d="M0 0.875C0 0.391751 0.391751 0 0.875 0H13.5625C14.0457 0 14.4375 0.391751 14.4375 0.875V3.0625H17.3125C17.5867 3.0625 17.845 3.19101 18.0104 3.40969L20.8229 7.12844C20.9378 7.2804 21 7.46572 21 7.65625V11.375C21 11.8582 20.6082 12.25 20.125 12.25H17.7881C17.4278 13.2695 16.4554 14 15.3125 14C14.1696 14 13.1972 13.2695 12.8369 12.25H7.72563C7.36527 13.2695 6.39293 14 5.25 14C4.10706 14 3.13473 13.2695 2.77437 12.25H0.875C0.391751 12.25 0 11.8582 0 11.375V0.875ZM2.77437 10.5C3.13473 9.48047 4.10706 8.75 5.25 8.75C6.39293 8.75 7.36527 9.48046 7.72563 10.5H12.6875V1.75H1.75V10.5H2.77437ZM14.4375 8.89937V4.8125H16.8772L19.25 7.94987V10.5H17.7881C17.4278 9.48046 16.4554 8.75 15.3125 8.75C15.0057 8.75 14.7112 8.80264 14.4375 8.89937ZM5.25 10.5C4.76676 10.5 4.375 10.8918 4.375 11.375C4.375 11.8582 4.76676 12.25 5.25 12.25C5.73323 12.25 6.125 11.8582 6.125 11.375C6.125 10.8918 5.73323 10.5 5.25 10.5ZM15.3125 10.5C14.8293 10.5 14.4375 10.8918 14.4375 11.375C14.4375 11.8582 14.8293 12.25 15.3125 12.25C15.7957 12.25 16.1875 11.8582 16.1875 11.375C16.1875 10.8918 15.7957 10.5 15.3125 10.5Z">
						</path>
					</svg>
				</div>
			</span>
		</div>
		<div class="tf-progress-msg">
			<?php if ( $remaining > 0 ) : ?>
				<?php
				printf(
					/* translators: %s: formatted remaining amount for free shipping */
					esc_html__( 'Buy %s more to enjoy ', 'sansaree-theme' ) . '<span class="fw-6">' . esc_html__( 'Free Shipping', 'sansaree-theme' ) . '</span>',
					'<span class="price fw-6">' . wp_kses_post( wc_price( $remaining ) ) . '</span>'
				);
				?>
			<?php else : ?>
				<?php esc_html_e( 'Congratulations! You\'ve unlocked ', 'sansaree-theme' ); ?><span class="fw-6"><?php esc_html_e( 'Free Shipping', 'sansaree-theme' ); ?></span>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Render the mini-cart items list (or empty cart state).
 *
 * @return void
 */
function sansaree_render_cart_items_html() {
	$cart = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart : null;
	?>
	<div class="tf-mini-cart-items">
		<?php if ( ! $cart || $cart->is_empty() ) : ?>
			<div class="tf-mini-cart-empty text-center py-4">
				<p class="mb-3"><?php esc_html_e( 'Your cart is currently empty.', 'sansaree-theme' ); ?></p>
				<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>"
					class="tf-btn btn-fill animate-hover-btn radius-3 justify-content-center">
					<span><?php esc_html_e( 'Continue shopping', 'sansaree-theme' ); ?></span>
				</a>
			</div>
		<?php else : ?>
			<?php
			foreach ( $cart->get_cart() as $cart_item_key => $cart_item ) :
				$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

				if ( ! $_product || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
					continue;
				}

				$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
				$product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
				$thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_thumbnail' ), $cart_item, $cart_item_key );
				$product_price     = apply_filters( 'woocommerce_cart_item_price', $cart->get_product_price( $_product ), $cart_item, $cart_item_key );
				$item_meta         = wc_get_formatted_cart_item_data( $cart_item );
				$max_qty           = $_product->get_max_purchase_quantity();
				?>
				<div class="tf-mini-cart-item" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>" data-product-id="<?php echo esc_attr( $product_id ); ?>">
					<div class="tf-mini-cart-image">
						<?php if ( $product_permalink ) : ?>
							<a href="<?php echo esc_url( $product_permalink ); ?>">
								<?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php else : ?>
							<?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
					</div>
					<div class="tf-mini-cart-info">
						<?php if ( $product_permalink ) : ?>
							<a class="title link" href="<?php echo esc_url( $product_permalink ); ?>"><?php echo wp_kses_post( $product_name ); ?></a>
						<?php else : ?>
							<span class="title link"><?php echo wp_kses_post( $product_name ); ?></span>
						<?php endif; ?>

						<?php if ( ! empty( $item_meta ) ) : ?>
							<div class="meta-variant"><?php echo wp_kses_post( wp_strip_all_tags( $item_meta ) ); ?></div>
						<?php endif; ?>

						<div class="price fw-6"><?php echo wp_kses_post( $product_price ); ?></div>

						<div class="tf-mini-cart-btns">
							<div class="wg-quantity small">
								<span class="btn-quantity minus-btn" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Decrease quantity', 'sansaree-theme' ); ?>">-</span>
								<input type="text"
									class="tf-mini-cart-qty-input"
									name="cart[<?php echo esc_attr( $cart_item_key ); ?>][qty]"
									value="<?php echo esc_attr( $cart_item['quantity'] ); ?>"
									data-min="1"
									<?php echo ( $max_qty > 0 ) ? 'data-max="' . esc_attr( $max_qty ) . '"' : ''; ?>
									data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>"
									inputmode="numeric"
									aria-label="<?php esc_attr_e( 'Product quantity', 'sansaree-theme' ); ?>">
								<span class="btn-quantity plus-btn" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Increase quantity', 'sansaree-theme' ); ?>">+</span>
							</div>
							<div class="tf-mini-cart-remove" role="button" tabindex="0" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>">
								<?php esc_html_e( 'Remove', 'sansaree-theme' ); ?>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render the mini-cart subtotal row.
 *
 * @return void
 */
function sansaree_render_cart_subtotal_html() {
	$subtotal = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_subtotal() : wc_price( 0 );
	?>
	<div class="tf-cart-totals-discounts">
		<div class="tf-cart-total"><?php esc_html_e( 'Subtotal', 'sansaree-theme' ); ?></div>
		<div class="tf-totals-total-value fw-6"><?php echo wp_kses_post( $subtotal ); ?></div>
	</div>
	<?php
}

/**
 * Render dynamic "You may also like" recommendation slides for the mini-cart drawer.
 *
 * @return void
 */
function sansaree_render_cart_recommendations_html() {
	if ( ! function_exists( 'WC' ) || ! function_exists( 'wc_get_products' ) ) {
		return;
	}

	$cart_product_ids = array();
	$cross_sell_ids   = array();

	if ( WC()->cart ) {
		$cross_sell_ids = WC()->cart->get_cross_sells();
		foreach ( WC()->cart->get_cart() as $cart_item ) {
			$cart_product_ids[] = (int) $cart_item['product_id'];
		}
	}

	$rec_products = array();

	if ( ! empty( $cross_sell_ids ) ) {
		$rec_products = wc_get_products( array(
			'status'  => 'publish',
			'include' => $cross_sell_ids,
			'exclude' => $cart_product_ids,
			'limit'   => 4,
		) );
	}

	if ( count( $rec_products ) < 4 ) {
		$existing_ids = array_merge(
			$cart_product_ids,
			array_map(
				function ( $p ) {
					return $p->get_id();
				},
				$rec_products
			)
		);
		$fallback = wc_get_products( array(
			'status'       => 'publish',
			'limit'        => 4 - count( $rec_products ),
			'exclude'      => $existing_ids,
			'stock_status' => 'instock',
			'orderby'      => 'date',
			'order'        => 'DESC',
		) );
		$rec_products = array_merge( $rec_products, $fallback );
	}

	foreach ( $rec_products as $rec_product ) :
		$rec_id    = $rec_product->get_id();
		$rec_title = $rec_product->get_name();
		$rec_url   = $rec_product->get_permalink();
		$rec_img   = $rec_product->get_image( 'woocommerce_thumbnail' );
		$rec_price = $rec_product->get_price_html();
		?>
		<div class="swiper-slide">
			<div class="tf-minicart-recommendations-item">
				<div class="tf-minicart-recommendations-item-image">
					<a href="<?php echo esc_url( $rec_url ); ?>">
						<?php echo $rec_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</div>
				<div class="tf-minicart-recommendations-item-infos flex-grow-1">
					<a class="title" href="<?php echo esc_url( $rec_url ); ?>"><?php echo esc_html( $rec_title ); ?></a>
					<div class="price"><?php echo wp_kses_post( $rec_price ); ?></div>
				</div>
				<div class="tf-minicart-recommendations-item-quickview">
					<a href="#quick_view"
						data-bs-toggle="modal"
						data-product-id="<?php echo esc_attr( $rec_id ); ?>"
						class="btn-show-quickview quickview hover-tooltip"
						aria-label="<?php esc_attr_e( 'Quick view', 'sansaree-theme' ); ?>">
						<span class="icon icon-view"></span>
					</a>
				</div>
			</div>
		</div>
		<?php
	endforeach;
}

/**
 * Build the complete set of cart drawer and badge HTML fragments.
 *
 * @return array
 */
function sansaree_get_cart_drawer_fragments() {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;

	ob_start();
	sansaree_render_cart_threshold_html();
	$threshold_html = ob_get_clean();

	ob_start();
	sansaree_render_cart_items_html();
	$items_html = ob_get_clean();

	ob_start();
	sansaree_render_cart_subtotal_html();
	$subtotal_html = ob_get_clean();

	return array(
		'.tf-mini-cart-threshold'    => $threshold_html,
		'.tf-mini-cart-items'        => $items_html,
		'.tf-cart-totals-discounts'  => $subtotal_html,
		'span.header-cart-count'     => '<span class="count-box header-cart-count">' . esc_html( $count ) . '</span>',
		'.toolbar-cart-count'        => '<div class="toolbar-count toolbar-cart-count">' . esc_html( $count ) . '</div>',
	);
}

/**
 * AJAX handler — Update cart item quantity inside the mini-cart drawer.
 *
 * @return void
 */
function sansaree_ajax_update_cart_item_qty() {
	check_ajax_referer( 'sansaree_cart_drawer_nonce', 'nonce' );

	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => __( 'Cart is unavailable.', 'sansaree-theme' ) ) );
	}

	$cart_item_key = isset( $_POST['cart_item_key'] ) ? wc_clean( wp_unslash( $_POST['cart_item_key'] ) ) : '';
	$quantity      = isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 0;

	if ( empty( $cart_item_key ) || ! isset( WC()->cart->cart_contents[ $cart_item_key ] ) ) {
		wp_send_json_error( array( 'message' => __( 'Cart item not found.', 'sansaree-theme' ) ) );
	}

	if ( $quantity <= 0 ) {
		WC()->cart->remove_cart_item( $cart_item_key );
	} else {
		$cart_item = WC()->cart->cart_contents[ $cart_item_key ];
		$_product  = isset( $cart_item['data'] ) ? $cart_item['data'] : null;

		if ( $_product && $_product->managing_stock() && ! $_product->backorders_allowed() ) {
			$stock_qty = $_product->get_stock_quantity();
			if ( null !== $stock_qty && $quantity > $stock_qty ) {
				$quantity = max( 1, (int) $stock_qty );
			}
		}

		WC()->cart->set_quantity( $cart_item_key, $quantity, true );
	}

	WC()->cart->calculate_totals();

	wp_send_json_success( array(
		'fragments'  => sansaree_get_cart_drawer_fragments(),
		'cart_count' => WC()->cart->get_cart_contents_count(),
		'cart_total' => WC()->cart->get_cart_total(),
	) );
}
add_action( 'wp_ajax_sansaree_update_cart_item_qty', 'sansaree_ajax_update_cart_item_qty' );
add_action( 'wp_ajax_nopriv_sansaree_update_cart_item_qty', 'sansaree_ajax_update_cart_item_qty' );

/**
 * AJAX handler — Remove a cart item inside the mini-cart drawer.
 *
 * @return void
 */
function sansaree_ajax_remove_cart_item() {
	check_ajax_referer( 'sansaree_cart_drawer_nonce', 'nonce' );

	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => __( 'Cart is unavailable.', 'sansaree-theme' ) ) );
	}

	$cart_item_key = isset( $_POST['cart_item_key'] ) ? wc_clean( wp_unslash( $_POST['cart_item_key'] ) ) : '';

	if ( empty( $cart_item_key ) || ! isset( WC()->cart->cart_contents[ $cart_item_key ] ) ) {
		wp_send_json_error( array( 'message' => __( 'Cart item not found.', 'sansaree-theme' ) ) );
	}

	WC()->cart->remove_cart_item( $cart_item_key );
	WC()->cart->calculate_totals();

	wp_send_json_success( array(
		'fragments'  => sansaree_get_cart_drawer_fragments(),
		'cart_count' => WC()->cart->get_cart_contents_count(),
		'cart_total' => WC()->cart->get_cart_total(),
	) );
}
add_action( 'wp_ajax_sansaree_remove_cart_item', 'sansaree_ajax_remove_cart_item' );
add_action( 'wp_ajax_nopriv_sansaree_remove_cart_item', 'sansaree_ajax_remove_cart_item' );

/**
 * AJAX handler — Save the mini-cart order note into the WooCommerce session.
 *
 * @return void
 */
function sansaree_ajax_save_cart_note() {
	check_ajax_referer( 'sansaree_cart_drawer_nonce', 'nonce' );

	if ( ! function_exists( 'WC' ) || ! WC()->session ) {
		wp_send_json_error( array( 'message' => __( 'Session unavailable.', 'sansaree-theme' ) ) );
	}

	$note = isset( $_POST['note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['note'] ) ) : '';
	WC()->session->set( 'sansaree_cart_note', $note );

	wp_send_json_success( array( 'note' => $note ) );
}
add_action( 'wp_ajax_sansaree_save_cart_note', 'sansaree_ajax_save_cart_note' );
add_action( 'wp_ajax_nopriv_sansaree_save_cart_note', 'sansaree_ajax_save_cart_note' );

/**
 * Pre-fill WooCommerce checkout order_comments with the saved mini-cart note.
 *
 * @param mixed  $value Current field value.
 * @param string $input Checkout field key.
 * @return mixed
 */
function sansaree_prefill_checkout_order_note( $value, $input ) {
	if ( 'order_comments' === $input && empty( $value ) && function_exists( 'WC' ) && WC()->session ) {
		$saved_note = WC()->session->get( 'sansaree_cart_note', '' );
		if ( ! empty( $saved_note ) ) {
			return $saved_note;
		}
	}
	return $value;
}
add_filter( 'woocommerce_checkout_get_value', 'sansaree_prefill_checkout_order_note', 10, 2 );
