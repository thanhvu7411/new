<?php
/**
 * Korean Jujube Story theme.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KJS_THEME_VERSION', '1.10.80' );
define( 'KJS_THEME_DIR', get_template_directory() );
define( 'KJS_THEME_URI', get_template_directory_uri() );
define( 'KJS_FONTAWESOME_VERSION', '7.3.1' );

require_once KJS_THEME_DIR . '/inc/forms.php';
require_once KJS_THEME_DIR . '/inc/theme-options.php';
require_once KJS_THEME_DIR . '/inc/page-templates.php';
require_once KJS_THEME_DIR . '/inc/homepage-meta.php';
require_once KJS_THEME_DIR . '/inc/certs-display.php';
require_once KJS_THEME_DIR . '/inc/about-meta.php';
require_once KJS_THEME_DIR . '/inc/page-header-meta.php';
require_once KJS_THEME_DIR . '/inc/contact-meta.php';
require_once KJS_THEME_DIR . '/inc/b2b-meta.php';
require_once KJS_THEME_DIR . '/inc/products-page-meta.php';
require_once KJS_THEME_DIR . '/inc/page-editor-admin.php';

/**
 * WooCommerce loads before the theme — safe to gate includes here.
 */
add_action(
	'after_setup_theme',
	static function (): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		require_once KJS_THEME_DIR . '/inc/woocommerce.php';
		require_once KJS_THEME_DIR . '/inc/quick-buy.php';
		require_once KJS_THEME_DIR . '/inc/woocommerce-demo.php';
		kjs_woocommerce_setup();
		kjs_quick_buy_setup();
	},
	5
);

/**
 * Font Awesome Free (local) — v7 with v5 + v4 class / font-face compatibility.
 */
function kjs_enqueue_fontawesome(): void {
	$base = KJS_THEME_URI . '/assets/vendor/fontawesome/css';
	$ver  = KJS_FONTAWESOME_VERSION;

	wp_enqueue_style( 'kjs-fontawesome', $base . '/all.min.css', array(), $ver );
	wp_enqueue_style( 'kjs-fontawesome-v5-font-face', $base . '/v5-font-face.min.css', array( 'kjs-fontawesome' ), $ver );
	wp_enqueue_style( 'kjs-fontawesome-v4-font-face', $base . '/v4-font-face.min.css', array( 'kjs-fontawesome' ), $ver );
	wp_enqueue_style( 'kjs-fontawesome-v4-shims', $base . '/v4-shims.min.css', array( 'kjs-fontawesome', 'kjs-fontawesome-v4-font-face' ), $ver );
}

/**
 * Theme supports.
 */
function kjs_theme_setup(): void {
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
	// Menu locations: primary + footer — registered in inc/theme-options.php.
}
add_action( 'after_setup_theme', 'kjs_theme_setup' );

/**
 * Front-end assets — local Tailwind build + vendored Lucide + Font Awesome (no unpinned CDNs).
 */
function kjs_enqueue_assets(): void {
	wp_enqueue_style(
		'kjs-google-fonts',
		'https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap',
		array(),
		null
	);

	kjs_enqueue_fontawesome();

	wp_enqueue_style(
		'kjs-tailwind',
		KJS_THEME_URI . '/assets/css/tailwind.css',
		array(),
		KJS_THEME_VERSION
	);

	wp_enqueue_style(
		'kjs-inline-pc',
		KJS_THEME_URI . '/assets/css/inline-pc.css',
		array( 'kjs-tailwind' ),
		KJS_THEME_VERSION
	);

	wp_enqueue_style(
		'kjs-theme',
		KJS_THEME_URI . '/assets/css/theme.css',
		array( 'kjs-inline-pc' ),
		KJS_THEME_VERSION
	);

	// Vendored Lucide UMD 0.468.0 (assets/js/lucide.min.js) — not unpkg @latest.
	wp_enqueue_script(
		'lucide',
		KJS_THEME_URI . '/assets/js/lucide.min.js',
		array(),
		'0.468.0',
		true
	);

	wp_add_inline_script(
		'lucide',
		'document.addEventListener("DOMContentLoaded",function(){if(window.lucide&&typeof lucide.createIcons==="function"){lucide.createIcons();}});'
	);

	// Drawer / search / cart sheets — needed on every page (shared mobile chrome).
	wp_enqueue_script(
		'kjs-home',
		KJS_THEME_URI . '/assets/js/home.js',
		array( 'lucide' ),
		KJS_THEME_VERSION,
		true
	);

	if ( is_home() || is_archive() ) {
		wp_enqueue_script(
			'kjs-archive-ajax',
			KJS_THEME_URI . '/assets/js/archive-ajax.js',
			array( 'lucide' ),
			KJS_THEME_VERSION,
			true
		);
	}

	if (
		is_page_template( 'page-templates/about.php' )
		|| is_page_template( 'page-templates/journey.php' )
	) {
		wp_enqueue_script(
			'kjs-about-lightbox',
			KJS_THEME_URI . '/assets/js/about-lightbox.js',
			array(),
			KJS_THEME_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'kjs_enqueue_assets' );

/**
 * Post archive density — card grid + AJAX pagination.
 *
 * @param WP_Query $query Query.
 */
function kjs_post_archive_query( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() || $query->is_category() || $query->is_tag() || $query->is_author() || $query->is_date() ) {
		$query->set( 'posts_per_page', 8 );
	}
}
add_action( 'pre_get_posts', 'kjs_post_archive_query' );

/**
 * Body classes.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function kjs_body_classes( array $classes ): array {
	$classes[] = 'antialiased';
	$classes[] = 'selection:bg-burgundy';
	$classes[] = 'selection:text-white';
	if ( is_page_template( 'page-templates/homepage.php' ) ) {
		$classes[] = 'kjs-homepage';
	}
	if ( is_page_template( 'page-templates/journey.php' ) ) {
		$classes[] = 'kjs-products-page';
	}
	return $classes;
}
add_filter( 'body_class', 'kjs_body_classes' );

/**
 * Browser title for Products marketing page (legacy Journey slug).
 *
 * @param array<string,string> $parts Title parts.
 * @return array<string,string>
 */
function kjs_products_document_title( array $parts ): array {
	if ( is_page_template( 'page-templates/journey.php' ) ) {
		$parts['title'] = __( 'Sản phẩm', 'korean-jujube-story' );
	}
	return $parts;
}
add_filter( 'document_title_parts', 'kjs_products_document_title' );
