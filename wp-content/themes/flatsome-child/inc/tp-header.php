<?php
/**
 * Header helpers for the Tiến Phúc child theme.
 *
 * @package Flatsome_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hotline already stored in the Flatsome header HTML.
 *
 * @return array{tel: string, label: string}
 */
function tp_get_header_hotline() {
	$html   = (string) get_theme_mod( 'topbar_right', '' );
	$tel    = '';
	$label  = '';

	if ( preg_match( '/href=(["\'])tel:([^"\']+)\1/i', $html, $match ) ) {
		$tel = trim( wp_strip_all_tags( html_entity_decode( $match[2] ) ) );
	}

	if ( preg_match( '/<a[^>]*href=(["\'])tel:[^"\']+\1[^>]*>(.*?)<\/a>/is', $html, $match ) ) {
		$label = trim( wp_strip_all_tags( $match[2] ) );
	}

	return apply_filters(
		'tp_header_hotline',
		array(
			'tel'   => $tel,
			'label' => $label,
		)
	);
}

/**
 * Print the hotline link when a number exists in theme settings.
 */
function tp_header_hotline_markup() {
	$hotline = tp_get_header_hotline();

	if ( empty( $hotline['tel'] ) ) {
		return;
	}

	$dial  = preg_replace( '/[^\d+]/', '', $hotline['tel'] );
	$label = $hotline['label'] !== '' ? $hotline['label'] : $hotline['tel'];

	echo '<a class="tp-header__hotline" href="' . esc_url( 'tel:' . $dial ) . '">';
	echo '<span class="tp-header__hotline-kicker">' . esc_html__( 'Hotline', 'flatsome' ) . '</span>';
	echo '<span class="tp-header__hotline-number">' . esc_html( $label ) . '</span>';
	echo '</a>';
}

/**
 * Render an assigned WordPress menu.
 *
 * @param string $location Theme location.
 * @param string $variant  tp-nav modifier.
 */
function tp_header_render_menu( $location, $variant ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}

	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => 'div',
			'container_class'=> 'tp-nav tp-nav--' . sanitize_html_class( $variant ),
			'menu_class'     => 'tp-nav__list',
			'depth'          => 3,
			'fallback_cb'    => false,
			'walker'         => new TP_Header_Nav_Walker(),
		)
	);
}

/**
 * Keep an empty search placeholder in Vietnamese without overriding a saved value.
 *
 * @param string $value Theme mod.
 * @return string
 */
function tp_header_search_placeholder( $value ) {
	if ( is_string( $value ) && $value !== '' ) {
		return $value;
	}

	return 'Tìm sản phẩm';
}
add_filter( 'theme_mod_search_placeholder', 'tp_header_search_placeholder' );

/**
 * Load header assets after the foundation layer.
 */
function tp_enqueue_header() {
	$base = get_theme_root() . '/flatsome-child';
	$uri  = get_theme_root_uri() . '/flatsome-child';
	$css  = $base . '/assets/css/tp-header.css';
	$js   = $base . '/assets/js/tp-header.js';

	wp_enqueue_style(
		'tp-header',
		$uri . '/assets/css/tp-header.css',
		array( 'tp-foundation' ),
		file_exists( $css ) ? (string) filemtime( $css ) : '1.0.0'
	);

	wp_enqueue_script(
		'tp-header',
		$uri . '/assets/js/tp-header.js',
		array(),
		file_exists( $js ) ? (string) filemtime( $js ) : '1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'tp_enqueue_header', 21 );
