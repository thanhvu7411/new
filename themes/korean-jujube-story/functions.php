<?php
/**
 * Korean Jujube Story theme.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KJS_THEME_VERSION', '1.3.1' );
define( 'KJS_THEME_DIR', get_template_directory() );
define( 'KJS_THEME_URI', get_template_directory_uri() );

require_once KJS_THEME_DIR . '/inc/forms.php';
require_once KJS_THEME_DIR . '/inc/theme-options.php';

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
 * Front-end assets — local Tailwind build + vendored Lucide (no unpinned CDNs).
 */
function kjs_enqueue_assets(): void {
	$is_home_tpl = is_page_template( 'page-templates/homepage.php' );

	wp_enqueue_style(
		'kjs-google-fonts',
		'https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600;700&family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap',
		array(),
		null
	);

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

	if ( $is_home_tpl || is_front_page() ) {
		wp_enqueue_script(
			'kjs-home',
			KJS_THEME_URI . '/assets/js/home.js',
			array( 'lucide' ),
			KJS_THEME_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'kjs_enqueue_assets' );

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
	return $classes;
}
add_filter( 'body_class', 'kjs_body_classes' );
