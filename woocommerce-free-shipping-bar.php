<?php
/**
 * Plugin Name:       Free Shipping Progress Bar
 * Description:       Shows how much a customer still has to spend to unlock free shipping, on the cart, mini cart and checkout.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * WC requires at least: 8.0
 * WC tested up to:   9.9
 * Author:            Farideh Heidari
 * License:           MIT
 * Text Domain:       woo-free-shipping-bar
 *
 * @package WooFreeShippingBar
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

define( 'WFSB_VERSION', '1.0.0' );
define( 'WFSB_FILE', __FILE__ );
define( 'WFSB_PATH', plugin_dir_path( __FILE__ ) );
define( 'WFSB_URL', plugin_dir_url( __FILE__ ) );

require_once WFSB_PATH . 'includes/class-shipping-progress.php';
require_once WFSB_PATH . 'includes/class-plugin.php';

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage.
 */
add_action(
	'before_woocommerce_init',
	static function (): void {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', WFSB_FILE, true );
		}
	}
);

/**
 * Boot the plugin once WooCommerce is available.
 */
add_action(
	'plugins_loaded',
	static function (): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action(
				'admin_notices',
				static function (): void {
					echo '<div class="notice notice-error"><p>' .
						esc_html__( 'Free Shipping Progress Bar needs WooCommerce to be active.', 'woo-free-shipping-bar' ) .
						'</p></div>';
				}
			);
			return;
		}

		\Farideh\FreeShippingBar\Plugin::instance()->hooks();
	}
);
