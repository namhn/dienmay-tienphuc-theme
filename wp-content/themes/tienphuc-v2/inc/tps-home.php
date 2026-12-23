<?php
/**
 * Homepage sections in the TPS order. Every section reads Tiến Phúc data
 * (ACF slider, menus, WooCommerce, posts) and is skipped when that data is empty.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Section title bar.
 *
 * @param string $title Title.
 * @param string $url   "Xem tất cả" link, optional.
 * @param string $extra Extra HTML after the title (already escaped).
 * @param string $tag   Heading tag.
 */
function tps_section_title( $title, $url = '', $extra = '', $tag = 'h2' ) {
	$tag = in_array( $tag, array( 'h2', 'h3' ), true ) ? $tag : 'h2';
	?>
	<div class="tps-title">
		<<?php echo $tag; // phpcs:ignore ?> class="tps-title__text">
			<?php if ( $url ) : ?>
				<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $title ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $title ); ?>
			<?php endif; ?>
		</<?php echo $tag; // phpcs:ignore ?>>
		<?php echo $extra; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
		<?php if ( $url ) : ?>
			<a class="tps-title__more" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Xem tất cả', 'tienphuc-v2' ); ?> <i class="icon-angle-right" aria-hidden="true"></i></a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Blog page / news category URL.
 *
 * @return string
 */
function tps_news_url() {
	$page = (int) get_option( 'page_for_posts' );
	if ( $page ) {
		return (string) get_permalink( $page );
	}
	$term = get_term_by( 'slug', 'tin-tuc', 'category' );
	if ( $term instanceof WP_Term ) {
		$link = get_term_link( $term );
		if ( is_string( $link ) ) {
			return $link;
		}
	}
	return home_url( '/' );
}

/**
 * One still banner at the top. The ACF slider images stay in "Cài đặt website"
 * but are not shown.
 */
function tps_home_hero() {
	$images = array();
	foreach ( tps_home_menu_categories() as $term ) {
		$ids = tps_sale_products( $term->term_id, 2 );
		if ( $ids ) {
			$images[] = $ids[0];
		}
		if ( count( $images ) >= 3 ) {
			break;
		}
	}
	echo '<section class="tps-hero">';
	tps_home_brand_slide( $images );
	echo '</section>';
}

/**
 * Holiday look of the top banner, in shop time: 'both' (Christmas and Tết
 * together) from 1 to 26 December, 'tet' from 27 December to the 10th day of
 * the lunar new year, else ''. 'noel' is Christmas alone (preview only).
 * The year is the new year being greeted. ?tps_hero=both|noel|tet|off previews a
 * look (only the decoration changes); the filter "tps_hero_season" can
 * change the result.
 *
 * @return array{0: string, 1: int} Look and year.
 */
