<?php
/**
 * Theme setup: legacy cleanup and Flatsome option defaults for the TPS layout.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * The previous redesign (flatsome-child tp-*) must not load on top of TPS.
 * Its shortcodes and WooCommerce helpers stay registered.
 */
function tps_remove_legacy_redesign() {
	remove_action( 'wp_enqueue_scripts', 'tp_enqueue_foundation', 20 );
	remove_action( 'wp_enqueue_scripts', 'tp_enqueue_header', 21 );
	remove_action( 'wp_enqueue_scripts', 'tp_enqueue_home', 22 );
	remove_filter( 'body_class', 'tp_home_body_class' );
}
add_action( 'after_setup_theme', 'tps_remove_legacy_redesign', 20 );

/**
 * Legacy jsthem.js calls owlCarousel() but the library was never enqueued.
 * Load the copy that ships with flatsome-child before jsthem.js.
 */
function tps_fix_legacy_scripts() {
	$scripts = wp_scripts();
	if ( ! isset( $scripts->registered['jsthem'] ) ) {
		return;
	}

	$legacy_uri = get_theme_root_uri() . '/flatsome-child';
	wp_register_script( 'owl-carousel', $legacy_uri . '/slick/owl-carousel/owl.carousel.min.js', array( 'jquery' ), '2.3.4', true );

	$scripts->registered['jsthem']->deps = array_unique( array_merge( $scripts->registered['jsthem']->deps, array( 'jquery', 'slick-js', 'owl-carousel' ) ) );
	if ( isset( $scripts->registered['slick-js'] ) ) {
		$scripts->registered['slick-js']->deps = array_unique( array_merge( $scripts->registered['slick-js']->deps, array( 'jquery' ) ) );
	}
}
add_action( 'wp_enqueue_scripts', 'tps_fix_legacy_scripts', 99 );

/**
 * Files every page loaded for things only some pages draw (~330 KB):
 * - the WOOF filter appears only in the filter panel of product lists
 *   (tps_shop_filters);
 * - no page draws the attribute filter widget or a Font Awesome icon (the
 *   widget's stylesheet was the only user of the font);
 * - the legacy slider scripts (jsthem.js with slick and Owl Carousel) only
 *   act on markup that some product descriptions still carry.
 */
