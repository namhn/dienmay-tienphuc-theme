<?php
/**
 * Footer (Phase F): 4 columns + absolute bar, in the TPS structure.
 *
 * Content is read from the existing UX Block "footer" (company info and link
 * lists edited in Flatsome UX Builder) and the vertical category menu, so the
 * shop keeps editing it where it always has.
 *
 * @package Tienphuc_V2
 */

defined( 'ABSPATH' ) || exit;

/**
 * Swap Flatsome's widget footer for the TPS footer. Back-to-top stays.
 */
function tps_footer_setup() {
	remove_action( 'flatsome_footer', 'flatsome_page_footer', 10 );
	add_action( 'flatsome_footer', 'tps_footer', 10 );
}
add_action( 'init', 'tps_footer_setup', 20 );

/**
 * Raw content of the UX Block "footer".
 *
 * @return string
 */
function tps_footer_block_content() {
	$block = get_page_by_path( 'footer', OBJECT, 'blocks' );
	return $block instanceof WP_Post ? (string) $block->post_content : '';
}

/**
 * Parse the UX Block into: contact HTML, company name, email, link groups.
 *
 * @return array{contact: string, company: string, email: string, groups: array}
 */
function tps_footer_data() {
	static $data = null;
	if ( null !== $data ) {
		return $data;
	}

	$data    = array(
		'contact' => '',
		'company' => '',
		'email'   => '',
		'groups'  => array(),
	);
	$content = tps_footer_block_content();
	if ( '' === $content ) {
		return $data;
	}

	// First [col]: company info.
	if ( preg_match( '/\[col\b[^\]]*\](.*?)\[\/col\]/s', $content, $m ) ) {
		$contact = $m[1];
		if ( preg_match( '/<h3[^>]*>(.*?)<\/h3>/s', $contact, $h ) ) {
			$data['company'] = trim( wp_strip_all_tags( $h[1] ) );
			$contact         = str_replace( $h[0], '', $contact );
		}
		$data['contact'] = $contact;
	}

	if ( preg_match( '/mailto:([^"\'>\s]+)/', $content, $mail ) ) {
		$data['email'] = sanitize_email( $mail[1] );
	}

	// Each [col_inner]: <h3>title</h3> + [ux_menu_link] items.
	if ( preg_match_all( '/\[col_inner\b[^\]]*\](.*?)\[\/col_inner\]/s', $content, $cols ) ) {
		foreach ( $cols[1] as $col ) {
			if ( ! preg_match( '/<h3[^>]*>(.*?)<\/h3>/s', $col, $h ) ) {
				continue;
			}
			$links = array();
			if ( preg_match_all( '/\[ux_menu_link\s+([^\]]*)\]/', $col, $items ) ) {
				foreach ( $items[1] as $raw ) {
					$atts = shortcode_parse_atts( $raw );
					$url  = tps_footer_link_url( is_array( $atts ) ? $atts : array() );
					if ( '' !== $url && ! empty( $atts['text'] ) ) {
						$links[] = array(
							'text' => $atts['text'],
							'url'  => $url,
						);
					}
				}
			}
			if ( $links ) {
				$data['groups'][] = array(
					'title' => trim( wp_strip_all_tags( $h[1] ) ),
					'links' => $links,
				);
			}
		}
	}

	return $data;
}

/**
 * URL of a [ux_menu_link] (post, term or link attribute).
 *
 * @param array $atts Attributes.
 * @return string
 */
function tps_footer_link_url( $atts ) {
	if ( ! empty( $atts['post'] ) ) {
		$url = get_permalink( (int) $atts['post'] );
		return $url ? $url : '';
	}
	if ( ! empty( $atts['term'] ) ) {
		$term = get_term( (int) $atts['term'] );
		if ( $term instanceof WP_Term ) {
			$url = get_term_link( $term );
			return is_string( $url ) ? $url : '';
		}
		return '';
	}
	if ( ! empty( $atts['link'] ) && '#' !== $atts['link'] ) {
		return 0 === strpos( $atts['link'], '/' ) ? home_url( $atts['link'] ) : $atts['link'];
	}
	return '';
}

/**
 * Top-level items of the vertical category menu.
 *
 * @return array<int, array{text: string, url: string}>
 */
function tps_footer_product_links() {
	$locations = get_nav_menu_locations();
	$links     = array();
	if ( empty( $locations['tp_vertical_menu'] ) ) {
		return $links;
	}
	foreach ( (array) wp_get_nav_menu_items( $locations['tp_vertical_menu'] ) as $item ) {
		if ( (int) $item->menu_item_parent === 0 && $item->url && '#' !== $item->url ) {
			$links[] = array(
				'text' => wp_strip_all_tags( $item->title ),
				'url'  => $item->url,
			);
		}
	}
	return $links;
}

