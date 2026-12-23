<!DOCTYPE html>
<html <?php language_attributes(); ?> class="<?php flatsome_html_classes(); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<link rel="profile" href="http://gmpg.org/xfn/11" />
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php do_action( 'flatsome_after_body_open' ); ?>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'flatsome' ); ?></a>
<div id="wrapper">
	<?php do_action( 'flatsome_before_header' ); ?>
	<?php if ( tps_is_cart_page() ) : ?>
	<?php tps_plain_header(); ?>
	<?php else : ?>
	<?php tps_campaign_bar(); ?>
	<div class="tps-sticky">
		<header id="header" class="header tps-header <?php flatsome_header_classes(); ?>">
			<div class="header-wrapper">
				<div class="header-bg-color fill"></div>
				<?php get_template_part( 'template-parts/header/header', 'wrapper' ); ?>
			</div>
		</header>
		<?php tps_header_bottom(); ?>
	</div>
	<?php if ( is_page() && ! is_front_page() && function_exists( 'rank_math_the_breadcrumbs' ) ) : ?>
		<div class="rank_math_the_breadcrumbs tps-breadcrumbs">
			<div class="container">
				<?php rank_math_the_breadcrumbs(); ?>
				<?php
				// Info pages (Giới thiệu, Liên hệ, chính sách…) have no heading of their own.
				$tps_no_h1 = ! ( function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() ) )
					&& false === stripos( (string) get_post_field( 'post_content', get_queried_object_id() ), '<h1' );
				if ( $tps_no_h1 ) :
					?>
					<h1 class="tps-page-title" style="margin:6px 0 0;font-size:24px;line-height:1.3;font-weight:800;color:var(--tps-navy,#1f2a6b)"><?php echo esc_html( get_the_title( get_queried_object_id() ) ); ?></h1>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
	<?php endif; ?>
	<?php do_action( 'flatsome_after_header' ); ?>
	<main id="main" class="<?php flatsome_main_classes(); ?>">
