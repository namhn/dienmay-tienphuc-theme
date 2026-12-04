<?php
/**
 * Legacy flatsome-child bootstrap.
 * Uses __DIR__ so this file can also be loaded from tienphuc-storefront (A4).
 */
$tp_legacy_dir = __DIR__;
$tp_legacy_uri = get_theme_root_uri() . '/flatsome-child';

require_once $tp_legacy_dir . '/inc/class-tp-header-nav-walker.php';
require_once $tp_legacy_dir . '/inc/tp-header.php';
require_once $tp_legacy_dir . '/inc/tp-home.php';

add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );
add_filter( 'use_widgets_block_editor', '__return_false' );
if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title' => 'Cài đặt website',
        'menu_title' => 'Cài đặt website',
        'menu_slug' => 'website-general-settings',
        'capability' => 'edit_posts',
        'redirect' => false
    ));
}
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
add_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 15 );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
add_action( 'flatsome_products_before_new', 'woocommerce_taxonomy_archive_description',5 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );


if (!function_exists('az_wp_enqueue_script')):
    function az_wp_enqueue_script()
    {
       
        $tp_uri = get_theme_root_uri() . '/flatsome-child';
        wp_enqueue_style('slick-css', $tp_uri . '/slick/slick.css');
        wp_enqueue_style('slick-theme', $tp_uri . '/slick/slick-theme.css');
        wp_enqueue_style('fontawesome', $tp_uri . '/font-awesome/css/font-awesome.css');

        wp_enqueue_script('slick-js', $tp_uri . '/slick/slick.js', array(), '1.0.0', true);
        wp_enqueue_script('jsthem', $tp_uri . '/jsthem.js', array(), '1.0.0', true);
    }

    add_action('wp_enqueue_scripts', 'az_wp_enqueue_script', 1);

endif;

if (!function_exists('tp_enqueue_foundation')):
    function tp_enqueue_foundation()
    {
        $dir = get_theme_root() . '/flatsome-child/assets/css/tp-foundation.css';
        $uri = get_theme_root_uri() . '/flatsome-child/assets/css/tp-foundation.css';
        $version = file_exists($dir) ? (string) filemtime($dir) : '1.0.0';

        wp_enqueue_style(
            'tp-foundation',
            $uri,
            array('flatsome-style'),
            $version
        );
    }

    add_action('wp_enqueue_scripts', 'tp_enqueue_foundation', 20);

