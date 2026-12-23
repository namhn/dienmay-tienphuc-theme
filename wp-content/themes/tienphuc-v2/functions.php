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
require_once TPS_DIR . '/inc/tps-speed.php';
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

/**
 * Google Search Console ownership check (HTML file method): answers
 * /googlec626bf37221d3a87.html with the file Google issued, before Rank Math
 * would send that unknown address to the home page. Keep it while the site is
 * verified this way.
 */
function tps_google_site_verification() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( '/googlec626bf37221d3a87.html' === $path ) {
		status_header( 200 );
		header( 'Content-Type: text/html; charset=UTF-8' );
		echo 'google-site-verification: googlec626bf37221d3a87.html';
		exit;
	}
}
add_action( 'init', 'tps_google_site_verification', 0 );

/**
 * Đếm lượt khách bấm Gọi / Zalo / Messenger / Fanpage Facebook.
 *
 * A small script in the footer watches clicks on tel:, zalo.me, m.me and
 * facebook.com links (theme buttons, the contact-button plugin, footer).
 * Each click is sent to /wp-json/tps/v1/click and counted per day, per type
 * and per page in the option tps_click_stats (kept 120 days). The same click
 * is also sent to Google Tag Manager as the dataLayer event "tps_contact_click"
 * and to Google Analytics 4 (G-MNXNTVWHH2, loaded by GTM-KMXP2VBP) as the
 * events click_goi_dien / click_zalo / click_messenger / click_fanpage with the
 * parameters contact_type, contact_page and link_url. Meta Pixel's "Contact"
 * event for tel/Zalo/Messenger is sent by the Meta Pixel snippet in WPCode, not here.
 * Report: WP admin → "Lượt bấm liên hệ".
 */
function tps_click_types() {
	return array(
		'goi'       => 'Gọi điện',
		'zalo'      => 'Zalo',
		'messenger' => 'Messenger',
		'facebook'  => 'Fanpage Facebook',
	);
}

function tps_click_register_route() {
	register_rest_route(
		'tps/v1',
		'/click',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => 'tps_click_record',
		)
	);
}
add_action( 'rest_api_init', 'tps_click_register_route' );

