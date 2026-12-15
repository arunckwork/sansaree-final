/**
 * Homepage — Load More Products
 *
 * Fires an AJAX request to wp_ajax_load_more_products when the
 * #load-more-products button is clicked, then appends the returned
 * product card HTML to #product-grid.
 *
 * Dependencies: jQuery, sansaree_ajax (localised via wp_localize_script)
 */
jQuery(function ($) {
    'use strict';

    var $btn = $('#load-more-products');

    if (!$btn.length) {
        return; // Button not present on this page — bail early.
    }

    $btn.on('click', function (e) {
        e.preventDefault();

        var page     = parseInt($btn.data('page'), 10);
        var maxPages = parseInt($btn.data('max-pages'), 10);
        var nonce    = $btn.data('nonce');
        var nextPage = page + 1;

        // Show loading state using the theme's built-in class.
        $btn.addClass('loading').prop('disabled', true);

        $.ajax({
            url  : sansaree_ajax.ajax_url,
            type : 'POST',
            data : {
                action : 'load_more_products',
                page   : nextPage,
                nonce  : nonce,
            },
            success: function (response) {
                if (response.success && response.data.html) {
                    // Append new cards to the grid.
                    $('#product-grid').append(response.data.html);

                    // Advance the page counter stored on the button.
                    $btn.data('page', nextPage);

                    // Hide the entire button wrapper when we have hit the last page.
                    if (nextPage >= maxPages) {
                        $btn.closest('.tf-pagination-wrap').hide();
                    }
                } else {
                    console.warn('Sansaree Load More: No products returned for page ' + nextPage);
                }
            },
            error: function (xhr, status, error) {
                console.error('Sansaree Load More AJAX error:', status, error);
            },
            complete: function () {
                // Always re-enable the button so the user can retry on error.
                $btn.removeClass('loading').prop('disabled', false);
            },
        });
    });
});
