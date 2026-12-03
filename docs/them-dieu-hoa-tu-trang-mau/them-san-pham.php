<?php
/**
 * Thêm điều hòa chưa có thành BẢN NHÁP từ danh-sach.json, hoặc gỡ các bản nháp đó.
 * Chạy bằng dòng lệnh: php them-san-pham.php them | go
 */
if ( PHP_SAPI !== 'cli' ) {
	exit;
}
$mode = $argv[1] ?? '';
if ( ! in_array( $mode, array( 'them', 'go' ), true ) ) {
	exit( "Dùng: php them-san-pham.php them|go\n" );
}
ini_set( 'memory_limit', '1024M' );
set_time_limit( 0 );
$_SERVER['HTTP_HOST'] = '127.0.0.1:8080';
require dirname( __DIR__, 2 ) . '/wp-load.php';
const TPS_BATCH = 'dieu-hoa-2026-12-03';

if ( 'go' === $mode ) {
	$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'draft', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_tps_batch', 'meta_value' => TPS_BATCH ) );
	foreach ( $ids as $id ) {
		wp_trash_post( $id );
	}
	exit( 'Đã chuyển vào thùng rác ' . count( $ids ) . " bản nháp\n" );
}

$by_slug = static function ( $slug ) {
	$t = get_term_by( 'slug', $slug, 'product_cat' );
	return $t instanceof WP_Term ? $t->term_id : 0;
};
$types = array(
	'treo-tuong' => 'dieu-hoa-treo-tuong',
	'cassette'   => 'dieu-hoa-am-tran-cassette',
	'tu-dung'    => 'dieu-hoa-tu-dung',
	'ap-tran'    => 'dieu-hoa-ap-tran',
	'ong-gio'    => 'dieu-hoa-noi-ong-gio',
	'multi'      => 'dieu-hoa-multi',
);
if ( ! $by_slug( 'dieu-hoa-multi' ) ) {
	wp_insert_term( 'Điều Hòa Multi', 'product_cat', array( 'slug' => 'dieu-hoa-multi', 'parent' => $by_slug( 'dieu-hoa-thuong-mai' ) ) );
}

global $wpdb;
$done = 0;
$skip = 0;
wp_defer_term_counting( true );
foreach ( json_decode( file_get_contents( __DIR__ . '/danh-sach.json' ), true ) as $row ) {
	if ( $wpdb->get_var( $wpdb->prepare( "SELECT post_id FROM $wpdb->postmeta WHERE meta_key = '_tps_source' AND meta_value = %s LIMIT 1", $row['source'] ) ) ) {
		++$skip;
		continue;
	}
	$main = $by_slug( $types[ $row['type'] ] );
	$cats = array( $main );
	if ( 'treo-tuong' !== $row['type'] ) {
		$cats[] = $by_slug( 'dieu-hoa-thuong-mai' );
	}
	if ( $row['brand'] ) {
		foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $main, 'hide_empty' => false ) ) as $child ) {
			if ( false !== mb_stripos( $child->name, $row['brand'] ) ) {
				$cats[] = $child->term_id;
				break;
			}
		}
	}
	$product = new WC_Product_Simple();
	$product->set_name( $row['name'] );
	$product->set_status( 'draft' );
	if ( $row['price'] > 0 ) {
		$product->set_regular_price( (string) $row['price'] );
	}
	$product->set_category_ids( array_filter( $cats ) );
	if ( $row['sku'] && ! wc_get_product_id_by_sku( $row['sku'] ) ) {
		$product->set_sku( $row['sku'] );
	}
	$product->update_meta_data( '_tps_batch', TPS_BATCH );
	$product->update_meta_data( '_tps_source', $row['source'] );
	$id = $product->save();
	if ( $row['brand'] ) {
		$brand = get_term_by( 'name', $row['brand'], 'brand' );
		if ( $brand ) {
			wp_set_object_terms( $id, array( $brand->term_id ), 'brand' );
		}
	}
	++$done;
}
wp_defer_term_counting( false );
echo "Đã thêm $done bản nháp, bỏ qua $skip đã thêm trước đó\n";
