<?php
/**
 * Cart page: plain header and footer, Vietnamese labels, quantity auto-update.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is this the cart page?
 *
 * @return bool
 */
function tps_is_cart_page() {
	return function_exists( 'is_cart' ) && is_cart();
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
					echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager' ) );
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
		'Remove this item'              => 'Xóa sản phẩm này',
		'%s removed.'                   => 'Đã xóa %s.',
		'Undo?'                         => 'Khôi phục?',
		'Cart updated.'                 => 'Đã cập nhật giỏ hàng.',
		'Checkout details'              => 'Chi tiết thanh toán',
		'Order Complete'                => 'Đơn hàng hoàn tất',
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
	if ( ! tps_is_cart_page() ) {
		return;
	}
	?>
	<script>
	jQuery(function ($) {
		var timer;
		document.body.classList.add("tps-autocart");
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
