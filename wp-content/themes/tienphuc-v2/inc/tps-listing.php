<?php
/**
 * Category and group listings: title and sort list, brand grid and drop-down
 * filters, in the layout of the reference site.
 *
 * Filter values are read from product names and categories; product data is
 * not changed.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Filter profile of the current listing; empty outside category and group pages.
 *
 * @return string
 */
function tps_list_profile() {
	// Search results keep their own layout: the brand counts would be for the
	// whole shop. That includes a search narrowed in its filter panel: WOOF's
	// links drop "s" and carry the words as "woof_text".
	if ( is_shop() && ( is_search() || ( function_exists( 'tps_product_search_text' ) && '' !== tps_product_search_text() ) ) ) {
		return '';
	}
	if ( is_shop() ) {
		$groups = array(
			'dieu-hoa'          => 'ac',
			'tu-lanh'           => 'fridge',
			'tu-dong'           => 'fridge',
			'tu-mat'            => 'fridge',
			'may-giat'          => 'washer',
			'may-giat-cua-tren' => 'washer',
			'may-say'           => 'washer',
		);
		$key    = tps_current_group();
		// The plain shop (/shop/) uses the brand grid too: Flatsome's sidebar
		// listed all 714 categories as WOOF checkboxes, ~670 KB of the 850 KB
		// page and most of its ~6.5 s build on the shop's server.
		return isset( $groups[ $key ] ) ? $groups[ $key ] : 'plain';
	}
	if ( ! is_product_category() ) {
		return '';
	}
	$term = get_queried_object();
	if ( ! $term instanceof WP_Term ) {
		return '';
	}
	$ancestors = get_ancestors( $term->term_id, 'product_cat' );
	$root      = $ancestors ? get_term( end( $ancestors ), 'product_cat' ) : $term;
	$roots     = array(
		'dieu-hoa-treo-tuong' => 'ac',
		'dieu-hoa-thuong-mai' => 'ac',
		'tivi-am-thanh'       => 'tv',
		'tu-lanh-tu-dong'     => 'fridge',
		'may-giat-may-say'    => 'washer',
		'do-gia-dung'         => 'heater',
		'thiet-bi-bep'        => 'kitchen',
	);
	return $root instanceof WP_Term && isset( $roots[ $root->slug ] ) ? $roots[ $root->slug ] : 'plain';
}

/**
 * A listing that uses the brand grid and drop-down filters.
 *
 * @return bool
 */
function tps_is_list_page() {
	return '' !== tps_list_profile();
}

/**
 * Brands recognised in product names.
 *
 * @return array<string, string> Slug => label.
 */
function tps_list_brands() {
	// Brands whose names hold another brand's word come first: "Ferroli Aqua",
	// "Dreame Aqua 10", "Xiaomi New Widetech", "Xiaomi Mi-Lux", "Apollo Sumikura",
	// "Sharp PJ-L40RV-LG" (LG there is a colour code).
	$names = array( 'Ferroli', 'Dreame', 'New Widetech', 'Mi-Lux', 'Apollo', 'Sharp', 'Daikin', 'Casper', 'Funiki', 'Panasonic', 'LG', 'Samsung', 'Mitsubishi Electric', 'Mitsubishi Heavy', 'Gree', 'Nagakawa', 'Midea', 'Sumikura', 'Aqua', 'Sharp', 'Comfee', 'TCL', 'Fujiaire', 'Fujitsu', 'Electrolux', 'FujiHome', 'Akito', 'Hisense', 'Lenson', 'Toshiba', 'Sunhouse', 'AUX', 'Hitachi', 'Sony', 'Carrier', 'Reetech', 'Karofi', 'Kangaroo', 'Sanaky', 'Rossi', 'Ariston', 'Ferroli', 'Xiaomi', 'Coocaa', 'Bosch', 'Candy', 'Alaska', 'Sanyo', 'Beko', 'Mutosi', 'Asanzo', 'Hòa Phát', 'Renova', 'Viessmann', 'Junger', 'Hafele', 'Ecovacs', 'Whirlpool', 'Hawonkoo', 'Taijutsu', 'Liebherr', 'Miele', 'Kaff', 'Teka', 'Malloca', 'Klarstein', 'Canzy', 'Eurosun', 'Faster', 'Konox', 'GrandX', 'Kocher', 'Fandi', 'Eurogold', 'Kluger', 'Latino', 'Chefs', 'Nobinox', 'Roslerer', 'Dmestik', 'Lorca', 'Blanc', 'Spelier', 'Reginox', 'Nobili', 'Rudiger', 'Gento', 'Furst', 'BlueStone', 'Galanz', 'Kieler', 'Daikiosan', 'Tiross', 'Siemens', 'Fujishan', 'Mutlich', 'Ferroli', 'Makano', 'Forci', 'Habibullet', 'Philips', 'Zemmer', 'Eurofire', 'Joyoung', 'Kipor', 'Sowun', 'Kologer', 'Kalite', 'Lumias', 'Mabe', 'Roborock', 'Speed Queen', 'Elmich', 'Darling', 'Denver', 'Pinimax', 'Nishu', 'Atlantic', 'Rheem', 'Picenza', 'Cores', 'Goodman', 'Sơn Hà', 'Rapido', 'Dreame', 'Tineco', 'Neato', 'Neabot', 'ILIFE', 'Liectroux', 'Lavor', 'Masuto', 'Lydsto', 'Fujie', 'Fujihaia', 'Kosmen', 'Airplus', 'Amcom', 'Apollo', 'Steiger', 'GCool', 'Cello', 'Boneco', 'Boss', 'Daichipro', 'Hans', 'Hatari', 'Keheal', 'Korichi', 'Kottmann', 'Vinawind', 'Tefal', 'Tiger', 'Cuckoo', 'Braun', 'Delonghi', 'Nikatei', 'Unie', 'Olivo', 'Kalpen', 'Tapuho', 'Andbon', 'Heizen', 'Korihome', 'Erito', '2Good', 'A.O.Smith', 'Chungho', 'Coway', 'Geyser', 'Etugi', 'Cleansui', 'Perfect' );
	$out   = array();
	foreach ( $names as $name ) {
		$out[ sanitize_title( $name ) ] = $name;
	}
	return $out;
}

