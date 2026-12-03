<?php
/**
 * Tiến Phúc Storefront — Flatsome child.
 *
 * Design tokens: docs/design-system-tps.md
 * Tasks: docs/redesign-tasks.md
 * Progress: docs/progress.md
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

define( 'TPS_DIR', get_stylesheet_directory() );
define( 'TPS_URI', get_stylesheet_directory_uri() );

require_once TPS_DIR . '/inc/tps-setup.php';
require_once TPS_DIR . '/inc/tps-header.php';
require_once TPS_DIR . '/inc/tps-home.php';
require_once TPS_DIR . '/inc/tps-shop.php';
require_once TPS_DIR . '/inc/tps-product.php';
require_once TPS_DIR . '/inc/tps-listing.php';
require_once TPS_DIR . '/inc/tps-footer.php';
require_once TPS_DIR . '/inc/tps-popup.php';
require_once TPS_DIR . '/inc/tps-cart.php';

/**
 * Enqueue one stylesheet from assets/css, versioned by file time.
 *
 * @param string $handle Handle.
 * @param string $file   File name inside assets/css.
 * @param array  $deps   Dependencies.
 */
function tps_enqueue_css( $handle, $file, $deps ) {
	$path = TPS_DIR . '/assets/css/' . $file;
	wp_enqueue_style(
		$handle,
		TPS_URI . '/assets/css/' . $file,
		$deps,
		file_exists( $path ) ? (string) filemtime( $path ) : '0.2.0'
	);
}

/**
 * Stylesheets. They depend on flatsome-main/flatsome-shop so they load after
 * Flatsome and win on equal specificity.
 */
function tienphuc_v2_enqueue() {
	$base = array( 'flatsome-main' );
	if ( wp_style_is( 'flatsome-shop', 'registered' ) ) {
		$base[] = 'flatsome-shop';
	}

	tps_enqueue_css( 'tienphuc-ds-tps', 'ds-tps.css', $base );
	tps_enqueue_css( 'tienphuc-tps-header', 'tps-header.css', array( 'tienphuc-ds-tps' ) );
	tps_enqueue_css( 'tienphuc-tps-products', 'tps-products.css', array( 'tienphuc-ds-tps' ) );
	tps_enqueue_css( 'tienphuc-tps-footer', 'tps-footer.css', array( 'tienphuc-ds-tps' ) );

	if ( is_front_page() ) {
		tps_enqueue_css( 'tienphuc-tps-home', 'tps-home.css', array( 'tienphuc-tps-products' ) );
	}
	if ( function_exists( 'is_woocommerce' ) && ( is_shop() || is_product_taxonomy() || is_search() ) ) {
		tps_enqueue_css( 'tienphuc-tps-shop', 'tps-shop.css', array( 'tienphuc-tps-products' ) );
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		tps_enqueue_css( 'tienphuc-tps-product', 'tps-product.css', array( 'tienphuc-tps-products' ) );
	}
	if ( tps_is_cart_page() ) {
		tps_enqueue_css( 'tienphuc-tps-cart', 'tps-cart.css', array( 'tienphuc-tps-footer' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'tienphuc_v2_enqueue', 20 );

/**
 * Inter (with the Vietnamese subset) and the type scale, after all other theme CSS.
 */
function tps_enqueue_type() {
	wp_enqueue_style( 'tps-inter', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters
	tps_enqueue_css( 'tps-type', 'tps-type.css', array( 'tienphuc-ds-tps' ) );
}
add_action( 'wp_enqueue_scripts', 'tps_enqueue_type', 30 );

/**
 * A4: keep shortcodes and helpers from the previous child theme.
 * Its own redesign assets are switched off in inc/tps-setup.php.
 */
$tienphuc_legacy = get_theme_root() . '/flatsome-child/functions.php';
if ( is_readable( $tienphuc_legacy ) ) {
	require_once $tienphuc_legacy;
}
