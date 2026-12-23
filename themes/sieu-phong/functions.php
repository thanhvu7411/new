<?php
/**
 * Siêu Phong theme.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SP_THEME_VERSION', '1.0.2' );
define( 'SP_THEME_DIR', get_template_directory() );
define( 'SP_THEME_URI', get_template_directory_uri() );

require_once SP_THEME_DIR . '/inc/helpers.php';
require_once SP_THEME_DIR . '/inc/theme-options.php';
require_once SP_THEME_DIR . '/inc/homepage-meta.php';
require_once SP_THEME_DIR . '/inc/setup.php';

/**
 * Theme supports.
 */
function sp_theme_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 120,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
}
add_action( 'after_setup_theme', 'sp_theme_setup' );

/**
 * Front assets.
 */
function sp_enqueue_assets(): void {
	wp_enqueue_style(
		'sp-fonts',
		'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,600;12..96,700;12..96,800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'sp-fontawesome', SP_THEME_URI . '/assets/vendor/fontawesome/css/fontawesome.min.css', array(), '6.7.2' );
	wp_enqueue_style( 'sp-fontawesome-solid', SP_THEME_URI . '/assets/vendor/fontawesome/css/solid.min.css', array( 'sp-fontawesome' ), '6.7.2' );
	wp_enqueue_style( 'sp-style', SP_THEME_URI . '/assets/css/style.css', array( 'sp-fonts', 'sp-fontawesome-solid' ), SP_THEME_VERSION );
	wp_enqueue_script( 'sp-theme', SP_THEME_URI . '/assets/js/theme.js', array(), SP_THEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'sp_enqueue_assets' );

/**
 * Figma header shows a caret on Giới Thiệu and Sản Phẩm.
 *
 * @param string   $title Menu title.
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  Menu args.
 * @param int      $depth Depth.
 */
function sp_primary_menu_caret( string $title, $item, $args, int $depth ): string {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location || $depth > 0 ) {
		return $title;
	}
	$label = isset( $item->title ) ? (string) $item->title : '';
	if ( in_array( $label, array( 'Giới Thiệu', 'Sản Phẩm' ), true ) ) {
		$title .= ' <span class="caret">' . sp_icon( 'chevron-down' ) . '</span>';
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'sp_primary_menu_caret', 10, 4 );

/**
 * Quote form handler.
 */
function sp_handle_quote_form(): void {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$redirect = remove_query_arg( array( 'bao-gia' ), $redirect );

	if ( ! isset( $_POST['sp_quote_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sp_quote_nonce'] ) ), 'sp_quote' ) ) {
		wp_safe_redirect( add_query_arg( 'bao-gia', 'loi', $redirect ) . '#bao-gia' );
		exit;
	}

	$name    = isset( $_POST['ho-ten'] ) ? sanitize_text_field( wp_unslash( $_POST['ho-ten'] ) ) : '';
	$company = isset( $_POST['cong-ty'] ) ? sanitize_text_field( wp_unslash( $_POST['cong-ty'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['dien-thoai'] ) ? sanitize_text_field( wp_unslash( $_POST['dien-thoai'] ) ) : '';
	$need    = isset( $_POST['nhu-cau'] ) ? sanitize_textarea_field( wp_unslash( $_POST['nhu-cau'] ) ) : '';

	if ( '' === $name || '' === $phone ) {
		wp_safe_redirect( add_query_arg( 'bao-gia', 'thieu', $redirect ) . '#bao-gia' );
		exit;
	}

	$to = sp_get_option( 'email' );
	if ( ! is_email( $to ) ) {
		$to = (string) get_option( 'admin_email' );
	}

	$body = "Họ tên: {$name}\nCông ty: {$company}\nEmail: {$email}\nĐiện thoại: {$phone}\nNhu cầu:\n{$need}\n";
	$sent = wp_mail( $to, 'Yêu cầu báo giá — Siêu Phong', $body );

	wp_safe_redirect( add_query_arg( 'bao-gia', $sent ? 'ok' : 'loi', $redirect ) . '#bao-gia' );
	exit;
}
add_action( 'admin_post_nopriv_sp_quote', 'sp_handle_quote_form' );
add_action( 'admin_post_sp_quote', 'sp_handle_quote_form' );
