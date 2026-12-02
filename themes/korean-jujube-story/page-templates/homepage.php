<?php
/**
 * Template Name: Trang chủ Korean Jujube Story
 * Template Post Type: page
 *
 * Homepage layout: desktop markup from PC HTML, mobile markup from mobile HTML.
 * Contact / B2B forms use lamda-extra shortcode only ([lamda_form id="…"]).
 *
 * Assign this template to a Page, then set that Page as Settings → Reading → Homepage.
 * Do not use front-page.php.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="kjs-desktop">
	<?php get_template_part( 'template-parts/desktop', 'main' ); ?>
</div>

<div class="kjs-mobile">
	<?php get_template_part( 'template-parts/mobile', 'layout' ); ?>
</div>

<?php
get_footer();
