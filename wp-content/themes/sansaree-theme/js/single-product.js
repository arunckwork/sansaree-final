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

	$(document).on('click', '#sansaree-single-buy-now-btn', function (e) {
		e.preventDefault();

		var $btn = $(this);
		if ($btn.hasClass('loading') || $btn.prop('disabled')) {
			return;
		}

		var $form = $btn.closest('form.cart');
		var $msg = $btn.closest('.sansaree-single-buy-now-wrap').find('.sansaree-single-buy-now-msg');
		var productId = parseInt($btn.data('product-id'), 10) || parseInt($form.find('input[name="product_id"]').val(), 10) || parseInt($form.find('button[name="add-to-cart"]').val(), 10) || 0;
		var quantity = parseInt($form.find('input.qty').val(), 10) || 1;
		var variationId = 0;
		var variation = {};

		$msg.text('').removeClass('visible');

		if ($form.hasClass('variations_form')) {
			variationId = parseInt($form.find('input.variation_id').val(), 10) || 0;
			if (!variationId || $form.find('.single_add_to_cart_button').hasClass('disabled')) {
				$msg.text('Please select product options before buying.').addClass('visible');
				return;
			}

			$form.find('select[name^="attribute_"]').each(function () {
				var name = $(this).attr('name');
				if (name) {
					variation[name] = $(this).val();
				}
			});
		}

		if (!productId || typeof sansaree_ajax === 'undefined') {
			return;
		}

		$btn.addClass('loading').prop('disabled', true);

		$.ajax({
			url: sansaree_ajax.ajax_url,
			type: 'POST',
			data: {
				action: 'sansaree_quick_buy_now',
				product_id: productId,
				variation_id: variationId,
				variation: variation,
				quantity: quantity,
				nonce: sansaree_ajax.quick_add_nonce
			},
			success: function (response) {
				if (response.success && response.data && response.data.redirect_url) {
					window.location.href = response.data.redirect_url;
				} else {
					var msg = (response.data && response.data.message)
						? response.data.message
						: 'Could not proceed to checkout. Please try again.';
					$msg.text(msg).addClass('visible');
					$btn.removeClass('loading').prop('disabled', false);
				}
			},
			error: function () {
				$msg.text('A network error occurred. Please try again.').addClass('visible');
				$btn.removeClass('loading').prop('disabled', false);
			}
		});
	});
})(jQuery);
