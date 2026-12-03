<?php
/**
 * Template Name: Về chúng tôi
 * Template Post Type: page
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
kjs_render_page_shell(
	static function (): void {
		get_template_part( 'template-parts/pages/about' );
	}
);
get_footer();
