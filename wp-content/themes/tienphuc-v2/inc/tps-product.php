<?php
/**
 * Single product (Phase E): title banner, info box, contact CTAs, side list.
 * Cart, "Mua ngay" (legacy quick buy) and the "Thông số kỹ thuật" tab stay.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hook layout: breadcrumb on top, excerpt under the gallery, summary with
 * title, price, call line, buttons, offer box and commitments.
 */
function tps_product_setup() {
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	remove_action( 'woocommerce_single_product_summary', 'flatsome_woocommerce_product_breadcrumb', 0 );

	add_action( 'flatsome_before_product_page', 'tps_product_crumbs', 5 );
	add_action( 'woocommerce_single_product_summary', 'tps_product_title', 4 );
	add_action( 'woocommerce_single_product_summary', 'tps_product_call', 15 );
	add_action( 'woocommerce_single_product_summary', 'tps_product_offer', 35 );
	add_action( 'woocommerce_before_single_product_summary', 'tps_product_excerpt_desktop', 30 );
	add_action( 'woocommerce_single_product_summary', 'tps_product_excerpt_mobile', 40 );
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
	add_action( 'woocommerce_after_single_product_summary', 'tps_product_detail', 10 );
	remove_action( 'wp_footer', 'devvn_readmore_flatsome' );
	// The shop does not show reviews or star ratings.
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
	// add_action( 'wp_footer', 'tps_product_buybar' ); // Tat 20/12/2026: an thanh Goi/Zalo/Mua ngay o mobile theo yeu cau
}
add_action( 'init', 'tps_product_setup', 20 );

/**
 * Breadcrumb above the product.
 */
function tps_product_crumbs() {
	echo '<div class="tps-crumbs container">';
	woocommerce_breadcrumb( array( 'delimiter' => '<span class="divider">/</span>' ) );
	echo '</div>';
}

/**
 * Product name as H1.
 */
function tps_product_title() {
	echo '<h1 class="product-title product_title entry-title tps-ptitle">' . esc_html( get_the_title() ) . '</h1>';
	echo '<p class="tps-tagline">Giá tốt tại ' . esc_html( tps_shop_name() ) . '</p>';
}

/**
 * "Call for the best price" line under the price.
 */
function tps_product_call() {
	global $product;
	$hotline = tps_hotline();
	if ( $hotline['tel'] !== '' ) {
		$extra  = tps_phone_extra();
		$second = tps_phone_extra_is_main() ? '' : ' – <a href="' . esc_url( 'tel:' . $extra['tel'] ) . '">' . esc_html( $extra['label'] ) . '</a>';
		echo '<p class="tps-call">Gọi để có giá tốt nhất: <a href="' . esc_url( 'tel:' . $hotline['tel'] ) . '">' . esc_html( $hotline['label'] ) . '</a>' . $second . ' <span class="tps-hours">(' . esc_html( tps_working_hours() ) . ')</span></p>';
	}
}

/**
 * Grey commitment box (offer lines from ACF first, then the shop commitments,
 * then the bulk-buyer line), followed by square contact buttons.
 */
