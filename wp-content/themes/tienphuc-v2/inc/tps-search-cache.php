<?php
/**
 * Whole-page cache of product search results for visitors with an empty cart.
 *
 * WP Fastest Cache and Cloudflare keep nothing with a query string, so every
 * search was built from scratch. A stored copy is sent before the product
 * query runs. Copies last an hour, and saving a product or emptying the WP
 * Fastest Cache starts over (tps_search_generation).
 *
 * mu-plugins/tps-search-early.php loads this file and sends the copy before the
 * other plugins load, so everything up to tps_search_page_send() may use only
 * what WordPress has at that point (no users, no wp_is_mobile()).
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * The test of wp_is_mobile(), which is not loaded yet in a must-use plugin.
 *
 * @return bool
 */
function tps_search_is_mobile() {
	if ( isset( $_SERVER['HTTP_SEC_CH_UA_MOBILE'] ) ) {
		return '?1' === $_SERVER['HTTP_SEC_CH_UA_MOBILE'];
	}
	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) $_SERVER['HTTP_USER_AGENT'] : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	return (bool) preg_match( '/Mobile|Android|Silk\/|Kindle|BlackBerry|Opera Mini|Opera Mobi/', $ua );
}

/**
 * File for this request, or '' when it must be built as usual.
 *
 * @return string
 */
function tps_search_page_file() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput
	$method = isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '';
	$uri    = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';
	$search = ( isset( $_GET['s'], $_GET['post_type'] ) && 'product' === $_GET['post_type'] ) || isset( $_GET['woof_text'] );
	if ( 'GET' !== $method || ! $search || strlen( $uri ) > 300 || is_admin() || wp_doing_ajax()
		|| isset( $_GET['add-to-cart'] ) || isset( $_GET['wc-ajax'] ) || isset( $_GET['preview'] ) ) {
		return '';
	}
	// A login, a cart, a shop session (notices) or a comment author: the page is theirs.
	foreach ( array_keys( $_COOKIE ) as $name ) {
		if ( preg_match( '/^(wordpress_logged_in_|woocommerce_items_in_cart|wp_woocommerce_session_|comment_author_|wp-postpass_)/', (string) $name ) ) {
			return '';
		}
	}
	$host = isset( $_SERVER['HTTP_HOST'] ) ? (string) $_SERVER['HTTP_HOST'] : '';
	$key  = md5( get_option( 'tps_search_generation', '0' ) . '|' . $host . $uri . '|' . (int) tps_search_is_mobile() );
	// phpcs:enable
	return WP_CONTENT_DIR . '/cache/tps-search/' . $key . '.html';
}

/**
 * Send the stored copy and stop, when there is a fresh one.
 *
 * @param string $file File of this request.
 * @param string $from Shown in the X-Tps-Search-Cache header.
 */
function tps_search_page_send( $file, $from ) {
	if ( '' === $file || ! is_file( $file ) || filemtime( $file ) <= time() - HOUR_IN_SECONDS ) {
		return;
	}
	header( 'Content-Type: text/html; charset=UTF-8' );
	header( 'Cache-Control: no-cache, must-revalidate, max-age=0, private' );
	header( 'X-Tps-Search-Cache: ' . $from );
	readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit;
}

/**
 * Send the stored copy (when the early file is not installed), or record the
 * page being built.
 */
function tps_search_page_serve() {
	$file = tps_search_page_file();
	if ( '' === $file ) {
		return;
	}
	tps_search_page_send( $file, 'HIT' );
	ob_start(
		static function ( $html ) use ( $file ) {
			// Only complete, successful pages.
			if ( 200 === http_response_code() && false !== strpos( $html, '</html>' ) ) {
				tps_search_page_store( $file, $html );
			}
			return $html;
		}
	);
}
add_action( 'wp_loaded', 'tps_search_page_serve', 99 );

/**
 * Write a copy. The folder is emptied past 400 pages, so crawlers trying
 * endless words cannot fill the disk (~250 KB a page).
 *
 * @param string $file Target.
 * @param string $html Page.
 */
function tps_search_page_store( $file, $html ) {
	$dir = dirname( $file );
	if ( ! is_dir( $dir ) && ! wp_mkdir_p( $dir ) ) {
		return;
	}
	$old = glob( $dir . '/*.html' );
	if ( is_array( $old ) && count( $old ) >= 400 ) {
		array_map( 'wp_delete_file', $old );
	}
	// Written aside first, so a half-written file is never sent.
	$tmp = $file . '.' . uniqid( '', true ) . '.tmp';
	if ( false !== file_put_contents( $tmp, $html ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
		rename( $tmp, $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
}

add_action(
	'wpfc_delete_cache',
	static function () {
		update_option( 'tps_search_generation', (string) microtime( true ) );
	}
);
