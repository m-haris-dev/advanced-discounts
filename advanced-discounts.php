<?php
/**
 * Plugin Name: Advanced Discounts
 * Description: Automatically apply category-based and coupon-based discounts with conditional logic.
 * Version: 1.0.0
 * Author: Muhammad Haris
 * Requires Plugins: woocommerce
 */

if (!defined('ABSPATH')) exit;

final class AD_Plugin {

	private static $instance = null;

	public static function instance() {
		if (null === self::$instance) self::$instance = new self();
		return self::$instance;
	}

	private function __construct() {
		$this->includes();
		AD_Discount::init();
		AD_Admin::init();
	}
	
	private function includes() {
		require_once plugin_dir_path(__FILE__) . 'includes/class-ad-discount.php';
		require_once plugin_dir_path(__FILE__) . 'includes/class-ad-admin.php';
	}
}

AD_Plugin::instance();
