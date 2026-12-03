<?php
/**
 * Header data for the TPS-layout bar. Values come from existing menus and theme mods.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme mod saved on the previous child theme.
 *
 * @param string $key Mod key.
 * @return mixed
 */
function tps_header_legacy_mod( $key ) {
	$mods = get_option( 'theme_mods_flatsome-child' );
	if ( ! is_array( $mods ) || ! isset( $mods[ $key ] ) ) {
		return '';
	}
	return $mods[ $key ];
}

/**
 * Hotline stored in the existing topbar HTML.
 *
 * @return array{tel: string, label: string, note: string}
 */
function tps_header_hotline() {
	$html  = (string) tps_header_legacy_mod( 'topbar_right' );
	$tel   = '';
	$label = '';

	if ( preg_match( '/href=(["\'])tel:([^"\']+)\1/i', $html, $match ) ) {
		$tel   = preg_replace( '/[^\d+]/', '', $match[2] );
		$label = $match[2];
	}

	if ( preg_match( '/<a[^>]*href=(["\'])tel:[^"\']+\1[^>]*>(.*?)<\/a>/is', $html, $match ) ) {
		$text = trim( wp_strip_all_tags( $match[2] ) );
		if ( $text !== '' ) {
			$label = $text;
		}
	}

	if ( $tel === '' && preg_match( '/0\d[\d.\s]{7,14}/', wp_strip_all_tags( $html ), $match ) ) {
		$label = trim( $match[0] );
		$tel   = preg_replace( '/[^\d+]/', '', $label );
	}

	$plain = preg_replace( '/\[[^\]]+\]/', '', wp_strip_all_tags( $html ) );
	$plain = trim( preg_replace( '/\s+/', ' ', (string) $plain ) );
	$note  = $label !== '' ? trim( str_replace( $label, '', $plain ) ) : $plain;

	return array(
		'tel'   => $tel,
		'label' => $label,
		'note'  => $note,
	);
}

/**
 * "Khuyến mãi" item from the existing top bar menu.
 *
 * @return WP_Post|null
 */
function tps_header_promo_item() {
	$locations = get_nav_menu_locations();
	if ( empty( $locations['top_bar_nav'] ) ) {
		return null;
	}

	$items = wp_get_nav_menu_items( $locations['top_bar_nav'] );
	if ( ! is_array( $items ) ) {
		return null;
	}

	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent !== 0 ) {
			continue;
		}
		$title = remove_accents( wp_strip_all_tags( $item->title ) );
		if ( false !== stripos( $title, 'khuyen mai' ) ) {
			return $item;
		}
	}

	return null;
}

/**
 * Link for the promo item. A "#" placeholder falls back to the
 * "Tin Khuyến Mại" post category, then to the shop.
 *
 * @param WP_Post $item Menu item.
 * @return string
 */
