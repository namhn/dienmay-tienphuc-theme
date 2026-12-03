<?php
/**
 * Lead popup (TPS "nhận ưu đãi"): name + phone through Contact Form 7.
 *
 * The form is the CF7 form titled "Popup nhận ưu đãi" (Liên hệ → Contact Forms),
 * so fields, e-mail recipient and messages are edited there.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * CF7 form id used by the popup, or 0.
 *
 * @return int
 */
function tps_popup_form_id() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return 0;
	}
	$forms = get_posts(
		array(
			'post_type'   => 'wpcf7_contact_form',
			'title'       => 'Popup nhận ưu đãi',
			'post_status' => 'publish',
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);

	/**
	 * Filter the CF7 form id used by the lead popup. Return 0 to disable it.
	 *
	 * @param int $id Form id.
	 */
	return (int) apply_filters( 'tps_popup_form_id', $forms ? (int) $forms[0] : 0 );
}

/**
 * Whether the popup belongs on this request.
 *
 * @return bool
 */
function tps_popup_enabled() {
	if ( is_admin() || wp_doing_ajax() || is_customize_preview() ) {
		return false;
	}
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return false;
	}
	return tps_popup_form_id() > 0;
}

/**
 * Number of published products on sale, cached for 12 hours.
 * (A "giảm đến X%" headline is avoided: one mistyped sale price would show.)
 *
 * @return int
 */
function tps_popup_sale_count() {
	$cached = get_transient( 'tps_popup_sale_count' );
	if ( false !== $cached ) {
		return (int) $cached;
	}

	$count = 0;
	if ( function_exists( 'wc_get_product_ids_on_sale' ) ) {
		$ids = wc_get_product_ids_on_sale();
		if ( $ids ) {
			$query = new WP_Query(
				array(
					'post_type'      => 'product',
					'post_status'    => 'publish',
					'post__in'       => array_map( 'absint', $ids ),
					'fields'         => 'ids',
					'posts_per_page' => 1,
				)
			);
			$count = (int) $query->found_posts;
		}
	}
	set_transient( 'tps_popup_sale_count', $count, 12 * HOUR_IN_SECONDS );
	return $count;
}

/**
 * Clear the cached count when a product changes.
 */
function tps_popup_flush_count() {
	delete_transient( 'tps_popup_sale_count' );
}
add_action( 'woocommerce_update_product', 'tps_popup_flush_count' );

/**
 * Assets.
 */
function tps_popup_enqueue() {
	if ( ! tps_popup_enabled() ) {
		return;
	}
	tps_enqueue_css( 'tienphuc-tps-popup', 'tps-popup.css', array( 'tienphuc-ds-tps' ) );

	$path = TPS_DIR . '/assets/js/tps-popup.js';
	wp_enqueue_script(
		'tienphuc-tps-popup',
		TPS_URI . '/assets/js/tps-popup.js',
		array(),
		file_exists( $path ) ? (string) filemtime( $path ) : '0.1.0',
		true
	);
	wp_localize_script(
		'tienphuc-tps-popup',
		'tpsPopup',
		array(
			/** Filter the delay before the popup opens (ms). */
			'delay'       => (int) apply_filters( 'tps_popup_delay', 6000 ),
			/** Filter how long a closed popup stays hidden (days). */
			'dismissDays' => (int) apply_filters( 'tps_popup_dismiss_days', 1 ),
			'sentDays'    => (int) apply_filters( 'tps_popup_sent_days', 30 ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'tps_popup_enqueue', 30 );

/**
 * Markup, printed hidden in the footer.
 */
function tps_popup_render() {
	if ( ! tps_popup_enabled() ) {
		return;
	}

	$promo    = tps_header_promo_item();
	$title    = $promo instanceof WP_Post ? trim( wp_strip_all_tags( $promo->title ) ) : __( 'Khuyến mãi HOT', 'tienphuc-v2' );
	$on_sale  = tps_popup_sale_count();
	$logo_id  = tps_header_logo_id();
	$hotline  = tps_hotline();
	?>
	<div class="tps-popup" id="tps-popup" hidden>
		<div class="tps-popup__overlay" data-tps-popup-close></div>
		<div class="tps-popup__dialog" role="dialog" aria-modal="true" aria-labelledby="tps-popup-title">
			<button type="button" class="tps-popup__close" data-tps-popup-close aria-label="<?php esc_attr_e( 'Đóng', 'tienphuc-v2' ); ?>">&times;</button>

			<div class="tps-popup__promo">
				<?php if ( $logo_id ) : ?>
					<?php echo wp_get_attachment_image( $logo_id, 'thumbnail', false, array( 'class' => 'tps-popup__logo', 'alt' => '' ) ); ?>
				<?php endif; ?>
				<p class="tps-popup__kicker"><?php echo esc_html( $title ); ?></p>
				<?php if ( $on_sale > 0 ) : ?>
					<p class="tps-popup__big">
						<strong><?php echo esc_html( number_format_i18n( $on_sale ) ); ?></strong>
						<span><?php esc_html_e( 'sản phẩm đang giảm giá', 'tienphuc-v2' ); ?></span>
					</p>
				<?php endif; ?>
				<p class="tps-popup__tagline"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
			</div>

			<div class="tps-popup__form">
				<p class="tps-popup__title" id="tps-popup-title"><?php esc_html_e( 'Hãy để lại thông tin để nhận ngay ưu đãi.', 'tienphuc-v2' ); ?></p>
				<?php echo do_shortcode( '[contact-form-7 id="' . tps_popup_form_id() . '" html_class="tps-popup__cf7"]' ); // phpcs:ignore WordPress.Security.EscapeOutput -- CF7 output. ?>
				<?php if ( $hotline['tel'] !== '' ) : ?>
					<p class="tps-popup__hotline">
						<?php esc_html_e( 'Hoặc gọi ngay:', 'tienphuc-v2' ); ?>
						<a href="<?php echo esc_url( 'tel:' . $hotline['tel'] ); ?>"><?php echo esc_html( $hotline['label'] ); ?></a>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'tps_popup_render', 5 );
