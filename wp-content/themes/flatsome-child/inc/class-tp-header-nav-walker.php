<?php
/**
 * Menu walker for the Tiến Phúc header.
 *
 * @package Flatsome_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Adds tp-nav classes without hardcoded items.
 */
class TP_Header_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Starts a submenu level.
	 *
	 * @param string   $output Walker output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu args.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "\n$indent<ul class=\"tp-nav__sub\">\n";
	}

	/**
	 * Ends a submenu level.
	 *
	 * @param string   $output Walker output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu args.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$indent  = str_repeat( "\t", $depth );
		$output .= "$indent</ul>\n";
	}

	/**
	 * Starts a menu item.
	 *
	 * @param string   $output Walker output.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu args.
	 * @param int      $id     Item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$item_classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes      = array( 'tp-nav__item' );

		if ( in_array( 'menu-item-has-children', $item_classes, true ) ) {
			$classes[] = 'tp-nav__item--has-children';
		}

		if ( in_array( 'current-menu-item', $item_classes, true ) || in_array( 'current-menu-ancestor', $item_classes, true ) ) {
			$classes[] = 'tp-nav__item--current';
		}

		$class_names = implode( ' ', apply_filters( 'nav_menu_css_class', $classes, $item, $args, $depth ) );
		$output     .= '<li class="' . esc_attr( $class_names ) . '">';

		$atts         = array(
			'href'  => ! empty( $item->url ) ? $item->url : '',
			'class' => 'tp-nav__link',
		);
		$atts         = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );
		$attributes   = '';

		foreach ( $atts as $attr => $value ) {
			if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
				$attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$item_output  = $args->before;
		$item_output .= '<a' . $attributes . '>';
		$item_output .= $args->link_before . $title . $args->link_after;
		$item_output .= '</a>';
		$item_output .= $args->after;

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}

	/**
	 * Ends a menu item.
	 *
	 * @param string   $output Walker output.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Menu args.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= "</li>\n";
	}
}