function tps_product_offer() {
	global $product;
	$id       = $product->get_id();
	$warranty = function_exists( 'get_field' ) ? trim( wp_strip_all_tags( (string) get_field( 'product_baohanh', $id ) ) ) : '';
	$promo    = function_exists( 'get_field' ) ? (string) get_field( 'product_km', $id ) : '';
	$items    = array();
	// One check line per line of the offer text; links and bold are kept.
	foreach ( preg_split( '#</(?:p|li|div|h\d)>|<br\s*/?>|[\r\n]+#i', $promo ) as $line ) {
		$line = trim( force_balance_tags( wp_kses( $line, array( 'a' => array( 'href' => true, 'target' => true, 'rel' => true ), 'strong' => array(), 'b' => array(), 'em' => array() ) ) ) );
		if ( '' !== trim( str_replace( '&nbsp;', '', wp_strip_all_tags( $line ) ) ) ) {
			$items[] = $line;
		}
	}
	$offer_text = wp_strip_all_tags( implode( ' ', $items ) );
	$fixed      = array( 'Hàng chính hãng 100%', 'Bảo hành tại nơi sử dụng' );
	if ( $warranty ) {
		$fixed[] = 'Bảo hành: ' . $warranty;
	}
	foreach ( $fixed as $item ) {
		// Skip a commitment the offer text already states.
		if ( false === mb_stripos( $offer_text, $item ) ) {
			$items[] = esc_html( $item );
		}
	}

	echo '<div class="tps-box"><ul class="tps-checks">';
	foreach ( $items as $item ) {
		echo '<li><i class="icon-checkmark" aria-hidden="true"></i><span>' . $item . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered above.
	}
	echo '</ul>';
	$dealer = array();
	foreach ( tps_dealer_phones() as $phone ) {
		$dealer[] = '<a href="' . esc_url( 'tel:' . $phone['tel'] ) . '">' . esc_html( $phone['label'] ) . '</a>';
	}
	echo '<p class="tps-dealer">Đại lý, nhà thầu, thợ cần mua số lượng lớn, vui lòng liên hệ hotline ' . implode( ' – ', $dealer ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	echo '</div>';

	$zalo  = tps_zalo_url();
	$extra = tps_phone_extra();
	echo '<div class="tps-social">';
	echo '<a class="tps-social__fb" href="' . esc_url( tps_facebook_url() ) . '" target="_blank" rel="noopener" aria-label="Facebook" title="Facebook"><i class="icon-facebook" aria-hidden="true"></i></a>';
	if ( $zalo ) {
		echo '<a class="tps-social__zalo" href="' . esc_url( $zalo ) . '" target="_blank" rel="noopener" aria-label="Chat Zalo" title="Chat Zalo">Zalo</a>';
	}
	$call = 'Gọi ' . $extra['label'];
	echo '<a class="tps-social__call" href="' . esc_url( 'tel:' . $extra['tel'] ) . '" aria-label="' . esc_attr( $call ) . '" title="' . esc_attr( $call ) . '"><i class="icon-phone" aria-hidden="true"></i></a>';
	echo '</div>';
}

/**
 * Short description box.
 *
 * @param string $class Visibility class.
 */
function tps_product_excerpt( $class ) {
	global $product;
	$excerpt = apply_filters( 'woocommerce_short_description', $product->get_short_description() );
	if ( trim( wp_strip_all_tags( (string) $excerpt ) ) !== '' ) {
		echo '<div class="tps-excerpt ' . esc_attr( $class ) . '">' . wp_kses_post( $excerpt ) . '</div>';
	}
}

/**
 * Short description under the gallery on wide screens.
 */
function tps_product_excerpt_desktop() {
	tps_product_excerpt( 'hide-for-medium' );
}

/**
 * Short description after the offer box on narrow screens.
 */
function tps_product_excerpt_mobile() {
	tps_product_excerpt( 'show-for-medium' );
}

/**
 * Output of one product tab as a block.
 *
 * @param string $key Tab key.
 * @param array  $tab Tab definition.
 * @return string
 */
function tps_product_tab_html( $key, $tab ) {
	if ( empty( $tab['callback'] ) ) {
		return '';
	}
	ob_start();
	call_user_func( $tab['callback'], $key, $tab );
	return (string) ob_get_clean();
}

/**
 * Description left, specifications right, any other tab below the description.
 * Replaces the tab bar.
 */
function tps_product_detail() {
	$tabs = apply_filters( 'woocommerce_product_tabs', array() );
	if ( empty( $tabs ) ) {
		return;
	}
	$block = static function ( $key, $title, $limit ) use ( $tabs ) {
		$html = tps_product_tab_html( $key, $tabs[ $key ] );
		echo '<section class="tps-block" id="tab-' . esc_attr( $key ) . '">';
		if ( $title ) {
			echo '<h2 class="tps-block__title"><span>' . esc_html( $title ) . '</span></h2>';
		}
		if ( $limit ) {
			echo '<div class="tps-fold" data-limit="' . (int) $limit . '"><div>' . $html . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tab callback output.
		} else {
			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- tab callback output.
		}
		echo '</section>';
	};

	$has_spec = isset( $tabs['test_tab'] );
	echo '<div class="tps-detail' . ( $has_spec ? ' tps-detail--spec' : '' ) . '">';
	echo '<div class="tps-detail__main">';
	if ( isset( $tabs['description'] ) ) {
		$block( 'description', 'Thông tin sản phẩm', 600 );
	}
	foreach ( $tabs as $key => $tab ) {
		if ( ! in_array( $key, array( 'description', 'test_tab' ), true ) ) {
			$block( $key, isset( $tab['title'] ) ? $tab['title'] : '', 0 );
		}
	}
	echo '</div>';
	if ( $has_spec ) {
		echo '<aside class="tps-detail__side">';
		$block( 'test_tab', 'Thông số kỹ thuật', 520 );
		echo '</aside>';
	}
	echo '</div>';
	?>
	<script>
	/* Reference photos hotlinked from another site: drop the block when none loads. */
	document.querySelectorAll("#tab-description #picture-related").forEach(function (box) {
		function check() {
			var images = Array.prototype.slice.call(box.querySelectorAll("img"));
			if (images.length && images.every(function (img) { return img.complete && !img.naturalWidth; })) { box.hidden = true; }
		}
		box.addEventListener("error", check, true);
		window.addEventListener("load", check);
		check();
	});
	document.querySelectorAll(".tps-fold").forEach(function (fold) {
		var limit = +fold.dataset.limit, inner = fold.firstElementChild, button;
		function check() {
			if (button || inner.offsetHeight <= limit + 80) { return; }
			fold.style.maxHeight = limit + "px";
			fold.classList.add("is-folded");
			button = document.createElement("button");
			button.type = "button";
			button.className = "tps-more";
			button.textContent = "Xem thêm";
			button.setAttribute("aria-expanded", "false");
			button.addEventListener("click", function () {
				var open = fold.classList.toggle("is-folded") === false;
				fold.style.maxHeight = open ? "none" : limit + "px";
				button.textContent = open ? "Thu gọn" : "Xem thêm";
				button.setAttribute("aria-expanded", String(open));
				if (!open) { fold.parentNode.scrollIntoView(); }
			});
			fold.after(button);
		}
		check();
		window.addEventListener("load", check);
		if (window.ResizeObserver) { new ResizeObserver(check).observe(inner); }
	});
	</script>
	<?php
}

/**
 * Sticky call / Zalo / buy bar on phones.
 */
function tps_product_buybar() {
	if ( ! is_product() ) {
		return;
	}
	$hotline = tps_hotline();
	$zalo    = tps_zalo_url();
	echo '<div class="tps-buybar show-for-small">';
	if ( $hotline['tel'] !== '' ) {
		echo '<a href="' . esc_url( 'tel:' . $hotline['tel'] ) . '"><i class="icon-phone" aria-hidden="true"></i> Gọi</a>';
	}
	if ( $zalo ) {
		echo '<a href="' . esc_url( $zalo ) . '" target="_blank" rel="noopener">Zalo</a>';
	}
	$current = wc_get_product( get_queried_object_id() );
	if ( $current && $current->is_purchasable() && $current->is_in_stock() ) {
		echo '<a class="tps-buybar__buy" href="#tps-buy">Mua ngay</a>';
	}
	echo '</div><script>document.querySelector("form.cart")&&(document.querySelector("form.cart").id="tps-buy");</script>';
}

/**
 * Vietnamese tab and section titles.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function tps_product_tabs( $tabs ) {
	if ( isset( $tabs['description'] ) ) {
		$tabs['description']['title'] = 'Thông tin sản phẩm';
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'tps_product_tabs', 99 );
add_filter(
	'woocommerce_product_related_products_heading',
	static function () {
		return 'Sản phẩm tương tự';
	}
);

/**
 * Mark products whose main photo is too small to fill the gallery.
 *
 * @param array $classes Body classes.
 * @return array
 */
function tps_product_body_class( $classes ) {
	if ( is_product() ) {
		$meta = wp_get_attachment_metadata( get_post_thumbnail_id( get_queried_object_id() ) );
		if ( ! empty( $meta['width'] ) && $meta['width'] < 300 ) {
			$classes[] = 'tps-lowres';
		}
	}
	return $classes;
}
add_filter( 'body_class', 'tps_product_body_class' );

/**
 * Hide the specification tab when the product has no specification text.
 *
 * @param array $tabs Product tabs.
 * @return array
 */
function tps_product_empty_tabs( $tabs ) {
	if ( isset( $tabs['test_tab'] ) && function_exists( 'get_field' ) ) {
		$spec = (string) get_field( 'product_tskt', get_the_ID() );
		if ( '' === trim( wp_strip_all_tags( $spec ) ) && false === stripos( $spec, '<img' ) ) {
			unset( $tabs['test_tab'] );
		}
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'tps_product_empty_tabs', 99 );

/**
 * Vietnamese "added to cart" notice.
 *
 * @param string $message  Default message HTML.
 * @param array  $products Added products as id => quantity.
 * @return string
 */
function tps_added_to_cart_message( $message, $products ) {
	$names = array();
	foreach ( array_keys( (array) $products ) as $id ) {
		$names[] = '“' . get_the_title( $id ) . '”';
	}
	// The shopper is already on the cart page (see tps-setup.php), so no link.
	return sprintf( 'Đã thêm %s vào giỏ hàng.', esc_html( implode( ', ', $names ) ) );
}
add_filter( 'wc_add_to_cart_message_html', 'tps_added_to_cart_message', 10, 2 );

/**
 * No review block on the product page. Stored reviews are kept.
 *
 * @param array $tabs Product tabs.
 * @return array
 */
function tps_product_no_reviews( $tabs ) {
	unset( $tabs['reviews'] );
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'tps_product_no_reviews', 100 );

/**
 * Related products: 12 items, five per row on desktop.
 *
 * @param array $args Query arguments.
 * @return array
 */
function tps_related_args( $args ) {
	$args['posts_per_page'] = 12;
	$args['columns']        = 5;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'tps_related_args', 99 );

/**
 * Model code found in a product name, e.g. "KD-85X85K". Empty when none.
 *
 * @param string $title Product name.
 * @return string
 */
function tps_model_code( $title ) {
	$title = html_entity_decode( wp_strip_all_tags( $title ), ENT_QUOTES, 'UTF-8' );
	foreach ( preg_split( '/[\s,]+/u', $title ) as $word ) {
		$word = trim( $word, ".;:–-" );
		if ( preg_match( '/^\((.*)\)$/', $word, $m ) ) {
			$word = $m[1];
		}
		// Drop a bracket whose partner was split off by a space.
		if ( false === strpos( $word, ')' ) ) {
			$word = ltrim( $word, '(' );
		}
		if ( false === strpos( $word, '(' ) ) {
			$word = rtrim( $word, ')' );
		}
		if ( strlen( $word ) < 5 || ! preg_match( '/^[A-Z0-9()\/+.\-]+$/', $word ) || ! preg_match( '/[A-Z]/', $word ) || ! preg_match( '/\d/', $word ) ) {
			continue;
		}
		// Capacities and sizes are not model codes.
		if ( preg_match( '/^[\d.]+(BTU|HP|KG|INCH|LIT|L|W)$/', $word ) ) {
			continue;
		}
		return $word;
	}
	return '';
}

/**
 * Model code in the corner of the cards on the product and listing pages.
 */
function tps_loop_model() {
	if ( ! is_product() && ! tps_is_list_page() ) {
		return;
	}
	$code = tps_model_code( get_post_field( 'post_title', get_the_ID() ) );
	if ( '' !== $code ) {
		echo '<span class="tps-model">' . esc_html( $code ) . '</span>';
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'tps_loop_model', 19 );
// Flatsome takes the related columns from its own theme setting.
add_filter(
	'theme_mod_related_products_pr_row',
	static function () {
		return 5;
	}
);

/**
 * Gallery thumbnails are drawn about 50px wide: the 150px crop instead of
 * the 300px one (product PNG thumbnails were 76-175 KB each).
 *
 * @param string|int[] $size Size name.
 * @return string|int[]
 */
function tps_gallery_thumb_size( $size ) {
	return 'woocommerce_thumbnail' === $size ? 'thumbnail' : $size;
}
add_filter( 'woocommerce_gallery_thumbnail_size', 'tps_gallery_thumb_size' );

/**
 * Only the first gallery picture loads with the page; the others load when
 * the slider brings them in (each was a 768px file of up to ~660 KB).
 *
 * @param array $params        Image attributes.
 * @param int   $attachment_id Image ID.
 * @param mixed $image_size    Size.
 * @param bool  $main_image    Is it the first picture.
 * @return array
 */
function tps_lazy_gallery_slides( $params, $attachment_id, $image_size, $main_image ) {
	if ( ! $main_image ) {
		$params['loading'] = 'lazy';
	}
	return $params;
}
add_filter( 'woocommerce_gallery_image_html_attachment_image_params', 'tps_lazy_gallery_slides', 10, 4 );

/**
 * Flatsome's slider runs imagesLoaded over the gallery once it starts, and
 * imagesLoaded fetches the plain src (600px) of every picture not loaded
 * yet: all slides were downloaded at once, next to the size the browser
 * picks from srcset. The other slides get an empty placeholder as src; the
 * browser still takes their file from srcset when the slide comes near.
 * Only when the slide has a srcset, and never the first picture.
 *
 * @param string $html Slide markup.
 * @return string
 */
function tps_gallery_slide_placeholder( $html ) {
	if ( false === strpos( $html, 'woocommerce-product-gallery__image' ) || false !== strpos( $html, 'wp-post-image' ) || false === strpos( $html, ' srcset="' ) ) {
		return $html;
	}
	return (string) preg_replace( '/(<img\b[^>]*?)\ssrc="[^"]*"/', '$1 src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"', $html, 1 );
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'tps_gallery_slide_placeholder', 20 );
