<?php
/**
 * Homepage sections backed by WooCommerce and existing shortcodes.
 *
 * @package Flatsome_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Featured homepage rows. Slugs point at real product categories.
 *
 * @return array<int, array<string, mixed>>
 */
function tp_home_sections() {
	$sections = array(
		array(
			'key'   => 'air',
			'title' => 'Điều hòa nổi bật',
			'slugs' => array( 'dieu-hoa-treo-tuong', 'dieu-hoa-thuong-mai' ),
		),
		array(
			'key'    => 'washer',
			'title'  => 'Máy giặt nổi bật',
			'slugs'  => array( 'may-giat-may-say' ),
			'filter' => 'washer',
		),
		array(
			'key'   => 'fridge',
			'title' => 'Tủ lạnh nổi bật',
			'slugs' => array( 'tu-lanh-tu-dong' ),
		),
		array(
			'key'    => 'dryer',
			'title'  => 'Máy sấy',
			'slugs'  => array( 'may-giat-may-say' ),
			'filter' => 'dryer',
		),
		array(
			'key'   => 'appliance',
			'title' => 'Đồ gia dụng',
			'slugs' => array( 'do-gia-dung' ),
		),
	);

	return apply_filters( 'tp_home_sections', $sections );
}

/**
 * Whether a product name or slug is a dryer.
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function tp_home_is_dryer( $product ) {
	$name = remove_accents( $product->get_name() );
	$slug = $product->get_slug();

	if ( false !== stripos( $product->get_name(), 'sấy' ) ) {
		return true;
	}

	return false !== stripos( $name, 'may say' ) || false !== strpos( $slug, 'may-say' );
}

/**
 * Load visible in-stock products for one or more category slugs.
 *
 * @param string[] $slugs Category slugs.
 * @param int      $limit Max products.
 * @return WC_Product[]
 */
function tp_home_products_by_categories( $slugs, $limit ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$slugs = array_values( array_filter( (array) $slugs ) );
	if ( empty( $slugs ) ) {
		return array();
	}

	$products = wc_get_products(
		array(
			'status'       => 'publish',
			'limit'        => $limit,
			'category'     => $slugs,
			'stock_status' => 'instock',
			'visibility'   => 'visible',
			'orderby'      => 'popularity',
			'order'        => 'DESC',
		)
	);

	return is_array( $products ) ? $products : array();
}

/**
 * Products currently on sale.
 *
 * @param int $limit Max products.
 * @return WC_Product[]
 */
function tp_home_sale_products( $limit ) {
	if ( ! function_exists( 'wc_get_product_ids_on_sale' ) || ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$ids = array_filter( array_map( 'absint', wc_get_product_ids_on_sale() ) );
	if ( empty( $ids ) ) {
		return array();
	}

	$products = wc_get_products(
		array(
			'status'       => 'publish',
			'limit'        => $limit,
			'include'      => $ids,
			'stock_status' => 'instock',
			'visibility'   => 'visible',
			'orderby'      => 'popularity',
			'order'        => 'DESC',
		)
	);

	return is_array( $products ) ? $products : array();
}

/**
 * First existing category for a list of slugs.
 *
 * @param string[] $slugs Slugs.
 * @return WP_Term|null
 */
function tp_home_primary_term( $slugs ) {
	foreach ( (array) $slugs as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return $term;
		}
	}

	return null;
}

/**
 * Print a product loop with the Flatsome/WooCommerce card template.
 *
 * @param WC_Product[] $products Products.
 * @return bool
 */
function tp_home_render_products( $products ) {
	if ( empty( $products ) || ! function_exists( 'wc_get_template_part' ) ) {
		return false;
	}

	global $post;

	echo '<div class="row row-small large-columns-5 medium-columns-3 small-columns-2 tp-home__products">';

	foreach ( $products as $product ) {
		if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
			continue;
		}

		$post_object = get_post( $product->get_id() );
		if ( ! $post_object ) {
			continue;
		}

		$post = $post_object; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		setup_postdata( $post );
		wc_get_template_part( 'content', 'product' );
	}

	echo '</div>';
	wp_reset_postdata();

	return true;
}

/**
 * Category chips under a section heading.
 *
 * @param string[] $slugs Parent category slugs.
 */
function tp_home_render_chips( $slugs ) {
	$chips = array();

	foreach ( (array) $slugs as $slug ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term || is_wp_error( $term ) ) {
			continue;
		}

		$children = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => $term->term_id,
				'hide_empty' => true,
				'number'     => 8,
			)
		);

		if ( is_wp_error( $children ) ) {
			continue;
		}

		foreach ( $children as $child ) {
			$chips[ $child->term_id ] = $child;
		}
	}

	if ( empty( $chips ) ) {
		return;
	}

	echo '<div class="tp-home__chips">';
	foreach ( $chips as $chip ) {
		$link = get_term_link( $chip );
		if ( is_wp_error( $link ) ) {
			continue;
		}
		echo '<a href="' . esc_url( $link ) . '">' . esc_html( $chip->name ) . '</a>';
	}
	echo '</div>';
}

/**
 * Root product categories that actually contain products.
 */
