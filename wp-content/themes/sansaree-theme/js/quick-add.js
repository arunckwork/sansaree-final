/**
 * quick-add.js
 *
 * Handles the #quick_add modal:
 *  1. Populates modal fields from data-* attributes on the clicked trigger.
 *  2. Quantity stepper (+/-) with live total-price update.
 *     - Enforces stock ceiling: stops incrementing when qty >= available stock,
 *       and shows an info message below the stepper.
 *  3. AJAX add-to-cart with button loader.
 *     - Shows #shoppingCart modal ONLY after a successful AJAX response.
 *
 * Dependencies: jQuery, Bootstrap 5, sansaree_ajax (wp_localize_script)
 *   sansaree_ajax.ajax_url          -- admin-ajax.php URL
 *   sansaree_ajax.quick_add_nonce   -- wp_create_nonce("sansaree_quick_add_nonce")
 *   sansaree_ajax.currency_symbol   -- e.g. "Rs."
 */
jQuery( function ( $ ) {
    'use strict';

    /* ------------------------------------------------------------------ */
    /* DOM cache (modal is always present in the page)                      */
    /* ------------------------------------------------------------------ */
    var $modal      = $( '#quick_add' );
    var $image      = $( '#quick-add-image' );
    var $title      = $( '#quick-add-title' );
    var $unitPrice  = $( '#quick-add-unit-price' );
    var $totalPrice = $( '#quick-add-total-price' );
    var $qty        = $( '#quick-add-qty' );
    var $form       = $( '#quick-add-form' );
    var $addBtn     = $( '#quick-add-btn' );
    var $buyNowBtn  = $( '#quick-buy-now-btn' );
    var $stockMsg   = $( '#quick-add-stock-msg' );
    var $buyNowMsg  = $( '#quick-buy-now-msg' );
    var $cartModal  = $( '#shoppingCart' );

    if ( ! $modal.length ) {
        return; // Modal not present on this page -- bail.
    }

    /* Currency symbol from PHP (falls back gracefully) */
    var currencySymbol = ( typeof sansaree_ajax !== 'undefined' && sansaree_ajax.currency_symbol )
        ? sansaree_ajax.currency_symbol
        : 'Rs.';

    /* Stock limit for the currently open product (null = unlimited / not managed) */
    var stockLimit = null;

    /* ================================================================== */
    /* 1. POPULATE MODAL                                                    */
    /*    Fires just before Bootstrap 5 shows the modal.                   */
    /* ================================================================== */
    $modal.on( 'show.bs.modal', function ( e ) {
        var $trigger = $( e.relatedTarget );

        if ( ! $trigger || ! $trigger.data( 'product-id' ) ) {
            return; // Programmatic open without product context -- ignore.
        }

        var productId    = $trigger.data( 'product-id' );
        var productTitle = $trigger.data( 'product-title' );
        var productPrice = parseFloat( $trigger.data( 'product-price' ) ) || 0;
        var productImage = $trigger.data( 'product-image' );
        var productUrl   = $trigger.data( 'product-url' );
        var rawStock     = $trigger.data( 'product-stock' );

        /*
         * data-product-stock is the PHP get_stock_quantity() return value.
         * It is null when stock management is disabled -- treat as unlimited.
         */
        stockLimit = ( rawStock !== '' && rawStock !== null && rawStock !== undefined )
            ? parseInt( rawStock, 10 )
            : null;

        /* Populate visible fields */
        $image.attr( 'src', productImage ).attr( 'alt', productTitle );
        $title.text( productTitle ).attr( 'href', productUrl );
        $unitPrice.text( currencySymbol + productPrice.toFixed( 2 ) );
        $totalPrice.text( currencySymbol + productPrice.toFixed( 2 ) );

        /* Store on the form for the add-to-cart click handler */
        $form.data( 'product-id',    productId    );
        $form.data( 'product-price', productPrice );

        /* Reset quantity and clear any previous messages */
        $qty.val( 1 );
        clearStockMsg();
        clearBuyNowMsg();
    } );

    /* ================================================================== */
    /* 2. QUANTITY STEPPER & MESSAGES                                       */
    /* ================================================================== */

    /** Returns the current integer quantity, clamped to at least 1. */
    function getQty() {
        var v = parseInt( $qty.val(), 10 );
        return ( isNaN( v ) || v < 1 ) ? 1 : v;
    }

    /** Recalculates and renders the total price based on current qty. */
    function updateTotalPrice() {
        var qty   = getQty();
        var price = parseFloat( $form.data( 'product-price' ) ) || 0;
        $totalPrice.text( currencySymbol + ( qty * price ).toFixed( 2 ) );
    }

    /** Shows an info message below the stepper. */
    function showStockMsg( message ) {
        $stockMsg.text( message ).addClass( 'visible' );
    }

    /** Clears the stepper info message. */
    function clearStockMsg() {
        $stockMsg.text( '' ).removeClass( 'visible' );
    }

    /** Shows an info message below the Buy Now button. */
    function showBuyNowMsg( message ) {
        $buyNowMsg.text( message ).addClass( 'visible' );
    }

    /** Clears the Buy Now info message. */
    function clearBuyNowMsg() {
        $buyNowMsg.text( '' ).removeClass( 'visible' );
    }

    /* Plus button -- respect stock ceiling */
    $modal.on( 'click', '.plus-btn', function () {
        var current = getQty();

        if ( stockLimit !== null && current >= stockLimit ) {
            /* Already at or above the stock ceiling -- do not increment */
            showStockMsg( 'Only ' + stockLimit + ' item' + ( stockLimit === 1 ? '' : 's' ) + ' available in stock.' );
            return;
        }

        clearStockMsg();
        clearBuyNowMsg();
        $qty.val( current + 1 );
        updateTotalPrice();
    } );

    /* Minus button -- floor at 1 */
    $modal.on( 'click', '.minus-btn', function () {
        var current = getQty();
        if ( current > 1 ) {
            $qty.val( current - 1 );
            updateTotalPrice();
            clearBuyNowMsg();
            // Clear the stock message if user has reduced quantity below the ceiling
            if ( stockLimit === null || ( current - 1 ) < stockLimit ) {
                clearStockMsg();
            }
        }
    } );

    /* Direct keyboard input -- clamp and validate against stock */
    $modal.on( 'input', '#quick-add-qty', function () {
        var v = parseInt( $( this ).val(), 10 );

        clearBuyNowMsg();
        if ( isNaN( v ) || v < 1 ) {
            $( this ).val( 1 );
            clearStockMsg();
        } else if ( stockLimit !== null && v > stockLimit ) {
            $( this ).val( stockLimit );
            showStockMsg( 'Only ' + stockLimit + ' item' + ( stockLimit === 1 ? '' : 's' ) + ' available in stock.' );
        } else {
            clearStockMsg();
        }

        updateTotalPrice();
    } );

    /* ================================================================== */
    /* 3. AJAX ADD TO CART                                                  */
    /* ================================================================== */
    $addBtn.on( 'click', function ( e ) {
        e.preventDefault();
        e.stopPropagation(); // Prevent main.js generic .btn-add-to-cart handler (belt-and-suspenders)

        var productId = $form.data( 'product-id' );
        var quantity  = getQty();

        if ( ! productId ) {
            return;
        }

        /* Show loader: theme-convention class + disable clicks */
        $addBtn.addClass( 'loading' ).css( 'pointer-events', 'none' );

        $.ajax( {
            url  : sansaree_ajax.ajax_url,
            type : 'POST',
            data : {
                action     : 'sansaree_quick_add_to_cart',
                product_id : productId,
                quantity   : quantity,
                nonce      : sansaree_ajax.quick_add_nonce,
            },
            success: function ( response ) {
                if ( response.success ) {

                    /* 1. Refresh WooCommerce mini-cart fragments */
                    if ( response.data && response.data.fragments ) {
                        $.each( response.data.fragments, function ( selector, html ) {
                            $( selector ).replaceWith( html );
                        } );
                    }

                    /* 2. Update visible cart-count badges immediately with pop animation */
                    if ( response.data && response.data.cart_count !== undefined ) {
                        var $badges = $( '.header-cart-count, .toolbar-cart-count, .cart-count-badge, .cart_total_count, .count' );
                        $badges.text( response.data.cart_count ).addClass( 'cart-count-pop' );
                        setTimeout( function () {
                            $badges.removeClass( 'cart-count-pop' );
                        }, 400 );
                    }

                    /* 3. Notify WooCommerce core and third-party listeners */
                    $( document.body ).trigger( 'added_to_cart', [ response.data.fragments, response.data.cart_hash, $addBtn ] );
                    $( document.body ).trigger( 'wc_fragment_refresh' );

                    /* 4. Close the Quick Add modal first */
                    var bsQuickAdd = bootstrap.Modal.getInstance( $modal[ 0 ] );
                    if ( bsQuickAdd ) {
                        bsQuickAdd.hide();
                    }

                    /*
                     * 4. Open the Shopping Cart modal ONLY after AJAX success.
                     *    Use a small delay so the quick-add modal has time to
                     *    begin its hide animation before the cart slides in.
                     */
                    setTimeout( function () {
                        if ( $cartModal.length ) {
                            var bsCart = bootstrap.Modal.getOrCreateInstance( $cartModal[ 0 ] );
                            bsCart.show();
                        }
                    }, 350 );

                } else {
                    /* Server returned a business-logic error */
                    var msg = ( response.data && response.data.message )
                        ? response.data.message
                        : 'Could not add item to cart. Please try again.';
                    sansareeCartNotice( msg, true );
                }
            },
            error: function ( xhr, status, err ) {
                console.error( 'Sansaree Quick Add AJAX error:', status, err );
                sansareeCartNotice( 'A network error occurred. Please try again.', true );
            },
            complete: function () {
                /* Always restore the button regardless of outcome */
                $addBtn.removeClass( 'loading' ).css( 'pointer-events', '' );
            },
        } );
    } );

    /* ================================================================== */
    /* 4. BUY NOW (DIRECT CHECKOUT)                                         */
    /* ================================================================== */
    $buyNowBtn.on( 'click', function ( e ) {
        e.preventDefault();

        var productId = $form.data( 'product-id' );
        var quantity  = getQty();

        if ( ! productId ) {
            return;
        }

        /* 1. Client-side stock & quantity validation */
        if ( stockLimit !== null ) {
            if ( stockLimit <= 0 ) {
                showBuyNowMsg( 'This product is currently out of stock.' );
                return;
            }
            if ( quantity > stockLimit ) {
                showBuyNowMsg( 'Only ' + stockLimit + ' item' + ( stockLimit === 1 ? '' : 's' ) + ' available in stock.' );
                return;
            }
        }

        clearBuyNowMsg();

        /* 2. Show loader on Buy Now button and prevent duplicate clicks */
        $buyNowBtn.addClass( 'loading' ).css( 'pointer-events', 'none' );

        /* 3. Send AJAX request to empty cart, add product, and get checkout URL */
        $.ajax( {
            url  : sansaree_ajax.ajax_url,
            type : 'POST',
            data : {
                action     : 'sansaree_quick_buy_now',
                product_id : productId,
                quantity   : quantity,
                nonce      : sansaree_ajax.quick_add_nonce,
            },
            success: function ( response ) {
                if ( response.success && response.data && response.data.redirect_url ) {
                    /* Redirect directly to checkout page with only this product */
                    window.location.href = response.data.redirect_url;
                } else {
                    /* Validation failed or out of stock on server */
                    var msg = ( response.data && response.data.message )
                        ? response.data.message
                        : 'Could not proceed to checkout. Please try again.';
                    showBuyNowMsg( msg );
                    $buyNowBtn.removeClass( 'loading' ).css( 'pointer-events', '' );
                }
            },
            error: function ( xhr, status, err ) {
                console.error( 'Sansaree Quick Buy Now AJAX error:', status, err );
                showBuyNowMsg( 'A network error occurred. Please try again.' );
                $buyNowBtn.removeClass( 'loading' ).css( 'pointer-events', '' );
            },
        } );
    } );

    /* ================================================================== */
    /* 5. CART NOTICE TOAST HELPER                                          */
    /* ================================================================== */
    /**
     * Shows a brief fixed-position toast notification.
     *
     * @param {string}  message  Text to display.
     * @param {boolean} isError  If true, renders an error-coloured toast.
     */
    function sansareeCartNotice( message, isError ) {
        var cls = 'sansaree-cart-notice' + ( isError ? ' is-error' : '' );
        var $notice = $( '<div class="' + cls + '"></div>' ).text( message );
        $( 'body' ).append( $notice );

        setTimeout( function () { $notice.addClass( 'visible' ); }, 50 );
        setTimeout( function () {
            $notice.removeClass( 'visible' );
            setTimeout( function () { $notice.remove(); }, 400 );
        }, 2500 );
    }

} );
