<?php
/**
 * Product archives — homepage-style heading, category filters, 4-col grid.
 *
 * @package Korean_Jujube_Story
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

ob_start();
?>
<section class="kjs-shop-archive">
	<header class="kjs-shop-archive__header">
		<div class="kjs-shop-archive__intro">
			<div class="kjs-shop-archive__eyebrow">
				<span class="kjs-shop-archive__rule"></span>
				<span><?php echo esc_html__( 'Danh mục chính ngạch', 'korean-jujube-story' ); ?></span>
			</div>
			<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
				<h1 class="kjs-shop-archive__title font-serif"><?php woocommerce_page_title(); ?></h1>
			<?php endif; ?>
			<?php do_action( 'woocommerce_archive_description' ); ?>
			<?php if ( ! term_description() && is_shop() ) : ?>
				<p class="kjs-shop-archive__desc">
					<?php echo esc_html__( 'Tập trung chuyên sâu vào dòng Táo đỏ Hàn Quốc Boeun nguyên bản và các bộ quà tặng sức khỏe sang trọng, minh bạch nguồn gốc trên từng bao bì.', 'korean-jujube-story' ); ?>
				</p>
			<?php endif; ?>
		</div>
		<?php kjs_render_shop_category_filter(); ?>
	</header>

	<?php if ( woocommerce_product_loop() ) : ?>
		<?php
		do_action( 'woocommerce_before_shop_loop' );
		woocommerce_product_loop_start();
		while ( have_posts() ) {
			the_post();
			wc_get_template_part( 'content', 'product' );
		}
		woocommerce_product_loop_end();
		do_action( 'woocommerce_after_shop_loop' );
		?>
	<?php else : ?>
		<?php do_action( 'woocommerce_no_products_found' ); ?>
	<?php endif; ?>
</section>
<?php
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
