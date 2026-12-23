<?php
/**
 * WebP copies of PNG and JPEG images.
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
 * JPEG (2026-12-10): the same with "<name>.jpg.webp". Those copies are made on
 * the hosting itself by tps_webp_make_run() below, a few hundred files every
 * five minutes, so they appear over a few days without uploading anything.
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
 * The WebP copy's address for an uploads PNG or JPEG address, or the address
 * unchanged.
 *
 * @param string $url Image address.
 * @return string
 */
function tps_webp_url( $url ) {
	static $base = null, $seen = array();
	if ( ! is_string( $url ) || ! preg_match( '/\.(?:png|jpe?g)$/i', $url ) ) {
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
			if ( filesize( $file . '.webp' ) > 0 ) {
				$swap = $url . '.webp';
			} else {
				// An empty copy (a write that failed part way) shows as a blank
				// picture: drop it and keep the JPEG/PNG.
				@unlink( $file . '.webp' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			}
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
 * PNG and JPEG pictures inside product descriptions and posts.
 *
 * @param string $tag Image tag.
 * @return string
 */
function tps_webp_content_img( $tag ) {
	if ( ! tps_webp_enabled() || ! preg_match( '/\.(?:png|jpe?g)/i', $tag ) ) {
		return $tag;
	}
	return preg_replace_callback(
		'/https?:\/\/[^\s"\',]+?\.(?:png|jpe?g)(?=[\s"\',])/i',
		static function ( $m ) {
			return tps_webp_url( $m[0] );
		},
		$tag
	);
}
add_filter( 'wp_content_img_tag', 'tps_webp_content_img', 20 );

/**
 * Make the JPEG copies on the hosting: every five minutes (tps_5min, see
 * inc/tps-speed.php), the next JPEG uploads by ID, every size, for at most
 * 15 seconds. A copy is kept only when it is under 90% of the JPEG. The
 * position is kept in the option tps_webp_jpg_cursor; uploads added later are
 * reached the same way. Needs GD with WebP, otherwise does nothing.
 */
function tps_webp_make_run() {
	if ( ! function_exists( 'imagewebp' ) || ! function_exists( 'imagecreatefromjpeg' ) ) {
		return;
	}
	$gd = gd_info();
	if ( empty( $gd['WebP Support'] ) ) {
		return;
	}
	global $wpdb;
	$start  = microtime( true );
	$cursor = (int) get_option( 'tps_webp_jpg_cursor', 0 );
	$ids    = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_mime_type = 'image/jpeg' AND ID > %d ORDER BY ID ASC LIMIT 60",
			$cursor
		)
	);
	foreach ( $ids as $id ) {
		$file = get_attached_file( (int) $id );
		if ( $file && is_file( $file ) ) {
			$files = array( $file );
			$meta  = wp_get_attachment_metadata( (int) $id );
			if ( ! empty( $meta['sizes'] ) && is_array( $meta['sizes'] ) ) {
				foreach ( $meta['sizes'] as $size ) {
					if ( ! empty( $size['file'] ) ) {
						$files[] = dirname( $file ) . '/' . $size['file'];
					}
				}
			}
			foreach ( array_unique( $files ) as $jpeg ) {
				tps_webp_make_one( $jpeg );
			}
		}
		update_option( 'tps_webp_jpg_cursor', (int) $id, false );
		if ( microtime( true ) - $start > 15 ) {
			break;
		}
	}
}
add_action( 'tps_webp_make', 'tps_webp_make_run' );

/**
 * One WebP copy next to a JPEG.
 *
 * @param string $jpeg JPEG path.
 */
function tps_webp_make_one( $jpeg ) {
	if ( ! preg_match( '/\.jpe?g$/i', $jpeg ) || ! is_file( $jpeg ) ) {
		return;
	}
	if ( is_file( $jpeg . '.webp' ) ) {
		if ( filesize( $jpeg . '.webp' ) > 0 ) {
			return;
		}
		@unlink( $jpeg . '.webp' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- empty copy from a failed write: make it again.
	}
	$info = @getimagesize( $jpeg ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- a broken file is skipped.
	if ( ! $info || $info[0] * $info[1] > 12000000 ) {
		return; // Unreadable, or too big for the hosting's memory.
	}
	if ( isset( $info['channels'] ) && 4 === (int) $info['channels'] ) {
		return; // CMYK: GD would get the colours wrong.
	}
	if ( tps_webp_jpeg_orientation( $jpeg ) > 1 ) {
		return; // Browsers turn the JPEG by its EXIF tag; GD's copy would not be turned.
	}
	$image = @imagecreatefromjpeg( $jpeg ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	if ( ! $image ) {
		return;
	}
	$ok = imagewebp( $image, $jpeg . '.webp', 80 );
	imagedestroy( $image );
	clearstatcache( true, $jpeg . '.webp' );
	if ( ! $ok || ! is_file( $jpeg . '.webp' ) || filesize( $jpeg . '.webp' ) < 1 || filesize( $jpeg . '.webp' ) >= 0.9 * filesize( $jpeg ) ) {
		@unlink( $jpeg . '.webp' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
}

/**
 * EXIF orientation of a JPEG (1 = upright, also when there is no tag). Reads
 * the APP1 block directly, so the exif extension is not needed.
 *
 * @param string $jpeg JPEG path.
 * @return int
 */
function tps_webp_jpeg_orientation( $jpeg ) {
	$fh = @fopen( $jpeg, 'rb' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, WordPress.WP.AlternativeFunctions
	if ( ! $fh ) {
		return 1;
	}
	$data = (string) fread( $fh, 131072 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	fclose( $fh ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$pos = 2;
	$len = strlen( $data );
	while ( $pos + 4 <= $len && "\xFF" === $data[ $pos ] ) {
		$marker = ord( $data[ $pos + 1 ] );
		$size   = unpack( 'n', substr( $data, $pos + 2, 2 ) )[1];
		if ( 0xE1 === $marker && 'Exif' === substr( $data, $pos + 4, 4 ) ) {
			$tiff = $pos + 10;
			$le   = 'II' === substr( $data, $tiff, 2 );
			$u16  = static function ( $at ) use ( $data, $le ) {
				$v = unpack( $le ? 'v' : 'n', substr( $data, $at, 2 ) );
				return $v ? $v[1] : 0;
			};
			$ifd   = unpack( $le ? 'V' : 'N', substr( $data, $tiff + 4, 4 ) );
			$ifd   = $tiff + ( $ifd ? $ifd[1] : 0 );
			$count = $u16( $ifd );
			for ( $i = 0; $i < $count && $ifd + 14 + $i * 12 <= $len; $i++ ) {
				$entry = $ifd + 2 + $i * 12;
				if ( 0x0112 === $u16( $entry ) ) {
					return max( 1, $u16( $entry + 8 ) );
				}
			}
			return 1;
		}
		if ( 0xDA === $marker || $size < 2 ) {
			break; // Image data starts: no EXIF block before it.
		}
		$pos += 2 + $size;
	}
	return 1;
}

/**
 * Keep the JPEG job scheduled.
 */
function tps_webp_make_schedule() {
	if ( ! wp_next_scheduled( 'tps_webp_make' ) ) {
		wp_schedule_event( time() + 2 * MINUTE_IN_SECONDS, 'tps_5min', 'tps_webp_make' );
	}
}
add_action( 'init', 'tps_webp_make_schedule' );
