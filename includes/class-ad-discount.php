<?php
if (!defined('ABSPATH')) exit;

final class AD_Discount {

	public static function init() {
		add_action('woocommerce_cart_calculate_fees', [__CLASS__, 'apply_discounts'], 20, 1);
	}

	public static function apply_discounts($cart) {
		if (is_admin() && !defined('DOING_AJAX')) return;
		if (empty($cart)) return;

		$subtotal = $cart->get_subtotal();
		$discount_total = 0;

		// Conditional logic: subtotal > 200 USD or user logged in
		if ($subtotal <= 200 && !is_user_logged_in()) return;

		// 1️⃣ Category-based discount (15% for Electronics)
		foreach ($cart->get_cart() as $cart_item_key => $item) {
			$product = $item['data'];
			if (!$product) continue;

			$categories = wp_get_post_terms($product->get_id(), 'product_cat', ['fields' => 'names']);
			if (in_array('Electronics', $categories)) {
				$line_discount = ($product->get_price() * $item['quantity']) * 0.15;
				$discount_total += $line_discount;
			}
		}

		// 2️⃣ Extra discount for specific coupon (example: SPECIAL10)
		if ($cart->has_discount('SPECIAL10')) {
			$extra_discount = $cart->get_subtotal() * 0.10;
			$discount_total += $extra_discount;
		}

		if ($discount_total > 0) {
			$cart->add_fee(__('Advanced Discount', 'advanced-discounts'), -$discount_total);
		}
	}
}