function tps_header_promo_url( $item ) {
	$url = trim( (string) $item->url );
	if ( $url !== '' && $url !== '#' ) {
		return $url;
	}

	$term = get_term_by( 'slug', 'tin-khuyen-mai', 'category' );
	if ( $term instanceof WP_Term && $term->count > 0 ) {
		$link = get_term_link( $term );
		if ( is_string( $link ) ) {
			return $link;
		}
	}

	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/**
 * Logo attachment saved on the previous child theme.
 *
 * @return int
 */
function tps_header_logo_id() {
	$current = absint( get_theme_mod( 'site_logo' ) );
	if ( $current ) {
		return $current;
	}
	return absint( tps_header_legacy_mod( 'site_logo' ) );
}

/**
 * Label of the category menu.
 *
 * @return string
 */
function tps_catnav_label() {
	return __( 'Danh mục sản phẩm', 'tienphuc-v2' );
}

/**
 * Markup for the assigned vertical menu, or an empty string.
 *
 * @return string
 */
function tps_catnav_markup() {
	if ( ! has_nav_menu( 'tp_vertical_menu' ) ) {
		return '';
	}

	$markup = wp_nav_menu(
		array(
			'theme_location'       => 'tp_vertical_menu',
			'container'            => 'nav',
			'container_class'      => 'tps-cats',
			'container_id'         => 'tps-cats',
			'container_aria_label' => tps_catnav_label(),
			'menu_class'           => 'tps-cats__list',
			'depth'                => 2,
			'fallback_cb'          => false,
			'echo'                 => false,
		)
	);

	return is_string( $markup ) ? $markup : '';
}

/**
 * Link to the products currently on sale (promo menu item, news category or shop).
 *
 * @return string
 */
function tps_promo_link() {
	$item = tps_header_promo_item();
	return $item instanceof WP_Post ? tps_header_promo_url( $item ) : wc_get_page_permalink( 'shop' );
}

/**
 * Campaign bar above the header, built from the live sale count.
 */
function tps_campaign_bar() {
	if ( ! function_exists( 'wc_get_product_ids_on_sale' ) ) {
		return;
	}
	$count = count( tps_sale_ids() );
	if ( ! $count ) {
		return;
	}
	?>
	<div class="tps-campaign">
		<div class="tps-campaign__inner">
			<span><?php echo esc_html( sprintf( 'Khuyến mãi HOT – %d sản phẩm đang giảm giá', $count ) ); ?></span>
			<a class="tps-campaign__btn" href="<?php echo esc_url( is_front_page() ? '#tps-sale' : home_url( '/#tps-sale' ) ); ?>">Xem ngay</a>
		</div>
	</div>
	<?php
}

/**
 * Cart button in the header.
 */
function tps_header_cart() {
	$total = WC()->cart ? WC()->cart->get_cart_subtotal() : '';
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	?>
	<a class="tps-header__cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Giỏ hàng, %d sản phẩm', $count ) ); ?>">
		<span>Giỏ hàng / <?php echo wp_kses_post( $total ); ?></span>
		<i class="icon-shopping-cart" aria-hidden="true"></i>
	</a>
	<?php
}

/**
 * Keep the cart button current after AJAX add to cart.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function tps_cart_fragment( $fragments ) {
	ob_start();
	tps_header_cart();
	$fragments['a.tps-header__cart'] = ob_get_clean();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'tps_cart_fragment' );

/**
 * Links of the navy bar: price list from the category menu, then the top menu.
 *
 * @return array<int, array{text: string, url: string}>
 */
function tps_header_links() {
	$locations = get_nav_menu_locations();
	$links     = array();
	foreach ( array( 'tp_vertical_menu', 'top_bar_nav' ) as $location ) {
		if ( empty( $locations[ $location ] ) ) {
			continue;
		}
		foreach ( (array) wp_get_nav_menu_items( $locations[ $location ] ) as $item ) {
			$title = trim( wp_strip_all_tags( $item->title ) );
			if ( (int) $item->menu_item_parent !== 0 || '' === $title ) {
				continue;
			}
			if ( 'tp_vertical_menu' === $location && false === stripos( remove_accents( $title ), 'bang gia' ) ) {
				continue;
			}
			$promo = false !== stripos( remove_accents( $title ), 'khuyen mai' );
			$url   = $promo ? tps_header_promo_url( $item ) : $item->url;
			if ( $url && '#' !== $url ) {
				$links[] = array(
					'text' => $title,
					'url'  => $url,
				);
			}
		}
	}
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$links[] = array(
			'text' => 'Tài khoản',
			'url'  => wc_get_page_permalink( 'myaccount' ),
		);
	}
	return $links;
}

/**
 * Navy bar under the header (desktop).
 */
function tps_header_bottom() {
	$menu = tps_catnav_markup();
	?>
	<div class="tps-header-bottom hide-for-medium">
		<div class="tps-header-bottom__inner">
			<?php if ( $menu !== '' ) : ?>
				<div class="tps-catnav">
					<button type="button" class="tps-catnav__title" aria-controls="tps-cats">
						<i class="icon-menu" aria-hidden="true"></i>
						<span><?php echo esc_html( tps_catnav_label() ); ?></span>
					</button>
					<?php echo $menu; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_nav_menu output. ?>
				</div>
			<?php endif; ?>
			<ul class="tps-links">
				<?php foreach ( tps_header_links() as $link ) : ?>
					<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['text'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
	<?php
}

/**
 * Category menu without fly-outs: a category with its own page is a plain
 * link. Items with no page (the installation price lists) keep their
 * children, which are the only way to reach them.
 *
 * @param array    $items Menu item objects.
 * @param stdClass $args  Menu args.
 * @return array
 */
function tps_catnav_flat_items( $items, $args ) {
	$locations = get_nav_menu_locations();
	$menu      = ! empty( $args->menu ) ? wp_get_nav_menu_object( $args->menu ) : false;
	if ( is_admin() || empty( $locations['tp_vertical_menu'] ) || ! $menu || (int) $menu->term_id !== (int) $locations['tp_vertical_menu'] ) {
		return $items;
	}
	$flat = array();
	foreach ( $items as $item ) {
		if ( 0 === (int) $item->menu_item_parent && '' !== trim( (string) $item->url, " #" ) ) {
			$flat[ (int) $item->ID ] = true;
			$item->classes           = array_diff( (array) $item->classes, array( 'menu-item-has-children' ) );
		}
	}
	$hidden = $flat;
	$kept   = array();
	foreach ( $items as $key => $item ) {
		if ( isset( $hidden[ (int) $item->menu_item_parent ] ) ) {
			$hidden[ (int) $item->ID ] = true;
			continue;
		}
		$kept[ $key ] = $item;
	}
	return $kept;
}
add_filter( 'wp_nav_menu_objects', 'tps_catnav_flat_items', 20, 2 );