endif;
if (!function_exists('home_slider')):

    function home_slider() {

        $slider = get_field('th_home_slider','option');
        ob_start(); ?>
        <?php if(!empty($slider)):?>
            <?php
                if ( wp_is_mobile() ) { ?>
                   
                   <div class="row large-columns-1 medium-columns- small-columns- row-collapse slider row-slider slider-nav-simple is-draggable flickity-enabled"
                        data-flickity-options='{"imagesLoaded": true, "groupCells": "100%", "dragThreshold" : 5, "cellAlign": "left","wrapAround": true,"prevNextButtons": true,"percentPosition": true,"pageDots": true, "rightToLeft": false, "autoPlay" : false}'
                        >
                        <?php foreach($slider as $item){?>
                            <div class="col">
                                <div class="box has-hover gallery-box box-none">
                                    <div class="box-image image-cover" style="padding-top:56.25%;">
                                        <img src="<?= $item['img']['url'];?>">
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php }else{ ?>
                    <div class="th_home_slider">
                        <div class="list-post ">
                            <div class="slider-for">
                                <?php foreach($slider as $item){?>
                                    <a href="<?= $item['link'];?>" class="item" title="<?= $item['link'];?>">
                                        <img src="<?= $item['img']['url'];?>" alt="<?= $item['img']['alt'];?>">
                                    </a>
                                <?php } ?>
                            </div>
                            <div class="slider-nav">
                                <?php foreach($slider as $item){?>
                                    <div class="item_nav">
                                        <span><?= $item['title'];?></span>

                                    </div>
                                <?php } ?>
                            </div>

                        </div>
                    </div>
                <?php }
                ?>
            
        <?php endif; ?>
        <?php  $list_post = ob_get_contents(); //Lấy toàn bộ nội dung phía trên bỏ vào biến $list_post để return

        ob_end_clean();

        return $list_post;
    }
    add_shortcode('echo_home_slider', 'home_slider');
endif;

add_shortcode( 'recently_viewed_products', 'bbloomer_recently_viewed_shortcode' );
function bbloomer_recently_viewed_shortcode() {
  
   $viewed_products = ! empty( $_COOKIE['woocommerce_recently_viewed'] ) ? (array) explode( '|', wp_unslash( $_COOKIE['woocommerce_recently_viewed'] ) ) : array();
   $viewed_products = array_reverse( array_filter( array_map( 'absint', $viewed_products ) ) );
   if ( empty( $viewed_products ) ) return;
   $title = '';
   $product_ids = implode( ",", $viewed_products );
   return  $title . do_shortcode("[ux_products columns__sm='2' columns__md='4'  columns='5' ids='$product_ids' slider_nav_style='simple']");   
}

if (!function_exists('woo_bestseller')):
    function woo_bestseller() {
        ob_start(); 
            $args = array(
            'post_type' => 'product',
            'meta_key' => 'total_sales',
            'orderby' => 'meta_value_num',
            'posts_per_page' => 8,
        );
        $bestseller = get_posts($args);
        if(!empty($bestseller)):
            $ids = wp_list_pluck($bestseller , 'ID' );
            $ids = implode(',', $ids);
        ?>
        <?= do_shortcode('[ux_products columns="6" slider_nav_style="simple" slider_nav_position="outside" ids="' . $ids . '"]'); ?>
        <?php endif; ?>
        <?php  $list_post = ob_get_contents(); //Lấy toàn bộ nội dung phía trên bỏ vào biến $list_post để return
        ob_end_clean();
        return $list_post;
    }
    add_shortcode('ewoo_bestseller', 'woo_bestseller');
endif;

if (!function_exists('get_pr_info')):
    function get_pr_info() {
        ob_start();
        $product_tskt = @get_field('product_tskt',get_the_ID());
        $product_km = @get_field('product_km',get_the_ID());
        $product_camket = @get_field('product_camket',get_the_ID());
          ?>
        <?php if(!empty($product_camket)): ?>
            <div class="static-html vungchon1">
                <span class="title">CAM KẾT CỦA Điện Máy Tiến Phúc</span>
                <?=  $product_camket; ?>
            </div>
        <?php endif; ?>
        <?php if(!empty($product_km)): ?>
            <div class="special-offer">
                <div class="title"><i class="fa fa-gift" aria-hidden="true"></i>Khuyến mãi</div>
                <?=  $product_km; ?>
            </div>
        <?php endif; ?>
        
              
        <?php  $list_post = ob_get_contents(); //Lấy toàn bộ nội dung phía trên bỏ vào biến $list_post để return
        ob_end_clean();
        return $list_post;
    }
    add_shortcode('e_pr_info', 'get_pr_info');
endif;

add_filter( 'woocommerce_product_tabs', 'woo_new_product_tab' );
function woo_new_product_tab( $tabs ) {
    
    // Adds the new tab
    
    $tabs['test_tab'] = array(
        'title'     => __( 'Thông số kỹ thuật', 'woocommerce' ),
        'priority'  => 10,
        'callback'  => 'woo_new_product_tab_content'
    );

    return $tabs;

}
function woo_new_product_tab_content() {
    $product_tskt = @get_field('product_tskt',get_the_ID());
    echo $product_tskt;
 ?>   
<?php }

add_action('wp_footer','devvn_readmore_flatsome');
function devvn_readmore_flatsome(){
    ?>
    <style>
        .single-product div#tab-description {
            overflow: hidden;
            position: relative;
            padding-bottom: 25px;
        }
        .single-product .tab-panels div#tab-description.panel:not(.active) {
            height: 0 !important;
        }
        .devvn_readmore_flatsome {
            text-align: center;
            cursor: pointer;
            position: absolute;
            z-index: 10;
            bottom: 0;
            width: 100%;
            background: #fff;
        }
        .devvn_readmore_flatsome:before {
            height: 55px;
            margin-top: -45px;
            content: "";
            background: -moz-linear-gradient(top, rgba(255,255,255,0) 0%, rgba(255,255,255,1) 100%);
            background: -webkit-linear-gradient(top, rgba(255,255,255,0) 0%,rgba(255,255,255,1) 100%);
            background: linear-gradient(to bottom, rgba(255,255,255,0) 0%,rgba(255,255,255,1) 100%);
            filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ffffff00', endColorstr='#ffffff',GradientType=0 );
            display: block;
        }
        .devvn_readmore_flatsome a {
            color: #318A00;
            display: block;
        }
        .devvn_readmore_flatsome a:after {
            content: '';
            width: 0;
            right: 0;
            border-top: 6px solid #318A00;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            display: inline-block;
            vertical-align: middle;
            margin: -2px 0 0 5px;
        }
        .devvn_readmore_flatsome_less a:after {
            border-top: 0;
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-bottom: 6px solid #318A00;
        }
        .devvn_readmore_flatsome_less:before {
            display: none;
        }
    </style>
    <script>
        (function($){
            $(document).ready(function(){
                $(window).on('load', function(){
                    if($('.single-product div#tab-description').length > 0){
                        var wrap = $('.single-product div#tab-description');
                        var current_height = wrap.height();
                        var your_height = 600;
                        if(current_height > your_height){
                            wrap.css('height', your_height+'px');
                            wrap.append(function(){
                                return '<div class="devvn_readmore_flatsome devvn_readmore_flatsome_more"><a title="Xem thêm" href="javascript:void(0);">Xem thêm</a></div>';
                            });
                            wrap.append(function(){
                                return '<div class="devvn_readmore_flatsome devvn_readmore_flatsome_less" style="display: none;"><a title="Xem thêm" href="javascript:void(0);">Thu gọn</a></div>';
                            });
                            $('body').on('click','.devvn_readmore_flatsome_more', function(){
                                wrap.removeAttr('style');
                                $('body .devvn_readmore_flatsome_more').hide();
                                $('body .devvn_readmore_flatsome_less').show();
                            });
                            $('body').on('click','.devvn_readmore_flatsome_less', function(){
                                wrap.css('height', your_height+'px');
                                $('body .devvn_readmore_flatsome_less').hide();
                                $('body .devvn_readmore_flatsome_more').show();
                            });
                        }
                    }
                });
            })
        })(jQuery)
    </script>
    <?php
}

