<?php
/**
 * Cart, checkout and order-complete pages: plain header and footer,
 * Vietnamese labels, quantity auto-update, short checkout form.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is this the cart, checkout or order-complete page? They share the plain
 * header, the steps and the short footer.
 *
 * @return bool
 */
function tps_is_cart_page() {
	return function_exists( 'is_cart' ) && ( is_cart() || is_checkout() );
}

/**
 * Header with only the logo.
 */
function tps_plain_header() {
	$logo_id = tps_header_logo_id();
	?>
	<header id="header" class="header tps-plainhead">
		<div class="container">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php
				if ( $logo_id ) {
					// Drawn 62px high (tps-cart.css): without sizes phones took the 600px file.
					echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager', 'sizes' => '64px' ) );
				} else {
					echo esc_html( get_bloginfo( 'name' ) );
				}
				?>
			</a>
		</div>
	</header>
	<?php
}

/**
 * Cart wording. The WooCommerce Vietnamese language files are not installed.
 *
 * @param string $translation Current translation.
 * @param string $text        Source text.
 * @param string $domain      Text domain.
 * @return string
 */
function tps_cart_gettext( $translation, $text, $domain ) {
	static $map = array(
		'Product'                       => 'Sản phẩm',
		'Price'                         => 'Giá',
		'Quantity'                      => 'Số lượng',
		'%s quantity'                   => 'Số lượng %s',
		'Subtotal'                      => 'Tạm tính',
		'Total'                         => 'Tổng',
		'Cart totals'                   => 'Tổng cộng giỏ hàng',
		'Proceed to checkout'           => 'Tiến hành thanh toán',
		'Continue shopping'             => 'Tiếp tục xem sản phẩm',
		'Update cart'                   => 'Cập nhật giỏ hàng',
		'Coupon'                        => 'Mã ưu đãi',
		'Coupon:'                       => 'Mã ưu đãi:',
		'Coupon code'                   => 'Nhập mã giảm giá',
		'Apply coupon'                  => 'Áp dụng',
		'Return to shop'                => 'Quay trở lại cửa hàng',
		'Your cart is currently empty.' => 'Chưa có sản phẩm nào trong giỏ hàng.',
		'Checkout is not available whilst your cart is empty.' => 'Giỏ hàng đang trống nên chưa thể thanh toán.',
		'Remove this item'              => 'Xóa sản phẩm này',
		'%s removed.'                   => 'Đã xóa %s.',
		'Undo?'                         => 'Khôi phục?',
		'Cart updated.'                 => 'Đã cập nhật giỏ hàng.',
		'Checkout details'              => 'Chi tiết thanh toán',
		'Order Complete'                => 'Đơn hàng hoàn tất',
		'Shopping Cart'                 => 'Giỏ hàng',
		// Checkout.
		'Have a coupon?'                => 'Bạn có mã giảm giá?',
		'Click here to enter your code' => 'Bấm vào đây để nhập mã',
		'If you have a coupon code, please apply it below.' => 'Nhập mã giảm giá nếu có.',
		'Billing details'               => 'Thông tin người nhận',
		'Billing &amp; Shipping'        => 'Thông tin người nhận',
		'Additional information'        => 'Thông tin thêm',
		'Your order'                    => 'Đơn hàng của bạn',
		'Place order'                   => 'Đặt hàng',
		'optional'                      => 'không bắt buộc',
		'%s is a required field.'       => 'Vui lòng nhập %s.',
		'%s is not a valid phone number.' => '%s không đúng.',
		'%s is not a valid email address.' => '%s không đúng.',
		'Please read and accept the terms and conditions to proceed with your order.' => 'Vui lòng đọc và đồng ý điều khoản để đặt hàng.',
		// Order complete.
		'Thank you. Your order has been received.' => 'Cảm ơn quý khách! Đơn hàng đã được tiếp nhận.',
		'Order number:'                 => 'Mã đơn hàng:',
		'Date:'                         => 'Ngày đặt:',
		'Email:'                        => 'Email:',
		'Total:'                        => 'Tổng cộng:',
		'Payment method:'               => 'Thanh toán:',
		'Order details'                 => 'Chi tiết đơn hàng',
		'Subtotal:'                     => 'Tạm tính:',
		'Note:'                         => 'Ghi chú:',
		'Billing address'               => 'Thông tin người nhận',
	);
	if ( ( 'woocommerce' === $domain || 'flatsome' === $domain ) && isset( $map[ $text ] ) && ( ! is_admin() || wp_doing_ajax() ) ) {
		return $map[ $text ];
	}
	return $translation;
}
add_filter( 'gettext', 'tps_cart_gettext', 20, 3 );

/**
 * Update the cart as soon as a quantity changes, so no button is needed.
 */
function tps_cart_script() {
	if ( ! function_exists( 'is_cart' ) || ! is_cart() ) {
		return;
	}
	?>
	<script>
	jQuery(function ($) {
		var timer;
		$(document.body).on("change input", ".woocommerce-cart-form input.qty", function () {
			clearTimeout(timer);
			if (this.value === "") { return; }
			timer = setTimeout(function () {
				$('.woocommerce-cart-form [name="update_cart"]').prop("disabled", false).trigger("click");
			}, 700);
		});
	});
	</script>
	<?php
}
add_action( 'wp_footer', 'tps_cart_script', 50 );

