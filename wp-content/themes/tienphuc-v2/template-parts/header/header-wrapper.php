<?php
/**
 * Main header row: logo, search, hotline, cart.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

$show_shop = function_exists( 'is_woocommerce_activated' ) && is_woocommerce_activated();
$hotline   = tps_hotline();
$logo_id   = tps_header_logo_id();
?>
<div class="tps-header__main">
	<a href="#" class="tps-header__menu-toggle show-for-medium" data-open="#main-menu" data-pos="left" data-bg="main-menu-overlay" aria-label="<?php esc_attr_e( 'Menu', 'flatsome' ); ?>" aria-controls="main-menu" aria-expanded="false">
		<i class="icon-menu" aria-hidden="true"></i>
	</a>

	<div class="tps-header__logo" id="logo">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php
			if ( $logo_id ) {
				// Shown at most 60px high (tps-header.css): the 300px size covers
				// sharp screens; the full file was 372 KB.
				echo wp_get_attachment_image(
					$logo_id,
					'medium',
					false,
					array(
						'class'   => 'tps-header__logo-img',
						'alt'     => get_bloginfo( 'name' ),
						'sizes'   => '64px',
						'loading' => 'eager',
					)
				);
			} else {
				echo '<span class="tps-header__logo-text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
			}
			// Shop name and slogan beside the logo (tps-header.css).
			$tps_brand = array_map( 'trim', preg_split( '/[\/|]/', get_bloginfo( 'name' ), 2 ) );
			if ( $logo_id && '' !== $tps_brand[0] ) {
				echo '<span class="tps-header__brand"><strong>' . esc_html( $tps_brand[0] ) . '</strong>';
				if ( ! empty( $tps_brand[1] ) ) {
					echo '<small>' . esc_html( $tps_brand[1] ) . '</small>';
				}
				echo '</span>';
			}
			?>
		</a>
	</div>

	<div class="tps-header__search header-search-form">
		<?php
		if ( $show_shop ) {
			get_product_search_form();
		} else {
			get_search_form();
		}
		?>
	</div>

	<?php if ( $hotline['tel'] !== '' ) : ?>
		<a class="tps-header__hotline" href="<?php echo esc_url( 'tel:' . $hotline['tel'] ); ?>">
			<i class="icon-phone" aria-hidden="true"></i> <?php echo esc_html( $hotline['label'] ); ?>
		</a>
	<?php endif; ?>

	<?php
	if ( $show_shop ) {
		tps_header_cart();
	}
	?>
</div>
