<?php
/**
 * Tiến Phúc header. Replaces the Flatsome header builder markup in the child theme.
 *
 * Cart, account and product search still use Flatsome and WooCommerce templates.
 *
 * @package Flatsome_Child
 */

defined( 'ABSPATH' ) || exit;

$category_label = get_theme_mod( 'header_tp_vertical_menu_title', __( 'Danh mục sản phẩm', 'flatsome' ) );
$has_catalog    = has_nav_menu( 'tp_vertical_menu' );
$has_primary    = has_nav_menu( 'primary' );
$show_shop      = function_exists( 'is_woocommerce_activated' ) && is_woocommerce_activated();
?>
<div class="tp-header__shell">
	<div id="logo" class="tp-header__logo">
		<?php get_template_part( 'template-parts/header/partials/element', 'logo' ); ?>
	</div>

	<div class="tp-header__search header-search-form">
		<?php
		if ( $show_shop && function_exists( 'get_product_search_form' ) ) {
			get_product_search_form();
		} else {
			get_search_form();
		}
		?>
	</div>

	<?php tp_header_hotline_markup(); ?>

	<?php if ( $show_shop ) : ?>
		<ul class="tp-header__tools nav header-nav">
			<?php get_template_part( 'template-parts/header/partials/element', 'account' ); ?>
			<?php get_template_part( 'template-parts/header/partials/element', 'cart' ); ?>
		</ul>
	<?php endif; ?>

	<?php if ( $has_catalog || $has_primary ) : ?>
		<div class="tp-header__bar">
			<details class="tp-header__mega">
				<summary class="tp-header__menu-button">
					<span class="tp-header__menu-icon" aria-hidden="true"></span>
					<?php echo esc_html( $category_label ); ?>
				</summary>
				<div class="tp-header__mega-panel">
					<?php if ( $has_catalog ) : ?>
						<nav class="tp-header__catalog" aria-label="<?php echo esc_attr( $category_label ); ?>">
							<?php tp_header_render_menu( 'tp_vertical_menu', 'catalog' ); ?>
						</nav>
					<?php endif; ?>
					<?php if ( $has_primary ) : ?>
						<nav class="tp-header__drawer-links" aria-label="<?php esc_attr_e( 'Mobile menu', 'flatsome' ); ?>">
							<?php tp_header_render_menu( 'primary', 'drawer' ); ?>
						</nav>
					<?php endif; ?>
				</div>
			</details>

			<?php if ( $has_primary ) : ?>
				<nav class="tp-header__primary" aria-label="<?php esc_attr_e( 'Main menu', 'flatsome' ); ?>">
					<?php tp_header_render_menu( 'primary', 'primary' ); ?>
				</nav>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
