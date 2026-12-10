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
require_once TPS_DIR . '/inc/tps-webp.php';
require_once TPS_DIR . '/inc/tps-bots.php';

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
 * The type scale, after all other theme CSS.
 */
function tps_enqueue_type() {
	tps_enqueue_css( 'tps-type', 'tps-type.css', array( 'tienphuc-ds-tps' ) );
}
add_action( 'wp_enqueue_scripts', 'tps_enqueue_type', 30 );

/**
 * Inter, served from the theme (assets/fonts, see README.txt): the Latin and
 * Vietnamese files of Google's variable font, weights 400-800. Google's
 * stylesheet also pulled its Latin Extended file (85 KB) for "đ" and "₫",
 * which the Vietnamese file has too, and cost two extra connections on
 * phones. Every page uses both files, so they are preloaded; the Vietnamese
 * face comes first so that the Latin one wins where the ranges overlap.
 */
function tps_font_face() {
	$base  = TPS_URI . '/assets/fonts/';
	$faces = array(
		'inter-vietnamese.woff2' => 'U+0102-0103,U+0110-0111,U+0128-0129,U+0168-0169,U+01A0-01A1,U+01AF-01B0,U+0300-0301,U+0303-0304,U+0308-0309,U+0323,U+0329,U+1EA0-1EF9,U+20AB',
		'inter-latin.woff2'      => 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD',
	);
	$css = '';
	foreach ( array_reverse( $faces ) as $file => $range ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $base . $file ) );
	}
	foreach ( $faces as $file => $range ) {
		$css .= '@font-face{font-family:Inter;font-style:normal;font-weight:400 800;font-display:swap;src:url(' . esc_url( $base . $file ) . ') format("woff2");unicode-range:' . $range . '}';
	}
	echo '<style id="tps-font">' . $css . "</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed values and escaped URLs.
}
add_action( 'wp_head', 'tps_font_face', 2 );

/**
 * A4: keep shortcodes and helpers from the previous child theme.
 * Its own redesign assets are switched off in inc/tps-setup.php.
 */
$tienphuc_legacy = get_theme_root() . '/flatsome-child/functions.php';
if ( is_readable( $tienphuc_legacy ) ) {
	require_once $tienphuc_legacy;
}
