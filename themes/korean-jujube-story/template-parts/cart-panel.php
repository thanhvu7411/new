<?php
/**
 * WooCommerce cart panel items (desktop drawer / mobile sheet).
 *
 * @package Korean_Jujube_Story
 *
 * @var string $args['context'] desktop|mobile
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$context = ( isset( $args['context'] ) && 'mobile' === $args['context'] ) ? 'mobile' : 'desktop';
$items   = function_exists( 'kjs_wc_cart_lines' ) ? kjs_wc_cart_lines() : array();

if ( empty( $items ) ) :
	?>
	<div class="text-center py-12 space-y-3 kjs-cart-empty">
		<div class="w-14 h-14 rounded-full bg-cream mx-auto flex items-center justify-center text-stone-400">
			<i class="fa-solid fa-bag-shopping text-2xl" aria-hidden="true"></i>
		</div>
		<p class="text-sm text-stone-500"><?php echo esc_html__( 'Giỏ hàng của bạn đang trống.', 'korean-jujube-story' ); ?></p>
		<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-burgundy text-white text-xs font-semibold">
				<?php echo esc_html__( 'Xem sản phẩm', 'korean-jujube-story' ); ?>
			</a>
		<?php endif; ?>
	</div>
	<?php
	return;
endif;

foreach ( $items as $line ) :
	?>
	<div class="flex gap-3.5 bg-white p-3.5 rounded-2xl border border-champagne/30 shadow-xs kjs-cart-line" data-cart-key="<?php echo esc_attr( $line['key'] ); ?>">
		<?php if ( $line['image'] ) : ?>
			<img src="<?php echo esc_url( $line['image'] ); ?>" alt="" class="w-16 h-16 rounded-xl object-cover shrink-0">
		<?php else : ?>
			<div class="w-16 h-16 rounded-xl bg-cream shrink-0"></div>
		<?php endif; ?>
		<div class="flex-1 min-w-0">
			<a href="<?php echo esc_url( $line['url'] ); ?>" class="font-semibold text-sm text-stone-900 truncate block hover:text-burgundy">
				<?php echo esc_html( $line['name'] ); ?>
			</a>
			<?php if ( $line['meta'] ) : ?>
				<p class="text-[11px] text-forest font-medium"><?php echo esc_html( $line['meta'] ); ?></p>
			<?php endif; ?>
			<div class="flex items-center justify-between mt-2 gap-2">
				<span class="font-bold text-sm text-burgundy"><?php echo wp_kses_post( $line['subtotal_html'] ); ?></span>
				<div class="flex items-center gap-2 bg-cream rounded-lg px-2 py-0.5 border border-champagne/30">
					<button type="button" class="kjs-cart-qty text-stone-600 hover:text-burgundy font-bold px-1" data-delta="-1" aria-label="<?php echo esc_attr__( 'Giảm', 'korean-jujube-story' ); ?>">-</button>
					<span class="text-xs font-bold w-4 text-center kjs-cart-qty-val"><?php echo esc_html( (string) $line['qty'] ); ?></span>
					<button type="button" class="kjs-cart-qty text-stone-600 hover:text-burgundy font-bold px-1" data-delta="1" aria-label="<?php echo esc_attr__( 'Tăng', 'korean-jujube-story' ); ?>">+</button>
				</div>
			</div>
			<button type="button" class="kjs-cart-remove mt-1.5 text-[11px] text-stone-500 hover:text-burgundy underline">
				<?php echo esc_html__( 'Xóa', 'korean-jujube-story' ); ?>
			</button>
		</div>
	</div>
	<?php
endforeach;
