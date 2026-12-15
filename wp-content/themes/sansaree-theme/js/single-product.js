/**
 * Sansaree Theme — Single Product Quantity Stepper
 * Adds theme-styled - / + buttons around WooCommerce's native quantity input
 * while preserving min, max, step, and variation stock constraints.
 */
(function ($) {
	'use strict';

	function enhanceQuantityInputs($context) {
		$context.find('.summary .quantity').each(function () {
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

	$(document).on('click', '.sansaree-qty-btn', function () {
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
			min = 1;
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
		enhanceQuantityInputs($(document));
		$(document.body).on('found_variation reset_data', function () {
			enhanceQuantityInputs($(document));
		});
	});
})(jQuery);
