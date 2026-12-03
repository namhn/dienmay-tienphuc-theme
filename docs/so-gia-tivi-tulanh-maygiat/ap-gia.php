<?php
/**
 * Áp hoặc hoàn lại giá tivi, tủ lạnh, máy giặt theo thay-doi.json (chạy bằng dòng lệnh).
 * php ap-gia.php ap | hoan
 */
if ( PHP_SAPI !== 'cli' ) {
	exit;
}
$mode = $argv[1] ?? '';
if ( ! in_array( $mode, array( 'ap', 'hoan' ), true ) ) {
	exit( "Dùng: php ap-gia.php ap|hoan\n" );
}
$_SERVER['HTTP_HOST'] = '127.0.0.1:8080';
require dirname( __DIR__, 2 ) . '/wp-load.php';
$from = 'ap' === $mode ? 'old' : 'new';
$to   = 'ap' === $mode ? 'new' : 'old';
$done = 0;
foreach ( json_decode( file_get_contents( __DIR__ . '/thay-doi.json' ), true ) as $row ) {
	$product = wc_get_product( $row['id'] );
	if ( ! $product || $product->get_regular_price() !== $row[ $from . '_regular' ] || $product->get_sale_price() !== $row[ $from . '_sale' ] ) {
		echo "Bỏ qua #{$row['id']}: giá hiện tại không như dự kiến\n";
		continue;
	}
	$product->set_regular_price( $row[ $to . '_regular' ] );
	$product->set_sale_price( $row[ $to . '_sale' ] );
	$product->save();
	++$done;
}
wc_delete_product_transients();
echo "Đã cập nhật $done sản phẩm\n";
