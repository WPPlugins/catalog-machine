<?php
/**
 * Plugin Name:          Catalog Machine: catalogs, line sheets and price lists for WooCommerce
 * Description:          Make a print-ready PDF catalog, line sheet or wholesale price list from your WooCommerce products.
 * Version:              1.0.0
 * Author:               Catalog Machine
 * Author URI:           https://www.catalogmachine.com
 * License:              GPLv2 or later
 * License URI:          https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:          catalog-machine
 * Requires at least:    6.0
 * Requires PHP:         7.4
 * Requires Plugins:     woocommerce
 * WC requires at least: 7.0
 * WC tested up to:      11.3
 *
 * One page under the WooCommerce menu with one button. The button asks WooCommerce to create read-only
 * REST API keys for Catalog Machine (WooCommerce's own approval screen, /wc-auth/v1/authorize), then opens
 * Catalog Machine signup with the store's address. The plugin stores nothing and adds nothing to the shop.
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'CATALOG_MACHINE_APP_URL' ) ) {
	define( 'CATALOG_MACHINE_APP_URL', 'https://app.catalogmachine.com' );
}
if ( ! defined( 'CATALOG_MACHINE_API_URL' ) ) {
	define( 'CATALOG_MACHINE_API_URL', 'https://api.catalogmachine.com' );
}

final class Catalog_Machine_Plugin {

	const PAGE   = 'catalog-machine';
	const ACTION = 'catalog_machine_connect';
	const SOURCE = 'woocommerce-plugin';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ), 60 );
		add_action( 'admin_post_' . self::ACTION, array( __CLASS__, 'connect' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( __CLASS__, 'action_links' ) );
		add_action( 'before_woocommerce_init', array( __CLASS__, 'declare_compatibility' ) );
	}

	/** The plugin never touches orders; say so, so WooCommerce does not flag it under HPOS. */
	public static function declare_compatibility() {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
	}

	public static function add_page() {
		add_submenu_page(
			'woocommerce',
			__( 'Catalog Machine', 'catalog-machine' ),
			__( 'Catalog Machine', 'catalog-machine' ),
			'manage_woocommerce',
			self::PAGE,
			array( __CLASS__, 'render_page' )
		);
	}

	public static function action_links( $links ) {
		$url = admin_url( 'admin.php?page=' . self::PAGE );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Make a catalog', 'catalog-machine' ) . '</a>' );
		return $links;
	}

	/** Catalog Machine signup for this store. With a one-time id, the signup claims the keys WooCommerce sent. */
	private static function signup_url( $one_time_id = '' ) {
		$args = array(
			'src'          => self::SOURCE,
			'store'        => home_url(),
			'org'          => wp_strip_all_tags( get_bloginfo( 'name' ) ),
			'utm_source'   => 'wp-plugin',
			'utm_medium'   => 'plugin',
			'utm_campaign' => 'woocommerce',
		);
		if ( '' !== $one_time_id ) {
			$args['woo'] = $one_time_id;
		}
		return CATALOG_MACHINE_APP_URL . '/signup?' . http_build_query( $args, '', '&', PHP_QUERY_RFC3986 );
	}

	public static function render_page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Catalog Machine', 'catalog-machine' ); ?></h1>
			<p style="font-size:15px;max-width:640px;">
				<?php esc_html_e( 'Turn your WooCommerce products into a print-ready PDF catalog, line sheet or wholesale price list. Photos, prices, SKUs and categories come across; you pick a design and download or share it.', 'catalog-machine' ); ?>
			</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>" />
				<?php wp_nonce_field( self::ACTION ); ?>
				<p>
					<button type="submit" class="button button-primary button-hero">
						<?php esc_html_e( 'Make a catalog from my products', 'catalog-machine' ); ?>
					</button>
				</p>
			</form>
			<p class="description" style="max-width:640px;">
				<?php esc_html_e( 'WooCommerce will ask you to approve read-only access for Catalog Machine, which reads only your products. You then create a free Catalog Machine account. Nothing in your store is changed.', 'catalog-machine' ); ?>
			</p>
			<p class="description" style="max-width:640px;">
				<a href="<?php echo esc_url( self::signup_url() ); ?>"><?php esc_html_e( 'Continue without approving access', 'catalog-machine' ); ?></a>
				&middot;
				<?php
				printf(
					/* translators: 1: terms link, 2: privacy link */
					esc_html__( 'Catalog Machine is an external service: %1$s, %2$s.', 'catalog-machine' ),
					'<a href="https://www.catalogmachine.com/terms" target="_blank" rel="noopener">' . esc_html__( 'terms', 'catalog-machine' ) . '</a>',
					'<a href="https://www.catalogmachine.com/privacy" target="_blank" rel="noopener">' . esc_html__( 'privacy', 'catalog-machine' ) . '</a>'
				);
				?>
			</p>
		</div>
		<?php
	}

	/**
	 * The button: WooCommerce's own key approval (read scope). WooCommerce POSTs the keys to Catalog Machine with
	 * this one-time id, then sends the owner to signup, which carries the same id to claim them.
	 */
	public static function connect() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You do not have permission to do this.', 'catalog-machine' ) );
		}
		check_admin_referer( self::ACTION );

		$one_time_id = wp_generate_password( 32, false, false );

		// The query-var form of /wc-auth/v1/authorize works with plain and pretty permalinks alike.
		$authorize = add_query_arg(
			array(
				'wc-auth-version' => 1,
				'wc-auth-route'   => 'authorize',
				'app_name'        => rawurlencode( 'Catalog Machine' ),
				'scope'           => 'read',
				'user_id'         => $one_time_id,
				// Encoded twice: PHP decodes the request once and WC_Auth::get_formatted_url() urldecodes again, so
				// a single encoding hands WooCommerce a raw URL (a space in the shop name fails its URL check).
				'return_url'      => rawurlencode( rawurlencode( self::signup_url( $one_time_id ) ) ),
				'callback_url'    => rawurlencode( CATALOG_MACHINE_API_URL . '/api/v1/woocommerce/auth-callback' ),
			),
			home_url( '/' )
		);

		wp_safe_redirect( $authorize );
		exit;
	}
}

Catalog_Machine_Plugin::init();
