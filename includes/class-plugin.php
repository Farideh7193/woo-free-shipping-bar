<?php
/**
 * WooCommerce integration.
 *
 * @package WooFreeShippingBar
 */

declare( strict_types=1 );

namespace Farideh\FreeShippingBar;

defined( 'ABSPATH' ) || exit;

/**
 * Wires the calculator into WooCommerce templates.
 */
final class Plugin {

	private static ?Plugin $instance = null;

	/**
	 * Singleton accessor.
	 */
	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Register hooks.
	 */
	public function hooks(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'woocommerce_before_cart_table', array( $this, 'render_cart_bar' ) );
		add_action( 'woocommerce_widget_shopping_cart_before_buttons', array( $this, 'render_mini_cart_bar' ) );
		add_action( 'woocommerce_before_checkout_form', array( $this, 'render_checkout_bar' ), 5 );
	}

	/**
	 * Load the stylesheet only where the bar can appear.
	 */
	public function enqueue_assets(): void {
		if ( ! function_exists( 'is_cart' ) || ! ( is_cart() || is_checkout() ) ) {
			return;
		}

		wp_enqueue_style(
			'wfsb-frontend',
			WFSB_URL . 'assets/css/frontend.css',
			array(),
			WFSB_VERSION
		);
	}

	/**
	 * Free-shipping threshold, filterable per shop.
	 */
	public function threshold(): float {
		$threshold = (float) apply_filters( 'wfsb_threshold', (float) get_option( 'wfsb_threshold', 50 ) );

		return max( 0.0, $threshold );
	}

	/**
	 * Bar markup for the cart page.
	 */
	public function render_cart_bar(): void {
		if ( ! WC()->cart ) {
			return;
		}

		$this->render( (float) WC()->cart->get_subtotal() );
	}

	/**
	 * Bar markup for the mini cart.
	 */
	public function render_mini_cart_bar(): void {
		if ( ! WC()->cart ) {
			return;
		}

		$this->render( (float) WC()->cart->get_subtotal(), 'wfsb--mini' );
	}

	/**
	 * Bar markup above the checkout form.
	 */
	public function render_checkout_bar(): void {
		if ( ! WC()->cart || WC()->cart->is_empty() ) {
			return;
		}

		$this->render( (float) WC()->cart->get_subtotal() );
	}

	/**
	 * Print the progress bar.
	 *
	 * @param float  $subtotal Cart subtotal.
	 * @param string $modifier Extra CSS class.
	 */
	private function render( float $subtotal, string $modifier = '' ): void {
		$threshold = $this->threshold();

		if ( $threshold <= 0 ) {
			return;
		}

		$percent   = Shipping_Progress::percent( $subtotal, $threshold );
		$qualified = Shipping_Progress::is_qualified( $subtotal, $threshold );
		$message   = Shipping_Progress::message( $subtotal, $threshold, get_woocommerce_currency_symbol() );

		$classes = 'wfsb' . ( $qualified ? ' wfsb--done' : '' ) . ( $modifier ? ' ' . $modifier : '' );
		?>
		<div class="<?php echo esc_attr( $classes ); ?>" role="status" aria-live="polite">
			<p class="wfsb__message"><?php echo esc_html( $message ); ?></p>
			<div class="wfsb__track" aria-hidden="true">
				<div class="wfsb__bar" style="width: <?php echo esc_attr( (string) $percent ); ?>%"></div>
			</div>
			<span class="screen-reader-text">
				<?php
				printf(
					/* translators: %s: percentage value. */
					esc_html__( '%s percent of the free-shipping threshold reached.', 'woo-free-shipping-bar' ),
					esc_html( number_format_i18n( $percent, 0 ) )
				);
				?>
			</span>
		</div>
		<?php
	}
}
