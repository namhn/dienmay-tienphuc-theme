<?php
/**
 * Speed work measured on the live site on 2026-12-10.
 *
 * 1. Cache warm-up. WP Fastest Cache builds a page's cache file on its first
 *    visit, and its own Preload walks every product at 4 pages a minute. After
 *    a cache clear (every product edit clears the home page) the next shopper
 *    waited for PHP: 2.3 s for the home page, 2.2–3.8 s for a category, 2.9 s
 *    for /shop/. Every 5 minutes (the cPanel cron runs wp-cron.php) this asks
 *    for the home page, /shop/ and the top categories whose cache file is
 *    missing, a few per run, so they are cached before a shopper comes.
 *
 * 2. Tawk.to chat loads on the visitor's first scroll, tap or key, or after
 *    8 seconds, instead of while the page is still loading. The snippet comes
 *    from the "Insert Headers and Footers" plugin and is rewritten on output,
 *    so the plugin setting stays as it is.
 *
 * 3. The floating Messenger and Facebook buttons (plugin button-contact-vr)
 *    use 80px WebP copies kept in the theme instead of the plugin's 200px PNGs
 *    (messenger.png alone is 20 KB, for a 40px button).
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * 1. Cache warm-up
 * ---------------------------------------------------------------------- */

/**
 * Five-minute schedule for wp-cron.
 *
 * @param array $schedules Schedules.
 * @return array
 */
function tps_speed_cron_schedules( $schedules ) {
	$schedules['tps_5min'] = array(
		'interval' => 5 * MINUTE_IN_SECONDS,
		'display'  => 'Mỗi 5 phút (Tiến Phúc)',
	);
	return $schedules;
}
add_filter( 'cron_schedules', 'tps_speed_cron_schedules' );

/**
 * Keep the warm-up scheduled.
 */
function tps_warm_schedule() {
	if ( ! wp_next_scheduled( 'tps_warm' ) ) {
		wp_schedule_event( time() + MINUTE_IN_SECONDS, 'tps_5min', 'tps_warm' );
	}
}
add_action( 'init', 'tps_warm_schedule' );

/**
 * After WP Fastest Cache clears its files, or a product is saved, warm up one
 * minute later instead of waiting for the next five-minute run.
 */
function tps_warm_soon() {
	if ( ! wp_next_scheduled( 'tps_warm_once' ) ) {
		wp_schedule_single_event( time() + MINUTE_IN_SECONDS, 'tps_warm_once' );
	}
}
add_action( 'wpfc_delete_cache', 'tps_warm_soon' );
// Saving a product drops the home page's cache file (WP Fastest Cache
// "Update Post" setting) without that action.
add_action( 'save_post_product', 'tps_warm_soon' );

/**
 * Pages to keep cached, most visited first: home, the advertised products,
 * /shop/, then the top-level product categories in menu order.
 *
 * @return string[]
 */
function tps_warm_urls() {
	$urls = array( home_url( '/' ) );
	// Product pages that Facebook ads and the home page send shoppers to
	// (13/12/2026): the "Giá sốc" list and the floating promo products.
	$ids = array_map( 'absint', (array) get_option( 'tps_home_hot_pin', array() ) );
	if ( function_exists( 'tps_promo_opts' ) ) {
		$opts = tps_promo_opts();
		foreach ( preg_split( '/\R/', (string) $opts['items'] ) as $line ) {
			if ( preg_match( '/^\s*(\d+)\s*(\||$)/', $line, $m ) ) {
				$ids[] = (int) $m[1];
			}
		}
	}
	foreach ( array_unique( array_filter( $ids ) ) as $id ) {
		if ( 'publish' === get_post_status( $id ) ) {
			$urls[] = get_permalink( $id );
		}
	}
	if ( function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 ) {
		$urls[] = get_permalink( wc_get_page_id( 'shop' ) );
	}
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
			'number'     => 30,
			'orderby'    => 'term_order',
		)
	);
	if ( is_array( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( (int) get_option( 'default_product_cat' ) === (int) $term->term_id ) {
				continue; // "Uncategorized".
			}
			$link = get_term_link( $term );
			if ( is_string( $link ) ) {
				$urls[] = $link;
			}
		}
	}
	return array_values( array_unique( array_filter( $urls ) ) );
}

/**
 * The WP Fastest Cache file a page would be stored in.
 *
 * @param string $url Page address.
 * @return string
 */
function tps_warm_cache_file( $url ) {
	$path = trim( rawurldecode( (string) wp_parse_url( $url, PHP_URL_PATH ) ), '/' );
	return WP_CONTENT_DIR . '/cache/all' . ( '' === $path ? '' : '/' . $path ) . '/index.html';
}

