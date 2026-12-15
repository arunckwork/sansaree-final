/**
 * Sansaree Theme — Cart Page Quantity Stepper
 * Adds theme-styled - / + buttons around WooCommerce's native cart quantity input
 * while preserving min, max, step, and native "Update cart" change detection.
 */
(function ($) {
	'use strict';

	function enhanceCartQuantityInputs($context) {
		$context.find('.woocommerce-cart-form .quantity').each(function () {
			var $wrap = $(this);
			var $input = $wrap.find('input.qty');
			if (!$input.length || $input.attr('type') === 'hidden') {
				return;
			}
			if ($wrap.find('.sansaree-qty-btn').length) {
				return;
			}

			var $minus = $('<button type="button" class="sansaree-qty-btn sansaree-qty-minus" aria-label="Decrease quantity">-</button>');
			var $plus = $('<button type="button" class="sansaree-qty-btn sansaree-qty-plus" aria-label="Increase quantity">+</button>');

			$input.before($minus).after($plus);
		});
	}

	$(document).on('click', '.woocommerce-cart-form .sansaree-qty-btn', function () {
		var $btn = $(this);
		var $input = $btn.siblings('input.qty');
		if (!$input.length) {
			return;
		}

		var current = parseFloat($input.val()) || 0;
		var min = parseFloat($input.attr('min'));
		var max = parseFloat($input.attr('max'));
		var step = parseFloat($input.attr('step')) || 1;

		if (isNaN(min)) {
			min = 0;
		}

		if ($btn.hasClass('sansaree-qty-plus')) {
			var next = current + step;
			if (!isNaN(max) && next > max) {
				next = max;
			}
			$input.val(next).trigger('change');
		} else {
			var prev = current - step;
			if (prev < min) {
				prev = min;
			}
			$input.val(prev).trigger('change');
		}
	});

	$(function () {
		enhanceCartQuantityInputs($(document));

		// Re-apply after WooCommerce AJAX cart updates (update cart, remove item, apply coupon).
		$(document.body).on('updated_wc_div updated_cart_totals', function () {
			enhanceCartQuantityInputs($(document));
		});
	});
})(jQuery);