/**
 * Kinds in the "Loại Sản Phẩm" filter of "Thiết bị bếp": the slugs of its
 * seven sub-categories, in the order of the kitchen menu on Tiên Phong.
 *
 * @return array<string, string> Sub-category slug => filter label.
 */
function tps_kitchen_groups() {
	return array(
		'bep-dien-tu' => 'Bếp từ, bếp điện',
		'may-hut-mui' => 'Máy hút mùi',
		'may-rua-bat' => 'Máy rửa bát',
		'lo-vi-song'  => 'Lò vi sóng',
		'lo-nuong'    => 'Lò nướng',
		'chau-rua'    => 'Chậu rửa',
		'voi-rua'     => 'Vòi rửa',
	);
}

/**
 * "Lò Nướng - Lò Vi Sóng" (/lo-nuong-lo-vi-song/) was split into Lò Vi Sóng
 * (/lo-vi-song/) and Lò Nướng (/lo-nuong/, the same category renamed). Old
 * links still land: ?loai=lo-vi-song on Lò Vi Sóng, anything else on Lò Nướng.
 * Runs on "wp" before Rank Math (priority 11), which sends unknown URLs home.
 */
function tps_kitchen_old_oven_redirect() {
	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$path = (string) wp_parse_url( $uri, PHP_URL_PATH );
	if ( ! preg_match( '#/lo-nuong-lo-vi-song(?:/page/\d+)?/?$#', $path ) ) {
		return;
	}
	$kind = isset( $_GET['loai'] ) ? sanitize_title( wp_unslash( $_GET['loai'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$term = get_term_by( 'slug', 'lo-vi-song' === $kind ? 'lo-vi-song' : 'lo-nuong', 'product_cat' );
	$url  = $term instanceof WP_Term ? get_term_link( $term ) : '';
	if ( is_string( $url ) && '' !== $url ) {
		wp_safe_redirect( $url, 301 );
		exit;
	}
}
add_action( 'wp', 'tps_kitchen_old_oven_redirect', 5 );

/**
 * Filters of a profile: query key => title and options.
 *
 * @param string $profile Profile key.
 * @return array<string, array{0: string, 1: array<string, string>}>
 */
function tps_list_facets( $profile ) {
	$price    = array(
		'Khoảng Giá',
		array(
			'0-3'   => 'Dưới 3 triệu',
			'3-5'   => 'Từ 3 - 5 triệu',
			'5-10'  => 'Từ 5 - 10 triệu',
			'10-12' => 'Từ 10 - 12 triệu',
			'12-15' => 'Từ 12 - 15 triệu',
			'15-20' => 'Từ 15 - 20 triệu',
			'20-30' => 'Từ 20 - 30 triệu',
			'30-50' => 'Từ 30 - 50 triệu',
			'50-85' => 'Từ 50 - 85 triệu',
			'85-0'  => 'Trên 85 triệu',
		),
	);
	$inverter = array( 'Tiện Ích', array( 'inverter' => 'Inverter' ) );
	switch ( $profile ) {
		case 'ac':
			$features = array( 'inverter' => 'Inverter tiết kiệm điện' );
			foreach ( tps_ac_feature_rules() as $key => $rule ) {
				$features[ $key ] = $rule[0];
			}
			return array(
				'gia'  => $price,
				'cs'   => array(
					'Công Suất',
					array(
						'9'   => '9.000 BTU (1 HP)',
						'12'  => '12.000 BTU (1,5 HP)',
						'18'  => '18.000 BTU (2 HP)',
						'24'  => '24.000 BTU (2,5 HP)',
						'lon' => 'Trên 24.000 BTU',
					),
				),
				'loai' => array(
					'Loại Điều Hòa',
					array(
						'1-chieu' => '1 chiều',
						'2-chieu' => '2 chiều',
					),
				),
				// Shown only where the list mixes mounting types.
				'kieu' => array(
					'Kiểu Lắp Đặt',
					array(
						'treo-tuong' => 'Treo tường',
						'am-tran'    => 'Âm trần cassette',
						'tu-dung'    => 'Tủ đứng',
						'ap-tran'    => 'Áp trần',
						'ong-gio'    => 'Nối ống gió',
						'multi'      => 'Multi',
					),
				),
				'tn'   => array( 'Tiện Ích', $features ),
			);
		case 'tv':
			return array(
				'gia'  => $price,
				'kt'   => array(
					'Kích Thước Màn',
					array(
						'32' => '32 inch trở xuống',
						'43' => '40 - 43 inch',
						'50' => '48 - 50 inch',
						'55' => '55 - 58 inch',
						'65' => '65 inch',
						'75' => '70 - 77 inch',
						'85' => 'Từ 80 inch',
					),
				),
				'pg'   => array(
					'Độ Phân Giải',
					array(
						'hd'      => 'HD',
						'full-hd' => 'Full HD',
						'4k'      => '4K',
						'8k'      => '8K',
					),
				),
				'loai' => array(
					'Loại Tivi',
					array(
						'oled'     => 'OLED',
						'neo-qled' => 'Neo QLED',
						'qled'     => 'QLED',
						'google'   => 'Google TV',
						'android'  => 'Android TV',
						'smart'    => 'Smart Tivi',
					),
				),
			);
		case 'fridge':
			return array(
				'gia'  => $price,
				'dt'   => array(
					'Dung Tích',
					array(
						'150' => 'Dưới 150 lít',
						'300' => '150 - 300 lít',
						'400' => '301 - 400 lít',
						'550' => '401 - 550 lít',
						'lon' => 'Trên 550 lít',
					),
				),
				'loai' => array(
					'Loại Tủ',
					array(
						'side'     => 'Side by side',
						'nhieu'    => 'Nhiều cánh',
						'da-tren'  => 'Ngăn đá trên',
						'da-duoi'  => 'Ngăn đá dưới',
						'hai'      => '2 cánh',
						'tu-dong'  => 'Tủ đông',
						'tu-mat'   => 'Tủ mát',
					),
				),
				'tn'   => $inverter,
			);
		case 'washer':
			return array(
				'gia'  => $price,
				'loai' => array(
					'Loại',
					array(
						'cua-truoc' => 'Cửa trước',
						'cua-tren'  => 'Cửa trên',
						'giat-say'  => 'Máy giặt sấy',
						'may-say'   => 'Máy sấy',
					),
				),
				'kg'   => array(
					'Khối Lượng',
					array(
						'8'   => 'Dưới 8 kg',
						'9'   => '8 - 9 kg',
						'10'  => '9,5 - 10 kg',
						'lon' => 'Trên 10 kg',
					),
				),
				'tn'   => $inverter,
			);
		case 'heater':
			return array(
				'gia' => $price,
				'dt'  => array(
					'Dung Tích',
					array(
						'15'  => 'Đến 15 lít',
						'20'  => '16 - 20 lít',
						'lon' => 'Trên 20 lít',
					),
				),
			);
		case 'kitchen':
			return array(
				'gia'  => $price,
				'loai' => array(
					'Loại Sản Phẩm',
					tps_kitchen_groups(),
				),
			);
		default:
			return array( 'gia' => $price );
	}
}

/**
 * Air conditioner features: key => label and the words that show it in the
 * product text (short description, specifications and description).
 *
 * @return array<string, array{0: string, 1: string}>
 */
function tps_ac_feature_rules() {
	return array(
		'pm25'      => array( 'Bộ lọc bụi mịn PM2.5', 'pm\s*2[.,]5' ),
		'ngu-dem'   => array( 'Chế độ ngủ đêm tránh buốt', 'chế độ ngủ|ngủ đêm|ngủ ngon|\bsleep\b|good\s*sleep' ),
		'hut-am'    => array( 'Chức năng hút ẩm', 'hút ẩm|chế độ khô|\bdry\b' ),
		'chan-doan' => array( 'Chức năng tự chẩn đoán lỗi', 'chẩn đoán|báo lỗi|mã lỗi' ),
		'lam-sach'  => array( 'Chức năng tự làm sạch', 'tự làm sạch|tự động làm sạch|self[\s\-]*clean|làm sạch dàn' ),
		'wifi'      => array( 'Có Wifi, chỉnh bằng điện thoại', 'wi[\s\-]?fi|qua điện thoại|bằng điện thoại|smartphone|ứng dụng' ),
		'chong-an'  => array( 'Công nghệ Gold-Fin chống ăn mòn', 'gold[\s\-]*fin|blue[\s\-]*fin|chống ăn mòn|chống gỉ|chống rỉ' ),
		'hen-gio'   => array( 'Hẹn giờ bật tắt máy', 'hẹn giờ|\btimer\b' ),
		'hien-thi'  => array( 'Màn hình hiển thị nhiệt độ trên dàn lạnh', 'hiển thị nhiệt độ|màn hình hiển thị|đèn hiển thị' ),
		'ion'       => array( 'Tạo ion lọc không khí', '\bion\b|nanoe|plasma|streamer|ion\s*hóa|ion\s*âm' ),
		'gio-diu'   => array( 'Thổi gió dễ chịu (cho trẻ em, người già)', 'gió dễ chịu|gió dịu|gió tự nhiên|luồng gió thoải mái|coanda|comfort\s*air|windfree|wind[\s\-]*free' ),
		'khoi-dong' => array( 'Tự khởi động lại khi có điện', 'khởi động lại|auto\s*restart|tự động khởi động' ),
	);
}

/**
 * What an air conditioner's own text says (short description, specifications
 * and description): "1-chieu" or "2-chieu" under "chieu", and feature keys
 * under "tn". Kept for 12 hours and cleared when a product is saved.
 *
 * @param int $id Product ID.
 * @return array{chieu: string, tn: string[]}
 */
function tps_ac_text_values( $id ) {
	static $all = null;
	if ( null === $all ) {
		$all = get_transient( 'tps_ac_text_v1' );
		if ( ! is_array( $all ) ) {
			global $wpdb;
			$all = array();
			$ids = array_map( 'intval', tps_ac_ids() );
			foreach ( array_chunk( $ids, 200 ) as $chunk ) {
				$rows = $wpdb->get_results( "SELECT p.ID, p.post_excerpt, p.post_content, m.meta_value AS spec FROM {$wpdb->posts} p LEFT JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = 'product_tskt' WHERE p.ID IN (" . implode( ',', $chunk ) . ')' ); // phpcs:ignore WordPress.DB
				foreach ( $rows as $row ) {
					$text = html_entity_decode( wp_strip_all_tags( $row->post_excerpt . ' ' . $row->spec . ' ' . $row->post_content ), ENT_QUOTES, 'UTF-8' );
					if ( class_exists( 'Normalizer' ) ) {
						$text = Normalizer::normalize( $text );
					}
					$text = mb_strtolower( preg_replace( '/\s+/u', ' ', $text ) );
					$keys = array();
					foreach ( tps_ac_feature_rules() as $key => $rule ) {
						if ( preg_match( '/' . $rule[1] . '/u', $text ) ) {
							$keys[] = $key;
						}
					}
					$all[ (int) $row->ID ] = array(
						'chieu' => preg_match( '/\b([12])\s*chiều/u', $text, $m ) ? $m[1] . '-chieu' : '',
						'tn'    => $keys,
					);
				}
			}
			set_transient( 'tps_ac_text_v1', $all, 12 * HOUR_IN_SECONDS );
		}
	}
	return isset( $all[ $id ] ) ? $all[ $id ] : array( 'chieu' => '', 'tn' => array() );
}
add_action(
	'save_post_product',
	static function () {
		delete_transient( 'tps_ac_text_v1' );
	}
);

/**
 * Capacity group from a product name; empty when the name does not state it.
 *
 * @param string $name Lower case name.
 * @return string
 */
function tps_ac_capacity( $name ) {
	$btu  = 0;
	$name = preg_replace( '/(\d{2}) (\d{3})(?=\s*btu)/u', '$1$2', $name );
	if ( preg_match_all( '/(?<![\w.,\-\/])(\d{1,3}[.,]?\d{3})(?=\s|btu|$|[,)\/(])/u', $name, $m ) ) {
		foreach ( $m[1] as $number ) {
			$number = (int) str_replace( array( '.', ',' ), '', $number );
			if ( $number >= 7000 && $number <= 200000 ) {
				$btu = $number;
				break;
			}
		}
	}
	if ( ! $btu && preg_match( '/(?<![\w.,\-])(\d(?:[.,]\d)?)\s*hp\b/u', $name, $m ) ) {
		$hp  = (float) str_replace( ',', '.', $m[1] );
		$btu = $hp <= 1 ? 9000 : ( $hp <= 1.5 ? 12000 : ( $hp <= 2 ? 18000 : ( $hp <= 2.5 ? 24000 : 28000 ) ) );
	}
	if ( ! $btu ) {
		return '';
	}
	if ( $btu <= 10500 ) {
		return '9';
	}
	if ( $btu <= 15000 ) {
		return '12';
	}
	if ( $btu <= 21500 ) {
		return '18';
	}
	return $btu <= 26500 ? '24' : 'lon';
}

/**
 * All published products with their categories (ancestors included), lower
 * case name, price and brand.
 *
 * @return array<int, array{name: string, price: float, hang: string, cats: int[]}>
 */
function tps_list_index() {
	static $index = null;
	if ( null !== $index ) {
		return $index;
	}
	// Building it reads every product and matches ~170 brand names against
	// each title: about 0.3 s locally and several seconds on the host, on every
	// uncached listing page. Kept for 6 hours, dropped when products change.
	$cached = get_transient( 'tps_list_index_v1' );
	if ( is_array( $cached ) && $cached ) {
		$index = $cached;
		return $index;
	}
	global $wpdb;
	$index = array();
	$rows  = $wpdb->get_results( "SELECT p.ID, p.post_title, x.term_id, l.min_price FROM {$wpdb->posts} p JOIN {$wpdb->term_relationships} r ON r.object_id = p.ID JOIN {$wpdb->term_taxonomy} x ON x.term_taxonomy_id = r.term_taxonomy_id AND x.taxonomy = 'product_cat' LEFT JOIN {$wpdb->prefix}wc_product_meta_lookup l ON l.product_id = p.ID WHERE p.post_type = 'product' AND p.post_status = 'publish'" ); // phpcs:ignore WordPress.DB
	$brands = tps_list_brands();
	// Load every product category at once so get_ancestors() below reads the
	// term cache instead of running one query per category.
	get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'update_term_meta_cache' => false ) );
	foreach ( $rows as $row ) {
		$id = (int) $row->ID;
		if ( ! isset( $index[ $id ] ) ) {
			$name = html_entity_decode( $row->post_title, ENT_QUOTES, 'UTF-8' );
			if ( class_exists( 'Normalizer' ) ) {
				$name = Normalizer::normalize( $name );
			}
			$name  = mb_strtolower( trim( $name ) );
			$brand = '';
			foreach ( $brands as $slug => $label ) {
				if ( preg_match( '/\b' . preg_quote( mb_strtolower( $label ), '/' ) . '\b/u', $name ) ) {
					$brand = $slug;
					break;
				}
			}
			// FDT/FDC/FDF… are Mitsubishi Heavy model codes; some names omit "Heavy".
			if ( '' === $brand && false !== strpos( $name, 'mitsubishi' ) && preg_match( '/\bfd[a-z]{1,3}\d/u', $name ) ) {
				$brand = 'mitsubishi-heavy';
			}
			$index[ $id ] = array(
				'name'  => $name,
				'price' => (float) $row->min_price,
				'hang'  => $brand,
				'cats'  => array(),
			);
		}
		$term                 = (int) $row->term_id;
		$index[ $id ]['cats'] = array_merge( $index[ $id ]['cats'], array( $term ), get_ancestors( $term, 'product_cat' ) );
	}
	if ( $index ) {
		set_transient( 'tps_list_index_v1', $index, 6 * HOUR_IN_SECONDS );
	}
	return $index;
}

/**
 * Drop the cached product index when products or their categories change.
 */
function tps_list_index_flush() {
	delete_transient( 'tps_list_index_v1' );
}
foreach ( array( 'save_post_product', 'woocommerce_update_product', 'woocommerce_new_product', 'trashed_post', 'untrashed_post', 'deleted_post', 'created_product_cat', 'edited_product_cat', 'delete_product_cat' ) as $tps_hook ) {
	add_action( $tps_hook, 'tps_list_index_flush' );
}
unset( $tps_hook );

/**
 * First matching key of a list of patterns.
 *
 * @param string                $name     Lower case name.
 * @param array<string, string> $patterns Key => regex body.
 * @return string
 */
function tps_list_first( $name, $patterns ) {
	foreach ( $patterns as $key => $pattern ) {
		if ( preg_match( '/' . $pattern . '/u', $name ) ) {
			return (string) $key;
		}
	}
	return '';
}

/**
 * Filter values of one product, read from its name and categories.
 *
 * @param int    $id      Product ID.
 * @param string $profile Profile key.
 * @return array<string, string|string[]>
 */
function tps_list_values( $id, $profile ) {
	static $cache = array();
	if ( isset( $cache[ $profile ][ $id ] ) ) {
		return $cache[ $profile ][ $id ];
	}
	$index = tps_list_index();
	if ( ! isset( $index[ $id ] ) ) {
		return array();
	}
	$item = $index[ $id ];
	$name = $item['name'];
	$out  = array(
		'hang' => $item['hang'],
		'gia'  => '',
	);
	if ( $item['price'] > 0 ) {
		foreach ( array_keys( tps_list_facets( 'plain' )['gia'][1] ) as $key ) {
			list( $from, $to ) = array_map( 'intval', explode( '-', $key ) );
			if ( $item['price'] > $from * 1000000 && ( ! $to || $item['price'] <= $to * 1000000 ) ) {
				$out['gia'] = $key;
				break;
			}
		}
	}
	$inverter = false !== strpos( $name, 'inverter' ) ? array( 'inverter' ) : array();
	$litres   = preg_match( '/(?<![\w.,\-])(\d{2,4})\s*(?:lít|lit|l\b)/u', $name, $m ) ? (int) $m[1] : 0;

	if ( 'ac' === $profile ) {
		$out['cs']   = tps_ac_capacity( $name );
		$out['kieu'] = tps_list_first( $name, array( 'ong-gio' => 'ống gió', 'ap-tran' => 'áp trần', 'tu-dung' => 'tủ đứng', 'am-tran' => 'âm trần|cassette', 'multi' => 'multi', 'treo-tuong' => 'treo tường' ) );
		if ( '' === $out['kieu'] ) {
			// Names without a type word: take it from the category.
			foreach ( array( 'dieu-hoa-am-tran-cassette' => 'am-tran', 'dieu-hoa-tu-dung' => 'tu-dung', 'dieu-hoa-ap-tran' => 'ap-tran', 'dieu-hoa-noi-ong-gio' => 'ong-gio', 'dieu-hoa-multi' => 'multi', 'dieu-hoa-treo-tuong' => 'treo-tuong' ) as $slug => $key ) {
				$term = get_term_by( 'slug', $slug, 'product_cat' );
				if ( $term instanceof WP_Term && in_array( $term->term_id, $item['cats'], true ) ) {
					$out['kieu'] = $key;
					break;
				}
			}
		}
		$text        = tps_ac_text_values( $id );
		$out['loai'] = preg_match( '/\b([12])\s*chiều/u', $name, $m ) ? $m[1] . '-chieu' : $text['chieu'];
		$out['tn']   = array_merge( $inverter, $text['tn'] );
	} elseif ( 'tv' === $profile ) {
		$inch      = preg_match( '/(?<![\w.,\-])(\d{2,3})\s*(?:inch|\binh\b|")/u', $name, $m ) ? (int) $m[1] : 0;
		// Samsung names often give the size only inside the model code (QA65…, 65QN…).
		if ( ! $inch && preg_match( '/\b(?:qa|ua)(\d{2})[a-z]|\b(\d{2})(?:qn|q|ls)\d{2}/u', $name, $m ) ) {
			$inch = (int) end( $m );
		}
		$out['kt'] = '';
		if ( $inch >= 19 ) {
			$out['kt'] = $inch <= 32 ? '32' : ( $inch <= 45 ? '43' : ( $inch <= 52 ? '50' : ( $inch <= 58 ? '55' : ( $inch <= 68 ? '65' : ( $inch <= 79 ? '75' : '85' ) ) ) ) );
		}
		$out['pg']   = tps_list_first( $name, array( '8k' => '\b8k\b', '4k' => '\b4k\b', 'full-hd' => 'full\s*hd', 'hd' => '\bhd\b' ) );
		$out['loai'] = array();
		foreach ( array( 'oled' => '\boled\b', 'neo-qled' => 'neo\s*qled', 'qled' => '\bqled\b', 'google' => 'google', 'android' => 'android', 'smart' => 'smart' ) as $key => $pattern ) {
			if ( preg_match( '/' . $pattern . '/u', $name ) ) {
				$out['loai'][] = $key;
			}
		}
	} elseif ( 'fridge' === $profile ) {
		$out['dt']   = ! $litres ? '' : ( $litres < 150 ? '150' : ( $litres <= 300 ? '300' : ( $litres <= 400 ? '400' : ( $litres <= 550 ? '550' : 'lon' ) ) ) );
		$out['loai'] = tps_list_first( $name, array( 'tu-dong' => '^tủ đông', 'tu-mat' => '^tủ mát', 'side' => 'side\s*by\s*side|\bsbs\b', 'nhieu' => '[3-6] (?:cánh|cửa)|multi\s*-?door|nhiều (?:cánh|cửa)', 'da-duoi' => 'ngăn (?:đá|đông) dưới', 'da-tren' => 'ngăn (?:đá|đông) trên', 'hai' => '\\b2 (?:cánh|cửa)' ) );
		$out['tn']   = $inverter;
	} elseif ( 'washer' === $profile ) {
		$kg        = preg_match( '/(?<![\w.,\-])(\d{1,2}(?:[.,]\d)?)\s*kg/u', $name, $m ) ? (float) str_replace( ',', '.', $m[1] ) : 0;
		$out['kg'] = ! $kg ? '' : ( $kg < 8 ? '8' : ( $kg < 9.5 ? '9' : ( $kg <= 10 ? '10' : 'lon' ) ) );
		$out['loai'] = tps_list_first( $name, array( 'may-say' => '^(?:máy|tủ) sấy', 'giat-say' => 'giặt.*sấy|kg\s*[\/+]\s*\d', 'cua-tren' => 'lồng đứng|cửa trên|cửa đứng', 'cua-truoc' => 'lồng ngang|cửa trước|cửa ngang' ) );
		// Names without a type word: go by the maker's model code prefix.
		if ( '' === $out['loai'] ) {
			$out['loai'] = tps_list_first( $name, array( 'cua-truoc' => '\\b(?:wf-|ww\\d|ewf|fv\\d|fm\\d|fb\\d|aqd-|bd-)', 'cua-tren' => '\\b(?:wt-|wa\\d|aqw-|t2\\d{3}|th2\\d{3}|sf-)' ) );
		}
		$out['tn']   = $inverter;
	} elseif ( 'heater' === $profile ) {
		$out['dt'] = ! $litres ? '' : ( $litres <= 15 ? '15' : ( $litres <= 20 ? '20' : 'lon' ) );
	} elseif ( 'kitchen' === $profile ) {
		// The kind is the product's sub-category (Bếp Từ, Lò Vi Sóng, Chậu Rửa…).
		$out['loai'] = '';
		foreach ( array_keys( tps_kitchen_groups() ) as $slug ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $term instanceof WP_Term && in_array( $term->term_id, $item['cats'], true ) ) {
				$out['loai'] = $slug;
				break;
			}
		}
	}

	$cache[ $profile ][ $id ] = $out;
	return $out;
}

