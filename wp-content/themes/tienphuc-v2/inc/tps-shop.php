<?php
/**
 * Category / shop archive (Phase D) and product card extras (C4).
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Replace Flatsome's result count + ordering dropdown with TPS sort buttons.
 */
function tps_shop_setup() {
	remove_action( 'flatsome_category_title_alt', 'woocommerce_result_count', 20 );
	remove_action( 'flatsome_category_title_alt', 'woocommerce_catalog_ordering', 30 );
	add_action( 'woocommerce_before_shop_loop', 'tps_shop_heading', 15 );
	add_action( 'woocommerce_before_shop_loop', 'tps_shop_filters', 20 );
	add_action( 'woocommerce_before_shop_loop', 'tps_sort_buttons', 25 );
}
add_action( 'init', 'tps_shop_setup', 20 );

/**
 * Sort options shown as buttons. Keys are WooCommerce orderby values.
 *
 * @return array<string, string>
 */
function tps_sort_options() {
	return array(
		'popularity' => __( 'Phổ biến nhất', 'tienphuc-v2' ),
		'date'       => __( 'Mới nhất', 'tienphuc-v2' ),
		'price'      => __( 'Giá thấp đến cao', 'tienphuc-v2' ),
		'price-desc' => __( 'Giá cao đến thấp', 'tienphuc-v2' ),
	);
}

/**
 * "Xếp theo" button row.
 */
