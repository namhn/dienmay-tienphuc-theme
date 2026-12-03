<?php
/**
 * Front page. Products, prices and images come from WooCommerce.
 *
 * Existing shortcodes stay registered and are still called here.
 *
 * @package Flatsome_Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="tp-home">
	<section class="tp-home__hero">
		<div class="tp-home__hero-grid">
			<div class="tp-home__hero-cats">
				<?php tp_home_render_categories(); ?>
			</div>
			<div class="tp-home__hero-slider">
				<?php echo do_shortcode( '[echo_home_slider]' ); ?>
			</div>
		</div>
	</section>

	<section class="tp-home__section">
		<div class="tp-home__head">
			<h2>Danh mục ngành hàng</h2>
		</div>
		<?php tp_home_render_categories(); ?>
	</section>

	<?php
	tp_home_render_section( 'Sản phẩm khuyến mãi', array(), tp_home_sale_products( 8 ) );

	$pool = array();
	foreach ( tp_home_sections() as $section ) {
		$cache_key = implode( '|', $section['slugs'] );
		if ( ! isset( $pool[ $cache_key ] ) ) {
			$limit              = isset( $section['filter'] ) ? 24 : 8;
			$pool[ $cache_key ] = tp_home_products_by_categories( $section['slugs'], $limit );
		}

		$products = $pool[ $cache_key ];
		if ( isset( $section['filter'] ) && 'dryer' === $section['filter'] ) {
			$products = array_values( array_filter( $products, 'tp_home_is_dryer' ) );
			$products = array_slice( $products, 0, 8 );
		} elseif ( isset( $section['filter'] ) && 'washer' === $section['filter'] ) {
			$products = array_values(
				array_filter(
					$products,
					static function ( $product ) {
						return ! tp_home_is_dryer( $product );
					}
				)
			);
			$products = array_slice( $products, 0, 8 );
		}

		tp_home_render_section( $section['title'], $section['slugs'], $products );
	}

	tp_home_render_brands();
	tp_home_render_news();

	$recent = do_shortcode( '[recently_viewed_products]' );
	if ( is_string( $recent ) && trim( wp_strip_all_tags( $recent ) ) !== '' ) {
		echo '<section class="tp-home__section"><div class="tp-home__head"><h2>Sản phẩm đã xem</h2></div>' . $recent . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	?>
</div>
<?php
get_footer();
