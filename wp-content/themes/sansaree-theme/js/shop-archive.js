/**
 * shop-archive.js
 *
 * Handles interactive shop archive controls on WooCommerce shop/taxonomy pages:
 *  1. Grid / List layout switching with localStorage persistence & responsive rules.
 *  2. noUiSlider price range initialization synced to hidden form inputs.
 *  3. Clean filter form submission (strips unmodified price params).
 */
jQuery(function ($) {
    'use strict';

    var STORAGE_KEY = 'sansaree_shop_layout';
    var $grid = $('#gridLayout');
    var $switches = $('.tf-view-layout-switch');
    var $wrapper = $('.wrapper-control-shop');

    /* ================================================================== */
    /* 1. LAYOUT SWITCHER                                                 */
    /* ================================================================== */
    function applyLayout(layout) {
        if (!$grid.length) {
            return;
        }

        $switches.removeClass('active');
        $switches.filter('[data-value-layout="' + layout + '"]').addClass('active');

        if (layout === 'list') {
            $grid
                .removeClass('tf-grid-layout tf-col-2 tf-col-3 tf-col-4 tf-col-5 tf-col-6')
                .addClass('tf-list-layout');
            $grid.find('.card-product').addClass('list-layout');
            $wrapper.addClass('listLayout-wrapper').removeClass('gridLayout-wrapper');
        } else {
            var effectiveCol = getResponsiveCol(layout);
            $grid
                .removeClass('tf-list-layout tf-col-2 tf-col-3 tf-col-4 tf-col-5 tf-col-6')
                .addClass('tf-grid-layout ' + effectiveCol);
            $grid.find('.card-product').removeClass('list-layout');
            $wrapper.addClass('gridLayout-wrapper').removeClass('listLayout-wrapper');
        }
    }

    function getResponsiveCol(preferred) {
        var w = $(window).width();
        var col = preferred || 'tf-col-4';

        if (w <= 767) {
            return 'tf-col-2';
        }
        if (w <= 1150 && col !== 'tf-col-2') {
            return 'tf-col-3';
        }
        if (w <= 1400 && (col === 'tf-col-5' || col === 'tf-col-6')) {
            return 'tf-col-4';
        }
        return col;
    }

    var savedLayout = null;
    try {
        savedLayout = window.localStorage.getItem(STORAGE_KEY);
    } catch (e) {
        savedLayout = null;
    }

    var currentLayout = savedLayout || 'tf-col-4';
    applyLayout(currentLayout);

    $switches.on('click', function () {
        var layout = $(this).data('value-layout');
        if (!layout) {
            return;
        }
        currentLayout = layout;
        try {
            window.localStorage.setItem(STORAGE_KEY, layout);
        } catch (e) {
            // Ignore storage errors in private mode.
        }
        applyLayout(layout);
    });

    $(window).on('resize', function () {
        if (currentLayout !== 'list') {
            applyLayout(currentLayout);
        }
    });

    /* ================================================================== */
    /* 2. PRICE RANGE SLIDER (noUiSlider)                                 */
    /* ================================================================== */
    var priceSlider = document.getElementById('price-value-range');
    if (priceSlider && typeof noUiSlider !== 'undefined') {
        var minVal = parseInt(priceSlider.getAttribute('data-min'), 10) || 0;
        var maxVal = parseInt(priceSlider.getAttribute('data-max'), 10) || 50000;
        var startMin = parseInt(priceSlider.getAttribute('data-start-min'), 10);
        var startMax = parseInt(priceSlider.getAttribute('data-start-max'), 10);

        if (isNaN(startMin)) startMin = minVal;
        if (isNaN(startMax)) startMax = maxVal;

        noUiSlider.create(priceSlider, {
            start: [startMin, startMax],
            connect: true,
            step: 1,
            range: {
                min: minVal,
                max: maxVal
            },
            format: {
                from: function (value) { return parseInt(value, 10); },
                to: function (value) { return parseInt(value, 10); }
            }
        });

        var minLabel = document.getElementById('price-min-value');
        var maxLabel = document.getElementById('price-max-value');
        var minInput = document.getElementById('input-min-price');
        var maxInput = document.getElementById('input-max-price');

        priceSlider.noUiSlider.on('update', function (values) {
            var vMin = parseInt(values[0], 10);
            var vMax = parseInt(values[1], 10);

            if (minLabel) minLabel.innerText = vMin;
            if (maxLabel) maxLabel.innerText = vMax;

            if (minInput) minInput.value = (vMin > minVal) ? vMin : '';
            if (maxInput) maxInput.value = (vMax < maxVal) ? vMax : '';
        });
    }

    /* ================================================================== */
    /* 3. CLEAN FILTER FORM SUBMISSION                                    */
    /* ================================================================== */
    $('#sansaree-shop-filter-form').on('submit', function () {
        // Disable empty inputs so they don't clutter the query string.
        $(this).find('input[type="hidden"]').each(function () {
            if ($(this).val() === '') {
                $(this).prop('disabled', true);
            }
        });
    });
});