add_action('woocommerce_after_add_to_cart_button','devvn_quickbuy_after_addtocart_button');
function devvn_quickbuy_after_addtocart_button(){
    global $product;
    ?>
    <style>
        .devvn-quickbuy button.single_add_to_cart_button.loading:after {
            display: none;
        }
        .devvn-quickbuy button.single_add_to_cart_button.button.alt.loading {
            color: #fff;
            pointer-events: none !important;
        }
        .devvn-quickbuy button.buy_now_button {
            position: relative;
            color: rgba(255,255,255,0.05);
        }
        .devvn-quickbuy button.buy_now_button:after {
            animation: spin 500ms infinite linear;
            border: 2px solid #fff;
            border-radius: 32px;
            border-right-color: transparent !important;
            border-top-color: transparent !important;
            content: "";
            display: block;
            height: 16px;
            top: 50%;
            margin-top: -8px;
            left: 50%;
            margin-left: -8px;
            position: absolute;
            width: 16px;
        }
    </style>
    <button type="button" class="button buy_now_button">
        <?php _e('Mua ngay', 'devvn'); ?>
        <span>Giao hàng tận nơi</span>
    </button>
    <input type="hidden" name="is_buy_now" class="is_buy_now" value="0" autocomplete="off"/>
    <script>
        jQuery(document).ready(function(){
            jQuery('body').on('click', '.buy_now_button', function(e){
                e.preventDefault();
                var thisParent = jQuery(this).parents('form.cart');
                if(jQuery('.single_add_to_cart_button', thisParent).hasClass('disabled')) {
                    jQuery('.single_add_to_cart_button', thisParent).trigger('click');
                    return false;
                }
                thisParent.addClass('devvn-quickbuy');
                jQuery('.is_buy_now', thisParent).val('1');
                jQuery('.single_add_to_cart_button', thisParent).trigger('click');
            });
        });
    </script>
    <?php
}
add_filter('woocommerce_add_to_cart_redirect', 'redirect_to_checkout');
function redirect_to_checkout($redirect_url) {
    if (isset($_REQUEST['is_buy_now']) && $_REQUEST['is_buy_now']) {
        $redirect_url = wc_get_checkout_url(); //or wc_get_cart_url()
    }
    return $redirect_url;
}