function tps_hero_season() {
	$now  = (int) current_time( 'timestamp' ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested -- shop's local date.
	$year = (int) gmdate( 'Y', $now );
	$md   = gmdate( 'md', $now );
	if ( $md >= '1201' && $md <= '1226' ) {
		$season = array( 'both', $year + 1 );
	} elseif ( $md >= '1227' ) {
		$season = array( 'tet', $year + 1 );
	} elseif ( gmdate( 'Y-m-d', $now ) <= tps_tet_last_day( $year ) ) {
		$season = array( 'tet', $year );
	} else {
		$season = array( '', 0 );
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only preview of the decoration.
	$pick = isset( $_GET['tps_hero'] ) ? sanitize_key( wp_unslash( $_GET['tps_hero'] ) ) : '';
	if ( in_array( $pick, array( 'both', 'noel', 'tet' ), true ) ) {
		$season = array( $pick, $season[1] ? $season[1] : $year + 1 );
	} elseif ( 'off' === $pick ) {
		$season = array( '', 0 );
	}
	return apply_filters( 'tps_hero_season', $season );
}

/**
 * Last day of the Tết banner: the 10th day of the lunar year that starts in
 * $year. Years missing from the table end on 15 February.
 *
 * @param int $year Year.
 * @return string Y-m-d.
 */
function tps_tet_last_day( $year ) {
	$first = array(
		2027 => '2027-02-06',
		2028 => '2028-01-26',
		2029 => '2029-02-13',
		2030 => '2030-02-03',
		2031 => '2031-01-23',
		2032 => '2032-02-11',
		2033 => '2033-01-31',
		2034 => '2034-02-19',
		2035 => '2035-02-08',
	);
	if ( ! isset( $first[ $year ] ) ) {
		return $year . '-02-15';
	}
	return gmdate( 'Y-m-d', strtotime( $first[ $year ] . ' +9 days UTC' ) );
}

/**
 * Lunar year name, e.g. 2027 → "Đinh Mùi".
 *
 * @param int $year Year.
 * @return string
 */
function tps_can_chi( $year ) {
	$can = array( 'Canh', 'Tân', 'Nhâm', 'Quý', 'Giáp', 'Ất', 'Bính', 'Đinh', 'Mậu', 'Kỷ' );
	$chi = array( 'Thân', 'Dậu', 'Tuất', 'Hợi', 'Tý', 'Sửu', 'Dần', 'Mão', 'Thìn', 'Tỵ', 'Ngọ', 'Mùi' );
	return $can[ $year % 10 ] . ' ' . $chi[ $year % 12 ];
}

/**
 * Falling things (snow, petals): $n items spread over the width, each with its
 * own speed, delay and size. Numbers only.
 *
 * @param int $n How many.
 * @return string
 */
function tps_hero_fall( $n ) {
	$out = '';
	for ( $i = 0; $i < $n; $i++ ) {
		$d    = 8 + ( $i * 7 ) % 10;
		$out .= sprintf(
			'<i style="--x:%d%%;--d:%ds;--dl:-%.1fs;--k:%.2f"></i>',
			( $i * 37 + 7 ) % 100,
			$d,
			fmod( $i * 3.7, $d ),
			0.55 + ( ( $i * 13 ) % 10 ) / 12
		);
	}
	return $out;
}

/**
 * Christmas decoration: glow spots, snow, fairy lights, baubles, snowdrift,
 * and a tree that shows on phones (where the products are hidden).
 */
function tps_hero_noel_decor() {
	?>
	<span class="tps-fx tps-fx--fall tps-fx--snow" aria-hidden="true"><?php echo tps_hero_fall( 36 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- numbers only. ?></span>
	<span class="tps-noel__ground" aria-hidden="true"></span>
	<svg class="tps-noel__tree" viewBox="0 0 120 150" aria-hidden="true">
		<defs>
			<linearGradient id="tps-tree-g" x1="0" x2="1"><stop offset="0" stop-color="#1c7a3c"/><stop offset=".55" stop-color="#14612f"/><stop offset="1" stop-color="#0c4321"/></linearGradient>
		</defs>
		<rect x="53" y="124" width="14" height="16" rx="2" fill="#6b3b1f"/>
		<path d="M60 40 L22 92 Q60 100 98 92 Z" fill="url(#tps-tree-g)"/>
		<path d="M60 64 L12 128 Q60 138 108 128 Z" fill="url(#tps-tree-g)"/>
		<path d="M60 18 L32 60 Q60 67 88 60 Z" fill="url(#tps-tree-g)"/>
		<g fill="none" stroke="#ffe9a8" stroke-width="1.4" stroke-linecap="round" opacity=".85">
			<path d="M40 52 Q62 60 82 50"/><path d="M30 84 Q62 96 92 80"/><path d="M22 118 Q62 132 102 114"/>
		</g>
		<g class="tps-noel__tw">
			<circle cx="46" cy="55" r="2.6" fill="#ffd84a"/><circle cx="74" cy="55" r="2.6" fill="#5cc8ff"/>
			<circle cx="38" cy="87" r="2.8" fill="#ff8fd8"/><circle cx="62" cy="92" r="2.8" fill="#ffd84a"/><circle cx="86" cy="84" r="2.8" fill="#4be38a"/>
			<circle cx="30" cy="121" r="3" fill="#5cc8ff"/><circle cx="54" cy="128" r="3" fill="#ff8fd8"/><circle cx="78" cy="127" r="3" fill="#ffd84a"/><circle cx="98" cy="118" r="3" fill="#fff"/>
		</g>
		<path class="tps-noel__star" d="M60 2 l3.8 7.8 8.6 1.2 -6.2 6 1.5 8.5 -7.7 -4 -7.7 4 1.5 -8.5 -6.2 -6 8.6 -1.2 Z" fill="#ffd84a"/>
	</svg>
	<span class="tps-noel__lights" aria-hidden="true"><b></b><b></b></span>
	<span class="tps-noel__baubles" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
	<?php
}

/**
 * Tết decoration: gold coin pattern, peach (đào) and apricot (mai) branches,
 * swinging lanterns, fireworks and falling petals.
 */
function tps_hero_tet_decor() {
	$flowers = array(
		array( 12, 14, 26, 10 ),
		array( 44, 46, 30, -15 ),
		array( 78, 38, 22, 20 ),
		array( 110, 30, 24, 5 ),
		array( 134, 36, 18, 30 ),
		array( 28, 78, 26, -5 ),
		array( 22, 112, 24, 15 ),
		array( 66, 88, 28, 25 ),
		array( 102, 96, 22, -20 ),
		array( 136, 104, 24, 10 ),
		array( 164, 120, 20, 40 ),
		array( 88, 124, 30, 0 ),
		array( 94, 170, 24, -10 ),
		array( 90, 212, 18, 20 ),
		array( 124, 160, 26, 15 ),
		array( 160, 166, 22, -25 ),
		array( 192, 154, 20, 5 ),
		array( 176, 212, 24, 30 ),
		array( 200, 238, 18, -5 ),
	);
	$buds    = array( array( 148, 6 ), array( 24, 134 ), array( 92, 232 ), array( 210, 146 ), array( 58, 20 ), array( 150, 90 ) );
	$leaves  = array( array( 36, 34, -30 ), array( 96, 46, 20 ), array( 52, 104, -50 ), array( 120, 132, 35 ), array( 108, 196, -40 ), array( 150, 186, 25 ) );
	?>
	<span class="tps-fx tps-fx--pattern" aria-hidden="true"></span>
	<span class="tps-tet__fireworks" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span>
	<span class="tps-fx tps-fx--fall tps-fx--petals" aria-hidden="true"><?php echo tps_hero_fall( 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- numbers only. ?></span>
	<svg class="tps-tet__defs" width="0" height="0" aria-hidden="true">
		<defs>
			<symbol id="tps-fl" viewBox="-12 -12 24 24">
				<g style="fill:var(--pf);stroke:var(--pe);stroke-width:.5">
					<?php foreach ( array( 0, 72, 144, 216, 288 ) as $a ) : ?>
						<path d="M0 0C-6.5-3-6.5-10.5 0-11C6.5-10.5 6.5-3 0 0Z" transform="rotate(<?php echo (int) $a; ?>)"/>
					<?php endforeach; ?>
				</g>
				<circle r="2.8" style="fill:var(--pc)"/>
				<g style="fill:var(--ps)">
					<?php foreach ( array( 36, 108, 180, 252, 324 ) as $a ) : ?>
						<circle r="1" cx="0" cy="-4.6" transform="rotate(<?php echo (int) $a; ?>)"/>
					<?php endforeach; ?>
				</g>
			</symbol>
			<g id="tps-tet-branch">
				<g fill="none" stroke="#5a2d1a" stroke-linecap="round">
					<path d="M-8-6C30 40 60 70 90 120" stroke-width="9"/>
					<path d="M90 120C110 156 140 190 196 236" stroke-width="6"/>
					<path d="M40 44C70 40 100 30 132 34" stroke-width="4"/>
					<path d="M70 90C100 92 130 100 160 118" stroke-width="3.5"/>
					<path d="M30 30C24 60 20 90 22 128" stroke-width="3.5"/>
					<path d="M100 132C92 160 86 186 90 214" stroke-width="3"/>
					<path d="M132 168C160 166 184 160 206 146" stroke-width="2.5"/>
					<path d="M104 32C118 18 130 8 146 4" stroke-width="2"/>
				</g>
				<g fill="#4f8a2f">
					<?php foreach ( $leaves as $l ) : ?>
						<ellipse cx="<?php echo (int) $l[0]; ?>" cy="<?php echo (int) $l[1]; ?>" rx="7" ry="2.6" transform="rotate(<?php echo (int) $l[2] . ' ' . (int) $l[0] . ' ' . (int) $l[1]; ?>)"/>
					<?php endforeach; ?>
				</g>
				<g style="fill:var(--pf)">
					<?php foreach ( $buds as $b ) : ?>
						<circle cx="<?php echo (int) $b[0]; ?>" cy="<?php echo (int) $b[1]; ?>" r="4"/>
					<?php endforeach; ?>
				</g>
				<?php foreach ( $flowers as $f ) : ?>
					<use href="#tps-fl" x="<?php echo (int) ( $f[0] - $f[2] / 2 ); ?>" y="<?php echo (int) ( $f[1] - $f[2] / 2 ); ?>" width="<?php echo (int) $f[2]; ?>" height="<?php echo (int) $f[2]; ?>" transform="rotate(<?php echo (int) $f[3] . ' ' . (int) $f[0] . ' ' . (int) $f[1]; ?>)"/>
				<?php endforeach; ?>
			</g>
		</defs>
	</svg>
	<svg class="tps-tet__branch tps-tet__branch--dao" viewBox="-10 -8 230 260" aria-hidden="true"><use href="#tps-tet-branch"/></svg>
	<svg class="tps-tet__branch tps-tet__branch--mai" viewBox="-10 -8 230 260" aria-hidden="true"><use href="#tps-tet-branch"/></svg>
	<span class="tps-tet__lanterns" aria-hidden="true"><i><b></b></i><i><b></b></i><i><b></b></i><i><b></b></i></span>
	<?php
}

/**
 * The banner, built in HTML: shop name, existing commitments, sale products.
 * From 1 to 26 December it wears Christmas and Tết together, then Tết alone
 * until the 10th day of the lunar year.
 *
 * @param int[] $images Product IDs.
 */
function tps_home_brand_slide( $images ) {
	list( $look, $year ) = tps_hero_season();
	?>
	<div class="tps-hero__slide tps-hero__brand<?php echo $look ? esc_attr( ' tps-hero__brand--festive tps-hero__brand--' . $look ) : ''; ?>">
		<?php
		if ( 'noel' === $look || 'both' === $look ) {
			tps_hero_noel_decor();
		}
		if ( 'tet' === $look || 'both' === $look ) {
			tps_hero_tet_decor();
		}
		?>
		<div class="tps-hero__brand-inner">
			<div class="tps-hero__copy">
				<?php if ( 'both' === $look ) : ?>
					<span class="tps-hero__kicker"><span><?php echo esc_html( tps_shop_name() ); ?></span> <span>kính chúc quý khách</span></span>
					<strong class="tps-hero__headline">Giáng sinh an lành <em><?php echo esc_html( sprintf( 'Chúc mừng năm mới %d', $year ) ); ?></em></strong>
					<span class="tps-hero__sub"><?php echo esc_html( sprintf( 'Đón Xuân %s · Bảo hành lắp đặt 6 tháng', tps_can_chi( $year ) ) ); ?></span>
				<?php elseif ( 'noel' === $look ) : ?>
					<span class="tps-hero__kicker"><span><?php echo esc_html( tps_shop_name() ); ?></span> <span>kính chúc quý khách</span></span>
					<strong class="tps-hero__headline">Giáng sinh an lành <em><?php echo esc_html( sprintf( 'Chúc mừng năm mới %d', $year ) ); ?></em></strong>
					<span class="tps-hero__sub">Tổng kho điện máy chính hãng · Bảo hành lắp đặt 6 tháng</span>
				<?php elseif ( 'tet' === $look ) : ?>
					<span class="tps-hero__kicker"><span><?php echo esc_html( tps_shop_name() ); ?></span> <span>kính chúc quý khách</span></span>
					<strong class="tps-hero__headline">Chúc mừng năm mới <em><?php echo esc_html( sprintf( 'Xuân %s %d', tps_can_chi( $year ), $year ) ); ?></em></strong>
					<span class="tps-hero__sub">An khang thịnh vượng · Bảo hành lắp đặt 6 tháng</span>
				<?php else : ?>
					<span class="tps-hero__kicker">Tổng kho điện máy chính hãng</span>
					<strong class="tps-hero__headline">Bảo hành lắp đặt <em>6 tháng</em></strong>
					<span class="tps-hero__sub">Chỉ có tại <?php echo esc_html( tps_shop_name() ); ?></span>
				<?php endif; ?>
				<a class="tps-hero__btn" href="#tps-sale">Xem giá sốc</a>
			</div>
			<div class="tps-hero__products" aria-hidden="true">
				<?php
				// Hidden on phones: lazy, so phones do not download them. About
				// 170px wide on computers, so the 300px file is enough.
				foreach ( $images as $id ) {
					echo '<span class="tps-hero__prod">' . get_the_post_thumbnail(
						$id,
						'woocommerce_thumbnail',
						array(
							'alt'     => '',
							'loading' => 'lazy',
							'sizes'   => '170px',
						)
					) . '</span>';
				}
				?>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Newest discounted products of a category that have a picture.
 *
 * @param int $term_id Category.
 * @param int $limit   How many.
 * @return int[]
 */
function tps_sale_products( $term_id, $limit ) {
	static $cache = array();
	$key = $term_id . ':' . $limit;
	if ( ! isset( $cache[ $key ] ) ) {
		$ids           = tps_sale_ids();
		$cache[ $key ] = $ids ? get_posts(
			array(
				'post_type'      => 'product',
				'post__in'       => $ids,
				'posts_per_page' => $limit,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'term_id',
						'terms'    => $term_id,
					),
				),
			)
		) : array();
	}
	return $cache[ $key ];
}

/**
 * On-sale count and one sample product per category (parents included).
 *
 * @return array<int, array{term: WP_Term, count: int, product: int}>
 */
function tps_sale_by_category() {
	static $map = null;
	if ( null !== $map ) {
		return $map;
	}
	$map = array();
	$ids = tps_sale_ids();
	if ( ! $ids ) {
		return $map;
	}
	$rows = wp_get_object_terms( $ids, 'product_cat', array( 'fields' => 'all_with_object_id' ) );
	$seen = array();
	// Which of them have a picture, in one query rather than one per product.
	global $wpdb;
	$pictured = array_flip( array_map( 'absint', $wpdb->get_col( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_thumbnail_id' AND meta_value > 0 AND post_id IN (" . implode( ',', array_map( 'absint', $ids ) ) . ')' ) ) ); // phpcs:ignore WordPress.DB
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		foreach ( array_merge( array( $row->term_id ), get_ancestors( $row->term_id, 'product_cat' ) ) as $term_id ) {
			if ( isset( $seen[ $term_id ][ $row->object_id ] ) ) {
				continue;
			}
			$seen[ $term_id ][ $row->object_id ] = true;
			if ( ! isset( $map[ $term_id ] ) ) {
				$term = get_term( $term_id, 'product_cat' );
				if ( ! $term instanceof WP_Term ) {
					continue;
				}
				$map[ $term_id ] = array(
					'term'    => $term,
					'count'   => 0,
					'product' => 0,
				);
			}
			++$map[ $term_id ]['count'];
			if ( ! $map[ $term_id ]['product'] && isset( $pictured[ (int) $row->object_id ] ) ) {
				$map[ $term_id ]['product'] = (int) $row->object_id;
			}
		}
	}
	return $map;
}

/**
 * Three promo cards overlapping the slider.
 */
function tps_home_promos() {
	$sale  = tps_sale_by_category();
	$cards = array();
	foreach ( tps_home_menu_categories() as $term ) {
		if ( isset( $sale[ $term->term_id ] ) && $sale[ $term->term_id ]['product'] ) {
			$cards[] = $sale[ $term->term_id ];
		}
	}
	usort( $cards, static function ( $a, $b ) {
		return $b['count'] - $a['count'];
	} );
	$cards = array_slice( $cards, 0, 3 );
	if ( ! $cards ) {
		return;
	}
	?>
	<div class="tps-promos">
		<?php foreach ( $cards as $card ) : ?>
			<?php
			$link  = get_term_link( $card['term'] );
			$ids   = tps_sale_products( $card['term']->term_id, 2 );
			$other   = isset( $ids[1] ) ? wc_get_product( $ids[1] ) : null;
			?>
			<div class="tps-promo tps-rotate">
				<a class="tps-slide tps-promo__frame" href="<?php echo esc_url( add_query_arg( 'giam_gia', '1', $link ) ); ?>">
					<span class="tps-promo__tag"><?php echo esc_html( $card['term']->name ); ?></span>
					<span class="tps-promo__text">Đang giảm giá<strong><?php echo esc_html( $card['count'] ); ?> mẫu</strong></span>
					<?php echo get_the_post_thumbnail( $card['product'], 'woocommerce_thumbnail', array( 'class' => 'tps-promo__img', 'alt' => '', 'loading' => 'eager', 'sizes' => '120px' ) ); // Shown ~112px wide. ?>
				</a>
				<?php if ( $other && (float) $other->get_price() > 0 ) : ?>
					<a class="tps-slide tps-promo__frame" href="<?php echo esc_url( $other->get_permalink() ); ?>" aria-label="<?php echo esc_attr( $other->get_name() ); ?>">
						<span class="tps-promo__tag"><?php echo esc_html( $card['term']->name ); ?></span>
						<span class="tps-promo__text">Giá sốc chỉ<strong class="tps-promo__price"><?php echo wp_kses_post( wc_price( wc_get_price_to_display( $other ) ) ); ?></strong></span>
						<?php echo get_the_post_thumbnail( $other->get_id(), 'woocommerce_thumbnail', array( 'class' => 'tps-promo__img', 'alt' => '', 'loading' => 'eager', 'sizes' => '120px' ) ); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * "Ưu đãi nổi bật" tile strip: sub-categories with the most items on sale.
 */
function tps_home_deals() {
	$tiles = array_filter( tps_sale_by_category(), static function ( $row ) {
		return 0 !== (int) $row['term']->parent;
	} );
	usort( $tiles, static function ( $a, $b ) {
		return $b['count'] - $a['count'];
	} );
	$tiles = array_slice( $tiles, 0, 12 );
	if ( count( $tiles ) < 6 ) {
		return;
	}
	$tiles = array_slice( $tiles, 0, count( $tiles ) >= 12 ? 12 : 6 );
	?>
	<section class="tps-deals">
		<h2 class="tps-deals__title">Ưu đãi nổi bật | Chỉ có tại <?php echo esc_html( tps_shop_name() ); ?></h2>
		<div class="tps-deals__grid">
			<?php foreach ( $tiles as $tile ) : ?>
				<a class="tps-deal" href="<?php echo esc_url( add_query_arg( 'giam_gia', '1', get_term_link( $tile['term'] ) ) ); ?>">
					<?php
					$name = $tile['term']->name;
					// A bare brand ("LG") needs its category to make sense.
					if ( false === strpos( trim( $name ), ' ' ) ) {
						$parent = get_term( $tile['term']->parent, 'product_cat' );
						if ( $parent instanceof WP_Term ) {
							$name .= ' · ' . trim( explode( '-', $parent->name )[0] );
						}
					}
					?>
					<?php if ( $tile['product'] ) : ?>
						<?php // ~75px wide; phones hide some tiles, which lazy loading then skips. ?>
						<?php echo get_the_post_thumbnail( $tile['product'], 'woocommerce_thumbnail', array( 'class' => 'tps-deal__img', 'alt' => '', 'loading' => 'lazy', 'sizes' => '75px' ) ); ?>
					<?php endif; ?>
					<span><?php echo esc_html( $name ); ?></span>
					<strong><?php echo esc_html( $tile['count'] ); ?> mẫu giảm</strong>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php
}

/**
 * The twelve tiles of the category grid, in the order of the reference layout.
 * 'cat' links to a product category; 'group' lists products by the start of
 * their name (tps_groups()) where no category matches. 'product' supplies the
 * picture. Dishwashers and fans are not sold, so water purifiers and cassette
 * air conditioners take those places.
 *
 * @return array[]
 */
function tps_home_icon_items() {
	return array(
		array( 'label' => 'Tivi', 'cat' => 'tivi-am-thanh', 'product' => 3232 ),
		array( 'label' => 'Tủ lạnh', 'group' => 'tu-lanh', 'product' => 2143 ),
		array( 'label' => 'Máy giặt', 'group' => 'may-giat', 'product' => 854 ),
		array( 'label' => 'Điều hòa', 'group' => 'dieu-hoa', 'product' => 3700 ),
		array( 'label' => 'Máy sấy', 'group' => 'may-say', 'product' => 832 ),
		array( 'label' => 'Máy giặt cửa trên', 'group' => 'may-giat-cua-tren', 'product' => 851 ),
		array( 'label' => 'Tủ đông', 'group' => 'tu-dong', 'product' => 1411 ),
		array( 'label' => 'Tủ mát', 'group' => 'tu-mat', 'product' => 1406 ),
		array( 'label' => 'Máy lọc nước', 'cat' => 'may-loc-nuoc', 'product' => 4244 ),
		array( 'label' => 'Bình nóng lạnh', 'cat' => 'binh-nong-lanh', 'product' => 4283 ),
		array( 'label' => 'Máy lọc không khí', 'cat' => 'may-loc-khong-khi', 'product' => 3884 ),
		array( 'label' => 'Điều hòa âm trần', 'cat' => 'dieu-hoa-am-tran-cassette', 'product' => 3435 ),
	);
}

/**
 * Category icon grid.
 */
function tps_home_icons() {
	?>
	<nav class="tps-icons" aria-label="Ngành hàng">
		<?php
		foreach ( tps_home_icon_items() as $item ) {
			if ( isset( $item['cat'] ) ) {
				$term = get_term_by( 'slug', $item['cat'], 'product_cat' );
				$url  = $term instanceof WP_Term ? get_term_link( $term ) : '';
			} else {
				$url = tps_group_ids( $item['group'] ) ? add_query_arg( 'nhom', $item['group'], wc_get_page_permalink( 'shop' ) ) : '';
			}
			if ( ! is_string( $url ) || '' === $url ) {
				continue;
			}
			echo '<a class="tps-icon" href="' . esc_url( $url ) . '">';
			$picture = $item['product'];
			if ( 'publish' !== get_post_status( $picture ) || ! has_post_thumbnail( $picture ) ) {
				// The chosen product is gone: use the newest one of the same tile.
				$found   = get_posts(
					array(
						'post_type'      => 'product',
						'posts_per_page' => 1,
						'fields'         => 'ids',
						'meta_key'       => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery
					) + ( isset( $item['group'] )
						? array( 'post__in' => tps_group_ids( $item['group'] ) )
						: array( 'product_cat' => $item['cat'] ) )
				);
				$picture = $found ? $found[0] : 0;
			}
			if ( $picture ) {
				echo get_the_post_thumbnail( $picture, 'woocommerce_thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) );
			}
			echo '<span>' . esc_html( $item['label'] ) . '</span></a>';
		}
		?>
	</nav>
	<?php
}

/**
 * Products for the hot-deals box. The option "tps_home_hot_pin" lists the
 * products always shown first, in that order. The option "tps_home_hot_ids"
 * holds the pool kept in step with Tiên Phong's "giá sốc" box; like theirs,
 * the rest of the 10 places are filled from it at random on each page load.
 * Both skip products that are not published, in stock and with a picture.
 * Without either: the biggest discounts among wall air conditioners, washing
 * machines and TVs, taken in turn so the rows mix the three (4 + 3 + 3).
 *
 * @return int[]
 */
function tps_home_hot_ids() {
	$showable = static function ( $option ) {
		$ids = array_filter( array_map( 'absint', (array) get_option( $option, array() ) ) );
		if ( $ids ) {
			// Posts, meta and terms of the whole list in a few queries.
			_prime_post_caches( $ids, true, true );
		}
		return array_values(
			array_unique(
				array_filter(
					array_map( 'absint', (array) get_option( $option, array() ) ),
					static function ( $id ) {
						$product = wc_get_product( $id );
						return $product && 'publish' === $product->get_status() && $product->is_in_stock() && has_post_thumbnail( $id );
					}
				)
			)
		);
	};
	// Up to 20 pinned products (Giao diện → Giá sốc trang chủ); with fewer
	// than 10, the pool fills the box up to 10.
	$pinned = array_slice( $showable( 'tps_home_hot_pin' ), 0, 20 );
	$pool   = array_values( array_diff( $showable( 'tps_home_hot_ids' ), $pinned ) );
	if ( $pinned || $pool ) {
		shuffle( $pool );
		return array_merge( $pinned, array_slice( $pool, 0, max( 0, 10 - count( $pinned ) ) ) );
	}

	$sale  = tps_sale_ids();
	$lists = array();
	foreach ( array( 'dieu-hoa-treo-tuong' => 4, 'may-giat-may-say' => 3, 'tivi-am-thanh' => 3 ) as $slug => $count ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term instanceof WP_Term || ! $sale ) {
			continue;
		}
		$found = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'post__in'       => $sale,
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'terms' => $term->term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$off = array();
		foreach ( $found as $id ) {
			$product = wc_get_product( $id );
			if ( ! $product || ! $product->is_in_stock() || ! has_post_thumbnail( $id ) ) {
				continue;
			}
			$regular = (float) $product->get_regular_price();
			$price   = (float) $product->get_sale_price();
			if ( $regular > 0 && $price > 0 && $price < $regular ) {
				$off[ $id ] = ( $regular - $price ) / $regular;
			}
		}
		arsort( $off );
		$lists[] = array_slice( array_keys( $off ), 0, $count );
	}
	$ids = array();
	for ( $i = 0; $i < 4; $i++ ) {
		foreach ( $lists as $list ) {
			if ( isset( $list[ $i ] ) ) {
				$ids[] = $list[ $i ];
			}
		}
	}
	return $ids;
}

/**
 * Gradient box with the hot deals.
 */
function tps_home_hot_sale() {
	$ids = tps_home_hot_ids();
	if ( ! $ids ) {
		return;
	}
	$grid = tps_render_products(
		array(
			'post__in'       => $ids,
			'posts_per_page' => count( $ids ),
			'orderby'        => 'post__in',
		),
		'large-columns-5 medium-columns-3 small-columns-2'
	);
	if ( '' === $grid ) {
		return;
	}
	?>
	<section class="tps-hot" id="tps-sale">
		<h2 class="tps-hot__title">&#9654; Giá sốc đang diễn ra <span>HOT</span></h2>
		<?php echo $grid; // phpcs:ignore WordPress.Security.EscapeOutput -- WooCommerce template output. ?>
	</section>
	<?php
}

/**
 * Top-level product categories in the order of the vertical menu.
 *
 * @return WP_Term[]
 */
function tps_home_menu_categories() {
	$locations = get_nav_menu_locations();
	$terms     = array();

	if ( ! empty( $locations['tp_vertical_menu'] ) ) {
		$items = wp_get_nav_menu_items( $locations['tp_vertical_menu'] );
		foreach ( (array) $items as $item ) {
			if ( (int) $item->menu_item_parent !== 0 || 'product_cat' !== $item->object ) {
				continue;
			}
			$term = get_term( (int) $item->object_id, 'product_cat' );
			if ( $term instanceof WP_Term && $term->count > 0 ) {
				$terms[ $term->term_id ] = $term;
			}
		}
	}

	if ( ! $terms ) {
		$found = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'orderby'    => 'count',
				'order'      => 'DESC',
			)
		);
		foreach ( is_array( $found ) ? $found : array() as $term ) {
			$terms[ $term->term_id ] = $term;
		}
	}

	return array_values( $terms );
}

/**
 * One coloured box per category (title, sub-category links, product rail),
 * with a pair of sub-category banners after every second box.
 */
function tps_home_category_blocks() {
	$index = 0;
	foreach ( tps_home_menu_categories() as $term ) {
		$grid = tps_render_products(
			array(
				'posts_per_page' => 10,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
				'tax_query'      => array(
					array(
						'taxonomy'         => 'product_cat',
						'field'            => 'term_id',
						'terms'            => $term->term_id,
						'include_children' => true,
					),
				),
			),
			'tps-rail__track'
		);
		if ( '' === $grid ) {
			continue;
		}

		$children = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => $term->term_id,
				'hide_empty' => true,
				'number'     => 7,
				'orderby'    => 'count',
				'order'      => 'DESC',
			)
		);
		$children = is_array( $children ) ? $children : array();
		$link     = get_term_link( $term );
		?>
		<section class="tps-block<?php echo $index % 2 ? ' tps-block--navy' : ''; ?>">
			<div class="tps-block__head">
				<h2 class="tps-block__title"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $term->name ); ?></a></h2>
				<ul class="tps-block__chips">
					<?php foreach ( $children as $child ) : ?>
						<li><a href="<?php echo esc_url( get_term_link( $child ) ); ?>"><?php echo esc_html( $child->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
				<a class="tps-block__more" href="<?php echo esc_url( $link ); ?>">(Xem tất cả)</a>
			</div>
			<div class="tps-rail">
				<button type="button" class="tps-rail__nav tps-rail__nav--prev" data-dir="-1" aria-label="Sản phẩm trước">&#8249;</button>
				<?php echo $grid; // phpcs:ignore WordPress.Security.EscapeOutput -- WooCommerce template output. ?>
				<button type="button" class="tps-rail__nav tps-rail__nav--next" data-dir="1" aria-label="Sản phẩm tiếp theo">&#8250;</button>
			</div>
		</section>
		<?php
		if ( 0 === $index % 2 ) {
			tps_home_banner_pair( $children );
		}
		++$index;
	}
}

/**
 * Two banners for the first sub-categories that have a product image.
 *
 * @param WP_Term[] $terms Sub-categories.
 */
function tps_home_banner_pair( $terms ) {
	$banners = array();
	foreach ( $terms as $term ) {
		$sample = get_posts(
			array(
				'post_type'      => 'product',
				'posts_per_page' => 2,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'term_id',
						'terms'    => $term->term_id,
					),
				),
			)
		);
		if ( $sample ) {
			$banners[] = array( $term, $sample );
		}
		if ( 2 === count( $banners ) ) {
			break;
		}
	}
	if ( 2 !== count( $banners ) ) {
		return;
	}
	$sale = tps_sale_by_category();
	echo '<div class="tps-banners">';
	foreach ( $banners as $banner ) {
		list( $term, $sample ) = $banner;
		$count = isset( $sale[ $term->term_id ] ) ? $sale[ $term->term_id ]['count'] : 0;
		echo '<a class="tps-banner" href="' . esc_url( get_term_link( $term ) ) . '"><span class="tps-banner__text"><strong>' . esc_html( $term->name ) . '</strong>';
		echo '<span>' . esc_html( $count ? $count . ' mẫu đang giảm giá' : $term->count . ' mẫu' ) . '</span><em>Xem ngay</em></span><span class="tps-banner__imgs">';
		foreach ( $sample as $id ) {
			echo get_the_post_thumbnail( $id, 'woocommerce_thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) );
		}
		echo '</span></a>';
	}
	echo '</div>';
}

