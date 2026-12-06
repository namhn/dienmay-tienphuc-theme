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
