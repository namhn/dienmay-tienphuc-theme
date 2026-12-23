<?php
/**
 * Plugin Name: Gửi sớm trang tìm kiếm đã lưu
 * Description: Gửi bản lưu của trang tìm kiếm trước khi nạp các plugin. Phần còn lại nằm ở theme tienphuc-v2, inc/tps-search-cache.php.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

// Only while the theme that records the copies is active. Without its file
// this does nothing.
if ( 'tienphuc-v2' === get_option( 'stylesheet' ) && is_file( WP_CONTENT_DIR . '/themes/tienphuc-v2/inc/tps-search-cache.php' ) ) {
	require_once WP_CONTENT_DIR . '/themes/tienphuc-v2/inc/tps-search-cache.php';
	if ( function_exists( 'tps_search_page_send' ) ) {
		tps_search_page_send( tps_search_page_file(), 'EARLY' );
	}
}