if (!function_exists('product_banchay')):
    function product_banchay(){
        $product_banchay = get_field('product_banchay',get_the_ID());
        if(!empty($product_banchay )):
        ?>
        <div class="sdm-banchay">
          <img src="<?= get_stylesheet_directory_uri();?>/images/sdm-banchay.png">
        </div>
    <?php endif; ?>
    <?php }
    add_action('flatsome_product_box_tools_top', 'product_banchay', 5);
endif;

if (!function_exists('loai_sp')):
    function loai_sp(){
        $product_banchay = get_field('product_banchay',get_the_ID());
        if(!empty($product_banchay )):
        ?>
        ádfasdf
    <?php endif; ?>
    <?php }
    add_action('woocommerce_template_single_title', 'loai_sp', 50);
endif;

if (!function_exists('product_uudaikhung')):
    function product_uudaikhung(){
        $product_uudaikhung = get_field('product_uudaikhung',get_the_ID()); ?>
        <div class="status-2020">
                    <?php if(!empty($product_uudaikhung )):
                    ?>
                    <div class="uu-dai">
                      <img src="<?= get_stylesheet_directory_uri();?>/images/sdm-uudai.png">
                    </div>
            <?php endif; ?>
        </div>
    <?php }
    add_action('woocommerce_before_shop_loop_item_title', 'product_uudaikhung', 5);
endif;

if (!function_exists('get_baohanh')):
    function get_baohanh() {
        ob_start(); 
        $bh = get_field('product_baohanh',get_the_ID());
        if(!empty($bh)):  ?>
        <div class="product_bh">Bảo hành: <b><?= $bh; ?></b></div>
        <?php endif; ?>
        <?php  $list_post = ob_get_contents(); //Lấy toàn bộ nội dung phía trên bỏ vào biến $list_post để return
        ob_end_clean();
        return $list_post;
    }
    add_shortcode('e_baohanh', 'get_baohanh');
endif;
if (!function_exists('get_title_news')):
    function get_title_news() {
        ob_start(); 
        $loaimau = get_field('product_loaimau',get_the_ID());
      ?>
        <div class="product-title-container is-small">
            <h1 class="product-title product_title entry-title"><?= get_the_title(get_the_ID()); ?><?php if(!empty($loaimau)){ ?><span class="loaimau"><?= $loaimau; ?></span><?php }?></h1>
        </div>
        <?php  ?>
        <?php  $list_post = ob_get_contents(); //Lấy toàn bộ nội dung phía trên bỏ vào biến $list_post để return
        ob_end_clean();
        return $list_post;
    }
    add_shortcode('e_title_news', 'get_title_news');
endif;

