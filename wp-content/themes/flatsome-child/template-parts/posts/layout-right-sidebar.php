<div class="container">
	<?php if (function_exists('rank_math_the_breadcrumbs')) rank_math_the_breadcrumbs(); ?>
</div>
<?php
	if ( is_category() ) :
	global $wp;
	$link = home_url( $wp->request ) .'/';
		$terms = get_terms( array(
		    'taxonomy' => 'category',
		    'hide_empty' => false,
		) );
		if(!empty($terms)): ?>
			<div class="container">
				<div class="news-category">
					<?php foreach($terms as $item):
						$link_term = get_term_link($item);
						?>
					<a href="<?= get_term_link($item);?>" class="<?php if(strcmp($link,$link_term) == 0){echo 'active';} ?>"><?= $item->name; ?></a>
				<?php endforeach; ?>
				</div>
			</div>
		<?php endif;

 ?>
 <?php endif; ?>
<?php
	//do_action('flatsome_before_blog');
?>

<?php if(!is_single() && flatsome_option('blog_featured') == 'top'){ get_template_part('template-parts/posts/featured-posts'); } ?>

<div class="row row-danhmuc <?php if(flatsome_option('blog_layout_divider')) echo 'row-divided ';?>">

	<div class="large-9 col">
	<?php if(!is_single() && flatsome_option('blog_featured') == 'content'){ get_template_part('template-parts/posts/featured-posts'); } ?>
	<?php
		if(is_single()){
			get_template_part( 'template-parts/posts/single');
			comments_template();
		} elseif(flatsome_option('blog_style_archive') && (is_archive() || is_search())){
			get_template_part( 'template-parts/posts/archive', flatsome_option('blog_style_archive') );
		} else {
			get_template_part( 'template-parts/posts/archive', flatsome_option('blog_style') );
		}
	?>
	</div>
	<div class="post-sidebar large-3 col">
		<?php flatsome_sticky_column_open( 'blog_sticky_sidebar' ); ?>
		<?php get_sidebar(); ?>
		<?php flatsome_sticky_column_close( 'blog_sticky_sidebar' ); ?>
	</div>
</div>

<?php
	do_action('flatsome_after_blog');
?>
