/**
 * quick-view.js
 *
 * Handles the #quick_view modal:
 *  1. Fetches product details via AJAX (sansaree_get_quick_view_product) when triggered.
 *  2. Populates gallery slider (Swiper), title, badges, price, description, and links.
 *  3. Quantity stepper (+/-) with live total-price update and stock ceiling check.
 *  4. AJAX Add to Cart (sansaree_quick_add_to_cart) and Buy Now (sansaree_quick_buy_now).
 *
 * Dependencies: jQuery, Bootstrap 5, Swiper, sansaree_ajax (wp_localize_script)
 */
jQuery( function ( $ ) {
    'use strict';

    var $modal          = $( '#quick_view' );
    var $loader         = $( '#quick-view-loader' );
    var $swiperEl       = $( '#quick-view-swiper' );
    var $slides         = $( '#quick-view-slides' );
    var $title          = $( '#quick-view-title' );
    var $badgesWrap     = $( '#quick-view-badges' );
    var $badge          = $( '#quick-view-badge' );
    var $statusWrap     = $( '#quick-view-status' );
    var $statusText     = $( '#quick-view-status-text' );
    var $price          = $( '#quick-view-price' );
    var $description    = $( '#quick-view-description' );
    var $qtyWrap        = $( '#quick-view-qty-wrap' );
    var $qty            = $( '#quick-view-qty' );
    var $stockMsg       = $( '#quick-view-stock-msg' );
    var $form           = $( '#quick-view-form' );
    var $addBtn         = $( '#quick-view-add-btn' );
    var $totalPrice     = $( '#quick-view-total-price' );
    var $buyNowBtn      = $( '#quick-view-buy-now-btn' );
    var $buyNowMsg      = $( '#quick-view-buy-now-msg' );
    var $detailsLink    = $( '#quick-view-details-link' );
    var $cartModal      = $( '#shoppingCart' );

    if ( ! $modal.length ) {
        return;
    }

    var currencySymbol = ( typeof sansaree_ajax !== 'undefined' && sansaree_ajax.currency_symbol )
        ? sansaree_ajax.currency_symbol
        : 'Rs.';

    var stockLimit      = null;
    var currentRequest  = null;
    var quickViewSwiper = null;

    /* ================================================================== */
    /* 1. FETCH & POPULATE MODAL ON OPEN                                    */
    /* ================================================================== */
    $modal.on( 'show.bs.modal', function ( e ) {
        var $trigger  = $( e.relatedTarget );
        var productId = $trigger.length ? $trigger.data( 'product-id' ) : 0;

        if ( ! productId ) {
            return;
        }

        if ( currentRequest && currentRequest.readyState !== 4 ) {
            currentRequest.abort();
        }

        resetModalState();
        setLoading( true );

        currentRequest = $.ajax( {
            url  : sansaree_ajax.ajax_url,
            type : 'POST',
            data : {
                action     : 'sansaree_get_quick_view_product',
                product_id : productId,
                nonce      : sansaree_ajax.quick_view_nonce,
            },
            success: function ( response ) {
                if ( response.success && response.data ) {
                    populateModal( response.data );
                } else {
                    var msg = ( response.data && response.data.message )
                        ? response.data.message
                        : 'Could not load product details.';
                    $title.text( msg );
                }
            },
            error: function ( xhr, status ) {
                if ( status !== 'abort' ) {
                    $title.text( 'Could not load product details. Please try again.' );
                }
            },
            complete: function () {
                setLoading( false );
            },
        } );
    } );

    $modal.on( 'shown.bs.modal', function () {
        if ( quickViewSwiper && typeof quickViewSwiper.update === 'function' ) {
            quickViewSwiper.update();
        }
    } );

    function setLoading( isLoading ) {
        $loader.toggleClass( 'is-active', isLoading );
    }

    function resetModalState() {
        stockLimit = null;
        $form.data( 'product-id', '' ).data( 'product-price', 0 );
        $title.text( '\u2014' ).attr( 'href', '#' );
        $detailsLink.attr( 'href', '#' );
        $price.html( '&mdash;' );
        $totalPrice.text( '\u2014' );
        $badgesWrap.hide();
        $badge.text( '' );
        $statusWrap.hide();
        $statusText.text( '' );
        $description.hide().empty();
        $qty.val( 1 );
        $qtyWrap.show();
        clearStockMsg();
        clearBuyNowMsg();
        $addBtn.removeClass( 'disabled loading' ).css( 'pointer-events', '' ).show();
        $buyNowBtn.removeClass( 'disabled loading' ).css( 'pointer-events', '' ).show();
    }

    function populateModal( data ) {
        // 1. Images & Swiper
        $slides.empty();
        var images = Array.isArray( data.images ) ? data.images : [];
        $.each( images, function ( _, img ) {
            var $slide = $( '<div class="swiper-slide"><div class="item"><img></div></div>' );
            $slide.find( 'img' ).attr( 'src', img.url ).attr( 'alt', img.alt || data.title );
            $slides.append( $slide );
        } );

        var $navArrows = $swiperEl.find( '.swiper-button-next, .swiper-button-prev' );
        $navArrows.toggle( images.length > 1 );
        initQuickViewSwiper();

        // 2. Title & links
        $title.text( data.title ).attr( 'href', data.url );
        $detailsLink.attr( 'href', data.url );

        // 3. Badges & stock status note
        if ( data.badge || data.stock_status_text ) {
            $badgesWrap.show();
            if ( data.badge ) {
                $badge.text( data.badge ).show();
            } else {
                $badge.hide();
            }
            if ( data.stock_status_text ) {
                $statusText.text( data.stock_status_text );
                $statusWrap.show();
            } else {
                $statusWrap.hide();
            }
        } else {
            $badgesWrap.hide();
        }

        // 4. Price
        if ( data.price_html ) {
            $price.html( data.price_html );
        } else {
            $price.text( currencySymbol + ( parseFloat( data.price ) || 0 ).toFixed( 2 ) );
        }

        // 5. Short description
        if ( data.short_description ) {
            $description.html( data.short_description ).show();
        } else {
            $description.hide().empty();
        }

        // 6. Stock, form data & buttons
        var unitPrice = parseFloat( data.price ) || 0;
        stockLimit = ( data.stock_quantity !== null && data.stock_quantity !== undefined )
            ? parseInt( data.stock_quantity, 10 )
            : null;

        $form.data( 'product-id', data.id );
        $form.data( 'product-price', unitPrice );
        $qty.val( 1 );
        updateTotalPrice();

        if ( ! data.in_stock || ! data.is_purchasable ) {
            $qtyWrap.hide();
            $addBtn.hide();
            $buyNowBtn.hide();
            showBuyNowMsg( 'This product is currently unavailable.' );
        } else if ( data.is_variable ) {
            $qtyWrap.hide();
            $addBtn.hide();
            $buyNowBtn.hide();
            showBuyNowMsg( 'Please view full details to select product options.' );
        } else {
            $qtyWrap.show();
            $addBtn.show();
            $buyNowBtn.show();
        }
    }

    function initQuickViewSwiper() {
        if ( typeof Swiper === 'undefined' || ! $swiperEl.length ) {
            return;
        }

        var el = $swiperEl[ 0 ];
        if ( el.swiper && typeof el.swiper.destroy === 'function' ) {
            el.swiper.destroy( true, true );
        }

        quickViewSwiper = new Swiper( el, {
            slidesPerView : 1,
            spaceBetween  : 0,
            navigation    : {
                clickable : true,
                nextEl    : '#quick_view .single-slide-prev',
                prevEl    : '#quick_view .single-slide-next',
            },
        } );
    }

    /* ================================================================== */
    /* 2. QUANTITY STEPPER & MESSAGES                                       */
    /* ================================================================== */
    function getQty() {
        var v = parseInt( $qty.val(), 10 );
        return ( isNaN( v ) || v < 1 ) ? 1 : v;
    }

    function updateTotalPrice() {
        var qty   = getQty();
        var price = parseFloat( $form.data( 'product-price' ) ) || 0;
        $totalPrice.text( currencySymbol + ( qty * price ).toFixed( 2 ) );
    }

    function showStockMsg( message ) {
        $stockMsg.text( message ).addClass( 'visible' );
    }

    function clearStockMsg() {
        $stockMsg.text( '' ).removeClass( 'visible' );
    }

    function showBuyNowMsg( message ) {
        $buyNowMsg.text( message ).addClass( 'visible' );
    }

    function clearBuyNowMsg() {
        $buyNowMsg.text( '' ).removeClass( 'visible' );
    }

    $modal.on( 'click', '.plus-btn', function () {
        var current = getQty();

        if ( stockLimit !== null && current >= stockLimit ) {
            showStockMsg( 'Only ' + stockLimit + ' item' + ( stockLimit === 1 ? '' : 's' ) + ' available in stock.' );
            return;
        }

        clearStockMsg();
        clearBuyNowMsg();
        $qty.val( current + 1 );
        updateTotalPrice();
    } );

    $modal.on( 'click', '.minus-btn', function () {
        var current = getQty();
        if ( current > 1 ) {
            $qty.val( current - 1 );
            updateTotalPrice();
            clearBuyNowMsg();
            if ( stockLimit === null || ( current - 1 ) < stockLimit ) {
                clearStockMsg();
            }
        }
    } );

    $modal.on( 'input', '#quick-view-qty', function () {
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
        e.stopPropagation();

        var productId = $form.data( 'product-id' );
        var quantity  = getQty();

        if ( ! productId ) {
            return;
        }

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
                    if ( response.data && response.data.fragments ) {
                        $.each( response.data.fragments, function ( selector, html ) {
                            $( selector ).replaceWith( html );
                        } );
                    }

                    if ( response.data && response.data.cart_count !== undefined ) {
                        var $badges = $( '.header-cart-count, .toolbar-cart-count, .cart-count-badge, .cart_total_count, .count' );
                        $badges.text( response.data.cart_count ).addClass( 'cart-count-pop' );
                        setTimeout( function () {
                            $badges.removeClass( 'cart-count-pop' );
                        }, 400 );
                    }

                    $( document.body ).trigger( 'added_to_cart', [ response.data.fragments, response.data.cart_hash, $addBtn ] );
                    $( document.body ).trigger( 'wc_fragment_refresh' );

                    var bsQuickView = bootstrap.Modal.getInstance( $modal[ 0 ] );
                    if ( bsQuickView ) {
                        bsQuickView.hide();
                    }

                    setTimeout( function () {
                        if ( $cartModal.length ) {
                            var bsCart = bootstrap.Modal.getOrCreateInstance( $cartModal[ 0 ] );
                            bsCart.show();
                        }
                    }, 350 );
                } else {
                    var msg = ( response.data && response.data.message )
                        ? response.data.message
                        : 'Could not add item to cart. Please try again.';
                    showBuyNowMsg( msg );
                }
            },
            error: function () {
                showBuyNowMsg( 'A network error occurred. Please try again.' );
            },
            complete: function () {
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
        $buyNowBtn.addClass( 'loading' ).css( 'pointer-events', 'none' );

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
                    window.location.href = response.data.redirect_url;
                } else {
                    var msg = ( response.data && response.data.message )
                        ? response.data.message
                        : 'Could not proceed to checkout. Please try again.';
                    showBuyNowMsg( msg );
                    $buyNowBtn.removeClass( 'loading' ).css( 'pointer-events', '' );
                }
            },
            error: function () {
                showBuyNowMsg( 'A network error occurred. Please try again.' );
                $buyNowBtn.removeClass( 'loading' ).css( 'pointer-events', '' );
            },
        } );
    } );
} );
