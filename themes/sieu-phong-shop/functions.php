<?php
/**
 * Siêu Phong Shop theme.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SPS_THEME_VERSION', '1.0.29' );
define( 'SPS_THEME_DIR', get_template_directory() );
define( 'SPS_THEME_URI', get_template_directory_uri() );

require_once SPS_THEME_DIR . '/inc/helpers.php';
require_once SPS_THEME_DIR . '/inc/options.php';
require_once SPS_THEME_DIR . '/inc/homepage.php';
require_once SPS_THEME_DIR . '/inc/reviews.php';
require_once SPS_THEME_DIR . '/inc/forms.php';
require_once SPS_THEME_DIR . '/inc/woocommerce.php';
require_once SPS_THEME_DIR . '/inc/catalog.php';
require_once SPS_THEME_DIR . '/inc/setup.php';
require_once SPS_THEME_DIR . '/inc/inner-pages.php';
require_once SPS_THEME_DIR . '/inc/page-editor.php';

function sps_theme_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus(
		array(
			'primary' => __( 'Menu chính', 'sieu-phong-shop' ),
		)
	);
}
add_action( 'after_setup_theme', 'sps_theme_setup' );

function sps_enqueue_assets(): void {
	wp_enqueue_style(
		'sps-fonts',
		'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,600;12..96,700;12..96,800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'sps-fontawesome', SPS_THEME_URI . '/assets/vendor/fontawesome/css/fontawesome.min.css', array(), '6.7.2' );
	wp_enqueue_style( 'sps-fontawesome-solid', SPS_THEME_URI . '/assets/vendor/fontawesome/css/solid.min.css', array( 'sps-fontawesome' ), '6.7.2' );
	wp_enqueue_style( 'sps-fontawesome-brands', SPS_THEME_URI . '/assets/vendor/fontawesome/css/brands.min.css', array( 'sps-fontawesome' ), '6.7.2' );
	wp_enqueue_style( 'sps-style', SPS_THEME_URI . '/assets/css/style.css', array( 'sps-fonts', 'sps-fontawesome-solid', 'sps-fontawesome-brands' ), SPS_THEME_VERSION );
	wp_enqueue_script( 'sps-theme', SPS_THEME_URI . '/assets/js/theme.js', array( 'jquery' ), SPS_THEME_VERSION, true );
	wp_localize_script(
		'sps-theme',
		'spsReviews',
		array(
			'ajax'  => admin_url( 'admin-ajax.php' ),
			'nonce' => wp_create_nonce( 'sps_reviews' ),
		)
	);
	wp_localize_script(
		'sps-theme',
		'spsCatalog',
		array(
			'ajax'  => admin_url( 'admin-ajax.php' ),
			'nonce' => wp_create_nonce( 'sps_catalog' ),
		)
	);
	if ( function_exists( 'WC' ) ) {
		wp_enqueue_script( 'wc-add-to-cart' );
		wp_enqueue_script( 'wc-cart-fragments' );
	}
}
add_action( 'wp_enqueue_scripts', 'sps_enqueue_assets' );

/**
 * Keep the header cart count in sync after AJAX add to cart.
 *
 * @param array<string,string> $fragments Fragments.
 * @return array<string,string>
 */
function sps_cart_fragments( array $fragments ): array {
	$fragments['span.cart-count'] = '<span class="cart-count">' . esc_html( (string) sps_cart_count() ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'sps_cart_fragments' );

/**
 * Figma menu shows a caret on Giới Thiệu and Sản Phẩm.
 *
 * @param string   $title Menu title.
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  Menu args.
 * @param int      $depth Depth.
 */
function sps_menu_caret( $title, $item, $args, $depth ) {
	unset( $depth );
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $title;
	}
	$classes = ( $item instanceof WP_Post && isset( $item->classes ) && is_array( $item->classes ) ) ? $item->classes : array();
	if ( in_array( 'menu-item-has-children', $classes, true ) ) {
		$title .= ' <span class="caret">' . sps_icon( 'chevron-down' ) . '</span>';
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'sps_menu_caret', 10, 4 );
