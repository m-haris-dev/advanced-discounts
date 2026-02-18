<?php
if (!defined('ABSPATH')) exit;

final class AD_Admin {

	public static function init() {
		add_action('admin_menu', [__CLASS__, 'menu']);
	}

	public static function menu() {
		add_menu_page(
			__('Advanced Discounts', 'advanced-discounts'),
			__('Advanced Discounts', 'advanced-discounts'),
			'manage_woocommerce',
			'ad-settings',
			[__CLASS__, 'page'],
			'dashicons-tag',
			55
		);
	}

	public static function page() {
		?>
		<div class="wrap">
            <h1><?php echo esc_html__('Advanced Discounts Settings', 'advanced-discounts'); ?></h1>
            <p><?php echo esc_html__('This plugin automatically applies category-based and coupon-based discounts based on your conditions.', 'advanced-discounts'); ?></p>
            <ul>
                <li>Category discount: 15% off products in the <strong>Electronics</strong> category only.</li>
                <li>Conditional logic: Only apply discounts if cart subtotal > 200 or user is logged in.</li>
                <li><strong>Note:</strong> Currently, the discount only applies to products assigned to the category named <strong>Electronics</strong>. Please create this category in WooCommerce and assign at least one product to it.</li>
            </ul>
		</div>
		<?php
	}
}
