<?php
/**
 * Pure shipping-progress calculations.
 *
 * Kept free of WordPress and WooCommerce calls so the behaviour can be unit
 * tested without booting a shop.
 *
 * @package WooFreeShippingBar
 */

declare( strict_types=1 );

namespace Farideh\FreeShippingBar;

/**
 * Calculates how far a cart is from the free-shipping threshold.
 */
final class Shipping_Progress {

	/**
	 * Amount still needed before free shipping applies.
	 *
	 * @param float $subtotal  Cart subtotal.
	 * @param float $threshold Free-shipping threshold.
	 */
	public static function remaining( float $subtotal, float $threshold ): float {
		if ( $threshold <= 0 ) {
			return 0.0;
		}

		return max( 0.0, round( $threshold - $subtotal, 2 ) );
	}

	/**
	 * Progress towards the threshold as a percentage between 0 and 100.
	 *
	 * @param float $subtotal  Cart subtotal.
	 * @param float $threshold Free-shipping threshold.
	 */
	public static function percent( float $subtotal, float $threshold ): float {
		if ( $threshold <= 0 || $subtotal <= 0 ) {
			return 0.0;
		}

		$percent = ( $subtotal / $threshold ) * 100;

		return round( min( 100.0, $percent ), 2 );
	}

	/**
	 * Whether the cart already qualifies for free shipping.
	 *
	 * @param float $subtotal  Cart subtotal.
	 * @param float $threshold Free-shipping threshold.
	 */
	public static function is_qualified( float $subtotal, float $threshold ): bool {
		return $threshold > 0 && $subtotal >= $threshold;
	}

	/**
	 * Human readable status line for the cart.
	 *
	 * @param float  $subtotal  Cart subtotal.
	 * @param float  $threshold Free-shipping threshold.
	 * @param string $currency  Currency symbol or HTML-wrapped symbol.
	 */
	public static function message( float $subtotal, float $threshold, string $currency = '€' ): string {
		if ( $threshold <= 0 ) {
			return '';
		}

		if ( self::is_qualified( $subtotal, $threshold ) ) {
			/* translators: %s: currency symbol. */
			return sprintf( __( 'You have unlocked free shipping.', 'woo-free-shipping-bar' ), $currency );
		}

		/* translators: 1: formatted amount, 2: currency symbol. */
		$format = __( 'Spend %1$s%2$s more to get free shipping.', 'woo-free-shipping-bar' );

		return sprintf(
			$format,
			number_format( self::remaining( $subtotal, $threshold ), 2, ',', '.' ),
			$currency
		);
	}
}
