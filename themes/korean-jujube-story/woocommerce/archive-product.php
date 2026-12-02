<?php
/**
 * The Template for displaying product archives (shop / categories).
 *
 * @package Korean_Jujube_Story
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$heading = woocommerce_page_title( false );

ob_start();
if ( woocommerce_product_loop() ) {
	?>
	<header class="kjs-wc-archive-header">
		<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
			<h1 class="kjs-wc-archive-title font-serif"><?php woocommerce_page_title(); ?></h1>
		<?php endif; ?>
		<?php do_action( 'woocommerce_archive_description' ); ?>
	</header>
	<?php
	do_action( 'woocommerce_before_shop_loop' );
	woocommerce_product_loop_start();
	while ( have_posts() ) {
		the_post();
		wc_get_template_part( 'content', 'product' );
	}
	woocommerce_product_loop_end();
	do_action( 'woocommerce_after_shop_loop' );
} else {
	do_action( 'woocommerce_no_products_found' );
}
$archive_html = ob_get_clean();
?>

<div class="kjs-desktop">
	<div class="kjs-wc-shell">
		<?php echo $archive_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>

<div class="kjs-mobile">
	<div class="kjs-mobile-shell">
		<?php get_template_part( 'template-parts/mobile', 'header' ); ?>
		<main id="mobile-scroll-area" class="flex-1 overflow-y-auto no-scrollbar pb-24">
			<div class="kjs-wc-shell kjs-wc-shell--mobile px-4 pt-5 pb-6">
				<?php echo $archive_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<?php get_template_part( 'template-parts/mobile', 'footer' ); ?>
		</main>
		<?php get_template_part( 'template-parts/mobile', 'overlays' ); ?>
	</div>
</div>

<?php
get_footer( 'shop' );