function tps_trim_assets() {
	$listing = function_exists( 'is_woocommerce' ) && ( is_shop() || is_product_taxonomy() || is_search() );
	$drop    = array( 'wcfa-css', 'fontawesome' );
	if ( ! $listing ) {
		$drop = array_merge( $drop, array( 'chosen-drop-down', 'icheck-jquery', 'icheck-jquery-color' ) );
	}
	$content = is_singular() ? (string) get_post_field( 'post_content', get_queried_object_id() ) : '';
	if ( ! preg_match( '/owl-carousel|slider-for|slider-nav|list_video_home/', $content ) ) {
		$drop = array_merge( $drop, array( 'jsthem', 'slick-js', 'owl-carousel', 'slick-css', 'slick-theme' ) );
	}
	// selectWoo (~76 KB) only dresses up select boxes. The checkout's only one,
	// the country, is a hidden field (tps_checkout_fields), the cart has none
	// unless it shows the shipping calculator, and the account pages only on
	// the address form.
	$calculator = function_exists( 'is_cart' ) && is_cart() && WC()->cart && WC()->cart->needs_shipping() && 'yes' === get_option( 'woocommerce_enable_shipping_calc' );
	$account    = function_exists( 'is_account_page' ) && is_account_page() && ! is_wc_endpoint_url( 'edit-address' );
	if ( function_exists( 'is_checkout' ) && ( is_checkout() || ( is_cart() && ! $calculator ) || $account ) ) {
		$drop = array_merge( $drop, array( 'selectWoo', 'select2' ) );
	}
	foreach ( array( wp_scripts(), wp_styles() ) as $deps ) {
		foreach ( $deps->queue as $handle ) {
			if ( in_array( $handle, $drop, true ) || ( ! $listing && 0 === strpos( $handle, 'woof' ) ) ) {
				$deps->dequeue( $handle );
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'tps_trim_assets', 100 );
add_action( 'wp_footer', 'tps_trim_assets', 1 );

/**
 * WordPress's emoji support: a test script in the head of every page, then a
 * 22 KB file that draws the newest emoji as pictures where the browser lacks
 * them. Phones and computers draw emoji themselves.
 */
function tps_no_emoji_script() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'tps_no_emoji_script' );
add_filter( 'emoji_svg_url', '__return_false' );

/**
 * Avatars (the author box under a post, comments) sit at the end of the page
 * but were fetched from Gravatar as soon as a post opened.
 *
 * @param string $avatar Avatar image tag.
 * @return string
 */
function tps_lazy_avatar( $avatar ) {
	if ( ! is_string( $avatar ) || false !== strpos( $avatar, 'loading=' ) ) {
		return $avatar;
	}
	return (string) preg_replace( '/<img\b/', '<img loading="lazy"', $avatar, 1 );
}
add_filter( 'get_avatar', 'tps_lazy_avatar' );

/**
 * Has a Contact Form 7 form been printed on this page? Every form passes
 * through the wpcf7_form_elements filter while it is built.
 *
 * @param string|null $html Form fields when called as the filter.
 * @return string|bool The fields unchanged, or whether a form was printed.
 */
function tps_contact_form_printed( $html = null ) {
	static $printed = false;
	if ( null !== $html ) {
		$printed = true;
		return $html;
	}
	return $printed;
}
add_filter( 'wpcf7_form_elements', 'tps_contact_form_printed' );

/**
 * Contact Form 7 loaded its scripts and Google reCAPTCHA (~360 KB of
 * script, plus wp-polyfill) on every page, while the only form is on the
 * contact page. They print in the footer, so this runs just before them,
 * once every form on the page (popup included) has been built.
 */
function tps_trim_form_scripts() {
	if ( ! tps_contact_form_printed() ) {
		foreach ( array( 'contact-form-7', 'swv', 'wpcf7-recaptcha', 'google-recaptcha' ) as $handle ) {
			wp_dequeue_script( $handle );
		}
	}
}
add_action( 'wp_footer', 'tps_trim_form_scripts', 19 );

/**
 * Product cards are about 160-180px wide on phones (two per row) and at most
 * 300px elsewhere, but WordPress describes them as 300px everywhere, so a
 * phone took the 600px file and an iPhone the full-size original (product
 * PNGs: 300px 90-125 KB, 600px 315-435 KB, original up to 1.4 MB). With a
 * 150px slot on phones, most Android phones take the 300px file and iPhones
 * the 600px one.
 *
 * @param array        $attr       Image attributes.
 * @param WP_Post      $attachment Image.
 * @param string|int[] $size       Requested size.
 * @return array
 */
function tps_card_image_sizes( $attr, $attachment, $size ) {
	if ( 'woocommerce_thumbnail' === $size && isset( $attr['sizes'] ) && false !== strpos( $attr['sizes'], '(max-width: 300px) 100vw, 300px' ) ) {
		$attr['sizes'] = '(max-width: 549px) 150px, 300px';
	}
	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'tps_card_image_sizes', 30, 3 );

/**
 * Blog lists show one post per row, so only the first picture is on the
 * first screen of a phone; WordPress loads the first three right away.
 *
 * @param int $count Pictures loaded without waiting.
 * @return int
 */
function tps_blog_lazy_threshold( $count ) {
	return ( is_home() || is_category() || is_tag() || is_author() || is_date() ) ? 1 : $count;
}
add_filter( 'wp_omit_loading_attr_threshold', 'tps_blog_lazy_threshold' );

/**
 * Blog wording. Flatsome's Vietnamese language file is not installed, so
 * post pages said "Posted on", "by", "Leave a comment" and so on.
 *
 * @param string $translation Current translation.
 * @param string $text        Source text.
 * @param string $domain      Text domain.
 * @return string
 */
function tps_blog_gettext( $translation, $text, $domain ) {
	static $map = array(
		'Posted in %1$s'                => 'Chuyên mục: %1$s',
		'Leave a comment'               => 'Bình luận',
		'<strong>1</strong> Comment'    => '<strong>1</strong> bình luận',
		'<strong>%</strong> Comments'   => '<strong>%</strong> bình luận',
		'This entry was posted in %1$s and tagged %2$s.' => 'Chuyên mục: %1$s. Thẻ: %2$s.',
		'This entry was posted in %1$s. Bookmark the <a href="%3$s" title="Permalink to %4$s" rel="bookmark">permalink</a>.' => 'Chuyên mục: %1$s.',
	);
	return ( 'flatsome' === $domain && isset( $map[ $text ] ) ) ? $map[ $text ] : $translation;
}
add_filter( 'gettext', 'tps_blog_gettext', 10, 3 );

/**
 * Blog wording with a context: post date and author.
 *
 * @param string $translation Current translation.
 * @param string $text        Source text.
 * @param string $context     Context.
 * @param string $domain      Text domain.
 * @return string
 */
function tps_blog_gettext_context( $translation, $text, $context, $domain ) {
	if ( 'flatsome' === $domain ) {
		if ( 'Posted on %s' === $text ) {
			return 'Đăng ngày %s';
		}
		if ( 'by %s' === $text ) {
			return 'bởi %s';
		}
	}
	return $translation;
}
add_filter( 'gettext_with_context', 'tps_blog_gettext_context', 10, 4 );

/**
 * Flatsome options the TPS layout relies on. Filters only, so the
 * Customizer values in the database are untouched.
 */
function tps_theme_mod_defaults() {
	$mods = array(
		'site_width'         => 1230,
		'category_sidebar'   => 'none',
		'category_row_count' => 5,
		'category_row_count_tablet' => 3,
		'category_row_count_mobile' => 2,
		'product_layout'     => 'no-sidebar',
		'product_image_width' => 6,
		'products_pr_page'   => 20,
		'disable_quick_view' => 1,
		'product_box_category' => 0,
		'equalize_product_box' => 0,
		'product_hover'      => 'none',
		'add_to_cart_icon'   => 'disabled',
		'back_to_top'        => 1,
	);
	foreach ( $mods as $key => $value ) {
		add_filter(
			'theme_mod_' . $key,
			static function () use ( $value ) {
				return $value;
			}
		);
	}
}
add_action( 'after_setup_theme', 'tps_theme_mod_defaults' );

/**
 * Body class hook for the TPS skin.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function tps_body_class( $classes ) {
	$classes[] = 'tps';
	return $classes;
}
add_filter( 'body_class', 'tps_body_class' );

/**
 * Hotline from the existing contact button plugin, then the old top bar.
 *
 * @return array{tel: string, label: string, note: string}
 */
function tps_hotline() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$cache = tps_header_hotline();
	if ( '' === $cache['tel'] ) {
		$phone = preg_replace( '/[^\d+]/', '', (string) get_option( 'pzf_phone' ) );
		if ( '' !== $phone ) {
			$cache = array(
				'tel'   => $phone,
				'label' => $phone,
				'note'  => '',
			);
		}
	}
	return $cache;
}

/**
 * Second sales number given by the shop owner.
 *
 * @return array{tel: string, label: string}
 */
function tps_phone_extra() {
	return array(
		'tel'   => '0981563126',
		'label' => '0981.563.126',
	);
}

/**
 * Numbers for dealers, contractors and bulk buyers, given by the shop owner.
 *
 * @return array<array{tel: string, label: string}>
 */
function tps_dealer_phones() {
	return array(
		array(
			'tel'   => '0981563126',
			'label' => '0981.563.126',
		),
		array(
			'tel'   => '0985948021',
			'label' => '0985.948.021',
		),
	);
}

/**
 * True when the second number is the same as the main hotline, so lines that
 * list both print it once.
 *
 * @return bool
 */
function tps_phone_extra_is_main() {
	return preg_replace( '/\D/', '', tps_hotline()['tel'] ) === tps_phone_extra()['tel'];
}

/**
 * Working hours given by the shop owner.
 *
 * @return string
 */
function tps_working_hours() {
	return '8h00 - 22h00';
}

/**
 * Shop Facebook page.
 *
 * @return string
 */
function tps_facebook_url() {
	return 'https://www.facebook.com/profile.php?id=61584055304429';
}

/**
 * Zalo link from the contact button plugin settings.
 *
 * @return string
 */
function tps_zalo_url() {
	$zalo = preg_replace( '/[^\d]/', '', (string) get_option( 'pzf_zalo' ) );
	return '' === $zalo ? '' : 'https://zalo.me/' . $zalo;
}

/**
 * Product photos of the home page grids load when scrolled near: they sit
 * below the banner, and WordPress left ~100 of them (~4 MB) loading at once.
 *
 * @param array $attr Image attributes.
 * @return array
 */
function tps_lazy_grid_images( $attr ) {
	if ( 'tps' === wc_get_loop_prop( 'name' ) && empty( $attr['fetchpriority'] ) ) {
		$attr['loading']  = 'lazy';
		$attr['decoding'] = 'async';
	}
	return $attr;
}

/**
 * Render products with the WooCommerce/Flatsome loop card.
 *
 * @param array  $args    WP_Query args (post_type forced to product).
 * @param string $classes Extra row classes, e.g. large-columns-5.
 * @return string
 */
function tps_render_products( $args, $classes ) {
	$args = wp_parse_args(
		$args,
		array(
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'tax_query'           => array(),
		)
	);

	$hidden = array( 'exclude-from-catalog' );
	if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
		$hidden[] = 'outofstock';
	}
	$args['tax_query'][] = array(
		'taxonomy' => 'product_visibility',
		'field'    => 'name',
		'terms'    => $hidden,
		'operator' => 'NOT IN',
	);

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return '';
	}
	update_post_thumbnail_cache( $query );

	global $product;
	$previous = $product;

	ob_start();
	wc_set_loop_prop( 'name', 'tps' );
	wc_set_loop_prop( 'is_shortcode', true );
	echo '<div class="products row row-collapse tps-grid ' . esc_attr( $classes ) . '">';
	add_filter( 'wp_get_attachment_image_attributes', 'tps_lazy_grid_images', 20 );
	while ( $query->have_posts() ) {
		$query->the_post();
		$product = wc_get_product( get_the_ID() );
		if ( $product instanceof WC_Product ) {
			wc_get_template_part( 'content', 'product' );
		}
	}
	remove_filter( 'wp_get_attachment_image_attributes', 'tps_lazy_grid_images', 20 );
	echo '</div>';
	wp_reset_postdata();
	wc_reset_loop();
	$product = $previous;

	return (string) ob_get_clean();
}

