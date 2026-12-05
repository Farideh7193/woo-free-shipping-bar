<?php
/**
 * Minimal WordPress shims so the pure classes can be tested without WordPress.
 *
 * @package WooFreeShippingBar
 */

declare( strict_types=1 );

if ( ! function_exists( '__' ) ) {
	/**
	 * Translation stub: returns the original string.
	 *
	 * @param string $text   Text to translate.
	 * @param string $domain Unused text domain.
	 */
	function __( string $text, string $domain = 'default' ): string {
		return $text;
	}
}

require_once __DIR__ . '/../includes/class-shipping-progress.php';
