<?php
/**
 * The Template for displaying single products.
 *
 * @package Korean_Jujube_Story
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

while ( have_posts() ) {
	the_post();

	ob_start();
	wc_get_template_part( 'content', 'single-product' );
	$product_html = ob_get_clean();
	?>

	<div class="kjs-desktop">
		<div class="kjs-wc-shell">
			<?php echo $product_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>

	<div class="kjs-mobile">
		<div class="kjs-mobile-shell">
			<?php get_template_part( 'template-parts/mobile', 'header' ); ?>
			<main id="mobile-scroll-area" class="flex-1 overflow-y-auto no-scrollbar pb-24">
				<div class="kjs-wc-shell kjs-wc-shell--mobile px-4 pt-5 pb-6">
					<?php echo $product_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<?php get_template_part( 'template-parts/mobile', 'footer' ); ?>
			</main>
			<?php get_template_part( 'template-parts/mobile', 'overlays' ); ?>
		</div>
	</div>
	<?php
}

get_footer( 'shop' );