/**
 * The "Update cart" button is hidden once scripts run (tps-cart.css), since a
 * quantity change updates the cart by itself. Marking the page this early,
 * before anything is drawn, keeps the totals from jumping up when the button
 * goes; without scripts the button stays.
 */
function tps_cart_autocart_class() {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		echo '<script>document.body.classList.add("tps-autocart")</script>' . "\n";
	}
}
add_action( 'wp_body_open', 'tps_cart_autocart_class', 1 );

/**
 * "Billing First name is a required field": WooCommerce adds "Billing" in
 * front of the field name; the form has one address, so drop it.
 *
 * @param string $translation Current translation.
 * @param string $text        Source text.
 * @param string $context     Context.
 * @param string $domain      Text domain.
 * @return string
 */
function tps_cart_gettext_context( $translation, $text, $context, $domain ) {
	if ( 'woocommerce' === $domain && 'checkout-validation' === $context && 'Billing %s' === $text && ! is_admin() ) {
		return '%s';
	}
	return $translation;
}
add_filter( 'gettext_with_context', 'tps_cart_gettext_context', 20, 4 );

/**
 * Short checkout form, as in the design brief: full name, phone, delivery
 * address, optional email and a note. The shop only sells in Vietnam, so the
 * country is sent as a hidden VN; company, second address line, city, state
 * and postcode are not asked.
 *
 * @param array $fields Checkout fields by group.
 * @return array
 */
function tps_checkout_fields( $fields ) {
	if ( empty( $fields['billing'] ) ) {
		return $fields;
	}
	$billing = $fields['billing'];
	foreach ( array( 'billing_last_name', 'billing_company', 'billing_address_2', 'billing_city', 'billing_state', 'billing_postcode' ) as $key ) {
		unset( $billing[ $key ] );
	}
	$set = array(
		'billing_first_name' => array(
			'label'        => 'Họ và tên',
			'placeholder'  => 'Ví dụ: Nguyễn Văn An',
			'required'     => true,
			'class'        => array( 'form-row-wide' ),
			'autocomplete' => 'name',
			'priority'     => 10,
		),
		'billing_phone'      => array(
			'label'       => 'Số điện thoại',
			'placeholder' => 'Ví dụ: 0912 345 678',
			'required'    => true,
			'class'       => array( 'form-row-first' ),
			'priority'    => 20,
		),
		'billing_email'      => array(
			'label'       => 'Email',
			'placeholder' => 'Để nhận email xác nhận đơn',
			'required'    => false,
			'class'       => array( 'form-row-last' ),
			'priority'    => 30,
		),
		'billing_address_1'  => array(
			'label'       => 'Địa chỉ nhận hàng',
			'placeholder' => 'Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố',
			'required'    => true,
			'class'       => array( 'form-row-wide' ),
			'priority'    => 40,
		),
		'billing_country'    => array(
			'type'     => 'hidden',
			'label'    => '',
			'default'  => 'VN',
			'required' => false,
			'class'    => array( 'tps-hidden-field' ),
			'priority' => 50,
		),
	);
	foreach ( $set as $key => $props ) {
		if ( isset( $billing[ $key ] ) ) {
			$billing[ $key ] = array_merge( $billing[ $key ], $props );
		}
	}
	uasort(
		$billing,
		function ( $a, $b ) {
			return ( $a['priority'] ?? 100 ) <=> ( $b['priority'] ?? 100 );
		}
	);
	$fields['billing'] = $billing;
	if ( isset( $fields['order']['order_comments'] ) ) {
		$fields['order']['order_comments']['label']       = 'Ghi chú';
		$fields['order']['order_comments']['placeholder'] = 'Ví dụ: giờ nhận hàng, cần lắp đặt, gọi trước khi giao…';
	}
	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'tps_checkout_fields', 20 );

/**
 * The hidden country is always Vietnam.
 *
 * @param mixed  $value Value.
 * @param string $input Field key.
 * @return mixed
 */
function tps_checkout_country_value( $value, $input ) {
	return 'billing_country' === $input ? 'VN' : $value;
}
add_filter( 'woocommerce_checkout_get_value', 'tps_checkout_country_value', 10, 2 );

/**
 * Cart photos are drawn 76px wide (tps-cart.css): a 75px slot takes the
 * 150px crop on phones instead of the 300px-600px files.
 *
 * @param string $html Product image tag.
 * @return string
 */
function tps_cart_thumb_sizes( $html ) {
	return (string) preg_replace( '/\ssizes="[^"]*"/', ' sizes="75px"', $html, 1 );
}
add_filter( 'woocommerce_cart_item_thumbnail', 'tps_cart_thumb_sizes' );

/**
 * Vietnamese page titles: the WooCommerce page is named "Checkout".
 *
 * @param string $title Document title.
 * @return string
 */
function tps_checkout_title( $title ) {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) {
		return $title;
	}
	$name = is_wc_endpoint_url( 'order-received' ) ? 'Đặt hàng thành công' : 'Thanh toán';
	return preg_replace( '/^Checkout\b/u', $name, (string) $title );
}
add_filter( 'rank_math/frontend/title', 'tps_checkout_title', 20 );
add_filter( 'pre_get_document_title', 'tps_checkout_title', 20 );

/**
 * "Quay trở lại cửa hàng" on the empty cart goes to the home page.
 *
 * @return string
 */
function tps_return_to_shop_url() {
	return home_url( '/' );
}
add_filter( 'woocommerce_return_to_shop_redirect', 'tps_return_to_shop_url' );