function getPostViews($postID, $is_single = true){
   global $post;
   if(!$postID) $postID = $post->ID;
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    if(!$is_single){
        return '<span class="svl_show_count_only">'.$count.' </span>';
    }
    $nonce = wp_create_nonce('devvn_count_post');
    if($count == "0"){
        delete_post_meta($postID, $count_key);
        add_post_meta($postID, $count_key, '0');
        return '<span class="svl_post_view_count" data-id="'.$postID.'" data-nonce="'.$nonce.'">0 </span>';
    }
    return '<span class="svl_post_view_count" data-id="'.$postID.'" data-nonce="'.$nonce.'">'.$count.' </span>';
}
function setPostViews($postID) {
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);
    if($count == "0" || empty($count) || !isset($count)){
        add_post_meta($postID, $count_key, 1);
        update_post_meta($postID, $count_key, 1);
    }else{
        $count++;
        update_post_meta($postID, $count_key, $count);
    }
}
add_action( 'wp_ajax_svl-ajax-counter', 'svl_ajax_callback' );
add_action( 'wp_ajax_nopriv_svl-ajax-counter', 'svl_ajax_callback' );
function svl_ajax_callback() {
    if ( !wp_verify_nonce( $_REQUEST['nonce'], "devvn_count_post")) {
        exit();
    }
    $count = 0;
   if ( isset( $_GET['p'] ) ) {
      global $post;
      $postID = intval($_GET['p']);
      $post = get_post( $postID );
      if($post && !empty($post) && !is_wp_error($post)){
         setPostViews($post->ID);
         $count_key = 'post_views_count';
          $count = get_post_meta($postID, $count_key, true);
      }
   }
   die($count.' ');
}
add_action( 'wp_footer', 'svl_ajax_script', PHP_INT_MAX );
function svl_ajax_script() {
   if(!is_single()) return;
   ?>
   <script>
   (function($){
      $(document).ready( function() {
         $('.svl_post_view_count').each( function( i ) {
            var $id = $(this).data('id');
            var $nonce = $(this).data('nonce');
            var t = this;
            $.get('<?php echo admin_url( 'admin-ajax.php' ); ?>?action=svl-ajax-counter&nonce='+$nonce+'&p='+$id, function( html ) {
               $(t).html( html );
            });
         });
      });
   })(jQuery);
   </script>
   <?php
}
if (!function_exists('baixemnhieu')):
function baixemnhieu() { 
    ob_start();
      $q = new WP_Query(array(
        'post_type'         =>  'post',
        'posts_per_page'    =>  5,
        'meta_key'          =>  'post_views_count',
        'orderby'           =>  'meta_value_num',
        'order'             =>  'DESC'
    ));
      if($q->have_posts()):
        echo '<ul class="baixemnhieuss">';
        $dem  = 1;
        while ($q->have_posts()):$q->the_post(); ?>
            <li class="recent-blog-posts-li">
              <div class="flex-row recent-blog-posts align-top pt-half pb-half">
                <div class="flex-col mr-half">
                    <span class="no"><?= $dem; ?></span>
                </div>
                <div class="flex-col flex-grow">
                    <a href="<?php the_permalink(); ?>" title="Vệ sinh nhà xưởng chuyên nghiệp"><?php the_title() ?></a>
                </div>
              </div>
            </li>
          <?php 
          $dem ++;
        endwhile;
     echo '</ul>';
    endif; wp_reset_query();
    ?>
    <?php  $list_post = ob_get_contents();
    ob_end_clean();
    return $list_post;
}
add_shortcode('ebaixemnhieu', 'baixemnhieu');
endif; 
if (!function_exists('bailienquan')):
function bailienquan() {
    ob_start(); ?>
    <?php 
        $postType = 'post';
            $taxonomyName = 'category';
            $taxonomy = get_the_terms(get_the_ID(), $taxonomyName);
            if ($taxonomy){
               echo '<div class="relatedcat">';
               $category_ids = array();
               foreach($taxonomy as $individual_category) $category_ids[] = $individual_category->term_id;
               $args = array( 
                  'post_type' =>  $postType,
                  'post__not_in' => array(get_the_ID()),
                  'posts_per_page' => 12,
                  'tax_query' => array(
                     array(
                        'taxonomy' => $taxonomyName,
                        'field'    => 'term_id',
                        'terms'    => $category_ids,
                     ),
                  )
               );
               $my_query = new wp_query($args);
               if( $my_query->have_posts() ):
                  echo '<div class="title_relate">Bài viết khác</div><div class="row large-columns-4 medium-columns-2 small-columns-1">';
                  while ($my_query->have_posts()):$my_query->the_post(); ?>
                    <div class="col post-item">
                        <div class="col-inner">
                            <a href="<?= get_the_permalink(); ?>">
                                <div class="box  box-text-bottom box-blog-post has-hover">
                                    <div class="box-image">
                                            <div class="image-cover" style="padding-top:60%;">
                                                <?php the_post_thumbnail( 'medium_large' ); ?>
                                            </div>
                                    </div>
                                    <div class="box-text text-left">
                                        <h5 class="post-title is-small "><?php the_title(); ?></h5>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    
                  <?php  endwhile;
                  echo '</div>';
               endif; wp_reset_query();
               echo '</div>';
            }
    ?>
    <?php  $list_post = ob_get_contents();
    ob_end_clean();
    return $list_post;
}
add_shortcode('ebailienquan', 'bailienquan');
endif;

add_filter('woocommerce_variable_sale_price_html', 'shop_variable_product_price', 10, 2);
add_filter('woocommerce_variable_price_html','shop_variable_product_price', 10, 2 );
function shop_variable_product_price( $price, $product ){
    $variation_min_reg_price = $product->get_variation_regular_price('min', true);
    $variation_min_sale_price = $product->get_variation_sale_price('min', true);
    if ( $product->is_on_sale() && !empty($variation_min_sale_price)){
        if ( !empty($variation_min_sale_price) )
            $price = '<del class="strike">' .  wc_price($variation_min_reg_price) . '</del>
        <ins class="highlight">' .  wc_price($variation_min_sale_price) . '</ins>';
    } else {
        if(!empty($variation_min_reg_price))
            $price = '<ins class="highlight">'.wc_price( $variation_min_reg_price ).'</ins>';
        else
            $price = '<ins class="highlight">'.wc_price( $product->regular_price ).'</ins>';
    }
    return $price;
}


