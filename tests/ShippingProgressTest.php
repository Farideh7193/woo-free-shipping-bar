<?php
/**
 * Tests for the shipping-progress calculations.
 *
 * @package WooFreeShippingBar
 */

declare( strict_types=1 );

namespace Farideh\FreeShippingBar\Tests;

use Farideh\FreeShippingBar\Shipping_Progress;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ShippingProgressTest extends TestCase {

	public function test_remaining_amount_below_threshold(): void {
		self::assertSame( 30.0, Shipping_Progress::remaining( 20.0, 50.0 ) );
	}

	public function test_remaining_amount_is_zero_once_threshold_is_reached(): void {
		self::assertSame( 0.0, Shipping_Progress::remaining( 50.0, 50.0 ) );
		self::assertSame( 0.0, Shipping_Progress::remaining( 80.0, 50.0 ) );
	}

	public function test_remaining_amount_rounds_to_cents(): void {
		self::assertSame( 0.1, Shipping_Progress::remaining( 49.9, 50.0 ) );
	}

	public function test_disabled_threshold_reports_no_remaining_amount(): void {
		self::assertSame( 0.0, Shipping_Progress::remaining( 10.0, 0.0 ) );
		self::assertSame( 0.0, Shipping_Progress::remaining( 10.0, -5.0 ) );
	}

	/**
	 * @return array<string, array{float, float, float}>
	 */
	public static function percent_provider(): array {
		return array(
			'nothing in cart'   => array( 0.0, 50.0, 0.0 ),
			'half way'          => array( 25.0, 50.0, 50.0 ),
			'just below'        => array( 49.99, 50.0, 99.98 ),
			'exactly at limit'  => array( 50.0, 50.0, 100.0 ),
			'above the limit'   => array( 120.0, 50.0, 100.0 ),
			'negative subtotal' => array( -10.0, 50.0, 0.0 ),
			'zero threshold'    => array( 20.0, 0.0, 0.0 ),
		);
	}

	#[DataProvider( 'percent_provider' )]
	public function test_percent_is_capped_between_zero_and_hundred( float $subtotal, float $threshold, float $expected ): void {
		self::assertSame( $expected, Shipping_Progress::percent( $subtotal, $threshold ) );
	}

	public function test_qualified_flag(): void {
		self::assertFalse( Shipping_Progress::is_qualified( 49.99, 50.0 ) );
		self::assertTrue( Shipping_Progress::is_qualified( 50.0, 50.0 ) );
		self::assertTrue( Shipping_Progress::is_qualified( 75.0, 50.0 ) );
		self::assertFalse( Shipping_Progress::is_qualified( 999.0, 0.0 ) );
	}

	public function test_message_before_threshold_names_the_missing_amount(): void {
		self::assertSame(
			'Spend 30,00€ more to get free shipping.',
			Shipping_Progress::message( 20.0, 50.0 )
		);
	}

	public function test_message_after_threshold_confirms_free_shipping(): void {
		self::assertSame(
			'You have unlocked free shipping.',
			Shipping_Progress::message( 60.0, 50.0 )
		);
	}

	public function test_message_is_empty_without_threshold(): void {
		self::assertSame( '', Shipping_Progress::message( 60.0, 0.0 ) );
	}
}
