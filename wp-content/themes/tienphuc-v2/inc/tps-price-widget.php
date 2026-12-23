<?php
/**
 * The price list widget, without its min/max query on a search.
 *
 * The plugin asks the database for the lowest and highest price of the whole
 * result (the search words matched again, joined with every price): 0.3 s of a
 * search page locally. It only uses the two numbers to hide the widget when
 * they are equal, so a search reads them from the results already found.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

class Tps_Widget_Price_List_Filter extends DevVN_Widget_Price_List_Filter {
	protected function get_filtered_price() {
		if ( '' === tps_product_search_text() ) {
			return parent::get_filtered_price();
		}
		$min = null;
		$max = null;
		foreach ( tps_product_prices( tps_search_result_ids() ) as $prices ) {
			foreach ( $prices as $price ) {
				$min = null === $min ? $price : min( $min, $price );
				$max = null === $max ? $price : max( $max, $price );
			}
		}
		return (object) array(
			'min_price' => (int) $min,
			'max_price' => (int) $max,
		);
	}
}