function tps_click_record( WP_REST_Request $req ) {
	$done  = new WP_REST_Response( null, 204 );
	$types = tps_click_types();
	$type  = sanitize_key( (string) $req->get_param( 't' ) );
	if ( ! isset( $types[ $type ] ) ) {
		return $done;
	}
	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? (string) $_SERVER['HTTP_USER_AGENT'] : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( '' === $ua || preg_match( '/bot|crawl|spider|slurp|headless|lighthouse|pagespeed/i', $ua ) ) {
		return $done;
	}
	// At most 20 counted clicks an hour from one address, so nobody can inflate the numbers.
	$ip = isset( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : ( isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$key = 'tps_clk_' . md5( (string) $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 20 ) {
		return $done;
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	$path = wp_parse_url( (string) $req->get_param( 'p' ), PHP_URL_PATH );
	$path = substr( sanitize_text_field( $path ? $path : '/' ), 0, 200 );
	$day  = wp_date( 'Y-m-d' );

	$s = get_option( 'tps_click_stats', array() );
	if ( ! is_array( $s ) ) {
		$s = array();
	}
	$s += array( 'd' => array(), 'p' => array(), 'r' => array() );
	$s['d'][ $day ][ $type ]          = ( isset( $s['d'][ $day ][ $type ] ) ? $s['d'][ $day ][ $type ] : 0 ) + 1;
	$s['p'][ $day ][ $path ][ $type ] = ( isset( $s['p'][ $day ][ $path ][ $type ] ) ? $s['p'][ $day ][ $path ][ $type ] : 0 ) + 1;
	array_unshift( $s['r'], array( time(), $type, $path ) );
	$s['r'] = array_slice( $s['r'], 0, 100 );

	$cut = wp_date( 'Y-m-d', time() - 120 * DAY_IN_SECONDS );
	foreach ( array( 'd', 'p' ) as $k ) {
		foreach ( array_keys( $s[ $k ] ) as $d ) {
			if ( $d < $cut ) {
				unset( $s[ $k ][ $d ] );
			}
		}
	}
	update_option( 'tps_click_stats', $s, false );
	return $done;
}

function tps_click_script() {
	if ( is_admin() ) {
		return;
	}
	$url = esc_url_raw( rest_url( 'tps/v1/click' ) );
	?>
<script id="tps-click-track">
(function(){var u=<?php echo wp_json_encode( $url ); ?>;
function ty(h){h=h||'';if(/^tel:/i.test(h))return'goi';if(/zalo\.me/i.test(h))return'zalo';if(/(^|\/\/)(www\.)?m\.me\/|messenger\.com/i.test(h))return'messenger';if(/facebook\.com|fb\.com/i.test(h))return'facebook';return'';}
document.addEventListener('click',function(e){var a=e.target&&e.target.closest?e.target.closest('a[href]'):null;if(!a)return;var t=ty(a.getAttribute('href'));if(!t)return;
var b=new URLSearchParams({t:t,p:location.pathname});
try{if(!(navigator.sendBeacon&&navigator.sendBeacon(u,b))){fetch(u,{method:'POST',body:b,keepalive:true});}}catch(x){}
try{(window.dataLayer=window.dataLayer||[]).push({event:'tps_contact_click',contact_type:t,page_path:location.pathname});}catch(x){}
try{var g=window.gtag||function(){(window.dataLayer=window.dataLayer||[]).push(arguments);};g('event',{goi:'click_goi_dien',zalo:'click_zalo',messenger:'click_messenger',facebook:'click_fanpage'}[t],{send_to:'G-MNXNTVWHH2',contact_type:t,contact_page:location.pathname,link_url:a.href});}catch(x){}
},true);})();
</script>
	<?php
}
add_action( 'wp_footer', 'tps_click_script', 50 );

function tps_click_admin_menu() {
	add_menu_page( 'Lượt bấm liên hệ', 'Lượt bấm liên hệ', 'manage_options', 'tps-click-stats', 'tps_click_admin_page', 'dashicons-phone', 3 );
}
add_action( 'admin_menu', 'tps_click_admin_menu' );

function tps_click_sum( $s, $days ) {
	$out = array_fill_keys( array_keys( tps_click_types() ), 0 );
	for ( $i = 0; $i < $days; $i++ ) {
		$d = wp_date( 'Y-m-d', time() - $i * DAY_IN_SECONDS );
		if ( ! empty( $s['d'][ $d ] ) ) {
			foreach ( $s['d'][ $d ] as $t => $n ) {
				if ( isset( $out[ $t ] ) ) {
					$out[ $t ] += (int) $n;
				}
			}
		}
	}
	return $out;
}

function tps_click_admin_page() {
	$s     = get_option( 'tps_click_stats', array() );
	$s     = is_array( $s ) ? $s + array( 'd' => array(), 'p' => array(), 'r' => array() ) : array( 'd' => array(), 'p' => array(), 'r' => array() );
	$types = tps_click_types();
	$cols  = '';
	foreach ( $types as $label ) {
		$cols .= '<th style="text-align:right">' . esc_html( $label ) . '</th>';
	}
	echo '<div class="wrap"><h1>Lượt bấm liên hệ (Gọi / Zalo / Facebook)</h1>';
	echo '<p>Đếm mỗi lần khách bấm nút gọi điện, Zalo, Messenger hoặc Fanpage trên web. Không tính lượt của bot; một địa chỉ tối đa 20 lượt mỗi giờ. Lưu 120 ngày.</p>';

	echo '<h2>Tổng hợp</h2><table class="widefat striped" style="max-width:820px"><thead><tr><th>Khoảng thời gian</th>' . $cols . '<th style="text-align:right">Tổng</th></tr></thead><tbody>'; // phpcs:ignore WordPress.Security.EscapeOutput
	foreach ( array( 1 => 'Hôm nay', 7 => '7 ngày', 30 => '30 ngày', 90 => '90 ngày' ) as $days => $label ) {
		$sum = tps_click_sum( $s, $days );
		echo '<tr><td>' . esc_html( $label ) . '</td>';
		foreach ( $sum as $n ) {
			echo '<td style="text-align:right">' . (int) $n . '</td>';
		}
		echo '<td style="text-align:right"><strong>' . (int) array_sum( $sum ) . '</strong></td></tr>';
	}
	echo '</tbody></table>';

	echo '<h2>Theo ngày (30 ngày gần nhất)</h2><table class="widefat striped" style="max-width:820px"><thead><tr><th>Ngày</th>' . $cols . '<th style="text-align:right">Tổng</th></tr></thead><tbody>'; // phpcs:ignore WordPress.Security.EscapeOutput
	for ( $i = 0; $i < 30; $i++ ) {
		$d   = wp_date( 'Y-m-d', time() - $i * DAY_IN_SECONDS );
		$row = isset( $s['d'][ $d ] ) ? $s['d'][ $d ] : array();
		echo '<tr><td>' . esc_html( wp_date( 'd/m/Y', strtotime( $d . ' 12:00:00' ) ) ) . '</td>';
		$tot = 0;
		foreach ( array_keys( $types ) as $t ) {
			$n    = isset( $row[ $t ] ) ? (int) $row[ $t ] : 0;
			$tot += $n;
			echo '<td style="text-align:right">' . (int) $n . '</td>';
		}
		echo '<td style="text-align:right"><strong>' . (int) $tot . '</strong></td></tr>';
	}
	echo '</tbody></table>';

	$pages = array();
	for ( $i = 0; $i < 30; $i++ ) {
		$d = wp_date( 'Y-m-d', time() - $i * DAY_IN_SECONDS );
		if ( empty( $s['p'][ $d ] ) ) {
			continue;
		}
		foreach ( $s['p'][ $d ] as $path => $row ) {
			foreach ( $row as $t => $n ) {
				$pages[ $path ][ $t ] = ( isset( $pages[ $path ][ $t ] ) ? $pages[ $path ][ $t ] : 0 ) + (int) $n;
			}
		}
	}
	uasort(
		$pages,
		static function ( $a, $b ) {
			return array_sum( $b ) - array_sum( $a );
		}
	);
	echo '<h2>Trang có nhiều lượt bấm nhất (30 ngày)</h2><table class="widefat striped" style="max-width:1100px"><thead><tr><th>Trang</th>' . $cols . '<th style="text-align:right">Tổng</th></tr></thead><tbody>'; // phpcs:ignore WordPress.Security.EscapeOutput
	if ( ! $pages ) {
		echo '<tr><td colspan="6">Chưa có dữ liệu.</td></tr>';
	}
	foreach ( array_slice( $pages, 0, 30, true ) as $path => $row ) {
		echo '<tr><td><a href="' . esc_url( home_url( $path ) ) . '" target="_blank" rel="noopener">' . esc_html( urldecode( $path ) ) . '</a></td>';
		foreach ( array_keys( $types ) as $t ) {
			echo '<td style="text-align:right">' . ( isset( $row[ $t ] ) ? (int) $row[ $t ] : 0 ) . '</td>';
		}
		echo '<td style="text-align:right"><strong>' . (int) array_sum( $row ) . '</strong></td></tr>';
	}
	echo '</tbody></table>';

	echo '<h2>100 lượt bấm gần nhất</h2><table class="widefat striped" style="max-width:1100px"><thead><tr><th>Thời gian</th><th>Loại</th><th>Trang</th></tr></thead><tbody>';
	if ( empty( $s['r'] ) ) {
		echo '<tr><td colspan="3">Chưa có dữ liệu.</td></tr>';
	}
	foreach ( $s['r'] as $r ) {
		echo '<tr><td>' . esc_html( wp_date( 'H:i d/m/Y', (int) $r[0] ) ) . '</td><td>' . esc_html( isset( $types[ $r[1] ] ) ? $types[ $r[1] ] : $r[1] ) . '</td><td>' . esc_html( urldecode( $r[2] ) ) . '</td></tr>';
	}
	echo '</tbody></table></div>';
}

function tps_click_dashboard_widget() {
	wp_add_dashboard_widget(
		'tps_click_widget',
		'Lượt bấm Gọi / Zalo / Facebook',
		static function () {
			$s   = get_option( 'tps_click_stats', array() );
			$s   = is_array( $s ) ? $s : array();
			$t   = tps_click_types();
			$out = '<table class="widefat striped"><thead><tr><th></th><th style="text-align:right">Hôm nay</th><th style="text-align:right">7 ngày</th><th style="text-align:right">30 ngày</th></tr></thead><tbody>';
			$a   = tps_click_sum( $s, 1 );
			$b   = tps_click_sum( $s, 7 );
			$c   = tps_click_sum( $s, 30 );
			foreach ( $t as $k => $label ) {
				$out .= '<tr><td>' . esc_html( $label ) . '</td><td style="text-align:right">' . (int) $a[ $k ] . '</td><td style="text-align:right">' . (int) $b[ $k ] . '</td><td style="text-align:right">' . (int) $c[ $k ] . '</td></tr>';
			}
			$out .= '</tbody></table><p><a href="' . esc_url( admin_url( 'admin.php?page=tps-click-stats' ) ) . '">Xem chi tiết →</a></p>';
			echo $out; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	);
}
add_action( 'wp_dashboard_setup', 'tps_click_dashboard_widget' );

/* ------------------------------------------------------------------------
 * SEO (12/12/2026)
 * Most product categories are named only by brand ("LG", "Casper"…), so
 * Google saw nine pages called "LG". Each category gets a full label built
 * from its parents ("Máy giặt, máy sấy LG"), used for the page title, the
 * H1 and a meta description when the category has none. A title or
 * description typed in Rank Math for one category still wins.
 * --------------------------------------------------------------------- */

/**
 * Parent name as a lead-in: "Tủ Lạnh - Tủ Đông" → "Tủ lạnh, tủ đông".
 *
 * @param string $name Category name.
 * @return string
 */
function tps_seo_lead( $name ) {
	$words = explode( ' ', str_replace( ' - ', ', ', $name ) );
	foreach ( $words as $i => $w ) {
		if ( $i > 0 && 'Cassette' !== $w ) {
			$words[ $i ] = mb_strtolower( $w, 'UTF-8' );
		}
	}
	return implode( ' ', $words );
}

/**
 * Full label of a product category.
 *
 * @param WP_Term|int $term Category.
 * @return string
 */
function tps_seo_cat_label( $term ) {
	static $cache = array();
	$term = get_term( $term, 'product_cat' );
	if ( ! $term instanceof WP_Term ) {
		return '';
	}
	if ( isset( $cache[ $term->term_id ] ) ) {
		return $cache[ $term->term_id ];
	}
	$name   = trim( html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ) );
	$label  = $name;
	$parent = $term->parent ? get_term( $term->parent, 'product_cat' ) : null;
	if ( $parent instanceof WP_Term ) {
		$pname  = trim( html_entity_decode( $parent->name, ENT_QUOTES, 'UTF-8' ) );
		$plabel = tps_seo_cat_label( $parent );
		$first  = strtok( $name, ' ' );
		// A product type ("Tivi LG", "Bếp Từ", "Cây Nước Nóng Lạnh") keeps its own name.
		$is_type = 0 === mb_stripos( $name, (string) strtok( $pname, ' ' ), 0, 'UTF-8' )
			|| ( ! $parent->parent && in_array( $pname, array( 'Thiết bị bếp', 'Đồ Gia Dụng' ), true ) )
			|| ( false !== strpos( $name, ' ' ) && get_term_children( $term->term_id, 'product_cat' ) );
		if ( mb_strtolower( $name, 'UTF-8' ) === mb_strtolower( $pname, 'UTF-8' ) ) {
			$label = $plabel;
		} elseif ( ! $is_type ) {
			if ( preg_match( '/(^|\s)' . preg_quote( $first, '/' ) . '(\s|$)/iu', $plabel, $m, PREG_OFFSET_CAPTURE ) && $m[0][1] > 0 ) {
				// "Tivi Sony" + "Sony từ 43 - 48 inch" → "Tivi Sony từ 43 - 48 inch".
				$label = rtrim( substr( $plabel, 0, $m[0][1] ) ) . ' ' . $name;
			} else {
				$label = tps_seo_lead( $plabel ) . ' ' . $name;
			}
		}
	}
	$cache[ $term->term_id ] = $label;
	return $label;
}

/**
 * The category being shown, unless Rank Math has its own value for $key.
 *
 * @param string $key Rank Math term meta key.
 * @return WP_Term|null
 */
function tps_seo_current_cat( $key ) {
	if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
		return null;
	}
	$term = get_queried_object();
	if ( ! $term instanceof WP_Term || '' !== trim( (string) get_term_meta( $term->term_id, $key, true ) ) ) {
		return null;
	}
	return $term;
}

/**
 * Category page title: "Máy giặt, máy sấy LG chính hãng, giá tốt - Điện Máy Tiến Phúc".
 *
 * @param string $title Title.
 * @return string
 */
function tps_seo_cat_title( $title ) {
	$term = tps_seo_current_cat( 'rank_math_title' );
	if ( ! $term ) {
		return $title;
	}
	$base  = tps_seo_cat_label( $term ) . ' chính hãng, giá tốt';
	$full  = $base . ' - ' . tps_shop_name();
	$title = mb_strlen( $full, 'UTF-8' ) <= 70 ? $full : $base;
	$paged = (int) get_query_var( 'paged' );
	return $paged > 1 ? $title . ' - Trang ' . $paged : $title;
}
add_filter( 'rank_math/frontend/title', 'tps_seo_cat_title', 10 );

/**
 * Meta description of a category that has none.
 *
 * @param string $desc Description.
 * @return string
 */
function tps_seo_cat_description( $desc ) {
	if ( '' !== trim( (string) $desc ) ) {
		return $desc;
	}
	$term = tps_seo_current_cat( 'rank_math_description' );
	if ( ! $term ) {
		return $desc;
	}
	$label = tps_seo_cat_label( $term );
	$count = (int) $term->count;
	$text  = 'Mua ' . $label . ' chính hãng, giá tốt tại ' . tps_shop_name() . '.';
	$text .= $count >= 3 ? ' ' . $count . ' mẫu đang bán, giao hàng tận nơi' : ' Giao hàng tận nơi';
	return $text . ', bảo hành chính hãng. Hotline 0981.563.126.';
}
add_filter( 'rank_math/frontend/description', 'tps_seo_cat_description', 10 );

/**
 * Category H1 shows the full label too.
 *
 * @param string $title Page title.
 * @return string
 */
function tps_seo_cat_heading( $title ) {
	if ( function_exists( 'is_product_category' ) && is_product_category() && ! is_admin() ) {
		$label = tps_seo_cat_label( get_queried_object() );
		if ( '' !== $label ) {
			return $label;
		}
	}
	return $title;
}
add_filter( 'woocommerce_page_title', 'tps_seo_cat_heading', 20 );

/**
 * Product photos uploaded without alt text use the photo's title (the
 * product name), so Google Images can read them.
 *
 * @param array   $attr       Attributes.
 * @param WP_Post $attachment Image.
 * @return array
 */
function tps_seo_image_alt( $attr, $attachment ) {
	if ( isset( $attr['alt'] ) && '' !== trim( $attr['alt'] ) ) {
		return $attr;
	}
	$alt = trim( wp_strip_all_tags( $attachment->post_title ) );
	if ( ( '' === $alt || preg_match( '/^[\w-]+$/', $alt ) ) && $attachment->post_parent ) {
		$alt = get_the_title( $attachment->post_parent );
	}
	if ( '' !== $alt ) {
		$attr['alt'] = $alt;
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'tps_seo_image_alt', 40, 2 );

/**
 * Product name in the Product schema without the shop name after it.
 *
 * @param array $entity Product entity.
 * @return array
 */
function tps_seo_product_schema_name( $entity ) {
	if ( is_singular( 'product' ) ) {
		$entity['name'] = wp_strip_all_tags( get_the_title() );
	}
	return $entity;
}
add_filter( 'rank_math/snippet/rich_snippet_product_entity', 'tps_seo_product_schema_name', 20 );

/* ------------------------------------------------------------------------
 * Nút khuyến mãi nổi (13/12/2026): a promo card fixed at the bottom right
 * that slides through a short list of products every 3 seconds (photo,
 * title line, live price), closable for the visit. Edited in
 * Giao diện → Nút khuyến mãi nổi.
 * --------------------------------------------------------------------- */

/**
 * Saved settings merged with defaults.
 *
 * @return array
 */
function tps_promo_opts() {
	$defaults = array(
		'on'    => 1,
		'items' => "5858 | Máy giặt LG 9kg\n8342 | Máy giặt LG Inverter\n8469 | Máy sấy LG 9kg\n6425 | Điều hòa Casper 9000BTU\n11339 | Lọc không khí LG",
		'delay' => 3,
	);
	return wp_parse_args( (array) get_option( 'tps_float_promo', array() ), $defaults );
}

/**
 * Clean the settings form.
 *
 * @param array $in Raw input.
 * @return array
 */
function tps_promo_sanitize( $in ) {
	$in = (array) $in;
	return array(
		'on'    => empty( $in['on'] ) ? 0 : 1,
		'items' => sanitize_textarea_field( $in['items'] ?? '' ),
		'delay' => max( 2, min( 15, absint( $in['delay'] ?? 3 ) ) ),
	);
}

/**
 * Slides from the "items" lines. A line is "product ID | title" or
 * "image URL | link | title"; products that are not published are skipped.
 *
 * @return array[] Each: img, link, head, alt, price.
 */
function tps_promo_slides() {
	$o      = tps_promo_opts();
	$slides = array();
	foreach ( preg_split( '/\R/', (string) $o['items'] ) as $line ) {
		$p = array_map( 'trim', explode( '|', $line ) );
		if ( '' === $p[0] ) {
			continue;
		}
		if ( ctype_digit( $p[0] ) ) {
			$prod = function_exists( 'wc_get_product' ) ? wc_get_product( (int) $p[0] ) : null;
			if ( ! $prod || 'publish' !== $prod->get_status() || ! $prod->get_image_id() ) {
				continue;
			}
			$slides[] = array(
				'img'   => wp_get_attachment_image_url( $prod->get_image_id(), 'woocommerce_thumbnail' ),
				'link'  => get_permalink( $prod->get_id() ),
				'head'  => $p[1] ?? '',
				'alt'   => $prod->get_name(),
				'price' => (float) $prod->get_price(),
			);
		} elseif ( preg_match( '#^https?://#', $p[0] ) && ! empty( $p[1] ) ) {
			$slides[] = array(
				'img'   => $p[0],
				'link'  => $p[1],
				'head'  => $p[2] ?? '',
				'alt'   => $p[2] ?? '',
				'price' => 0,
			);
		}
	}
	return $slides;
}

add_action(
	'admin_init',
	static function () {
		register_setting( 'tps_float_promo', 'tps_float_promo', array( 'sanitize_callback' => 'tps_promo_sanitize' ) );
	}
);

// Cached pages hold the old card: empty the page cache after a change.
add_action(
	'update_option_tps_float_promo',
	static function () {
		if ( function_exists( 'wpfc_clear_all_cache' ) ) {
			wpfc_clear_all_cache();
		}
	}
);

add_action(
	'admin_menu',
	static function () {
		add_theme_page( 'Nút khuyến mãi nổi', 'Nút khuyến mãi nổi', 'manage_options', 'tps-float-promo', 'tps_promo_admin_page' );
	}
);

/**
 * Settings page.
 */
function tps_promo_admin_page() {
	$o = tps_promo_opts();
	echo '<div class="wrap"><h1>Nút khuyến mãi nổi</h1>';
	echo '<p>Thẻ khuyến mãi nổi ở góc phải dưới màn hình, tự chuyển qua từng sản phẩm trong danh sách, có nút ✕ để khách tắt. Ảnh và giá lấy từ sản phẩm; đổi giá trong WooCommerce là thẻ tự cập nhật. Lưu xong, cache trang được xoá để thẻ mới hiện ngay.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'tps_float_promo' );
	echo '<table class="form-table" role="presentation">';
	echo '<tr><th>Hiển thị</th><td><label><input type="checkbox" name="tps_float_promo[on]" value="1"' . checked( $o['on'], 1, false ) . '> Bật nút khuyến mãi nổi</label></td></tr>';
	echo '<tr><th><label for="tps-fp-items">Danh sách sản phẩm</label></th><td><textarea id="tps-fp-items" name="tps_float_promo[items]" rows="8" class="large-text code">' . esc_textarea( $o['items'] ) . '</textarea>';
	echo '<p class="description">Mỗi dòng một sản phẩm: <code>ID sản phẩm | Dòng tiêu đề</code>, ví dụ <code>5858 | Máy giặt LG 9kg</code>. ID xem ở Sản phẩm → rê chuột vào tên sản phẩm. Tiêu đề nên ngắn (dưới 25 chữ cái).<br>Muốn dùng ảnh banner riêng thay cho sản phẩm: <code>URL ảnh | link | tiêu đề</code> (tải ảnh vào Thư viện, chép "URL tập tin").</p></td></tr>';
	echo '<tr><th><label for="tps-fp-delay">Chuyển sau</label></th><td><input id="tps-fp-delay" type="number" min="2" max="15" name="tps_float_promo[delay]" value="' . esc_attr( $o['delay'] ) . '" class="small-text"> giây</td></tr>';
	echo '</table>';
	submit_button( 'Lưu' );
	echo '</form>';
	$slides = tps_promo_slides();
	echo '<h2>Đang hiển thị (' . count( $slides ) . ' thẻ)</h2><ol>';
	foreach ( $slides as $s ) {
		echo '<li><a href="' . esc_url( $s['link'] ) . '" target="_blank">' . esc_html( $s['alt'] ) . '</a>' . ( $s['price'] > 0 ? ' — ' . wp_kses_post( wc_price( $s['price'] ) ) : '' ) . '</li>';
	}
	echo '</ol></div>';
}

/**
 * The card, printed in the footer: a badge per product (title, "Giá chỉ"
 * price, XEM NGAY, photo), or the plain image for an image line.
 */
function tps_promo_render() {
	if ( is_admin() || ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) ) {
		return;
	}
	$o = tps_promo_opts();
	if ( empty( $o['on'] ) ) {
		return;
	}
	$slides = tps_promo_slides();
	if ( ! $slides ) {
		return;
	}
	$shape = 'M50 2C63 2 69 9 81 13S98 31 98 50 94 82 81 87 63 98 50 98 31 91 19 87 2 69 2 50 6 18 19 13 37 2 50 2Z';
	?>
	<div class="tps-fp" id="tps-fp" data-delay="<?php echo esc_attr( (int) $o['delay'] * 1000 ); ?>" hidden>
		<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><linearGradient id="tpsfpg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fffdf6"/><stop offset="1" stop-color="#ffefd2"/></linearGradient><clipPath id="tpsfpcirc"><circle cx="63" cy="61" r="31"/></clipPath></defs></svg>
		<button type="button" class="tps-fp__x" aria-label="Đóng"><svg viewBox="0 0 24 24" width="24" height="24" fill="none"><path stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="m19.5 4.5-15 15M4.5 4.5l15 15"/></svg></button>
		<div class="tps-fp__view"><div class="tps-fp__track">
		<?php foreach ( $slides as $i => $s ) : ?>
			<a class="tps-fp__a<?php echo $s['price'] > 0 ? '' : ' tps-fp__a--img'; ?>" href="<?php echo esc_url( $s['link'] ); ?>"<?php echo $i ? ' aria-hidden="true" tabindex="-1"' : ''; ?>>
			<?php if ( $s['price'] > 0 ) : ?>
				<svg class="tps-fp__bg" viewBox="0 0 100 100" aria-hidden="true"><path d="<?php echo esc_attr( $shape ); ?>" fill="url(#tpsfpg)" stroke="#d0101c" stroke-width="3"/><path d="<?php echo esc_attr( $shape ); ?>" fill="none" stroke="#ffc21a" stroke-width=".9" transform="translate(50 50) scale(.93) translate(-50 -50)"/><g opacity=".95"><path d="M22.8 30.0L28.0 30.0M22.4 31.4L26.9 34.0M21.4 32.4L24.0 36.9M20.0 32.8L20.0 38.0M18.6 32.4L16.0 36.9M17.6 31.4L13.1 34.0M17.2 30.0L12.0 30.0M17.6 28.6L13.1 26.0M18.6 27.6L16.0 23.1M20.0 27.2L20.0 22.0M21.4 27.6L24.0 23.1M22.4 28.6L26.9 26.0" stroke="#ffb400" stroke-width=".7" stroke-linecap="round"/><circle cx="28.5" cy="32.3" r=".55" fill="#ffb400"/><circle cx="26.2" cy="36.2" r=".55" fill="#ffb400"/><circle cx="22.3" cy="38.5" r=".55" fill="#ffb400"/><circle cx="17.7" cy="38.5" r=".55" fill="#ffb400"/><circle cx="13.8" cy="36.2" r=".55" fill="#ffb400"/><circle cx="11.5" cy="32.3" r=".55" fill="#ffb400"/><circle cx="11.5" cy="27.7" r=".55" fill="#ffb400"/><circle cx="13.8" cy="23.8" r=".55" fill="#ffb400"/><circle cx="17.7" cy="21.5" r=".55" fill="#ffb400"/><circle cx="22.3" cy="21.5" r=".55" fill="#ffb400"/><circle cx="26.2" cy="23.8" r=".55" fill="#ffb400"/><circle cx="28.5" cy="27.7" r=".55" fill="#ffb400"/><path d="M21.6 30.0L24.5 30.0M21.1 31.1L23.2 33.2M20.0 31.6L20.0 34.5M18.9 31.1L16.8 33.2M18.4 30.0L15.5 30.0M18.9 28.9L16.8 26.8M20.0 28.4L20.0 25.5M21.1 28.9L23.2 26.8" stroke="#e3161d" stroke-width=".7" stroke-linecap="round"/><circle cx="24.6" cy="31.9" r=".55" fill="#e3161d"/><circle cx="21.9" cy="34.6" r=".55" fill="#e3161d"/><circle cx="18.1" cy="34.6" r=".55" fill="#e3161d"/><circle cx="15.4" cy="31.9" r=".55" fill="#e3161d"/><circle cx="15.4" cy="28.1" r=".55" fill="#e3161d"/><circle cx="18.1" cy="25.4" r=".55" fill="#e3161d"/><circle cx="21.9" cy="25.4" r=".55" fill="#e3161d"/><circle cx="24.6" cy="28.1" r=".55" fill="#e3161d"/><path d="M87.1 33.0L91.0 33.0M86.8 34.0L90.2 36.0M86.0 34.8L88.0 38.2M85.0 35.1L85.0 39.0M84.0 34.8L82.0 38.2M83.2 34.0L79.8 36.0M82.9 33.0L79.0 33.0M83.2 31.9L79.8 30.0M84.0 31.2L82.0 27.8M85.0 30.9L85.0 27.0M86.0 31.2L88.0 27.8M86.8 31.9L90.2 30.0" stroke="#e3161d" stroke-width=".7" stroke-linecap="round"/><circle cx="91.4" cy="34.7" r=".55" fill="#e3161d"/><circle cx="89.7" cy="37.7" r=".55" fill="#e3161d"/><circle cx="86.7" cy="39.4" r=".55" fill="#e3161d"/><circle cx="83.3" cy="39.4" r=".55" fill="#e3161d"/><circle cx="80.3" cy="37.7" r=".55" fill="#e3161d"/><circle cx="78.6" cy="34.7" r=".55" fill="#e3161d"/><circle cx="78.6" cy="31.3" r=".55" fill="#e3161d"/><circle cx="80.3" cy="28.3" r=".55" fill="#e3161d"/><circle cx="83.3" cy="26.6" r=".55" fill="#e3161d"/><circle cx="86.7" cy="26.6" r=".55" fill="#e3161d"/><circle cx="89.7" cy="28.3" r=".55" fill="#e3161d"/><circle cx="91.4" cy="31.3" r=".55" fill="#e3161d"/><path d="M86.1 33.0L88.2 33.0M85.8 33.8L87.3 35.3M85.0 34.1L85.0 36.2M84.2 33.8L82.7 35.3M83.9 33.0L81.8 33.0M84.2 32.2L82.7 30.7M85.0 31.9L85.0 29.8M85.8 32.2L87.3 30.7" stroke="#ffb400" stroke-width=".7" stroke-linecap="round"/><circle cx="88.3" cy="34.3" r=".55" fill="#ffb400"/><circle cx="86.3" cy="36.3" r=".55" fill="#ffb400"/><circle cx="83.7" cy="36.3" r=".55" fill="#ffb400"/><circle cx="81.7" cy="34.3" r=".55" fill="#ffb400"/><circle cx="81.7" cy="31.7" r=".55" fill="#ffb400"/><circle cx="83.7" cy="29.7" r=".55" fill="#ffb400"/><circle cx="86.3" cy="29.7" r=".55" fill="#ffb400"/><circle cx="88.3" cy="31.7" r=".55" fill="#ffb400"/></g><circle cx="63" cy="61" r="31.6" fill="#fff" stroke="#ffd54a" stroke-width="1.2"/><image href="<?php echo esc_url( $s['img'] ); ?>" x="25" y="23" width="76" height="76" preserveAspectRatio="xMidYMid meet" clip-path="url(#tpsfpcirc)" style="mix-blend-mode:multiply"><title><?php echo esc_html( $s['alt'] ); ?></title></image><g><path d="M16 85C23 87 30 89 37 90S44 92 48 94M26 88C25 84 27 81 30 80M36 90C37 87 40 85 42 85" fill="none" stroke="#7a4a2a" stroke-width="1.4" stroke-linecap="round"/><circle cx="19.0" cy="82.7" r="2.0" fill="#ffb8d4"/><circle cx="21.2" cy="84.3" r="2.0" fill="#ff7eb3"/><circle cx="20.4" cy="86.9" r="2.0" fill="#ffb8d4"/><circle cx="17.6" cy="86.9" r="2.0" fill="#ff7eb3"/><circle cx="16.8" cy="84.3" r="2.0" fill="#ffb8d4"/><circle cx="19" cy="85" r="1.0" fill="#ffd54a"/><circle cx="30.0" cy="78.0" r="1.7" fill="#ffb8d4"/><circle cx="31.9" cy="79.4" r="1.7" fill="#ff7eb3"/><circle cx="31.2" cy="81.6" r="1.7" fill="#ffb8d4"/><circle cx="28.8" cy="81.6" r="1.7" fill="#ff7eb3"/><circle cx="28.1" cy="79.4" r="1.7" fill="#ffb8d4"/><circle cx="30" cy="80" r="0.9" fill="#ffd54a"/><circle cx="33.0" cy="86.5" r="2.1" fill="#ffb8d4"/><circle cx="35.4" cy="88.2" r="2.1" fill="#ff7eb3"/><circle cx="34.5" cy="91.0" r="2.1" fill="#ffb8d4"/><circle cx="31.5" cy="91.0" r="2.1" fill="#ff7eb3"/><circle cx="30.6" cy="88.2" r="2.1" fill="#ffb8d4"/><circle cx="33" cy="89" r="1.1" fill="#ffd54a"/><circle cx="42.0" cy="83.1" r="1.6" fill="#ffb8d4"/><circle cx="43.8" cy="84.4" r="1.6" fill="#ff7eb3"/><circle cx="43.1" cy="86.5" r="1.6" fill="#ffb8d4"/><circle cx="40.9" cy="86.5" r="1.6" fill="#ff7eb3"/><circle cx="40.2" cy="84.4" r="1.6" fill="#ffb8d4"/><circle cx="42" cy="85" r="0.9" fill="#ffd54a"/><circle cx="46.0" cy="91.2" r="1.5" fill="#ffb8d4"/><circle cx="47.7" cy="92.4" r="1.5" fill="#ff7eb3"/><circle cx="47.1" cy="94.5" r="1.5" fill="#ffb8d4"/><circle cx="44.9" cy="94.5" r="1.5" fill="#ff7eb3"/><circle cx="44.3" cy="92.4" r="1.5" fill="#ffb8d4"/><circle cx="46" cy="93" r="0.8" fill="#ffd54a"/><circle cx="25" cy="88" r="1.1" fill="#ff7eb3"/><circle cx="39" cy="91" r="1" fill="#ff7eb3"/></g></svg>
				<span class="tps-fp__head"><?php echo esc_html( $s['head'] ); ?></span>
				
				<span class="tps-fp__price"><small>Giá chỉ</small><?php echo esc_html( number_format( $s['price'] / 1000, 0, ',', '.' ) ); ?>K</span>
				<span class="tps-fp__go">XEM<br>NGAY</span>
			<?php else : ?>
				<img src="<?php echo esc_url( $s['img'] ); ?>" alt="<?php echo esc_attr( $s['alt'] ); ?>" width="176" height="176" loading="lazy" decoding="async">
			<?php endif; ?>
			</a>
		<?php endforeach; ?>
		</div></div>
	</div>
	<style>
	.tps-fp{position:fixed;right:16px;bottom:16px;z-index:9990;width:176px;font-size:10px}
	.tps-fp[hidden]{display:none}
	.tps-fp__view{overflow:hidden}
	.tps-fp__track{display:flex;transition:transform .3s ease}
	.tps-fp__a{position:relative;flex:0 0 100%;display:block;aspect-ratio:1;text-decoration:none;color:#fff}
	.tps-fp__a--img img{display:block;width:100%;height:auto}
	.tps-fp__pic{position:absolute;inset:0;-webkit-clip-path:url(#tpsfpclip);clip-path:url(#tpsfpclip);mix-blend-mode:multiply}
	.tps-fp__bg{position:absolute;inset:0;width:100%;height:100%;filter:drop-shadow(0 3px 6px rgba(120,0,0,.3))}
	.tps-fp__head{position:absolute;left:17%;right:17%;top:15%;text-align:center;font-weight:900;font-size:1em;line-height:1.15;text-transform:uppercase;color:#c8102e;-webkit-text-stroke:.14em #fff;paint-order:stroke fill;letter-spacing:.01em}
	.tps-fp__a:not(.tps-fp__a--img) img{position:absolute;right:5%;top:31%;width:60%;height:58%;object-fit:contain;mix-blend-mode:multiply;transform:scale(1.3)}
	.tps-fp__price{position:absolute;left:13%;top:49%;font-weight:900;font-size:1.85em;line-height:1;color:#e3161d;-webkit-text-stroke:.2em #fff;text-shadow:0 1px 2px rgba(120,0,0,.35);paint-order:stroke fill;white-space:nowrap}
	.tps-fp__price small{display:block;font-size:.45em;color:#6b3a00;-webkit-text-stroke:.25em #fff;margin-bottom:.1em}
	.tps-fp__go{position:absolute;left:14%;top:64%;padding:.3em .6em;border-radius:.6em;background:linear-gradient(#ee2a2f,#b80d18);color:#fff;font-weight:800;font-size:1em;line-height:1.1;text-align:center;box-shadow:0 2px 4px rgba(0,0,0,.25)}
	.tps-fp__x{position:absolute;top:-12px;right:0;z-index:2;padding:0;border:0;background:none;color:#111;line-height:0;cursor:pointer;width:auto;height:auto;min-height:0;margin:0;box-shadow:none}
	@media (max-width:767px){.tps-fp{width:128px;right:12px;bottom:88px;font-size:7.3px}}
	@media (prefers-reduced-motion:reduce){.tps-fp__track{transition:none}}
	</style>
	<script>
	(function(){var b=document.getElementById('tps-fp');if(!b)return;try{if(sessionStorage.getItem('tps_fp_off'))return;}catch(e){}b.hidden=false;
	b.querySelector('.tps-fp__x').addEventListener('click',function(){b.remove();try{sessionStorage.setItem('tps_fp_off','1');}catch(e){}});
	var t=b.querySelector('.tps-fp__track'),a=t.children,n=a.length,i=0,ms=+b.getAttribute('data-delay')||3000,tm,x0=null;if(n<2)return;
	function go(k){a[i].setAttribute('aria-hidden','true');a[i].tabIndex=-1;i=(k+n)%n;t.style.transform='translateX(-'+(i*100)+'%)';a[i].removeAttribute('aria-hidden');a[i].removeAttribute('tabindex');}
	function play(){stop();tm=setInterval(function(){go(i+1);},ms);}function stop(){clearInterval(tm);}
	b.addEventListener('mouseenter',stop);b.addEventListener('mouseleave',play);
	t.addEventListener('touchstart',function(e){x0=e.touches[0].clientX;stop();},{passive:true});
	t.addEventListener('touchend',function(e){if(x0!==null){var dx=e.changedTouches[0].clientX-x0;if(Math.abs(dx)>30)go(i+(dx<0?1:-1));}x0=null;play();});
	document.addEventListener('visibilitychange',function(){document.hidden?stop():play();});play();})();
	</script>
	<?php
}
add_action( 'wp_footer', 'tps_promo_render', 50 );

/*
 * Giá sốc trang chủ (13/12/2026): Giao diện → "Giá sốc trang chủ" sets the
 * products shown first in the home "Giá sốc đang diễn ra" box (option
 * tps_home_hot_pin, read by tps_home_hot_ids() in inc/tps-home.php).
 */
function tps_hot_pin_sanitize( $value ) {
	// One product per line: the first number on the line is the ID.
	preg_match_all( '/^\D*(\d+)/m', is_array( $value ) ? implode( "\n", $value ) : (string) $value, $m );
	return array_values( array_unique( array_filter( array_map( 'absint', $m[1] ) ) ) );
}

add_action(
	'admin_init',
	static function () {
		register_setting( 'tps_home_hot_pin', 'tps_home_hot_pin', array( 'sanitize_callback' => 'tps_hot_pin_sanitize' ) );
	}
);

// Only the home page shows this box: clear just its cache, then rebuild it.
add_action(
	'update_option_tps_home_hot_pin',
	static function () {
		if ( function_exists( 'wpfc_clear_cache_by_url' ) ) {
			wpfc_clear_cache_by_url( home_url( '/' ) );
		}
		// Cloudflare (APO) also keeps the home page at its edge; the Cloudflare
		// plugin purges it only when a post changes, so ask it for the front page.
		global $cloudflareHooks;
		$front = (int) get_option( 'page_on_front' );
		if ( $front && is_object( $cloudflareHooks ) && method_exists( $cloudflareHooks, 'purgeCacheByRelevantURLs' ) ) {
			try {
				$cloudflareHooks->purgeCacheByRelevantURLs( $front );
			} catch ( \Throwable $e ) {
				unset( $e ); // A Cloudflare API error must not stop the save.
			}
		}
		tps_warm_soon(); // inc/tps-speed.php
	}
);

add_action(
	'admin_menu',
	static function () {
		add_theme_page( 'Giá sốc trang chủ', 'Giá sốc trang chủ', 'manage_options', 'tps-hot-pin', 'tps_hot_pin_admin_page' );
	}
);

/**
 * Settings page.
 */
function tps_hot_pin_admin_page() {
	$ids = array_map( 'absint', (array) get_option( 'tps_home_hot_pin', array() ) );
	echo '<div class="wrap"><h1>Giá sốc trang chủ</h1>';
	echo '<p>Sản phẩm hiện trong ô "Giá sốc đang diễn ra" ở trang chủ, theo đúng thứ tự dưới đây (tối đa 20). Ít hơn 10 sản phẩm thì các ô còn lại lấy ngẫu nhiên từ danh sách giá sốc cũ. Sản phẩm hết hàng, chưa đăng hoặc không có ảnh sẽ tự ẩn. Lưu xong, cache trang được xoá để trang chủ cập nhật ngay.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'tps_home_hot_pin' );
	echo '<table class="form-table" role="presentation"><tr><th><label for="tps-hot-pin">ID sản phẩm</label></th><td>';
	echo '<textarea id="tps-hot-pin" name="tps_home_hot_pin" rows="12" class="large-text code">' . esc_textarea( implode( "\n", $ids ) ) . '</textarea>';
	echo '<p class="description">Mỗi dòng một ID (chữ sau ID được bỏ qua, ví dụ <code>5858 máy giặt LG 9kg</code>). ID xem ở Sản phẩm → rê chuột vào tên sản phẩm.</p></td></tr></table>';
	submit_button( 'Lưu' );
	echo '</form>';
	echo '<h2>Đang hiển thị</h2><ol>';
	foreach ( $ids as $id ) {
		$p = wc_get_product( $id );
		if ( ! $p ) {
			echo '<li>' . (int) $id . ' — không tìm thấy sản phẩm</li>';
			continue;
		}
		$ok = 'publish' === $p->get_status() && $p->is_in_stock() && has_post_thumbnail( $id );
		echo '<li>' . (int) $id . ' — <a href="' . esc_url( get_permalink( $id ) ) . '" target="_blank">' . esc_html( $p->get_name() ) . '</a> — ' . wp_kses_post( wc_price( wc_get_price_to_display( $p ) ) ) . ( $ok ? '' : ' <strong>(đang ẩn: hết hàng / chưa đăng / thiếu ảnh)</strong>' ) . '</li>';
	}
	echo '</ol></div>';
}