add_action( 'woocommerce_before_single_product', 'move_variations_single_price', 1 );
function move_variations_single_price(){
  global $product, $post;
  if ( $product->is_type( 'variable' ) ) {
    add_action( 'woocommerce_single_product_summary', 'replace_variation_single_price', 10 );
  }
}

function replace_variation_single_price() {
  ?>
    <style>
      .woocommerce-variation-price {
        display: none;
      }
    </style>
    <script>
      jQuery(document).ready(function($) {
        var priceselector = '.product p.price';
        var originalprice = $(priceselector).html();

        $( document ).on('show_variation', function() {
          $(priceselector).html($('.single_variation .woocommerce-variation-price').html());
        });
        $( document ).on('hide_variation', function() {
          $(priceselector).html(originalprice);
        });
      });
    </script>
  <?php
}

if (!function_exists('get_lienket')):
    function get_lienket() {
        ob_start(); 
        $lk = get_field('product_tuychon',get_the_ID());
        if(!empty( $lk)): 
        $btu = get_field('product_tuychonthem',get_the_ID());
        $_product1 = wc_get_product( get_the_ID());
      	$per1 = $_product1->get_price()
         ?>
      	<span class="title" style="margin-bottom: 10px;display: block;"><b>Tùy chọn sản phẩm</b></span>
      	<div class="form_lienket">
      		<div class="item selected-attr-value">
	      			<a href="<?= get_permalink($post->ID )?>">
	      				<span> <span class="checked-config"></span> <?= $btu; ?></span>
	      				<span class="config-price"><?= number_format($per1,0); ?> đ</span>
	      			</a>
	      	</div>
      		<?php foreach($lk as $item):
      			$product_id  = $item['product'];
      			$_product = wc_get_product( $product_id);
      			$per = $_product->get_price();
           		$post   = get_post( $product_id );
      			$btu1 = get_field('product_tuychonthem',$post->ID);
      			?>
	      		<div class="item">
	      			<a href="<?= get_permalink($post->ID )?>">
	      				<span> <span class="checked-config"></span> <?= $btu1; ?></span>
	      				<span class="config-price"> <?= number_format($per,0); ?> đ</span>
	      			</a>
	      		</div>
      	<?php endforeach;?>
      	</div>
        <?php endif; ?>
        <?php  $list_post = ob_get_contents(); 
        ob_end_clean();
        return $list_post;
    }
    add_shortcode('e_lienket', 'get_lienket');
endif;

if (!function_exists('get_tab_product')):
    function get_tab_product($args, $content) {
      	ob_start(); 
        $terms = get_terms( array( 
		    'taxonomy' => 'product_cat',
		    'parent'   => $args['cat_id'],
		    'hide_empty' => false,
		) );
        
        if(!empty($terms)):
        ?>
	        <div class="row row-small has-block tooltipstered">
	        	<?php foreach( $terms as $term):
	       
	        		
	        		$terms2 = get_terms( array(
					    'taxonomy' => 'product_cat',
					    'parent' => $term->term_id,
					    'hide_empty' => false,
					));
					//var_dump($terms2);
	        		?>
		            <div class="col medium-3 small-6 large-3">
		               	<div class="col-inner">
		               		<a href="<?= get_term_link($term); ?>" title="<?= $term->name ?>" class="menu_lv1"><span><?= $term->name ?></span></a>
		               		<?php if(!empty($terms2)): ?>
		               			<div class="ux-menu stack stack-col justify-start">
		               				<?php foreach($terms2 as $item): ?>
			               				<div class="ux-menu-link flex menu-item">
			               					<a class="ux-menu-link__link flex" href="<?= get_term_link($item); ?>">
			               						<span class="ux-menu-link__text"><?= $item->name;?></span>
			               					</a>
			               				</div>
			               			<?php endforeach; ?>
		               			</div>
		               		<?php endif; ?>
		               	</div>

		            </div>
		        <?php endforeach; ?>
	        </div>
        <?php endif;
         $list_post = ob_get_contents();
        ob_end_clean();
        return $list_post;
    }
    add_shortcode('e_menu', 'get_tab_product');
endif;