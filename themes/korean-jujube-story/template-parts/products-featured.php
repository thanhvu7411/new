<?php
/**
 * Featured products block for Products marketing page.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'wc_get_product' ) ) {
	return;
}

$meta  = function_exists( 'kjs_get_products_page_meta' ) ? kjs_get_products_page_meta() : array();
$badge = (string) ( $meta['featured_badge'] ?? __( 'Danh mục chính ngạch', 'korean-jujube-story' ) );
$title = (string) ( $meta['featured_title'] ?? __( 'Sản phẩm nổi bật', 'korean-jujube-story' ) );
$desc  = (string) ( $meta['featured_desc'] ?? '' );
$cta   = (string) ( $meta['featured_cta'] ?? __( 'Xem tất cả', 'korean-jujube-story' ) );
$shop  = function_exists( 'kjs_shop_url' ) ? kjs_shop_url() : home_url( '/cua-hang/' );
$query = function_exists( 'kjs_products_page_featured_query' )
	? kjs_products_page_featured_query()
	: ( function_exists( 'kjs_home_products_query' ) ? kjs_home_products_query() : null );
if ( ! $query instanceof WP_Query ) {
	return;
}
?>
<section class="kjs-page-section kjs-products-featured" id="featured-products">
	<div class="kjs-products-featured__head flex flex-col sm:flex-row sm:items-center justify-between gap-4">
		<div class="space-y-2 max-w-2xl">
			<?php if ( $badge ) : ?>
			<div class="flex items-center gap-3">
				<span class="h-0.5 w-8 bg-burgundy"></span>
				<span class="text-xs font-bold uppercase tracking-[0.2em] text-burgundy"><?php echo esc_html( $badge ); ?></span>
			</div>
			<?php endif; ?>
			<?php if ( $title ) : ?>
			<h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-burgundy m-0"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( $desc ) : ?>
			<p class="text-sm sm:text-base text-stone-600 m-0"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
		</div>
		<a href="<?php echo esc_url( $shop ); ?>" class="shrink-0 inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-full bg-burgundy hover:bg-burgundy-dark text-white text-sm font-semibold shadow-sm transition-colors">
			<span><?php echo esc_html( $cta ); ?></span>
			<span aria-hidden="true">→</span>
		</a>
	</div>

	<?php if ( $query->have_posts() ) : ?>
	<div class="kjs-product-slider kjs-product-slider--cols-4" data-kjs-product-slider>
		<button type="button" class="kjs-product-slider__nav kjs-product-slider__nav--prev" data-kjs-slider-prev aria-label="<?php echo esc_attr__( 'Sản phẩm trước', 'korean-jujube-story' ); ?>">&#10094;</button>
		<ul class="kjs-product-slider__track products list-none p-0 m-0" data-kjs-products-featured>
			<?php
			while ( $query->have_posts() ) {
				$query->the_post();
				$product = wc_get_product( get_the_ID() );
				if ( ! $product ) {
					continue;
				}
				wc_get_template_part( 'content', 'product' );
			}
			wp_reset_postdata();
			?>
		</ul>
		<button type="button" class="kjs-product-slider__nav kjs-product-slider__nav--next" data-kjs-slider-next aria-label="<?php echo esc_attr__( 'Sản phẩm sau', 'korean-jujube-story' ); ?>">&#10095;</button>
	</div>
	<?php else : ?>
	<p class="text-stone-500 m-0"><?php echo esc_html__( 'Chưa có sản phẩm để hiển thị.', 'korean-jujube-story' ); ?></p>
	<?php endif; ?>
</section>
