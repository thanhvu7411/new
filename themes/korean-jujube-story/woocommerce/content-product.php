<?php
/**
 * Product card — same markup/classes as homepage #product-grid.
 *
 * @package Korean_Jujube_Story
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$id      = $product->get_id();
$origin  = function_exists( 'kjs_get_product_meta' ) ? kjs_get_product_meta( $id, '_kjs_origin' ) : '';
$region  = function_exists( 'kjs_get_product_meta' ) ? kjs_get_product_meta( $id, '_kjs_region' ) : '';
$spec    = function_exists( 'kjs_get_product_meta' ) ? kjs_get_product_meta( $id, '_kjs_spec' ) : '';
$feature = function_exists( 'kjs_get_product_meta' ) ? kjs_get_product_meta( $id, '_kjs_feature' ) : '';
$img_id  = $product->get_image_id();
$img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : wc_placeholder_img_src( 'woocommerce_single' );
$img_alt = $product->get_name();

$ajax_class = ( $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ) ? ' ajax_add_to_cart' : '';
$btn_class  = 'inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-burgundy hover:bg-burgundy-dark text-white text-xs font-semibold shadow-sm hover:shadow transition-all active:scale-95 product_type_' . $product->get_type();
if ( $product->is_purchasable() && $product->is_in_stock() ) {
	$btn_class .= ' add_to_cart_button' . $ajax_class;
}
?>
<li <?php wc_product_class( 'kjs-home-product', $product ); ?>>
	<article class="kjs-home-product__card group bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-xl border border-champagne/30 flex flex-col transition-all duration-300 h-full">
		<a href="<?php the_permalink(); ?>" class="relative aspect-[4/3] bg-cream overflow-hidden block shrink-0">
			<img
				src="<?php echo esc_url( $img_url ); ?>"
				alt="<?php echo esc_attr( $img_alt ); ?>"
				class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
				loading="lazy"
				decoding="async"
			>
			<?php
			if ( function_exists( 'kjs_render_product_badge' ) ) {
				kjs_render_product_badge( $product );
			}
			?>
			<?php if ( $origin ) : ?>
			<span class="absolute bottom-2.5 right-2.5 bg-cream-light/95 backdrop-blur-xs text-forest text-[10px] font-bold px-2.5 py-1 rounded-lg border border-forest/20 max-w-[70%] truncate">
				<?php echo esc_html( $origin ); ?>
			</span>
			<?php endif; ?>
		</a>

		<div class="kjs-home-product__body p-5 space-y-3 flex flex-col flex-1 min-h-0">
			<h3 class="kjs-home-product__title font-serif font-bold text-lg text-stone-900 group-hover:text-burgundy transition-colors leading-snug">
				<a href="<?php the_permalink(); ?>" class="text-inherit no-underline">
					<?php echo esc_html( $product->get_name() ); ?>
				</a>
			</h3>

			<?php if ( $origin || $region || $spec || $feature ) : ?>
			<ul class="kjs-home-product__meta text-xs text-stone-600 bg-cream/80 p-3 rounded-2xl border border-champagne/25 flex-1">
				<?php if ( $origin ) : ?>
				<li class="flex items-start gap-2">
					<span class="kjs-home-product__meta-label text-stone-500"><?php echo esc_html__( 'Xuất xứ:', 'korean-jujube-story' ); ?></span>
					<strong class="kjs-home-product__meta-value text-stone-800 text-right"><?php echo esc_html( $origin ); ?></strong>
				</li>
				<?php endif; ?>
				<?php if ( $region ) : ?>
				<li class="flex items-start gap-2">
					<span class="kjs-home-product__meta-label text-stone-500"><?php echo esc_html__( 'Vùng trồng:', 'korean-jujube-story' ); ?></span>
					<strong class="kjs-home-product__meta-value text-forest text-right"><?php echo esc_html( $region ); ?></strong>
				</li>
				<?php endif; ?>
				<?php if ( $spec ) : ?>
				<li class="kjs-home-product__meta-row kjs-home-product__meta-row--spec flex items-start gap-2">
					<span class="kjs-home-product__meta-label text-stone-500"><?php echo esc_html__( 'Quy cách:', 'korean-jujube-story' ); ?></span>
					<strong class="kjs-home-product__meta-value text-stone-800 text-right"><?php echo esc_html( $spec ); ?></strong>
				</li>
				<?php endif; ?>
				<?php if ( $feature ) : ?>
				<li class="kjs-home-product__meta-row kjs-home-product__meta-row--feature pt-1 border-t border-champagne/20 text-[11px] text-stone-700 leading-relaxed">
					<span class="font-semibold text-burgundy"><?php echo esc_html__( 'Đặc điểm:', 'korean-jujube-story' ); ?></span>
					<?php echo esc_html( $feature ); ?>
				</li>
				<?php endif; ?>
			</ul>
			<?php endif; ?>
		</div>

		<div class="kjs-home-product__footer px-5 pb-5 pt-1 flex items-center justify-between gap-3 shrink-0">
			<div class="min-w-0 flex-1">
				<span class="text-[11px] text-stone-400 block"><?php echo esc_html__( 'Giá niêm yết', 'korean-jujube-story' ); ?></span>
				<?php
				if ( function_exists( 'kjs_render_product_price' ) ) {
					kjs_render_product_price( $product, 'md' );
				} else {
					echo wp_kses_post( $product->get_price_html() );
				}
				?>
			</div>
			<div class="kjs-home-product__actions">
			<?php
			printf(
				'<a href="%1$s" data-quantity="1" class="%2$s" data-product_id="%3$d" data-product_sku="%4$s" aria-label="%5$s" rel="nofollow"><i data-lucide="shopping-cart" class="w-4 h-4 shrink-0"></i><span>%6$s</span></a>',
				esc_url( $product->add_to_cart_url() ),
				esc_attr( $btn_class . ' whitespace-nowrap shrink-0' ),
				(int) $product->get_id(),
				esc_attr( $product->get_sku() ),
				esc_attr( $product->add_to_cart_description() ),
				esc_html__( 'Thêm giỏ', 'korean-jujube-story' )
			);
			if ( $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) ) {
				printf(
					'<button type="button" class="kjs-buy-now-card" data-product_id="%1$d">%2$s</button>',
					(int) $product->get_id(),
					esc_html__( 'Mua nhanh', 'korean-jujube-story' )
				);
			}
			?>
			</div>
		</div>
	</article>
</li>