/**
 * Ask for the pages whose cache file is missing: at most 6 per run and about
 * 40 seconds, so a slow server is not kept busy.
 */
function tps_warm_run() {
	if ( ! class_exists( 'WpFastestCache' ) ) {
		return; // Only WP Fastest Cache's files are checked.
	}
	$start = microtime( true );
	$asked = 0;
	foreach ( tps_warm_urls() as $url ) {
		if ( is_file( tps_warm_cache_file( $url ) ) ) {
			continue;
		}
		wp_remote_get(
			$url,
			array(
				'timeout'     => 25,
				'redirection' => 2,
				// A desktop browser: WP Fastest Cache does not store pages for
				// phones ("Mobile" setting) and tps_is_bot() turns some agents
				// away from the cart.
				'user-agent'  => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36 TPS-warm',
				'headers'     => array( 'Accept' => 'text/html' ),
			)
		);
		++$asked;
		if ( $asked >= 6 || microtime( true ) - $start > 40 ) {
			break;
		}
	}
}
add_action( 'tps_warm', 'tps_warm_run' );
add_action( 'tps_warm_once', 'tps_warm_run' );

/* -------------------------------------------------------------------------
 * 2 and 3. Footer: Tawk.to on first interaction, smaller contact icons
 * ---------------------------------------------------------------------- */

/**
 * Collect what wp_footer prints (plugins included).
 */
function tps_footer_buffer_start() {
	if ( is_admin() || is_feed() || wp_doing_ajax() ) {
		return;
	}
	ob_start();
	$GLOBALS['tps_footer_buffer'] = ob_get_level();
}
add_action( 'wp_footer', 'tps_footer_buffer_start', -1000 );

/**
 * Print the collected footer with the changes below.
 */
function tps_footer_buffer_end() {
	if ( empty( $GLOBALS['tps_footer_buffer'] ) || ob_get_level() !== $GLOBALS['tps_footer_buffer'] ) {
		return; // Someone else's buffer is open: leave the output alone.
	}
	unset( $GLOBALS['tps_footer_buffer'] );
	echo tps_footer_filter( (string) ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput -- footer HTML printed by WordPress and plugins.
}
add_action( 'wp_footer', 'tps_footer_buffer_end', 1000 );

/**
 * Footer HTML changes.
 *
 * @param string $html Footer HTML.
 * @return string
 */
function tps_footer_filter( $html ) {
	$html = tps_tawk_on_interaction( $html );
	return tps_contact_icons( $html );
}

/**
 * Replace the Tawk.to loader with one that waits for the visitor.
 *
 * @param string $html Footer HTML.
 * @return string
 */
function tps_tawk_on_interaction( $html ) {
	if ( false === strpos( $html, 'embed.tawk.to' ) ) {
		return $html;
	}
	return preg_replace_callback(
		'#<script[^>]*>(?:(?!</script>).)*?(https://embed\.tawk\.to/[A-Za-z0-9/_-]+)(?:(?!</script>).)*</script>#s',
		static function ( $m ) {
			$src = wp_json_encode( $m[1] );
			return '<script>var Tawk_API=Tawk_API||{},Tawk_LoadStart=new Date();'
				. '(function(){var done=0,ev=["scroll","pointerdown","keydown","touchstart"];'
				. 'function go(){if(done){return;}done=1;var s=document.createElement("script");s.async=true;s.src=' . $src . ';'
				. 's.charset="UTF-8";s.setAttribute("crossorigin","*");document.body.appendChild(s);}'
				. 'ev.forEach(function(e){addEventListener(e,go,{once:true,passive:true});});setTimeout(go,8000);})();</script>';
		},
		$html,
		1
	);
}

/**
 * Point the plugin's large Messenger and Facebook PNGs at the theme's WebP
 * copies.
 *
 * @param string $html Footer HTML.
 * @return string
 */
function tps_contact_icons( $html ) {
	if ( false === strpos( $html, 'button-contact-vr' ) ) {
		return $html;
	}
	$map = array(
		'messenger' => 'messenger.webp',
		'facebook'  => 'facebook.webp',
	);
	return preg_replace_callback(
		'#https?://[^"\'\s]+/plugins/button-contact-vr/(?:legacy/)?img/(messenger|facebook)\.png#i',
		static function ( $m ) use ( $map ) {
			$file = $map[ strtolower( $m[1] ) ];
			if ( ! file_exists( get_stylesheet_directory() . '/assets/images/contact/' . $file ) ) {
				return $m[0];
			}
			return get_stylesheet_directory_uri() . '/assets/images/contact/' . $file;
		},
		$html
	);
}
