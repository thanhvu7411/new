<?php
/**
 * Footer — desktop footer + modals + float nav (same on every page).
 *
 * @package Korean_Jujube_Story
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<?php get_template_part( 'template-parts/shared', 'b2b-modal' ); ?>

<div class="kjs-desktop">
	<?php get_template_part( 'template-parts/desktop', 'footer' ); ?>
	<?php get_template_part( 'template-parts/desktop', 'modals' ); ?>
</div>

<?php
if ( function_exists( 'kjs_render_mobile_float_nav' ) ) {
	kjs_render_mobile_float_nav();
}
?>

<?php wp_footer(); ?>
</body>
</html>
