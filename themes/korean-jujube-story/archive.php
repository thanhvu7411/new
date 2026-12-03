<?php
/**
 * Post archives — category / tag / date / author.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

ob_start();
get_template_part( 'template-parts/archive', 'posts' );
$archive_html = ob_get_clean();
?>

<div class="kjs-desktop">
	<div class="kjs-post-shell">
		<?php echo $archive_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>

<div class="kjs-mobile">
	<div class="kjs-mobile-shell">
		<?php get_template_part( 'template-parts/mobile', 'header' ); ?>
		<main id="mobile-scroll-area" class="flex-1 overflow-y-auto no-scrollbar">
			<div class="kjs-post-shell kjs-post-shell--mobile px-4 pt-5 pb-6">
				<?php echo $archive_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<?php get_template_part( 'template-parts/mobile', 'footer' ); ?>
		</main>
		<?php get_template_part( 'template-parts/mobile', 'overlays' ); ?>
	</div>
</div>

<?php
get_footer();
