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

$kjs_home_docs_payload = function_exists( 'kjs_home_certs_docs_js_payload' ) ? kjs_home_certs_docs_js_payload() : array();
$kjs_home_video_title  = (string) kjs_home( 'certs_video_title' );
?>

<div class="kjs-desktop">
	<?php get_template_part( 'template-parts/desktop', 'main' ); ?>
</div>

<div class="kjs-mobile">
	<div class="kjs-mobile-shell">
		<?php get_template_part( 'template-parts/mobile', 'header' ); ?>
		<main id="mobile-scroll-area" class="flex-1 overflow-y-auto no-scrollbar">
			<?php get_template_part( 'template-parts/mobile', 'home' ); ?>
			<?php get_template_part( 'template-parts/mobile', 'footer' ); ?>
		</main>
		<?php get_template_part( 'template-parts/mobile', 'overlays' ); ?>
	</div>
</div>

<script>
window.kjsCertDocs = <?php echo wp_json_encode( $kjs_home_docs_payload ); ?>;
window.kjsVideoTitle = <?php echo wp_json_encode( $kjs_home_video_title ); ?>;
</script>

<?php
get_footer();
