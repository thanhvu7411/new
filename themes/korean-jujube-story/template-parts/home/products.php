<?php
/**
 * Homepage Woo products — category filters + horizontal product slider.
 *
 * Expects $kjs_home_products_context = 'desktop'|'mobile' (optional).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'wc_get_product' ) ) {
	echo '<p class="text-stone-500 px-4">' . esc_html__( 'WooCommerce chưa được kích hoạt.', 'korean-jujube-story' ) . '</p>';
	return;
}

$context = isset( $kjs_home_products_context ) ? (string) $kjs_home_products_context : 'desktop';
$query   = kjs_home_products_query();
$terms   = kjs_home_product_filter_terms( $context );
$badge   = (string) kjs_home( 'products_badge' );
$title   = (string) kjs_home( 'products_title' );
$desc    = (string) kjs_home( 'products_desc' );
$shop    = function_exists( 'kjs_shop_url' ) ? kjs_shop_url() : home_url( '/cua-hang/' );

if ( ! $query->have_posts() ) {
	return;
}

/**
 * Render product cards into current loop.
 *
 * @param WP_Query $query Query.
 */
$kjs_render_product_cards = static function ( WP_Query $query, int $max_cards = 0 ): void {
	if ( ! $query->have_posts() ) {
		echo '<li class="kjs-product-slider__empty text-sm text-stone-500">' . esc_html__( 'Chưa có sản phẩm.', 'korean-jujube-story' ) . '</li>';
		return;
	}
	$shown = 0;
	while ( $query->have_posts() ) {
		if ( $max_cards > 0 && $shown >= $max_cards ) {
			break;
		}
		$query->the_post();
		$product = wc_get_product( get_the_ID() );
		if ( ! $product ) {
			continue;
		}
		wc_get_template_part( 'content', 'product' );
		++$shown;
	}
	wp_reset_postdata();
};

if ( 'mobile' === $context ) :
	kjs_home_products_apply_mobile_order( $query );
	?>
	<section id="sec-products" class="px-4 py-6 bg-cream-light border-y border-champagne/25">
		<?php if ( '' !== trim( $badge ) || '' !== trim( $title ) ) : ?>
		<div class="mb-3">
			<?php if ( '' !== trim( $badge ) ) : ?>
			<span class="text-[10px] font-bold uppercase tracking-[0.16em] text-burgundy block"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== trim( $title ) ) : ?>
			<h2 class="font-serif text-xl font-extrabold text-burgundy mt-0.5"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
		</div>
		<?php endif; ?>
		<div class="flex flex-nowrap gap-2 overflow-x-auto pb-3 no-scrollbar" data-kjs-home-filters>
			<button type="button" data-cat="all" class="kjs-home-cat-btn mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-burgundy text-white">Tất cả</button>
			<?php foreach ( $terms as $term ) : ?>
			<button type="button" data-cat="<?php echo esc_attr( $term->slug ); ?>" class="kjs-home-cat-btn mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-medium bg-cream text-stone-700 border border-champagne/30"><?php echo esc_html( $term->name ); ?></button>
			<?php endforeach; ?>
		</div>
		<div class="kjs-product-slider kjs-product-slider--mobile" data-kjs-product-slider>
			<button type="button" class="kjs-product-slider__nav kjs-product-slider__nav--prev" data-kjs-slider-prev aria-label="<?php echo esc_attr__( 'Sản phẩm trước', 'korean-jujube-story' ); ?>">&#10094;</button>
			<ul id="mobile-product-list" class="kjs-product-slider__track kjs-home-products-mobile-list products list-none p-0 m-0" data-kjs-home-products>
				<?php $kjs_render_product_cards( $query ); ?>
			</ul>
			<button type="button" class="kjs-product-slider__nav kjs-product-slider__nav--next" data-kjs-slider-next aria-label="<?php echo esc_attr__( 'Sản phẩm sau', 'korean-jujube-story' ); ?>">&#10095;</button>
		</div>
		<div class="kjs-home-products-cta flex justify-center">
			<a href="<?php echo esc_url( $shop ); ?>" class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-full bg-burgundy text-white text-xs font-semibold shadow-sm">
				<span><?php echo esc_html__( 'Xem tất cả', 'korean-jujube-story' ); ?></span>
				<span aria-hidden="true">→</span>
			</a>
		</div>
	</section>
	<?php
	return;
endif;
?>
<section id="products" class="py-16 sm:py-20 bg-cream-light border-y border-champagne/25">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="kjs-home-products-head flex flex-col md:flex-row md:items-center justify-between gap-4 md:gap-6 mb-8">
			<?php if ( '' !== trim( $badge ) || '' !== trim( $title ) || '' !== trim( $desc ) ) : ?>
			<div class="kjs-home-products-head__copy space-y-2 min-w-0 md:flex-1 md:max-w-xl lg:max-w-2xl">
				<?php if ( '' !== trim( $badge ) ) : ?>
				<div class="flex items-center gap-3">
					<span class="h-0.5 w-8 bg-burgundy"></span>
					<span class="text-xs font-bold uppercase tracking-[0.2em] text-burgundy"><?php echo esc_html( $badge ); ?></span>
				</div>
				<?php endif; ?>
				<?php if ( '' !== trim( $title ) ) : ?>
				<h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-burgundy"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== trim( $desc ) ) : ?>
				<p class="text-sm sm:text-base text-stone-600"><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>
			</div>
			<?php endif; ?>
			<div class="kjs-home-cat-row flex flex-nowrap items-center gap-2 overflow-x-auto no-scrollbar md:ml-auto md:justify-end md:max-w-[min(100%,28rem)] lg:max-w-[34rem] shrink-0" id="category-tabs" data-kjs-home-filters>
				<button type="button" data-cat="all" class="kjs-home-cat-btn cat-btn shrink-0 px-4 py-2 rounded-full text-sm font-semibold bg-burgundy text-white shadow-sm transition-all">Tất cả</button>
				<?php foreach ( $terms as $term ) : ?>
				<button type="button" data-cat="<?php echo esc_attr( $term->slug ); ?>" class="kjs-home-cat-btn cat-btn shrink-0 px-4 py-2 rounded-full text-sm font-medium bg-cream text-stone-700 hover:bg-cream-dark border border-champagne/30 transition-all"><?php echo esc_html( $term->name ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="kjs-product-slider" data-kjs-product-slider>
			<button type="button" class="kjs-product-slider__nav kjs-product-slider__nav--prev" data-kjs-slider-prev aria-label="<?php echo esc_attr__( 'Sản phẩm trước', 'korean-jujube-story' ); ?>">&#10094;</button>
			<ul class="kjs-product-slider__track products list-none p-0 m-0" id="product-grid" data-kjs-home-products>
				<?php $kjs_render_product_cards( $query ); ?>
			</ul>
			<button type="button" class="kjs-product-slider__nav kjs-product-slider__nav--next" data-kjs-slider-next aria-label="<?php echo esc_attr__( 'Sản phẩm sau', 'korean-jujube-story' ); ?>">&#10095;</button>
		</div>

		<div class="kjs-home-products-cta flex justify-center">
			<a href="<?php echo esc_url( $shop ); ?>" class="inline-flex items-center justify-center gap-1.5 px-6 py-2.5 rounded-full bg-burgundy hover:bg-burgundy-dark text-white text-sm font-semibold shadow-sm transition-colors">
				<span><?php echo esc_html__( 'Xem tất cả', 'korean-jujube-story' ); ?></span>
				<span aria-hidden="true">→</span>
			</a>
		</div>
	</div>
</section>
