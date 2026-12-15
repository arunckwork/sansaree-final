/**
 * cart-drawer.js
 *
 * Powers dynamic WooCommerce interactions inside the #shoppingCart drawer:
 *  - Quantity stepper (+/-) and manual quantity input updates via AJAX
 *  - Item removal via AJAX
 *  - Saving the order note (#Cart-note) to the WooCommerce session
 *  - Syncing WooCommerce cart fragments and header/toolbar cart count badges
 *
 * Dependencies: jQuery, sansaree_ajax (wp_localize_script)
 */
jQuery( function ( $ ) {
	'use strict';

	var $drawer = $( '#shoppingCart' );

	if ( ! $drawer.length || typeof sansaree_ajax === 'undefined' ) {
		return;
	}

	var qtyDebounceTimer = null;

	/**
	 * Apply returned fragment HTML replacements and update cart count badges.
	 */
	function applyCartResponse( data ) {
		if ( ! data ) {
			return;
		}

		if ( data.fragments ) {
			$.each( data.fragments, function ( selector, html ) {
				var $target = $( selector );
				if ( $target.length ) {
					$target.replaceWith( html );
				}
			} );
		}

		if ( typeof data.cart_count !== 'undefined' ) {
			var $badges = $( '.header-cart-count, .toolbar-cart-count, .cart-count-badge, .cart_total_count' );
			$badges.text( data.cart_count ).addClass( 'cart-count-pop' );
			setTimeout( function () {
				$badges.removeClass( 'cart-count-pop' );
			}, 400 );
		}

		$( document.body ).trigger( 'wc_fragments_refreshed' );
		if ( $( 'form.woocommerce-cart-form' ).length ) {
			$( document.body ).trigger( 'updated_wc_div' );
		}
	}

	/**
	 * Set loading state on a cart item row.
	 */
	function setItemLoading( $item, isLoading ) {
		if ( ! $item || ! $item.length ) {
			return;
		}
		if ( isLoading ) {
			$item.addClass( 'is-updating' ).css( {
				opacity       : '0.55',
				pointerEvents : 'none',
			} );
		} else {
			$item.removeClass( 'is-updating' ).css( {
				opacity       : '',
				pointerEvents : '',
			} );
		}
	}

	/**
	 * Send AJAX request to update an item's quantity.
	 */
	function updateCartItemQty( cartItemKey, quantity, $item ) {
		if ( ! cartItemKey ) {
			return;
		}

		setItemLoading( $item, true );

		$.ajax( {
			url  : sansaree_ajax.ajax_url,
			type : 'POST',
			data : {
				action        : 'sansaree_update_cart_item_qty',
				cart_item_key : cartItemKey,
				quantity      : quantity,
				nonce         : sansaree_ajax.cart_drawer_nonce,
			},
			success: function ( response ) {
				if ( response && response.success ) {
					applyCartResponse( response.data );
				} else {
					setItemLoading( $item, false );
				}
			},
			error: function () {
				setItemLoading( $item, false );
			},
		} );
	}

	/**
	 * Send AJAX request to remove a cart item.
	 */
	function removeCartItem( cartItemKey, $item ) {
		if ( ! cartItemKey ) {
			return;
		}

		setItemLoading( $item, true );

		$.ajax( {
			url  : sansaree_ajax.ajax_url,
			type : 'POST',
			data : {
				action        : 'sansaree_remove_cart_item',
				cart_item_key : cartItemKey,
				nonce         : sansaree_ajax.cart_drawer_nonce,
			},
			success: function ( response ) {
				if ( response && response.success ) {
					applyCartResponse( response.data );
				} else {
					setItemLoading( $item, false );
				}
			},
			error: function () {
				setItemLoading( $item, false );
			},
		} );
	}

	// Quantity Plus (+)
	$drawer.on( 'click', '.tf-mini-cart-item .plus-btn', function ( e ) {
		e.preventDefault();
		var $item  = $( this ).closest( '.tf-mini-cart-item' );
		var $input = $item.find( '.tf-mini-cart-qty-input' );
		var key    = $input.data( 'cart-item-key' );
		var cur    = parseInt( $input.val(), 10 ) || 1;
		var max    = parseInt( $input.data( 'max' ), 10 );
		var next   = cur + 1;

		if ( ! isNaN( max ) && max > 0 && next > max ) {
			next = max;
		}

		if ( next === cur ) {
			return;
		}

		$input.val( next );
		clearTimeout( qtyDebounceTimer );
		qtyDebounceTimer = setTimeout( function () {
			updateCartItemQty( key, next, $item );
		}, 200 );
	} );

	// Quantity Minus (-)
	$drawer.on( 'click', '.tf-mini-cart-item .minus-btn', function ( e ) {
		e.preventDefault();
		var $item  = $( this ).closest( '.tf-mini-cart-item' );
		var $input = $item.find( '.tf-mini-cart-qty-input' );
		var key    = $input.data( 'cart-item-key' );
		var cur    = parseInt( $input.val(), 10 ) || 1;
		var min    = parseInt( $input.data( 'min' ), 10 ) || 1;
		var next   = Math.max( min, cur - 1 );

		if ( next === cur ) {
			return;
		}

		$input.val( next );
		clearTimeout( qtyDebounceTimer );
		qtyDebounceTimer = setTimeout( function () {
			updateCartItemQty( key, next, $item );
		}, 200 );
	} );

	// Manual quantity input change
	$drawer.on( 'change', '.tf-mini-cart-qty-input', function () {
		var $input = $( this );
		var $item  = $input.closest( '.tf-mini-cart-item' );
		var key    = $input.data( 'cart-item-key' );
		var min    = parseInt( $input.data( 'min' ), 10 ) || 1;
		var max    = parseInt( $input.data( 'max' ), 10 );
		var val    = parseInt( $input.val(), 10 );

		if ( isNaN( val ) || val < min ) {
			val = min;
		}
		if ( ! isNaN( max ) && max > 0 && val > max ) {
			val = max;
		}

		$input.val( val );
		updateCartItemQty( key, val, $item );
	} );

	// Remove item
	$drawer.on( 'click', '.tf-mini-cart-remove', function ( e ) {
		e.preventDefault();
		var $btn  = $( this );
		var $item = $btn.closest( '.tf-mini-cart-item' );
		var key   = $btn.data( 'cart-item-key' ) || $item.data( 'cart-item-key' );

		removeCartItem( key, $item );
	} );

	// Save order note when changed or when closing the note panel
	function saveCartNote() {
		var $note = $drawer.find( '#Cart-note' );
		if ( ! $note.length ) {
			return;
		}

		$.ajax( {
			url  : sansaree_ajax.ajax_url,
			type : 'POST',
			data : {
				action : 'sansaree_save_cart_note',
				note   : $note.val(),
				nonce  : sansaree_ajax.cart_drawer_nonce,
			},
		} );
	}

	$drawer.on( 'change blur', '#Cart-note', saveCartNote );
	$drawer.on( 'click', '.add-note .tf-mini-cart-tool-close', saveCartNote );
} );