/**
 * One link column.
 *
 * @param string $title Title.
 * @param array  $links Links.
 */
function tps_footer_column( $title, $links ) {
	if ( ! $links ) {
		return;
	}
	?>
	<div class="tps-footer__col">
		<h3 class="tps-footer__title"><?php echo esc_html( $title ); ?></h3>
		<ul class="tps-footer__links">
			<?php foreach ( $links as $link ) : ?>
				<li><a href="<?php echo esc_url( $link['url'] ); ?>"<?php echo ! empty( $link['external'] ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $link['text'] ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}

/**
 * Footer markup.
 */
function tps_footer() {
	$data    = tps_footer_data();
	$hotline = tps_hotline();
	$zalo    = tps_zalo_url();
	$logo_id = tps_header_logo_id();

	// TPS order: contact | policies | products | news & connect.
	$support = array();
	$info    = array();
	foreach ( $data['groups'] as $group ) {
		$key = remove_accents( $group['title'] );
		if ( false !== stripos( $key, 'ho tro' ) ) {
			$support = $group;
		} elseif ( ! $info ) {
			$info = $group;
		}
	}

	$connect = $info ? $info['links'] : array();
	if ( $zalo ) {
		$connect[] = array(
			'text'     => __( 'Chat Zalo', 'tienphuc-v2' ),
			'url'      => $zalo,
			'external' => true,
		);
	}
	$connect[] = array(
		'text'     => 'Facebook',
		'url'      => tps_facebook_url(),
		'external' => true,
	);
	$extra     = tps_phone_extra();
	?>
	<?php if ( ! tps_is_cart_page() ) : ?>
	<div class="tps-footer">
		<div class="tps-footer__inner">
			<div class="tps-footer__col tps-footer__col--contact">
				<?php // Transparent copy of the logo for the dark footer; the uploaded logo has a white background. ?>
				<?php if ( file_exists( TPS_DIR . '/assets/images/logo-tien-phuc.png' ) ) : ?>
					<a class="tps-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( TPS_URI . '/assets/images/logo-tien-phuc.png' ); ?>" width="214" height="210" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy" decoding="async"></a>
				<?php elseif ( $logo_id ) : ?>
					<a class="tps-footer__logo tps-footer__logo--boxed" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'alt' => get_bloginfo( 'name' ) ) ); ?></a>
				<?php endif; ?>
				<h3 class="tps-footer__title"><?php esc_html_e( 'Thông tin liên hệ', 'tienphuc-v2' ); ?></h3>
				<?php if ( $data['company'] ) : ?>
					<p class="tps-footer__company"><?php echo esc_html( $data['company'] ); ?></p>
				<?php endif; ?>
				<div class="tps-footer__contact">
					<?php
					// Pictures here (the Bộ Công Thương badge) sit at the bottom of every page: load them when scrolled to.
					echo preg_replace( '/<img(?![^>]*\sloading=)/i', '<img loading="lazy" decoding="async"', do_shortcode( $data['contact'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- editor content from UX Block.
					?>
				</div>
			</div>
			<?php
			if ( $support ) {
				tps_footer_column( $support['title'], $support['links'] );
			}
			tps_footer_column( __( 'Hệ thống sản phẩm', 'tienphuc-v2' ), tps_footer_product_links() );
			tps_footer_column( $info ? $info['title'] . ' & ' . __( 'Kết nối', 'tienphuc-v2' ) : __( 'Kết nối', 'tienphuc-v2' ), $connect );
			?>
		</div>
	</div>
	<?php endif; ?>
	<div class="tps-footer-bar">
		<div class="tps-footer-bar__inner">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . ( $data['company'] ? $data['company'] : get_bloginfo( 'name' ) ) ); ?>.</p>
			<p>
				<?php if ( $hotline['tel'] ) : ?>
					<?php esc_html_e( 'Điện thoại:', 'tienphuc-v2' ); ?> <a href="<?php echo esc_url( 'tel:' . $hotline['tel'] ); ?>"><?php echo esc_html( $hotline['label'] ); ?></a>
					<?php if ( ! tps_phone_extra_is_main() ) : ?>
						- <a href="<?php echo esc_url( 'tel:' . $extra['tel'] ); ?>"><?php echo esc_html( $extra['label'] ); ?></a>
					<?php endif; ?>
					(<?php echo esc_html( tps_working_hours() ); ?>)
				<?php endif; ?>
				<?php if ( $data['email'] ) : ?>
					&nbsp;-&nbsp;<?php esc_html_e( 'Email:', 'tienphuc-v2' ); ?> <a href="<?php echo esc_url( 'mailto:' . $data['email'] ); ?>"><?php echo esc_html( $data['email'] ); ?></a>
				<?php endif; ?>
			</p>
		</div>
	</div>
	<?php
}
