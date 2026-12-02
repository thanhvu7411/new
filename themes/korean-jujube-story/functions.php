<?php
/**
 * Korean Jujube Story theme.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KJS_THEME_VERSION', '1.0.0' );
define( 'KJS_THEME_DIR', get_template_directory() );
define( 'KJS_THEME_URI', get_template_directory_uri() );

require_once KJS_THEME_DIR . '/inc/forms.php';

/**
 * Theme supports.
 */
function kjs_theme_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 120,
		'width'       => 120,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	register_nav_menus(
		array(
			'primary' => __( 'Menu chính', 'korean-jujube-story' ),
		)
	);
}
add_action( 'after_setup_theme', 'kjs_theme_setup' );

/**
 * Front-end assets (Tailwind CDN + Lucide + theme CSS/JS).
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
		'kjs-inline-pc',
		KJS_THEME_URI . '/assets/css/inline-pc.css',
		array(),
		KJS_THEME_VERSION
	);

	wp_enqueue_style(
		'kjs-theme',
		KJS_THEME_URI . '/assets/css/theme.css',
		array( 'kjs-inline-pc' ),
		KJS_THEME_VERSION
	);

	wp_enqueue_script(
		'tailwindcdn',
		'https://cdn.tailwindcss.com',
		array(),
		null,
		false
	);

	wp_enqueue_script(
		'kjs-tailwind-config',
		KJS_THEME_URI . '/assets/js/tailwind-config.js',
		array( 'tailwindcdn' ),
		KJS_THEME_VERSION,
		false
	);

	wp_enqueue_script(
		'lucide',
		'https://unpkg.com/lucide@latest',
		array(),
		null,
		true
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
