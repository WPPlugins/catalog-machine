=== Catalog Machine: catalogs, line sheets and price lists for WooCommerce ===
Contributors: catalogmachine
Tags: catalog, line sheet, price list, wholesale, pdf catalog
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Make a print-ready PDF catalog, line sheet or wholesale price list from your WooCommerce products.

== Description ==

Catalog Machine turns the products in your WooCommerce store into a catalog you can print, send as a PDF or share as a link: product photos, names, prices, SKUs, variations and categories, laid out in a design you pick.

It is made for stores that sell to other businesses as well as to shoppers: wholesale line sheets, trade price lists, lookbooks for buyers and sales reps, and printed catalogs for trade shows.

How it works:

1. Install and activate the plugin. A **Catalog Machine** page appears under the WooCommerce menu.
2. Click **Make a catalog from my products**. WooCommerce asks you to approve read-only access for Catalog Machine. Its read-only key covers the whole store; Catalog Machine uses it only to read your products.
3. Create your free Catalog Machine account. Your store is connected, and you pick the products to bring in.

The plugin adds nothing to your storefront and changes nothing in your store. It only reads products. Catalog Machine has a free plan; paid plans are optional and are billed by Catalog Machine, not through this plugin. All plugin code is GPL and nothing in it is locked.

== External services ==

This plugin connects your store to Catalog Machine, an external service run by Agile Works Inc. (https://www.catalogmachine.com), which builds the catalogs.

* When you click **Make a catalog from my products**, WooCommerce creates read-only REST API keys and sends them to `https://api.catalogmachine.com/api/v1/woocommerce/auth-callback`, only after you approve on WooCommerce's own approval screen. WooCommerce's read-only keys cover the whole store (its approval screen lists products, orders, customers and coupons); Catalog Machine calls only the product endpoints (products, categories, variations), to read your products when you import them. You can revoke them at any time under WooCommerce > Settings > Advanced > REST API.
* Your browser is then sent to Catalog Machine signup at `https://app.catalogmachine.com/signup` with your store's address and site name, so the account starts connected to your store.
* If you choose **Continue without approving access**, no keys are created; only your store's address and site name are sent, and Catalog Machine reads the products your store already shows publicly.

Nothing is sent until you click. Catalog Machine terms of service: https://www.catalogmachine.com/terms. Privacy policy: https://www.catalogmachine.com/privacy.

== Frequently Asked Questions ==

= Does the plugin change my store? =

No. It adds one admin page and reads products through WooCommerce's REST API with read-only keys. It never writes to your store.

= Do I need a Catalog Machine account? =

Yes. You create one, free, after clicking the button. Your store is connected to it.

= Which products come across? =

You choose. Simple and variable products, with photos, prices, SKUs, stock and categories. With read-only keys, products that are not published can be brought in too.

= How do I disconnect? =

Revoke the "Catalog Machine" key under WooCommerce > Settings > Advanced > REST API, and deactivate the plugin.

== Screenshots ==

1. The Catalog Machine page under the WooCommerce menu.
2. WooCommerce's approval screen: read-only access for Catalog Machine.
3. Picking the products to bring into Catalog Machine.
4. A finished catalog.

== Changelog ==

= 1.0.0 =
* First release: one page, one button, WooCommerce read-only key approval, signup with your store connected.