/**
 * Published air conditioners, without nameless entries and other appliances
 * filed with them by mistake.
 *
 * @return int[]
 */
function tps_ac_ids() {
	$roots = array();
	foreach ( array( 'dieu-hoa-treo-tuong', 'dieu-hoa-thuong-mai' ) as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term instanceof WP_Term ) {
			$roots[] = $term->term_id;
		}
	}
	$ids = array();
	foreach ( tps_list_index() as $id => $item ) {
		if ( array_intersect( $roots, $item['cats'] ) && '' !== $item['name'] && ! preg_match( '/^(máy giặt|máy sấy|tủ |tivi|smart tivi)/u', $item['name'] ) ) {
			$ids[] = $id;
		}
	}
	return $ids;
}

/**
 * Products of the current listing before the drop-down filters.
 *
 * @return int[]
 */
function tps_list_scope() {
	$ids = array();
	if ( is_product_category() ) {
		$term = get_queried_object();
		foreach ( tps_list_index() as $id => $item ) {
			if ( $term instanceof WP_Term && in_array( $term->term_id, $item['cats'], true ) ) {
				$ids[] = $id;
			}
		}
	} elseif ( tps_current_group() ) {
		$ids = tps_group_ids( tps_current_group() );
	} elseif ( is_shop() ) {
		$ids = array_keys( tps_list_index() );
	}
	if ( ! empty( $_GET['giam_gia'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$ids = array_values( array_intersect( $ids, tps_sale_ids() ) );
	}
	return $ids;
}

/**
 * Valid filter values in the address.
 *
 * @return array<string, string>
 */
function tps_list_selected() {
	$out     = array();
	$allowed = array( 'hang' => tps_list_brands() );
	foreach ( tps_list_facets( tps_list_profile() ) as $key => $facet ) {
		$allowed[ $key ] = $facet[1];
	}
	foreach ( $allowed as $key => $options ) {
		$value = isset( $_GET[ $key ] ) ? sanitize_title( wp_unslash( $_GET[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' !== $value && isset( $options[ $value ] ) ) {
			$out[ $key ] = $value;
		}
	}
	return $out;
}

/**
 * Products of the listing matching the selection.
 *
 * @param array<string, string> $selected Filter values.
 * @return int[]
 */
function tps_list_match( $selected ) {
	$profile = tps_list_profile();
	$ids     = array();
	foreach ( tps_list_scope() as $id ) {
		$values = tps_list_values( $id, $profile );
		foreach ( $selected as $key => $value ) {
			$has = isset( $values[ $key ] ) ? array_map( 'strval', (array) $values[ $key ] ) : array();
			if ( ! in_array( (string) $value, $has, true ) ) {
				continue 2;
			}
		}
		$ids[] = $id;
	}
	return $ids;
}

/**
 * Page size and selection for the main product query.
 *
 * @param WP_Query $query Main product query.
 */
function tps_list_query( $query ) {
	if ( ! tps_is_list_page() ) {
		return;
	}
	$query->set( 'posts_per_page', 50 );
	$selected = tps_list_selected();
	if ( ! $selected ) {
		return;
	}
	$ids   = tps_list_match( $selected );
	$other = (array) $query->get( 'post__in' );
	if ( $other ) {
		$ids = array_intersect( $other, $ids );
	}
	$query->set( 'post__in', $ids ? array_values( $ids ) : array( 0 ) );
}
add_action( 'woocommerce_product_query', 'tps_list_query', 25 );

/**
 * Address of the current list with one filter set or cleared.
 *
 * @param string $key   Query key.
 * @param string $value Value, empty to clear.
 * @return string
 */
function tps_list_url( $key, $value ) {
	$base = remove_query_arg( $key, get_pagenum_link( 1, false ) );
	return '' === $value ? $base : add_query_arg( $key, $value, $base );
}

/**
 * Brand tile: the logo file assets/images/brands/<slug>.png when the shop adds
 * one, otherwise the brand name.
 *
 * @param string $slug  Brand slug.
 * @param string $label Brand name.
 * @return string
 */
function tps_list_brand_face( $slug, $label ) {
	static $faces = array();
	if ( isset( $faces[ $slug ] ) ) {
		return str_replace( '%ALT%', esc_attr( $label ), $faces[ $slug ] );
	}
	// A WebP copy 48px high (<slug>.webp, made from the PNG) is shown when it
	// is there: the PNGs are up to 600px wide and ~800 KB together, for tiles
	// 24px high. All logos load lazily: /shop/ lists every brand.
	$dir  = get_stylesheet_directory() . '/assets/images/brands/';
	$file = '';
	foreach ( array( '.webp', '.png' ) as $ext ) {
		if ( file_exists( $dir . $slug . $ext ) ) {
			$file = $slug . $ext;
			break;
		}
	}
	if ( '' === $file ) {
		$faces[ $slug ] = '<span>%ALT%</span>';
		return '<span>' . esc_html( $label ) . '</span>';
	}
	$size = @getimagesize( $dir . $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- a broken file only loses the size.
	$dims = $size ? ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"' : '';
	$faces[ $slug ] = '<img src="' . esc_url( get_stylesheet_directory_uri() . '/assets/images/brands/' . $file ) . '" alt="%ALT%"' . $dims . ' loading="lazy" decoding="async">';
	return str_replace( '%ALT%', esc_attr( $label ), $faces[ $slug ] );
}

/**
 * Sub-category pages of Tủ Lạnh - Tủ Đông, Máy Giặt - Máy Sấy, Máy Lọc Không
 * Khí and Máy Lọc Nước are named by the brand alone ("Aqua"): their heading
 * is not shown, only read by search engines and screen readers. The
 * breadcrumb still names the page.
 *
 * @return bool
 */
function tps_list_hide_title() {
	if ( ! is_product_category() ) {
		return false;
	}
	$term = get_queried_object();
	if ( ! $term instanceof WP_Term ) {
		return false;
	}
	$ancestors = array_map( 'intval', get_ancestors( $term->term_id, 'product_cat' ) );
	foreach ( array( 'tu-lanh-tu-dong', 'may-giat-may-say', 'may-loc-khong-khi', 'may-loc-nuoc' ) as $slug ) {
		$root = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $root instanceof WP_Term && in_array( (int) $root->term_id, $ancestors, true ) ) {
			return true;
		}
	}
	return false;
}

/**
 * A sub-category named after a brand (Tivi Samsung, Điều hòa Toshiba…). A few
 * products of other brands filed there by mistake do not make it a list to
 * choose a brand from.
 *
 * @return bool
 */
function tps_list_is_brand_page() {
	if ( ! is_product_category() ) {
		return false;
	}
	$term = get_queried_object();
	if ( ! $term instanceof WP_Term || ! $term->parent ) {
		return false;
	}
	$name = mb_strtolower( html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ) );
	foreach ( tps_list_brands() as $label ) {
		if ( preg_match( '/\b' . preg_quote( mb_strtolower( $label ), '/' ) . '\b/u', $name ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Category pages that show no brand grid, as asked by the shop: the seven
 * kitchen pages of the menu (Thiết bị bếp → Bếp từ, Máy hút mùi…).
 *
 * @return bool
 */
function tps_list_no_brand_grid() {
	return is_product_category( array_keys( tps_kitchen_groups() ) );
}

/**
 * Title and breadcrumb on the left; result count and sort list on the right.
 */
function tps_list_head() {
	$total = (int) wc_get_loop_prop( 'total' );
	$h1    = tps_list_hide_title() ? '<h1 class="screen-reader-text">' : '<h1>';
	echo '<div class="tps-listhead"><div class="tps-listhead__title">' . $h1 . esc_html( wp_strip_all_tags( woocommerce_page_title( false ) ) ) . '</h1>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed tag.
	woocommerce_breadcrumb( array( 'delimiter' => '<span class="divider">/</span>' ) );
	echo '</div>';
	if ( $total > 0 ) {
		$per   = (int) wc_get_loop_prop( 'per_page' );
		$page  = max( 1, (int) wc_get_loop_prop( 'current_page' ) );
		$first = $per * ( $page - 1 ) + 1;
		$last  = min( $total, $per * $page );
		$count = $total > $per ? sprintf( 'Hiển thị %1$d–%2$d của %3$d kết quả', $first, $last, $total ) : sprintf( 'Hiển thị tất cả %d kết quả', $total );

		$current = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : 'date'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$labels  = array(
			'popularity' => 'Sắp xếp theo mức độ phổ biến',
			'date'       => 'Sắp xếp theo mới nhất',
			'price'      => 'Sắp xếp theo giá: thấp đến cao',
			'price-desc' => 'Sắp xếp theo giá: cao đến thấp',
		);
		$base    = get_pagenum_link( 1, false );
		echo '<div class="tps-listhead__tools"><p>' . esc_html( $count ) . '</p><select aria-label="Sắp xếp sản phẩm" onchange="location.href=this.value">';
		foreach ( $labels as $key => $label ) {
			echo '<option value="' . esc_url( add_query_arg( 'orderby', $key, $base ) ) . '"' . selected( $current, $key, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select></div>';
	}
	echo '</div>';
}

/**
 * Browser title of the merged page.
 *
 * @param string $title Title.
 * @return string
 */
function tps_list_document_title( $title ) {
	return is_shop() && tps_current_group() ? tps_groups()[ tps_current_group() ][0] . ' - ' . tps_shop_name() : $title;
}
add_filter( 'pre_get_document_title', 'tps_list_document_title', 99 );
add_filter( 'rank_math/frontend/title', 'tps_list_document_title', 99 );

/**
 * Brand grid and the drop-down filters.
 */
function tps_list_filters() {
	$profile  = tps_list_profile();
	$selected = tps_list_selected();

	// Each list counts what the other selections leave.
	$count = static function ( $key ) use ( $selected, $profile ) {
		$rest = $selected;
		unset( $rest[ $key ] );
		$totals = array();
		foreach ( tps_list_match( $rest ) as $id ) {
			$values = tps_list_values( $id, $profile );
			foreach ( isset( $values[ $key ] ) ? (array) $values[ $key ] : array() as $value ) {
				if ( '' !== $value ) {
					$totals[ $value ] = isset( $totals[ $value ] ) ? $totals[ $value ] + 1 : 1;
				}
			}
		}
		return $totals;
	};

	tps_list_head();
	// A brand page (Tủ lạnh Aqua, Tivi Samsung…) needs no brand grid: it
	// would hold one tile.
	$brands = tps_list_hide_title() || tps_list_is_brand_page() || tps_list_no_brand_grid() ? array() : $count( 'hang' );
	if ( count( $brands ) < 2 && ! isset( $selected['hang'] ) ) {
		$brands = array();
	}
	if ( $brands ) {
		ksort( $brands );
		echo '<div class="tps-list"><h2 class="tps-list__title">Thương hiệu</h2><nav class="tps-list__brands" aria-label="Thương hiệu">';
		$names = tps_list_brands();
		foreach ( array_keys( $brands ) as $slug ) {
			$active = isset( $selected['hang'] ) && $selected['hang'] === $slug;
			printf(
				'<a class="%s" href="%s" rel="nofollow" title="%s"%s>%s</a>',
				$active ? 'is-active' : '',
				esc_url( tps_list_url( 'hang', $active ? '' : $slug ) ),
				esc_attr( $names[ $slug ] . ' (' . $brands[ $slug ] . ')' ),
				$active ? ' aria-current="true"' : '',
				tps_list_brand_face( $slug, $names[ $slug ] ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
		}
		echo '</nav></div>';
	}

	echo '<div class="tps-list tps-list--filters"><div class="tps-list__filters">';
	foreach ( tps_list_facets( $profile ) as $key => $facet ) {
		$totals = $count( $key );
		$chosen = isset( $selected[ $key ] ) ? $selected[ $key ] : '';
		// A list with one choice or none narrows nothing.
		if ( count( $totals ) < 2 && '' === $chosen ) {
			continue;
		}
		echo '<details class="tps-dd' . ( $chosen ? ' is-active' : '' ) . '"><summary>' . esc_html( $chosen ? $facet[1][ $chosen ] : $facet[0] ) . '</summary><div class="tps-dd__list">';
		if ( $chosen ) {
			echo '<a class="tps-dd__clear" href="' . esc_url( tps_list_url( $key, '' ) ) . '" rel="nofollow">Bỏ chọn</a>';
		}
		foreach ( $facet[1] as $value => $label ) {
			$value = (string) $value;
			if ( empty( $totals[ $value ] ) && $chosen !== $value ) {
				continue;
			}
			printf(
				'<a class="%s" href="%s" rel="nofollow" title="%d sản phẩm">%s</a>',
				$chosen === $value ? 'is-active' : '',
				esc_url( tps_list_url( $key, $value ) ),
				isset( $totals[ $value ] ) ? (int) $totals[ $value ] : 0,
				esc_html( $label )
			);
		}
		echo '</div></details>';
	}
	if ( $selected ) {
		$clear = remove_query_arg( array_keys( $selected ), get_pagenum_link( 1, false ) );
		echo '<a class="tps-list__reset" href="' . esc_url( $clear ) . '" rel="nofollow">Xóa lọc</a>';
	}
	echo '</div></div>';
	?>
	<script>
	(function () {
		var lists = document.querySelectorAll(".tps-dd");
		document.addEventListener("click", function (event) {
			lists.forEach(function (list) { if (!list.contains(event.target)) { list.open = false; } });
		});
		// One list open at a time: they share the panel under the bar.
		lists.forEach(function (list) {
			list.addEventListener("toggle", function () {
				if (list.open) { lists.forEach(function (other) { if (other !== list) { other.open = false; } }); }
			});
		});
		document.addEventListener("keydown", function (event) {
			if (event.key === "Escape") { lists.forEach(function (list) { list.open = false; }); }
		});
	})();
	</script>
	<?php
}

/**
 * The merged page is named "Điều hòa" in the breadcrumb.
 *
 * @param array $crumbs Crumbs: [ label, url ] pairs.
 * @return array
 */
function tps_list_crumbs( $crumbs ) {
	if ( is_shop() && tps_current_group() && count( $crumbs ) > 1 ) {
		$crumbs[ count( $crumbs ) - 1 ][0] = tps_groups()[ tps_current_group() ][0];
	}
	return $crumbs;
}
add_filter( 'woocommerce_get_breadcrumb', 'tps_list_crumbs', 20 );
add_filter( 'rank_math/frontend/breadcrumb/items', 'tps_list_crumbs', 20 );

add_filter(
	'body_class',
	static function ( $classes ) {
		if ( tps_is_list_page() ) {
			$classes[] = 'tps-list-page';
		}
		return $classes;
	}
);

/**
 * Keep the filters on screen when the selection matches nothing.
 */
add_action(
	'woocommerce_no_products_found',
	static function () {
		if ( tps_is_list_page() ) {
			tps_list_filters();
			remove_action( 'woocommerce_no_products_found', 'wc_no_products_found', 10 );
			echo '<p class="woocommerce-info">Không có sản phẩm nào khớp với lựa chọn. Hãy bỏ bớt một điều kiện lọc.</p>';
		}
	},
	5
);

/**
 * Household appliance photos (water heaters) and TV photos are mostly wide;
 * the square WooCommerce thumbnail cuts their sides off, so cards in one row
 * look different. Show the uncropped size for those products and let the
 * card fit it in the same square box. Files on disk are not changed.
 *
 * @param string     $html        Image HTML.
 * @param WC_Product $product     Product.
 * @param mixed      $size        Requested size.
 * @param array      $attr        Attributes.
 * @param bool       $placeholder Placeholder flag.
 * @return string
 */
function tps_uncropped_product_image( $html, $product, $size, $attr = array(), $placeholder = true ) {
	if ( is_admin() || 'woocommerce_thumbnail' !== $size || ! $product instanceof WC_Product ) {
		return $html;
	}
	$image_id = (int) $product->get_image_id();
	if ( ! $image_id || ! tps_is_uncropped_product( $product->get_id() ) ) {
		return $html;
	}
	$meta = wp_get_attachment_metadata( $image_id );
	$ratio = ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ? $meta['width'] / $meta['height'] : 1;
	if ( $ratio > 0.87 && $ratio < 1.15 ) { // Near square: the cropped thumbnail is fine.
		return $html;
	}
	$full = wp_get_attachment_image( $image_id, 'woocommerce_single', false, (array) $attr );
	return $full ? $full : $html;
}
add_filter( 'woocommerce_product_get_image', 'tps_uncropped_product_image', 20, 5 );

/**
 * True for products under "Đồ Gia Dụng" or "Tivi - Âm Thanh".
 *
 * @param int $product_id Product ID.
 * @return bool
 */
function tps_is_uncropped_product( $product_id ) {
	static $terms = null;
	if ( null === $terms ) {
		$terms = array();
		foreach ( array( 'do-gia-dung', 'tivi-am-thanh', 'thiet-bi-bep' ) as $slug ) {
			$root = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $root instanceof WP_Term ) {
				$terms = array_merge( $terms, array( $root->term_id ), (array) get_term_children( $root->term_id, 'product_cat' ) );
			}
		}
	}
	return $terms && has_term( $terms, 'product_cat', $product_id );
}
