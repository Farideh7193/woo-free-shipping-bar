# Free Shipping Progress Bar for WooCommerce

Shows shoppers how far they are from free shipping, on the cart page, in the mini cart and
above the checkout form. The calculation lives in a WordPress-free class and is covered by
unit tests.

## Why it is built this way

A progress bar is a small feature, but it is easy to get wrong: division by zero, negative
subtotals, a disabled threshold, or progress above 100 %. The maths therefore sits in
`Farideh\FreeShippingBar\Shipping_Progress`, a pure class with no WordPress calls, so the
edge cases are tested with PHPUnit in milliseconds instead of through a browser.

## Features

- Cart page, mini cart and checkout integration through standard WooCommerce hooks.
- Progress bar capped between 0 and 100 %, rounded to cents.
- Accessible output: `role="status"` with `aria-live="polite"` and a screen-reader summary.
- Respects `prefers-reduced-motion`.
- Threshold configurable through the `wfsb_threshold` option and the `wfsb_threshold`
  filter, with a default of 50.
- Declares compatibility with WooCommerce HPOS (custom order tables).
- No build step, no JavaScript dependency.

## Requirements

| Item | Version |
|---|---|
| WordPress | 6.4+ |
| WooCommerce | 8.0+ |
| PHP | 7.4+ (tested on 8.3 and 8.4) |
| Composer | 2.x, development only |

## Install

Copy the folder into `wp-content/plugins/woo-free-shipping-bar` and activate it. Then set the
threshold:

```php
update_option( 'wfsb_threshold', 75 );          // in code
add_filter( 'wfsb_threshold', fn() => 75.0 );   // or per request
```

## Local demo

```bash
docker compose up -d
```

WordPress, WooCommerce and the plugin are installed automatically; the shop is reachable at
<http://localhost:8081> (admin / admin). Add a product, put it in the cart, and the bar shows
the remaining amount to the 50 € threshold.

## Tests

```bash
composer install
composer test        # vendor/bin/phpunit
composer lint        # php -l over every file
```

The suite covers the thresholds (`0`, negative, exact match, above), rounding to cents,
percentage clamping and the two message states.

## Project structure

```
.
├── woocommerce-free-shipping-bar.php   Plugin header, HPOS declaration, bootstrap
├── includes/
│   ├── class-shipping-progress.php     Pure calculation and message logic
│   └── class-plugin.php                WooCommerce hooks and markup
├── assets/css/frontend.css             Front-end styles
├── tests/
│   ├── bootstrap.php                   WordPress function shims
│   └── ShippingProgressTest.php        15 tests
├── docker-compose.yml                  WordPress + WooCommerce demo stack
└── .github/workflows/ci.yml
```

## Hooks used

| Hook | Purpose |
|---|---|
| `woocommerce_before_cart_table` | Bar above the cart table |
| `woocommerce_widget_shopping_cart_before_buttons` | Bar in the mini cart |
| `woocommerce_before_checkout_form` | Bar above checkout |
| `wfsb_threshold` (filter) | Change the threshold without touching the database |
| `before_woocommerce_init` | Declare HPOS compatibility |

## License

MIT — see [LICENSE](LICENSE).