function tps_sort_buttons() {
	if ( tps_is_list_page() || ! wc_get_loop_prop( 'is_paginated' ) || ! woocommerce_products_will_display() ) {
		return;
	}

	$current = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : apply_filters( 'woocommerce_default_catalog_orderby', get_option( 'woocommerce_default_catalog_orderby', 'menu_order' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$base    = get_pagenum_link( 1, false ); // Unescaped: esc_url runs on output.
	?>
	<div class="tps-sort">
		<span class="tps-sort__label"><?php esc_html_e( 'Xếp theo:', 'tienphuc-v2' ); ?></span>
		<?php foreach ( tps_sort_options() as $key => $label ) : ?>
			<a class="tps-sort__btn<?php echo $current === $key ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'orderby', $key, $base ) ); ?>" rel="nofollow"<?php echo $current === $key ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
		<span class="tps-sort__count"><?php echo esc_html( sprintf( '%d sản phẩm', (int) wc_get_loop_prop( 'total' ) ) ); ?></span>
	</div>
	<?php
}

/**
 * Product title in the loop: TPS shows it bold. Flatsome prints <p class="name">.
 *
 * @param string $classes Space separated classes.
 * @return string
 */
function tps_loop_title_class( $classes ) {
	return trim( $classes . ' tps-card-title' );
}
add_filter( 'woocommerce_product_loop_title_classes', 'tps_loop_title_class' );

/**
 * Brand name above the card title: the assigned brand term, otherwise a
 * known brand name found in the product title.
 */
function tps_loop_brand() {
	static $known = null;
	if ( null === $known ) {
		$known = taxonomy_exists( 'brand' ) ? get_terms( array( 'taxonomy' => 'brand', 'hide_empty' => false, 'fields' => 'names' ) ) : array();
		$known = is_array( $known ) ? $known : array();
	}
	$assigned = taxonomy_exists( 'brand' ) ? get_the_terms( get_the_ID(), 'brand' ) : false;
	$name     = is_array( $assigned ) ? $assigned[0]->name : '';
	if ( '' === $name ) {
		$title = get_the_title();
		foreach ( $known as $brand ) {
			if ( preg_match( '/\b' . preg_quote( $brand, '/' ) . '\b/iu', $title ) ) {
				$name = $brand;
				break;
			}
		}
	}
	if ( tps_is_list_page() ) {
		$index = tps_list_index();
		$names = tps_list_brands();
		$slug  = isset( $index[ get_the_ID() ] ) ? $index[ get_the_ID() ]['hang'] : '';
		if ( '' !== $slug ) {
			echo '<span class="tps-brand">' . tps_list_brand_face( $slug, $names[ $slug ] ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			return;
		}
	}
	echo '<span class="tps-brand">' . esc_html( $name ) . '</span>';
}
add_action( 'woocommerce_before_shop_loop_item_title', 'tps_loop_brand', 20 );

/**
 * Add to cart button under the price.
 */
function tps_loop_cart() {
	echo '<div class="tps-card-actions">';
	woocommerce_template_loop_add_to_cart();
	echo '</div>';
}
add_action( 'woocommerce_after_shop_loop_item_title', 'tps_loop_cart', 40 );

/**
 * Sub-category chips and the existing shop widgets as a panel above the grid.
 */
function tps_shop_filters() {
	if ( ! wc_get_loop_prop( 'is_paginated' ) ) {
		return;
	}
	if ( tps_is_list_page() ) {
		tps_list_filters();
		return;
	}
	$term     = is_product_category() ? get_queried_object() : null;
	$children = array();
	if ( $term instanceof WP_Term ) {
		$args     = array(
			'taxonomy'   => 'product_cat',
			'parent'     => $term->term_id,
			'hide_empty' => true,
			'orderby'    => 'count',
			'order'      => 'DESC',
		);
		$children = get_terms( $args );
		if ( ( ! is_array( $children ) || ! $children ) && $term->parent ) {
			$args['parent'] = $term->parent;
			$children       = get_terms( $args );
		}
	}
	if ( is_array( $children ) && $children ) {
		echo '<nav class="tps-subcats" aria-label="Chọn nhanh">';
		foreach ( $children as $child ) {
			printf(
				'<a class="%s" href="%s">%s</a>',
				$child->term_id === $term->term_id ? 'is-active' : '',
				esc_url( get_term_link( $child ) ),
				esc_html( $child->name )
			);
		}
		echo '</nav>';
	}
	if ( is_active_sidebar( 'shop-sidebar' ) ) {
		$filtering = isset( $_GET['swoof'] ) || isset( $_GET['min_price'] ) || isset( $_GET['max_price'] ); // phpcs:ignore WordPress.Security.NonceVerification
		echo '<details class="tps-filters"' . ( $filtering ? ' open' : '' ) . '><summary>Bộ lọc sản phẩm</summary><div class="tps-filters__body">';
		dynamic_sidebar( 'shop-sidebar' );
		echo '</div></details>';
	}
}

/**
 * Vietnamese button labels (the install has no WooCommerce translation).
 *
 * @param string     $text    Label.
 * @param WC_Product $product Product.
 * @return string
 */
function tps_cart_text( $text, $product ) {
	if ( $product && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		return 'Thêm vào giỏ hàng';
	}
	return 'Xem chi tiết';
}
add_filter( 'woocommerce_product_add_to_cart_text', 'tps_cart_text', 10, 2 );
add_filter(
	'woocommerce_product_single_add_to_cart_text',
	static function () {
		return 'Thêm vào giỏ hàng';
	}
);

/**
 * Page heading of the shop, category and search listings.
 */
function tps_shop_heading() {
	if ( tps_is_list_page() || ! wc_get_loop_prop( 'is_paginated' ) ) {
		return;
	}
	$title = wp_strip_all_tags( woocommerce_page_title( false ) );
	// The WOOF filter turns the query into a generic shop page; keep the category name.
	$slug = isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$term = $slug ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
	if ( $term instanceof WP_Term ) {
		$title = $term->name;
	}
	echo '<h1 class="tps-shop-title">' . esc_html( $title ) . '</h1>';
}

/**
 * Products without a real price show "Liên hệ" and cannot be ordered for 0đ.
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function tps_has_no_price( $product ) {
	return ! $product->is_type( array( 'variable', 'grouped', 'external' ) ) && (float) $product->get_price() <= 0;
}
add_filter(
	'woocommerce_get_price_html',
	static function ( $html, $product ) {
		return ! is_admin() && tps_has_no_price( $product ) ? '<span class="amount">Liên hệ</span>' : $html;
	},
	10,
	2
);
add_filter(
	'woocommerce_empty_price_html',
	static function () {
		return '<span class="amount">Liên hệ</span>';
	}
);
add_filter(
	'woocommerce_is_purchasable',
	static function ( $purchasable, $product ) {
		return tps_has_no_price( $product ) ? false : $purchasable;
	},
	10,
	2
);

/**
 * Show only the selling price: the crossed-out original price is not printed.
 * Product data is untouched.
 */
add_filter(
	'woocommerce_format_sale_price',
	static function ( $html, $regular_price, $sale_price ) {
		if ( is_admin() && ! wp_doing_ajax() ) {
			return $html;
		}
		return '<ins>' . ( is_numeric( $sale_price ) ? wc_price( $sale_price ) : $sale_price ) . '</ins>';
	},
	20,
	3
);

/**
 * "?giam_gia=1" (home deal tiles): list only the discounted products, so the
 * page matches the number shown on the tile.
 *
 * @param WP_Query $query Main product query.
 */
function tps_sale_only_query( $query ) {
	if ( empty( $_GET['giam_gia'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$ids   = tps_sale_ids();
	$other = (array) $query->get( 'post__in' );
	if ( $other ) {
		$ids = array_intersect( $other, $ids );
	}
	$query->set( 'post__in', $ids ? array_values( $ids ) : array( 0 ) );
}
add_action( 'woocommerce_product_query', 'tps_sale_only_query', 20 );

/**
 * Tell the visitor the list is filtered and offer the full category.
 */
function tps_sale_only_note() {
	if ( empty( $_GET['giam_gia'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$term = get_queried_object();
	$url  = $term instanceof WP_Term ? get_term_link( $term ) : wc_get_page_permalink( 'shop' );
	echo '<p class="tps-salenote">Đang xem sản phẩm giảm giá. <a href="' . esc_url( $url ) . '">Xem tất cả sản phẩm</a></p>';
}
add_action( 'woocommerce_before_shop_loop', 'tps_sale_only_note', 5 );

/**
 * Product groups that have no category of their own: label and the start of the
 * product name (SQL LIKE).
 *
 * @return array<string, array{0: string, 1: string}>
 */
function tps_groups() {
	return array(
		'tu-lanh'           => array( 'Tủ lạnh', 'Tủ lạnh%' ),
		'may-giat'          => array( 'Máy giặt', 'Máy giặt%' ),
		'dieu-hoa'          => array( 'Điều hòa', 'Điều hòa%' ),
		'may-say'           => array( 'Máy sấy', 'Máy sấy%' ),
		'may-giat-cua-tren' => array( 'Máy giặt cửa trên', 'Máy giặt%Lồng Đứng%' ),
		'tu-dong'           => array( 'Tủ đông', 'Tủ đông%' ),
		'tu-mat'            => array( 'Tủ mát', 'Tủ mát%' ),
	);
}

/**
 * Published products of a group.
 *
 * @param string $key Group key.
 * @return int[]
 */
function tps_group_ids( $key ) {
	global $wpdb;
	static $cache = array();
	$groups = tps_groups();
	if ( ! isset( $groups[ $key ] ) ) {
		return array();
	}
	// Air conditioners have categories of their own, which are more reliable than names.
	if ( 'dieu-hoa' === $key ) {
		return tps_ac_ids();
	}
	if ( ! isset( $cache[ $key ] ) ) {
		$cache[ $key ] = array_map(
			'intval',
			$wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$wpdb->prepare(
					"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'product' AND post_status = 'publish' AND post_title LIKE %s",
					$groups[ $key ][1]
				)
			)
		);
	}
	return $cache[ $key ];
}

/**
 * Group named in "?nhom=", if valid.
 *
 * @return string
 */
function tps_current_group() {
	$key = isset( $_GET['nhom'] ) ? sanitize_key( wp_unslash( $_GET['nhom'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return isset( tps_groups()[ $key ] ) ? $key : '';
}

/**
 * Limit the shop list to the group.
 *
 * @param WP_Query $query Main product query.
 */
function tps_group_query( $query ) {
	$key = tps_current_group();
	if ( ! $key ) {
		return;
	}
	$ids   = tps_group_ids( $key );
	$other = (array) $query->get( 'post__in' );
	if ( $other ) {
		$ids = array_intersect( $other, $ids );
	}
	$query->set( 'post__in', $ids ? array_values( $ids ) : array( 0 ) );
}
add_action( 'woocommerce_product_query', 'tps_group_query', 15 );

/**
 * Heading of a group page.
 *
 * @param string $title Page title.
 * @return string
 */
function tps_group_title( $title ) {
	$key = tps_current_group();
	return $key ? tps_groups()[ $key ][0] : $title;
}
add_filter( 'woocommerce_page_title', 'tps_group_title' );

/**
 * Price list widget: the third band filters 7 - 12 triệu but its stored label
 * says 10 - 12. Only the printed label changes.
 */
add_filter(
	'option_widget_devvn_woocommerce_price_list_filter',
	static function ( $widgets ) {
		if ( is_admin() || ! is_array( $widgets ) ) {
			return $widgets;
		}
		foreach ( $widgets as &$widget ) {
			if ( empty( $widget['price_list'] ) || ! is_array( $widget['price_list'] ) ) {
				continue;
			}
			foreach ( $widget['price_list'] as &$band ) {
				if ( isset( $band['min'], $band['label'] ) && '7000001' === (string) $band['min'] && false !== strpos( $band['label'], '10 triệu - 12' ) ) {
					$band['label'] = '7 triệu - 12 triệu';
				}
			}
			unset( $band );
		}
		return $widgets;
	}
);

/**
 * Brand and category counts of the filter panel follow the current category
 * instead of the whole shop. A single product page has no list to follow, and
 * recounting there costs ~2,000 queries, so it shows the plain totals.
 */
add_filter(
	'option_woof_show_count_dynamic',
	static function ( $value ) {
		if ( is_admin() ) {
			return $value;
		}
		return function_exists( 'is_product' ) && is_product() ? '0' : '1';
	}
);

/**
 * Words of the product search on this page, or '' when there is none: "s" on
 * the search page, "woof_text" on the pages its WOOF filter links lead to (WOOF
 * drops "s" from them).
 *
 * @return string
 */
function tps_product_search_text() {
	if ( is_admin() ) {
		return '';
	}
	$text = trim( (string) get_query_var( 's' ) );
	if ( '' === $text && isset( $_GET['woof_text'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$text = trim( sanitize_text_field( wp_unslash( $_GET['woof_text'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	return $text;
}

/**
 * Published products the search finds with the plain WordPress search (title,
 * excerpt, content), looked up once per request (~0.2 s).
 *
 * @return int[]
 */
function tps_search_result_ids() {
	static $cache = array();
	$text = tps_product_search_text();
	if ( '' === $text ) {
		return array();
	}
	if ( isset( $cache[ $text ] ) ) {
		return $cache[ $text ];
	}
	// Popular words are searched again and again, and search pages are not
	// page-cached: keep the ids for an hour. Saving a product starts over.
	$key    = 'tps_search_' . md5( get_option( 'tps_search_generation', '0' ) . '|' . mb_strtolower( $text ) );
	$stored = get_transient( $key );
	if ( is_array( $stored ) ) {
		$cache[ $text ] = $stored;
	} else {
		$cache[ $text ] = array_map(
			'intval',
			get_posts(
				array(
					'post_type'        => 'product',
					'post_status'      => 'publish',
					's'                => $text,
					'fields'           => 'ids',
					'posts_per_page'   => -1,
					'no_found_rows'    => true,
					'orderby'          => 'none',
					'suppress_filters' => true,
					'tps_search_ids'   => true,
				)
			)
		);
		// Only words that find something, so junk searches fill no rows.
		if ( $cache[ $text ] && mb_strlen( $text ) <= 60 ) {
			set_transient( $key, $cache[ $text ], HOUR_IN_SECONDS );
		}
	}
	return $cache[ $text ];
}

/**
 * Forget stored search results when a product is added, changed or removed.
 *
 * @param int $post_id Post id.
 */
function tps_search_cache_flush( $post_id ) {
	static $done = false;
	if ( ! $done && 'product' === get_post_type( $post_id ) ) {
		$done = true;
		update_option( 'tps_search_generation', (string) microtime( true ) );
	}
}
foreach ( array( 'save_post_product', 'woocommerce_update_product', 'trashed_post', 'untrashed_post', 'before_delete_post' ) as $tps_hook ) {
	add_action( $tps_hook, 'tps_search_cache_flush' );
}
unset( $tps_hook );

// Stored copies of whole search pages (see the file).
require_once __DIR__ . '/tps-search-cache.php';

// The price widget reads its min/max from the search results (see the file).
add_action(
	'widgets_init',
	static function () {
		if ( class_exists( 'DevVN_Widget_Price_List_Filter' ) ) {
			require_once __DIR__ . '/tps-price-widget.php';
			unregister_widget( 'DevVN_Widget_Price_List_Filter' );
			register_widget( 'Tps_Widget_Price_List_Filter' );
		}
	},
	20
);

/**
 * Limit a query to the search results (and to its own id list, if any).
 *
 * @param WP_Query $query Query.
 */
function tps_limit_to_search_results( $query ) {
	$ids   = tps_search_result_ids();
	$other = (array) $query->get( 'post__in' );
	if ( $other ) {
		$ids = array_intersect( $other, $ids );
	}
	$query->set( 'post__in', $ids ? array_values( $ids ) : array( 0 ) );
}

/*
 * Search pages took 12-15 s (?s=daikin&post_type=product: 161 products):
 * - WOOF's text search extension (by_text) copies "s" into "woof_text" and
 *   searches the shop again joined with every product's meta (for SKUs): 4.7 s
 *   for the same 161 products the WordPress search finds in 0.2 s. The list
 *   still had to match the WordPress search too, so it added nothing there.
 * - WOOF drew the whole category tree (~700 terms) twice, in the filter panel
 *   and in its own hidden "automatic" form, with one count query per term.
 * - The price list widget counted every band over the whole shop by loading
 *   all the products in it (~1.3 s).
 * On a search the list, WOOF's counts and the price bands use the WordPress
 * search results instead (WOOF's counts within the filters already picked, as
 * before), counted with a few queries; the hidden form is not drawn and the
 * panel keeps only the terms that hold a result. "woof_text" stays in WOOF's
 * data: its filter links carry the words with it.
 */

/**
 * WOOF's text search extension, when loaded.
 *
 * @return object|null
 */
function tps_woof_text_ext() {
	if ( ! class_exists( 'WOOF_EXT' ) || empty( WOOF_EXT::$includes['html_type_objects']['by_text'] ) ) {
		return null;
	}
	return WOOF_EXT::$includes['html_type_objects']['by_text'];
}

/**
 * The search list: the results looked up above, so the shop is scanned once,
 * and WOOF's own search is not run for the list or its counts.
 *
 * @param WP_Query $query Main product query.
 */
function tps_search_query( $query ) {
	if ( '' === tps_product_search_text() ) {
		return;
	}
	$ext = tps_woof_text_ext();
	if ( $ext ) {
		remove_action( 'woocommerce_product_query', array( $ext, 'woo_product_query' ), 9999 );
		remove_filter( 'woof_dynamic_count_attr', array( $ext, 'woof_dynamic_count_attr' ), 9999 );
	}
	tps_limit_to_search_results( $query );
}
add_action( 'woocommerce_product_query', 'tps_search_query', 30 );

/**
 * A count query with "tps_count" set (and fields "ids") returns that many
 * placeholder ids without reaching the database: the counts below are worked
 * out in advance. Such queries are not cached.
 *
 * @param array|null $posts Posts, or null to run the query.
 * @param WP_Query   $query Query.
 * @return array|null
 */
function tps_counted_posts( $posts, $query ) {
	if ( null === $posts && isset( $query->query_vars['tps_count'] ) && 'ids' === $query->get( 'fields' ) ) {
		$count = (int) $query->query_vars['tps_count'];
		return $count > 0 ? array_fill( 0, $count, 0 ) : array();
	}
	return $posts;
}
add_filter( 'posts_pre_query', 'tps_counted_posts', 10, 2 );

/**
 * Products counted per term of a taxonomy. A product counts for its terms and
 * all their parents, as a query with include_children does.
 *
 * @param int[]  $ids      Product ids.
 * @param string $taxonomy Taxonomy.
 * @return array<int, int> Term id => number of products.
 */
function tps_term_counts( $ids, $taxonomy ) {
	global $wpdb;
	$sets  = array();
	$chain = array();
	foreach ( array_chunk( array_map( 'intval', (array) $ids ), 2000 ) as $chunk ) {
		$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->prepare(
				"SELECT tr.object_id, tt.term_id FROM {$wpdb->term_relationships} AS tr INNER JOIN {$wpdb->term_taxonomy} AS tt ON tt.term_taxonomy_id = tr.term_taxonomy_id WHERE tt.taxonomy = %s AND tr.object_id IN (" . implode( ',', $chunk ) . ')', // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$taxonomy
			)
		);
		foreach ( (array) $rows as $row ) {
			$term_id = (int) $row->term_id;
			if ( ! isset( $chain[ $term_id ] ) ) {
				$chain[ $term_id ] = array_merge( array( $term_id ), array_map( 'intval', get_ancestors( $term_id, $taxonomy, 'taxonomy' ) ) );
			}
			foreach ( $chain[ $term_id ] as $id ) {
				$sets[ $id ][ (int) $row->object_id ] = true;
			}
		}
	}
	return array_map( 'count', $sets );
}

/**
 * WOOF's count for one term, with one query per taxonomy instead of one per
 * term. WOOF counts a term with its usual query plus a clause for that term
 * (and its children); the products of the query without that clause are the
 * same for every term of the taxonomy, so they are looked up once and counted
 * per term. Null when the query has another shape: WOOF then counts it.
 *
 * @param array $args WOOF count query arguments.
 * @return int|null
 */
function tps_woof_term_count( $args ) {
	static $counts = array();
	$term = class_exists( 'WOOF_REQUEST' ) ? WOOF_REQUEST::get( 'woof_current_recount' ) : null;
	if ( ! is_array( $term ) || empty( $term['taxonomy'] ) || ! isset( $term['slug'], $term['term_id'] ) || empty( $args['tax_query'] ) || ! is_array( $args['tax_query'] ) ) {
		return null;
	}
	$rest  = array();
	$found = 0;
	foreach ( $args['tax_query'] as $key => $clause ) {
		if ( ! is_array( $clause ) || ! isset( $clause['taxonomy'] ) || $clause['taxonomy'] !== $term['taxonomy'] ) {
			$rest[ $key ] = $clause;
			continue;
		}
		$own = isset( $clause['terms'], $clause['field'] ) && 'slug' === $clause['field']
			&& array( (string) $term['slug'] ) === array_map( 'strval', array_values( (array) $clause['terms'] ) )
			&& ( ! isset( $clause['operator'] ) || 'IN' === strtoupper( (string) $clause['operator'] ) )
			&& ! empty( $clause['include_children'] );
		if ( ! $own ) {
			return null;
		}
		++$found;
	}
	if ( 1 !== $found ) {
		return null;
	}
	if ( array( 'relation' ) === array_keys( $rest ) ) {
		$rest = array();
	}
	$base              = $args;
	$base['tax_query'] = $rest; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
	$key               = $term['taxonomy'] . '|' . md5( (string) wp_json_encode( $base ) );
	if ( ! isset( $counts[ $key ] ) ) {
		$query          = new WP_Query( $base );
		$counts[ $key ] = tps_term_counts( $query->posts, $term['taxonomy'] );
	}
	$term_id = (int) $term['term_id'];
	return isset( $counts[ $key ][ $term_id ] ) ? $counts[ $key ][ $term_id ] : 0;
}

/**
 * Search results that also pass the filters already picked, looked up once.
 * WOOF's text search counted within these, so another term of a picked
 * taxonomy counts 0 and tps-shop.css hides it; the panel keeps that behaviour.
 *
 * @return int[]
 */
function tps_search_filtered_ids() {
	static $ids = null;
	if ( null !== $ids ) {
		return $ids;
	}
	$ids = tps_search_result_ids();
	if ( ! $ids || ! function_exists( 'woof' ) ) {
		return $ids;
	}
	$woof      = woof();
	$filtering = $woof->is_isset_in_request_data( $woof->get_swoof_search_slug() ) && count( (array) $woof->get_request_data() ) > 1;
	$query     = new WP_Query(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'post__in'       => $ids,
			'tax_query'      => $woof->product_visibility_not_in( $woof->get_tax_query( '' ), $woof->generate_visibility_keys( $filtering ) ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			'meta_query'     => $woof->get_meta_query(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'fields'         => 'ids',
			'posts_per_page' => -1,
			'no_found_rows'  => true,
			'orderby'        => 'none',
			'tps_search_ids' => true,
		)
	);
	$ids = array_map( 'intval', $query->posts );
	return $ids;
}

/**
 * WOOF's term counts, worked out per taxonomy (one query per taxonomy instead
 * of one per term: /shop/ drew ~700 categories). On a search they count
 * within the search results that pass the filters already picked.
 *
 * @param array  $args        Count query arguments.
 * @param string $custom_type Count type of WOOF extensions ('' for terms).
 * @return array
 */
function tps_search_woof_count( $args, $custom_type = '' ) {
	if ( '' !== tps_product_search_text() ) {
		$ids = tps_search_filtered_ids();
		if ( ! empty( $args['post__in'] ) ) {
			$ids = array_intersect( (array) $args['post__in'], $ids );
		}
		$args['post__in'] = $ids ? array_values( $ids ) : array( 0 );
	}
	$count = '' === (string) $custom_type ? tps_woof_term_count( $args ) : null;
	if ( null !== $count ) {
		$args['tax_query']     = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
		$args['meta_query']    = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
		$args['tps_count']     = $count;
		$args['cache_results'] = false;
	}
	return $args;
}
add_filter( 'woof_dynamic_count_attr', 'tps_search_woof_count', 40, 2 );

/**
 * No hidden WOOF form above the list. Its toggle is hidden in tps-shop.css
 * (the "Bộ lọc sản phẩm" panel shows the filter), so nobody could open it,
 * yet it drew the category tree with its counts again: ~680 KB and ~0.5 s on
 * /shop/ and the /shop/?nhom= pages. The setting itself is unchanged.
 */
add_filter(
	'option_woof_set_automatically',
	static function ( $value ) {
		return is_admin() ? $value : '0';
	}
);

/**
 * WOOF dressed its choices with iCheck, which rebuilds every radio button and
 * checkbox one by one when the page starts: on /shop/ (714 categories) that
 * froze the page ~0.7 s on a laptop and several seconds on a phone. Plain
 * inputs (sized and coloured in tps-shop.css) filter the same way. WOOF reads
 * its settings before the theme loads, so the value is changed on the loaded
 * object; the setting in the admin is unchanged.
 */
function tps_woof_plain_inputs() {
	if ( isset( $GLOBALS['WOOF'] ) && is_object( $GLOBALS['WOOF'] ) && is_array( $GLOBALS['WOOF']->settings ) ) {
		$GLOBALS['WOOF']->settings['icheck_skin'] = 'none';
	}
}
add_action( 'wp', 'tps_woof_plain_inputs' );

/**
 * A product page has no filter button, yet Flatsome's product layout draws
 * the shop sidebar (price list and WOOF with every category, ~680 KB and 714
 * images) in a hidden box when the product sidebar is empty. Leave it empty
 * there. Widgets in the admin are unchanged.
 *
 * @param array $sidebars Sidebar id => widget ids.
 * @return array
 */
function tps_no_hidden_product_sidebar( $sidebars ) {
	if ( ! is_admin() && isset( $sidebars['shop-sidebar'] ) && did_action( 'wp' ) && function_exists( 'is_product' ) && is_product() ) {
		$sidebars['shop-sidebar'] = array();
	}
	return $sidebars;
}
add_filter( 'sidebars_widgets', 'tps_no_hidden_product_sidebar' );

/**
 * Terms of a taxonomy that hold one of the products, with their parents.
 *
 * @param int[]  $ids      Product ids.
 * @param string $taxonomy Taxonomy.
 * @return array<int, bool>|null Term id => true; null when the terms cannot be read.
 */
function tps_search_term_ids( $ids, $taxonomy ) {
	$keep = array();
	if ( ! $ids ) {
		return $keep;
	}
	$found = wp_get_object_terms(
		$ids,
		$taxonomy,
		array(
			'fields'                 => 'ids',
			'update_term_meta_cache' => false,
		)
	);
	if ( is_wp_error( $found ) ) {
		return null;
	}
	foreach ( $found as $term_id ) {
		$keep[ (int) $term_id ] = true;
		foreach ( get_ancestors( (int) $term_id, $taxonomy, 'taxonomy' ) as $parent ) {
			$keep[ (int) $parent ] = true;
		}
	}
	return $keep;
}

/**
 * Branches of a WOOF term tree whose term ids are kept.
 *
 * @param array            $terms WOOF terms: term id => term with 'childs'.
 * @param array<int, bool> $keep  Term ids to keep.
 * @return array
 */
function tps_woof_prune_terms( $terms, $keep ) {
	$out = array();
	foreach ( (array) $terms as $key => $term ) {
		if ( ! is_array( $term ) || ! isset( $term['term_id'], $keep[ (int) $term['term_id'] ] ) ) {
			continue;
		}
		if ( ! empty( $term['childs'] ) ) {
			$term['childs'] = tps_woof_prune_terms( $term['childs'], $keep );
		}
		$out[ $key ] = $term;
	}
	return $out;
}

/**
 * On a search the WOOF panel keeps only the terms that hold a result passing
 * the filters picked, and the selected ones. The others counted 0 and were
 * drawn disabled, which tps-shop.css hides, so the panel looks the same while
 * WOOF goes through far fewer terms. A taxonomy left with no term is not
 * shown, nor the price slider block, which is switched off but still looked up
 * the price range.
 *
 * @param array $args Arguments of views/woof.php.
 * @return array
 */
function tps_search_woof_args( $args ) {
	if ( '' === tps_product_search_text() || ! function_exists( 'woof' ) ) {
		return $args;
	}
	$args['tax_exclude'] = isset( $args['tax_exclude'] ) ? (array) $args['tax_exclude'] : array();
	if ( empty( $args['price_filter'] ) ) {
		$args['tax_exclude'][] = 'by_price';
	}
	if ( empty( $args['taxonomies'] ) || ! is_array( $args['taxonomies'] ) ) {
		return $args;
	}
	$ids     = tps_search_filtered_ids();
	$request = (array) woof()->get_request_data();
	foreach ( $args['taxonomies'] as $taxonomy => $terms ) {
		$keep = tps_search_term_ids( $ids, $taxonomy );
		if ( null === $keep ) {
			continue;
		}
		$key = woof()->check_slug( $taxonomy );
		if ( ! empty( $request[ $key ] ) ) {
			foreach ( explode( ',', (string) $request[ $key ] ) as $slug ) {
				$term = get_term_by( 'slug', urldecode( $slug ), $taxonomy );
				if ( $term instanceof WP_Term ) {
					$keep[ $term->term_id ] = true;
					foreach ( get_ancestors( $term->term_id, $taxonomy, 'taxonomy' ) as $parent ) {
						$keep[ (int) $parent ] = true;
					}
				}
			}
		}
		$args['taxonomies'][ $taxonomy ] = tps_woof_prune_terms( $terms, $keep );
		if ( ! $args['taxonomies'][ $taxonomy ] ) {
			$args['tax_exclude'][] = $taxonomy;
		}
	}
	return $args;
}
add_filter( 'woof_filter_shortcode_args', 'tps_search_woof_args' );

/**
 * Whether the price list widget (DevVN) is being drawn.
 *
 * @param bool|null $set New state; null to read.
 * @return bool
 */
function tps_price_widget_drawing( $set = null ) {
	static $drawing = false;
	if ( null !== $set ) {
		$drawing = (bool) $set;
	}
	return $drawing;
}
add_action(
	'dynamic_sidebar',
	static function ( $widget ) {
		tps_price_widget_drawing( isset( $widget['id'] ) && 0 === strpos( (string) $widget['id'], 'devvn_woocommerce_price_list_filter' ) );
	}
);
add_action(
	'dynamic_sidebar_after',
	static function () {
		tps_price_widget_drawing( false );
	}
);

/**
 * The price list builds its links on the shop address and keeps only "s",
 * "post_type", the price and WooCommerce's own filters. On a search narrowed
 * in the WOOF panel ("swoof", "woof_text" and the terms picked) a band
 * dropped the words and the terms, and listed that price range for the whole
 * shop. While the widget draws, the shop address carries them.
 *
 * @param string $link      Archive address.
 * @param string $post_type Post type.
 * @return string
 */
function tps_price_list_keep_filters( $link, $post_type ) {
	if ( 'product' !== $post_type || ! tps_price_widget_drawing() || ! function_exists( 'woof' ) ) {
		return $link;
	}
	$args = array();
	foreach ( array_merge( array( woof()->get_swoof_search_slug(), 'woof_text' ), get_object_taxonomies( 'product' ) ) as $key ) {
		if ( isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) && '' !== $_GET[ $key ] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$args[ $key ] = rawurlencode( sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}
	}
	return $args ? add_query_arg( $args, $link ) : $link;
}
add_filter( 'post_type_archive_link', 'tps_price_list_keep_filters', 10, 2 );

/**
 * Prices ("_price", as whole numbers like a NUMERIC meta query) of products.
 *
 * @param int[] $ids Product ids.
 * @return array<int, int[]> Product id => its prices.
 */
function tps_product_prices( $ids ) {
	global $wpdb;
	static $all = null;
	$ids    = array_map( 'intval', (array) $ids );
	$prices = array();
	if ( count( $ids ) > 1000 ) {
		// Most of the shop: one pass over all prices beats long id lists.
		if ( null === $all ) {
			$all = array();
			foreach ( (array) $wpdb->get_results( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_price'" ) as $row ) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$all[ (int) $row->post_id ][] = (int) $row->meta_value;
			}
		}
		return array_intersect_key( $all, array_flip( $ids ) );
	}
	foreach ( array_chunk( $ids, 2000 ) as $chunk ) {
		$rows = $wpdb->get_results( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_price' AND post_id IN (" . implode( ',', $chunk ) . ')' ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		foreach ( (array) $rows as $row ) {
			$prices[ (int) $row->post_id ][] = (int) $row->meta_value;
		}
	}
	return $prices;
}

/**
 * Count of one price band of the price list widget, from the prices of the
 * products its query finds without the band (looked up once). Null when the
 * query has another shape: it then runs as usual.
 *
 * @param WP_Query $query Count query of a price band.
 * @return int|null
 */
function tps_price_band_count( $query ) {
	static $prices = array();
	$meta = $query->get( 'meta_query' );
	if ( ! is_array( $meta ) || array( 0 ) !== array_keys( $meta ) || ! is_array( $meta[0] ) || ! isset( $meta[0]['key'], $meta[0]['value'], $meta[0]['compare'] ) || '_price' !== $meta[0]['key'] || ( isset( $meta[0]['type'] ) && 'NUMERIC' !== strtoupper( (string) $meta[0]['type'] ) ) ) {
		return null;
	}
	$compare = strtoupper( (string) $meta[0]['compare'] );
	$value   = $meta[0]['value'];
	if ( 'BETWEEN' === $compare ) {
		if ( ! is_array( $value ) || 2 !== count( $value ) ) {
			return null;
		}
		$value = array_map( 'intval', array_values( $value ) );
	} elseif ( '<=' === $compare || '>=' === $compare ) {
		$value = (int) $value;
	} else {
		return null;
	}
	$base                   = $query->query_vars;
	$base['meta_query']     = array(); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
	$base['tps_price_base'] = true;
	$key                    = md5( (string) wp_json_encode( $base ) );
	if ( ! isset( $prices[ $key ] ) ) {
		$found          = new WP_Query( $base );
		$prices[ $key ] = tps_product_prices( $found->posts );
	}
	$count = 0;
	foreach ( $prices[ $key ] as $list ) {
		foreach ( $list as $price ) {
			if ( ( '<=' === $compare && $price <= $value ) || ( '>=' === $compare && $price >= $value ) || ( 'BETWEEN' === $compare && $price >= $value[0] && $price <= $value[1] ) ) {
				++$count;
				break;
			}
		}
	}
	return $count;
}

/**
 * Price band counts of the price list widget, on every page: the widget asks
 * for every matching product with all its data, once per band (1.5 s and
 * ~200 MB on /shop/), only to count them. On a search the bands count the
 * search results; their links already keep the search words.
 *
 * @param WP_Query $query Count query of a price band.
 */
function tps_price_list_counts( $query ) {
	if ( ! tps_price_widget_drawing() || $query->is_main_query() || $query->get( 'tps_search_ids' ) || $query->get( 'tps_price_base' ) ) {
		return;
	}
	if ( '' !== tps_product_search_text() ) {
		tps_limit_to_search_results( $query );
	}
	$query->set( 'fields', 'ids' );
	$count = tps_price_band_count( $query );
	if ( null !== $count ) {
		$query->set( 'tps_count', $count );
		$query->set( 'cache_results', false );
	}
}
add_action( 'pre_get_posts', 'tps_price_list_counts' );

/**
 * Suggestions under the search box: Flatsome asks for up to 100 products and
 * 100 articles, and its box drew every one with its picture, so typing
 * "tu lanh lg" on a phone fetched ~100 thumbnails (~390 KB) for a box that
 * shows about 8. 12 products and 3 articles are plenty; Enter still opens
 * the full results page.
 *
 * @param WP_Query $query Query.
 */
function tps_live_search_limit( $query ) {
	if ( ! wp_doing_ajax() || ! isset( $_REQUEST['action'] ) || 'flatsome_ajax_search_products' !== $_REQUEST['action'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only search.
		return;
	}
	$query->set( 'posts_per_page', in_array( 'product', (array) $query->get( 'post_type' ), true ) ? 12 : 3 );
}
add_action( 'pre_get_posts', 'tps_live_search_limit' );
