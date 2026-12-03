<?php
/**
 * Homepage in the TPS layout.
 *
 * The page set as "Trang chủ" still controls SEO meta (Rank Math). Its
 * UX Builder body is replaced by these data-driven sections; the slider
 * stays editable in "Cài đặt website" (ACF th_home_slider).
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<div id="content" class="tps-home" role="main">
	<h1 class="screen-reader-text"><?php echo esc_html( get_bloginfo( 'name' ) . ' – ' . get_bloginfo( 'description' ) ); ?></h1>
	<?php tps_home_hero(); ?>
	<div class="tps-container">
		<?php
		tps_home_promos();
		tps_home_deals();
		tps_home_icons();
		tps_home_hot_sale();
		tps_home_category_blocks();
		tps_home_news();
		?>
	</div>
	<?php tps_home_keywords(); ?>
</div>
<?php
get_footer();
