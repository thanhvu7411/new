<?php
/**
 * Mobile homepage shell (composer). Prefer calling parts from page templates.
 *
 * @package Korean_Jujube_Story
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="kjs-mobile-shell">
	<?php get_template_part( 'template-parts/mobile', 'header' ); ?>
	<main id="mobile-scroll-area" class="flex-1 overflow-y-auto no-scrollbar pb-24">
		<?php get_template_part( 'template-parts/mobile', 'home' ); ?>
		<?php get_template_part( 'template-parts/mobile', 'footer' ); ?>
	</main>
	<?php get_template_part( 'template-parts/mobile', 'overlays' ); ?>
</div>
