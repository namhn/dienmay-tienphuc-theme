<?php
/**
 * The template for displaying the footer.
 *
 * @package flatsome
 */

global $flatsome_opt;
?>

</main>

<footer id="footer" class="footer-wrapper tp-footer">

	<?php do_action('flatsome_footer'); ?>

</footer>

</div>

<div id="tskt" class="lightbox-by-id lightbox-content mfp-hide lightbox-white " style="max-width:700px ;padding:20px">
	<h2>Thông số kỹ thuật</h2>
	<?php $product_tskt = @get_field('product_tskt',get_the_ID()); 
	if(!empty($product_tskt)):
		echo $product_tskt;
	endif;
	?>
</div>
<?php wp_footer(); ?>

</body>
</html>
