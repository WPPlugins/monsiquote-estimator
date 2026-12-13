=== MonsiQuote Estimator ===
Contributors: monsibd
Tags: quote calculator, price estimator, contractor, cost calculator, estimate form
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add a contractor price-range quote calculator for flooring, fencing, epoxy, painting, roofing, pressure washing or lawn care to WordPress.

== Description ==

MonsiQuote Estimator lets independent contractors and local trade businesses embed a fast, responsive price-range quote calculator on any WordPress page or post.

Homeowners pick their job size, materials and optional add-ons to see an instant low-to-high price range built strictly from your own material and labor rates.

= Built for local service trades =

* Flooring installation
* Fencing (linear foot and gates)
* Pressure washing
* Epoxy garage floors
* Interior painting
* Roofing replacement
* Lawn care and mowing
* Custom blank estimator for any other trade

= Features =

* Works with both the Gutenberg Block Editor (**MonsiQuote Estimator** block) and the classic shortcode `[monsiquote]`.
* Responsive iframe with automatic height adjustment.
* Your pricing rules live in your embed URL; MonsiQuote never invents or suggests contractor prices.
* Free to build and embed without creating an account.
* Optional Pro subscription on [monsiquote.com](https://monsiquote.com/pricing/) adds markup, discounts, sales tax, printable dated quotes and removal of the MonsiQuote credit link.

= External Services =

This plugin embeds an interactive calculator iframe served from `https://monsiquote.com/embed/`. When a visitor views a page containing the block or shortcode, their browser loads the estimator interface from `monsiquote.com`. Calculations run inside the visitor's browser.

* Service website: [https://monsiquote.com/](https://monsiquote.com/)
* Terms of use: [https://monsiquote.com/terms/](https://monsiquote.com/terms/)
* Privacy policy: [https://monsiquote.com/privacy/](https://monsiquote.com/privacy/)

== Installation ==

1. Upload the `monsiquote-estimator` folder to `/wp-content/plugins/`, or install the plugin directly through the WordPress Plugins screen.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Build your free calculator at [https://monsiquote.com/builder/](https://monsiquote.com/builder/) and copy your embed URL from step 5.
4. Go to **Settings > MonsiQuote**, paste your embed URL and save.
5. Add the **MonsiQuote Estimator** block or `[monsiquote]` shortcode to your quote or service page.

== Frequently Asked Questions ==

= Do I need a paid account to use this plugin? =

No. The free builder at monsiquote.com lets you create and embed a working calculator with no account and no time limit.

= Can I place different calculators on different service pages? =

Yes. Pass the specific embed URL in the block sidebar or shortcode: `[monsiquote url="https://monsiquote.com/embed/..." height="720"]`.

= Does the plugin store customer personal data in WordPress? =

No. The plugin saves only your embed URL, initial height and title in WordPress options.

== Changelog ==

= 1.0.0 =
* Initial release with `[monsiquote]` shortcode, Gutenberg block, Settings page and automatic iframe resizing.