/**
 * Vietnamese "Trang chủ" in WooCommerce breadcrumbs.
 *
 * @param array $defaults Breadcrumb args.
 * @return array
 */
function tps_breadcrumb_home( $defaults ) {
	$defaults['home'] = __( 'Trang chủ', 'tienphuc-v2' );
	return $defaults;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'tps_breadcrumb_home' );

/**
 * Same label when the crumbs come from Rank Math or the Woo trail.
 *
 * @param array $crumbs Crumbs: [ label, url ] pairs.
 * @return array
 */
function tps_breadcrumb_items( $crumbs ) {
	if ( isset( $crumbs[0][0] ) && 'home' === strtolower( trim( (string) $crumbs[0][0] ) ) ) {
		$crumbs[0][0] = __( 'Trang chủ', 'tienphuc-v2' );
	}
	return $crumbs;
}
add_filter( 'woocommerce_get_breadcrumb', 'tps_breadcrumb_items' );
add_filter( 'rank_math/frontend/breadcrumb/items', 'tps_breadcrumb_items' );

/**
 * IDs of products on sale, published parents only.
 *
 * @return int[]
 */
function tps_sale_ids() {
	static $ids = null;
	if ( null === $ids ) {
		$ids  = array();
		$sale = function_exists( 'wc_get_product_ids_on_sale' ) ? array_filter( array_map( 'absint', wc_get_product_ids_on_sale() ) ) : array();
		if ( $sale ) {
			// One query instead of loading each of the ~1,300 posts one by one.
			global $wpdb;
			$ids = array_map( 'absint', $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'product' AND post_status = 'publish' AND ID IN (" . implode( ',', $sale ) . ')' ) ); // phpcs:ignore WordPress.DB
		}
	}
	return $ids;
}

/**
 * Shop name without the slogan part of the site title.
 *
 * @return string
 */
function tps_shop_name() {
	$parts = preg_split( '/[\/|]/', get_bloginfo( 'name' ) );
	return trim( $parts[0] );
}

/**
 * Legacy card badges point at images this theme does not ship (404), and the
 * new card does not show them.
 */
add_action(
	'init',
	static function () {
		remove_action( 'flatsome_product_box_tools_top', 'product_banchay', 5 );
		remove_action( 'woocommerce_before_shop_loop_item_title', 'product_uudaikhung', 5 );
	},
	20
);

/**
 * Prices read "5.650.000 ₫" on the storefront. Admin screens keep the shop
 * settings so price input is not affected.
 */
if ( ! is_admin() ) {
	add_filter(
		'wc_get_price_thousand_separator',
		static function () {
			return '.';
		}
	);
	add_filter(
		'wc_get_price_decimal_separator',
		static function () {
			return ',';
		}
	);
	add_filter(
		'woocommerce_price_format',
		static function () {
			return '%2$s&nbsp;%1$s';
		}
	);
}

/**
 * Phone menu: search and categories only. Flatsome's default account,
 * newsletter and social rows are dropped without changing the saved setting.
 *
 * @param mixed $elements Header element keys.
 * @return mixed
 */
function tps_mobile_sidebar_elements( $elements ) {
	if ( is_admin() || is_customize_preview() || ! is_array( $elements ) ) {
		return $elements;
	}
	return array_values( array_diff( $elements, array( 'account', 'newsletter', 'social' ) ) );
}
add_filter( 'theme_mod_mobile_sidebar', 'tps_mobile_sidebar_elements', 20 );

/**
 * "Thêm vào giỏ hàng" opens the cart page, on list cards and product pages.
 * Filter only, so the WooCommerce setting saved in the database is unchanged.
 * "Mua ngay" still goes to checkout (flatsome-child redirect_to_checkout()).
 */
if ( ! is_admin() || wp_doing_ajax() ) {
	add_filter(
		'pre_option_woocommerce_cart_redirect_after_add',
		static function () {
			return 'yes';
		}
	);
}

/**
 * Google Tag Manager (GTM-KMXP2VBP: GA4 G-MNXNTVWHH2 and Google Ads). The old
 * flatsome-child theme kept it in its own Customizer scripts, which did not
 * carry over to this theme, so the shop had no analytics from the switch on.
 * Only the real domain sends data: local copies stay out of the reports.
 */
function tps_gtm_enabled() {
	return 'thegioidienmay360.com' === wp_parse_url( home_url(), PHP_URL_HOST );
}

/**
 * GTM loader, as early in <head> as possible.
 */
function tps_gtm_head() {
	if ( ! tps_gtm_enabled() ) {
		return;
	}
	?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-KMXP2VBP');</script>
<!-- End Google Tag Manager -->
	<?php
}
add_action( 'wp_head', 'tps_gtm_head', 1 );

/**
 * GTM fallback for browsers without JavaScript, right after <body>.
 */
function tps_gtm_body() {
	if ( ! tps_gtm_enabled() ) {
		return;
	}
	echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KMXP2VBP" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n";
}
add_action( 'wp_body_open', 'tps_gtm_body', 0 );

/**
 * Flatsome UX blocks are page pieces, not pages: their own URLs send visitors
 * an empty 200 page, and Rank Math listed them in blocks-sitemap.xml. Leave
 * them out of the sitemap and answer 404 to anyone who cannot edit them.
 *
 * @param bool   $exclude   Leave the post type out.
 * @param string $post_type Post type.
 * @return bool
 */
function tps_sitemap_no_blocks( $exclude, $post_type ) {
	return 'blocks' === $post_type ? true : $exclude;
}
add_filter( 'rank_math/sitemap/exclude_post_type', 'tps_sitemap_no_blocks', 10, 2 );

/**
 * 404 for a block's own URL outside the editor.
 */
function tps_blocks_not_found() {
	if ( is_singular( 'blocks' ) && ! current_user_can( 'edit_posts' ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'tps_blocks_not_found', 1 );
