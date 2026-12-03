<?php
/**
 * Homepage Woo products grid + category filters.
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
$terms   = kjs_home_product_filter_terms();
$badge   = (string) kjs_home( 'products_badge' );
$title   = (string) kjs_home( 'products_title' );
$desc    = (string) kjs_home( 'products_desc' );

if ( 'mobile' === $context ) :
	?>
	<section id="sec-products" class="px-4 py-6 bg-cream-light border-y border-champagne/25">
		<div class="mb-4">
			<span class="text-[10px] font-bold uppercase tracking-[0.16em] text-burgundy block"><?php echo esc_html( $badge ); ?></span>
			<h2 class="font-serif text-xl font-extrabold text-burgundy mt-0.5"><?php echo esc_html( $title ); ?></h2>
		</div>
		<div class="flex gap-2 overflow-x-auto pb-3 no-scrollbar" data-kjs-home-filters>
			<button type="button" data-cat="all" class="kjs-home-cat-btn mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-burgundy text-white">Tất cả</button>
			<?php foreach ( $terms as $term ) : ?>
			<button type="button" data-cat="<?php echo esc_attr( $term->slug ); ?>" class="kjs-home-cat-btn mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-medium bg-cream text-stone-700 border border-champagne/30"><?php echo esc_html( $term->name ); ?></button>
			<?php endforeach; ?>
		</div>
		<ul id="mobile-product-list" class="products columns-1 space-y-4 mt-2 list-none p-0 m-0" data-kjs-home-products>
			<?php
			if ( $query->have_posts() ) {
				while ( $query->have_posts() ) {
					$query->the_post();
					$product = wc_get_product( get_the_ID() );
					if ( ! $product ) {
						continue;
					}
					wc_get_template_part( 'content', 'product' );
				}
				wp_reset_postdata();
			} else {
				echo '<li class="text-sm text-stone-500">' . esc_html__( 'Chưa có sản phẩm.', 'korean-jujube-story' ) . '</li>';
			}
			?>
		</ul>
	</section>
	<?php
	return;
endif;
?>
<section id="products" class="py-16 sm:py-20 bg-cream-light border-y border-champagne/25">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
			<div class="space-y-2">
				<div class="flex items-center gap-3">
					<span class="h-0.5 w-8 bg-burgundy"></span>
					<span class="text-xs font-bold uppercase tracking-[0.2em] text-burgundy"><?php echo esc_html( $badge ); ?></span>
				</div>
				<h2 class="font-serif text-3xl sm:text-4xl font-extrabold text-burgundy"><?php echo esc_html( $title ); ?></h2>
				<p class="text-sm sm:text-base text-stone-600 max-w-2xl"><?php echo esc_html( $desc ); ?></p>
			</div>
			<div class="flex flex-wrap gap-2" id="category-tabs" data-kjs-home-filters>
				<button type="button" data-cat="all" class="kjs-home-cat-btn cat-btn px-4 py-2 rounded-full text-sm font-semibold bg-burgundy text-white shadow-sm transition-all">Tất cả</button>
				<?php foreach ( $terms as $term ) : ?>
				<button type="button" data-cat="<?php echo esc_attr( $term->slug ); ?>" class="kjs-home-cat-btn cat-btn px-4 py-2 rounded-full text-sm font-medium bg-cream text-stone-700 hover:bg-cream-dark border border-champagne/30 transition-all"><?php echo esc_html( $term->name ); ?></button>
				<?php endforeach; ?>
			</div>
		</div>

		<?php if ( $query->have_posts() ) : ?>
			<ul class="products columns-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7 list-none p-0 m-0" id="product-grid" data-kjs-home-products>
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
		<?php else : ?>
			<p class="text-stone-500"><?php echo esc_html__( 'Chưa có sản phẩm để hiển thị.', 'korean-jujube-story' ); ?></p>
		<?php endif; ?>
	</div>
</section>