/**
 * Arrow buttons of the product rails.
 */
function tps_home_rail_script() {
	if ( ! is_front_page() ) {
		return;
	}
	echo '<script>document.addEventListener("click",function(e){var b=e.target.closest(".tps-rail__nav");if(!b)return;var t=b.parentNode.querySelector(".tps-rail__track");t.scrollBy({left:b.dataset.dir*t.clientWidth,behavior:"smooth"})})</script>';
}
add_action( 'wp_footer', 'tps_home_rail_script' );

/**
 * Promo cards slide to the next picture every 3 seconds, all together. A card
 * waits while the pointer or keyboard focus is on it, or while it is scrolled
 * out of sight; nothing starts if the visitor asks for less motion.
 *
 * The holiday banner's falling snow, lights and fireworks (~90 animations)
 * pause while the banner is scrolled out of sight (tps-home.css,
 * .tps-hero.is-offscreen), so phones do not keep drawing them under the
 * product lists.
 */
function tps_home_rotate_script() {
	if ( ! is_front_page() ) {
		return;
	}
	?>
	<script>
	(function(){
		var io="IntersectionObserver" in window,hero=document.querySelector(".tps-hero");
		if(io&&hero){new IntersectionObserver(function(e){hero.classList.toggle("is-offscreen",!e[e.length-1].isIntersecting)}).observe(hero)}
		var cards=[];
		document.querySelectorAll(".tps-rotate").forEach(function(box){
			var slides=box.querySelectorAll(":scope > .tps-slide");
			if(slides.length<2)return;
			var card={now:0,hover:false,seen:true,box:box};
			if(io){new IntersectionObserver(function(e){card.seen=e[e.length-1].isIntersecting}).observe(box)}
			var dots=document.createElement("div");dots.className="tps-dots";
			function mark(){
				slides.forEach(function(s,i){s.classList.toggle("is-active",i===card.now);s.inert=i!==card.now});
				Array.prototype.forEach.call(dots.children,function(d,i){d.classList.toggle("is-active",i===card.now)});
			}
			card.go=function(n,dir){
				n=(n+slides.length)%slides.length;
				if(n===card.now)return;
				var out=slides[card.now],next=slides[n];
				next.classList.add("is-jump");
				next.style.transform="translateX("+(dir*104)+"%)";
				next.offsetWidth;
				next.classList.remove("is-jump");
				out.style.transform="translateX("+(-dir*104)+"%)";
				next.style.transform="";
				card.now=n;mark();
			};
			slides.forEach(function(s,i){
				var b=document.createElement("button");b.type="button";b.className="tps-dot";
				b.setAttribute("aria-label","Ảnh "+(i+1));
				b.addEventListener("click",function(){card.go(i,i>card.now?1:-1)});
				dots.appendChild(b);
			});
			box.appendChild(dots);
			box.addEventListener("pointerenter",function(e){if(e.pointerType==="mouse")card.hover=true});
			box.addEventListener("pointerleave",function(){card.hover=false});
			mark();box.classList.add("is-ready");cards.push(card);
		});
		if(!cards.length||window.matchMedia("(prefers-reduced-motion: reduce)").matches)return;
		setInterval(function(){
			if(document.hidden)return;
			cards.forEach(function(c){if(c.seen&&!c.hover&&!c.box.querySelector(":focus-visible"))c.go(c.now+1,1)});
		},3000);
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'tps_home_rotate_script' );

/**
 * Post card used by the news block.
 *
 * @param WP_Post $post Post.
 */
function tps_post_card( $post ) {
	?>
	<article class="tps-post">
		<a class="tps-post__image" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
			<?php echo get_the_post_thumbnail( $post, 'medium', array( 'loading' => 'lazy' ) ); ?>
		</a>
		<h3 class="tps-post__title"><a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a></h3>
	</article>
	<?php
}

/**
 * C6: news grid + "Tin Khuyến Mại" column.
 */
function tps_home_news() {
	$posts = get_posts(
		array(
			'posts_per_page' => 4,
			'no_found_rows'  => true,
		)
	);
	if ( ! $posts ) {
		return;
	}

	$promo = get_posts(
		array(
			'category_name'  => 'tin-khuyen-mai',
			'posts_per_page' => 4,
			'no_found_rows'  => true,
		)
	);
	$promo_term = get_term_by( 'slug', 'tin-khuyen-mai', 'category' );
	?>
	<section class="tps-news<?php echo $promo ? ' has-aside' : ''; ?>">
		<div class="tps-news__main">
			<?php tps_section_title( __( 'Tin tức – Kinh nghiệm hay', 'tienphuc-v2' ), tps_news_url() ); ?>
			<div class="tps-news__grid">
				<?php
				foreach ( $posts as $post ) {
					tps_post_card( $post );
				}
				?>
			</div>
		</div>
		<?php if ( $promo && $promo_term instanceof WP_Term ) : ?>
			<aside class="tps-news__aside">
				<?php tps_section_title( $promo_term->name, (string) get_term_link( $promo_term ), '', 'h3' ); ?>
				<ul class="tps-news__list">
					<?php foreach ( $promo as $post ) : ?>
						<li>
							<a class="tps-news__thumb" href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo get_the_post_thumbnail( $post, 'thumbnail', array( 'loading' => 'lazy' ) ); ?></a>
							<a class="tps-news__link" href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a>
							<time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y', $post ) ); ?></time>
						</li>
					<?php endforeach; ?>
				</ul>
			</aside>
		<?php endif; ?>
	</section>
	<?php
}

/**
 * "Tìm kiếm nhiều": the sub-categories with most products.
 */
function tps_home_keywords() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 30,
		)
	);
	if ( ! is_array( $terms ) ) {
		return;
	}
	$terms = array_slice(
		array_values(
			array_filter(
				$terms,
				static function ( $term ) {
					return 0 !== (int) $term->parent;
				}
			)
		),
		0,
		8
	);
	if ( ! $terms ) {
		return;
	}
	?>
	<nav class="tps-keywords" aria-label="<?php esc_attr_e( 'Tìm kiếm nhiều', 'tienphuc-v2' ); ?>">
		<span class="tps-keywords__label"><?php esc_html_e( 'Tìm kiếm nhiều:', 'tienphuc-v2' ); ?></span>
		<?php foreach ( $terms as $term ) : ?>
			<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
}

