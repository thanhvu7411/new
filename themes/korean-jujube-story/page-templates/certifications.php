<?php
/**
 * Template Name: Chứng nhận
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
		get_template_part( 'template-parts/pages/certifications' );
	}
);
get_footer();
