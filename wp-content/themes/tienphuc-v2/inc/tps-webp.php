<?php
/**
 * WebP copies of PNG images.
 *
 * Many product photos were uploaded as PNG, which phones download at several
 * times the size of a WebP of the same picture. A WebP copy may sit next to a
 * PNG as "<name>.png.webp" (made in bulk, outside WordPress). When the copy is
 * there, pages point at it instead; when it is not, the PNG is used as before.
 * Nothing in the database changes, so removing the copies or this file undoes
 * it.
 *
 * Only shop pages are touched: not wp-admin, AJAX, cron or REST, so the media
 * library, edits and product feeds keep the PNG addresses.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether WebP addresses should be printed in this request.
 *
 * @return bool
 */
function tps_webp_enabled() {
	static $on = null;
	if ( null === $on ) {
		$on = ! is_admin() && ! wp_doing_ajax() && ! wp_doing_cron() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) && ! is_feed();
	}
	return $on;
}

/**
 * The WebP copy's address for an uploads PNG address, or the address unchanged.
 *
 * @param string $url Image address.
 * @return string
 */
function tps_webp_url( $url ) {
	static $base = null, $seen = array();
	if ( ! is_string( $url ) || ! preg_match( '/\.png$/i', $url ) ) {
		return $url;
	}
	if ( isset( $seen[ $url ] ) ) {
		return $seen[ $url ];
	}
	if ( null === $base ) {
		$dirs = wp_get_upload_dir();
		$base = array(
			'url' => set_url_scheme( $dirs['baseurl'], 'https' ),
			'dir' => $dirs['basedir'],
		);
	}
	$swap = $url;
	$test = set_url_scheme( $url, 'https' );
	if ( 0 === strpos( $test, $base['url'] . '/' ) ) {
		$file = $base['dir'] . rawurldecode( substr( $test, strlen( $base['url'] ) ) );
		if ( is_file( $file . '.webp' ) ) {
			$swap = $url . '.webp';
		}
	}
	$seen[ $url ] = $swap;
	return $swap;
}

/**
 * Single image address (featured images, gallery, lightbox).
 *
 * @param array|false $image Image data: address, width, height, resized.
 * @return array|false
 */
function tps_webp_image_src( $image ) {
	if ( $image && tps_webp_enabled() ) {
		$image[0] = tps_webp_url( $image[0] );
	}
	return $image;
}
add_filter( 'wp_get_attachment_image_src', 'tps_webp_image_src', 20 );

/**
 * The other sizes offered in srcset.
 *
 * @param array $sources Sources by width.
 * @return array
 */
function tps_webp_srcset( $sources ) {
	if ( is_array( $sources ) && tps_webp_enabled() ) {
		foreach ( $sources as $width => $source ) {
			$sources[ $width ]['url'] = tps_webp_url( $source['url'] );
		}
	}
	return $sources;
}
add_filter( 'wp_calculate_image_srcset', 'tps_webp_srcset', 20 );

/**
 * PNG pictures inside product descriptions and posts.
 *
 * @param string $tag Image tag.
 * @return string
 */
function tps_webp_content_img( $tag ) {
	if ( ! tps_webp_enabled() || false === stripos( $tag, '.png' ) ) {
		return $tag;
	}
	return preg_replace_callback(
		'/https?:\/\/[^\s"\',]+?\.png(?=[\s"\',])/i',
		static function ( $m ) {
			return tps_webp_url( $m[0] );
		},
		$tag
	);
}
add_filter( 'wp_content_img_tag', 'tps_webp_content_img', 20 );