function tp_home_render_categories() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => 0,
			'hide_empty' => true,
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return;
	}

	$preferred = array(
		'dieu-hoa-treo-tuong',
		'dieu-hoa-thuong-mai',
		'may-giat-may-say',
		'tu-lanh-tu-dong',
		'do-gia-dung',
		'tivi-am-thanh',
	);

	usort(
		$terms,
		static function ( $a, $b ) use ( $preferred ) {
			$ai = array_search( $a->slug, $preferred, true );
			$bi = array_search( $b->slug, $preferred, true );
			$ai = false === $ai ? 99 : $ai;
			$bi = false === $bi ? 99 : $bi;
			if ( $ai === $bi ) {
				return strcasecmp( $a->name, $b->name );
			}
			return $ai - $bi;
		}
	);

	echo '<div class="tp-home__cats">';
	foreach ( $terms as $term ) {
		$link = get_term_link( $term );
		if ( is_wp_error( $link ) ) {
			continue;
		}
		echo '<a class="tp-home__cat" href="' . esc_url( $link ) . '">' . esc_html( $term->name ) . '</a>';
	}
	echo '</div>';
}

/**
 * Brand taxonomy terms, when the taxonomy exists.
 */
function tp_home_render_brands() {
	if ( ! taxonomy_exists( 'brand' ) ) {
		return;
	}

	$brands = get_terms(
		array(
			'taxonomy'   => 'brand',
			'hide_empty' => true,
			'number'     => 12,
			'orderby'    => 'count',
			'order'      => 'DESC',
		)
	);

	if ( is_wp_error( $brands ) || empty( $brands ) ) {
		return;
	}

	echo '<section class="tp-home__section">';
	echo '<div class="tp-home__head"><h2>' . esc_html__( 'Thương hiệu', 'flatsome' ) . '</h2></div>';
	echo '<div class="tp-home__brands">';
	foreach ( $brands as $brand ) {
		$link = get_term_link( $brand );
		if ( is_wp_error( $link ) ) {
			continue;
		}
		echo '<a class="tp-home__brand" href="' . esc_url( $link ) . '">' . esc_html( $brand->name ) . '</a>';
	}
	echo '</div></section>';
}

/**
 * Latest posts from the real posts table.
 */
function tp_home_render_news() {
	$query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 4,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( ! $query->have_posts() ) {
		return;
	}

	$archive = get_term_by( 'slug', 'tin-tuc', 'category' );
	$more    = ( $archive && ! is_wp_error( $archive ) ) ? get_term_link( $archive ) : '';

	echo '<section class="tp-home__section">';
	echo '<div class="tp-home__head"><h2>Tin tức và tư vấn</h2>';
	if ( is_string( $more ) && $more !== '' && ! is_wp_error( $more ) ) {
		echo '<a class="tp-home__more" href="' . esc_url( $more ) . '">Xem tất cả</a>';
	}
	echo '</div><div class="tp-home__news">';

	while ( $query->have_posts() ) {
		$query->the_post();
		echo '<article class="tp-home__story">';
		echo '<a href="' . esc_url( get_permalink() ) . '">';
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'medium_large', array( 'class' => 'tp-home__story-image' ) );
		}
		echo '<h3>' . esc_html( get_the_title() ) . '</h3>';
		echo '</a></article>';
	}

	echo '</div></section>';
	wp_reset_postdata();
}

/**
 * One product section. Renders nothing when the query is empty.
 *
 * @param string       $title    Heading.
 * @param string[]     $slugs    Category slugs.
 * @param WC_Product[] $products Products.
 */
function tp_home_render_section( $title, $slugs, $products ) {
	$term = tp_home_primary_term( $slugs );
	$link = $term ? get_term_link( $term ) : '';

	if ( ( ! is_string( $link ) || $link === '' || is_wp_error( $link ) ) && function_exists( 'wc_get_page_permalink' ) ) {
		$link = wc_get_page_permalink( 'shop' );
	}

	ob_start();
	$has_products = tp_home_render_products( $products );
	$loop         = ob_get_clean();

	if ( ! $has_products ) {
		return;
	}

	echo '<section class="tp-home__section">';
	echo '<div class="tp-home__head"><h2>' . esc_html( $title ) . '</h2>';
	if ( is_string( $link ) && $link !== '' && ! is_wp_error( $link ) ) {
		echo '<a class="tp-home__more" href="' . esc_url( $link ) . '">Xem thêm</a>';
	}
	echo '</div>';
	tp_home_render_chips( $slugs );
	echo $loop; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</section>';
}

/**
 * Home stylesheet.
 */
function tp_enqueue_home() {
	if ( ! is_front_page() ) {
		return;
	}

	$path = get_theme_root() . '/flatsome-child/assets/css/tp-home.css';
	wp_enqueue_style(
		'tp-home',
		get_theme_root_uri() . '/flatsome-child/assets/css/tp-home.css',
		array( 'tp-foundation', 'tp-header' ),
		file_exists( $path ) ? (string) filemtime( $path ) : '1.0.0'
	);
}
add_action( 'wp_enqueue_scripts', 'tp_enqueue_home', 22 );

/**
 * Mark the front page for scoped CSS.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function tp_home_body_class( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'tp-home-page';
	}
	return $classes;
}
add_filter( 'body_class', 'tp_home_body_class' );
