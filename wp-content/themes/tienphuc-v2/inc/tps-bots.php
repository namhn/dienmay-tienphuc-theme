<?php
/**
 * Keep crawlers out of the cart.
 *
 * Access log 30/11–09/12/2026: 16,176 GET ?add-to-cart= and 13,806 /cart/
 * requests, almost all from Meta's crawlers (meta-webindexer,
 * meta-externalagent) following the 50 "Thêm vào giỏ hàng" links on every
 * product listing. Each one added an item, wrote a WooCommerce session and
 * rendered the uncached cart page, which is what pushed the hosting CPU up.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the request comes from a crawler or script rather than a shopper.
 *
 * @return bool
 */
function tps_is_bot() {
	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	if ( '' === trim( $ua ) ) {
		return true;
	}
	return (bool) preg_match( '/(?<!cu)bot\b|bot\/|crawl|spider|slurp|meta-(?:externalagent|webindexer|externalfetcher)|facebookexternalhit|bytespider|headlesschrome|python|curl\/|wget|go-http|java\/|okhttp|scrapy/i', $ua );
}

/**
 * Short 403 answer that nothing caches.
 */
function tps_bot_deny() {
	status_header( 403 );
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow', true );
	header( 'Content-Type: text/plain; charset=utf-8' );
	echo 'Forbidden';
	exit;
}

/**
 * Crawlers following ?add-to-cart= links: stop before WooCommerce loads the
 * cart and session (it handles the link on wp_loaded).
 */
function tps_bot_add_to_cart_guard() {
	if ( isset( $_GET['add-to-cart'] ) && tps_is_bot() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		tps_bot_deny();
	}
}
add_action( 'init', 'tps_bot_add_to_cart_guard', 0 );

/**
 * Crawlers have no use for the cart and checkout pages, which are never cached.
 */
function tps_bot_cart_page_guard() {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) && tps_is_bot() ) {
		tps_bot_deny();
	}
}
add_action( 'template_redirect', 'tps_bot_cart_page_guard', 0 );

/**
 * Listing buttons add to the cart by AJAX (data-product_id), so their link can
 * point at the product page: crawlers then find no ?add-to-cart= URLs, and a
 * shopper without JavaScript lands on the product page instead.
 *
 * @param string     $url     Button link.
 * @param WC_Product $product Product.
 * @return string
 */
function tps_loop_add_to_cart_url( $url, $product ) {
	if (
		$product instanceof WC_Product
		&& false !== strpos( $url, 'add-to-cart=' )
		&& 'yes' === get_option( 'woocommerce_enable_ajax_add_to_cart' )
		&& $product->supports( 'ajax_add_to_cart' )
		&& $product->is_purchasable()
		&& $product->is_in_stock()
	) {
		return $product->get_permalink();
	}
	return $url;
}
add_filter( 'woocommerce_product_add_to_cart_url', 'tps_loop_add_to_cart_url', 20, 2 );

/**
 * Ask well-behaved crawlers to skip the cart and the endless filter, sort,
 * ?p= and oEmbed variants of each page, none of which WP Fastest Cache keeps.
 * SEO tool crawlers (AhrefsBot alone fetched 6,150 uncached product pages
 * between 04:00 and 10:00 on 09/12/2026) bring no shoppers, so they are asked
 * to stay away entirely.
 *
 * @param string $output robots.txt.
 * @return string
 */
function tps_robots_cart( $output ) {
	$all = array( '/*add-to-cart=', '/cart/', '/checkout/', '/*?p=', '/*min_price=', '/*max_price=', '/*orderby=', '/*giam_gia=', '/*/feed/' );
	$out = rtrim( $output ) . "\n\nUser-agent: *\n";
	foreach ( $all as $path ) {
		$out .= 'Disallow: ' . $path . "\n";
	}
	foreach ( array( 'AhrefsBot', 'SemrushBot', 'DotBot', 'MJ12bot', 'BLEXBot', 'DataForSeoBot', 'serpstatbot', 'Barkrowler' ) as $bot ) {
		$out .= "\nUser-agent: " . $bot . "\nDisallow: /\n";
	}
	return $out;
}
add_filter( 'robots_txt', 'tps_robots_cart', 20 );