/**
 * The home page sections under the hero. Building them takes about 5 seconds
 * on the shop's server (hundreds of product queries), which every visitor
 * after a page-cache clear and every logged-in admin waited for. The HTML is
 * kept for 30 minutes and dropped when products, categories, posts or the
 * website settings change. Only a logged-out visit stores it, so nothing an
 * admin alone sees can reach shoppers.
 */
function tps_home_body() {
	$html = get_transient( 'tps_home_body_v1' );
	if ( is_string( $html ) && '' !== $html ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- built below by the escaped section functions.
		return;
	}
	ob_start();
	tps_home_promos();
	tps_home_deals();
	tps_home_icons();
	tps_home_hot_sale();
	tps_home_category_blocks();
	tps_home_news();
	$html = (string) ob_get_clean();
	if ( '' !== $html && ! is_user_logged_in() ) {
		set_transient( 'tps_home_body_v1', $html, 30 * MINUTE_IN_SECONDS );
	}
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- see above.
}

/**
 * Drop the stored home sections.
 */
function tps_home_body_flush() {
	delete_transient( 'tps_home_body_v1' );
}
foreach ( array( 'update_option_tps_home_hot_pin', 'add_option_tps_home_hot_pin', 'save_post_product', 'save_post_post', 'woocommerce_update_product', 'woocommerce_new_product', 'trashed_post', 'untrashed_post', 'deleted_post', 'created_product_cat', 'edited_product_cat', 'delete_product_cat', 'acf/save_post' ) as $tps_hook ) {
	add_action( $tps_hook, 'tps_home_body_flush' );
}
unset( $tps_hook );
