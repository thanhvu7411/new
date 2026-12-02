<?php
/**
 * Product card — mirrors homepage #product-grid card.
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
$badge   = function_exists( 'kjs_product_loop_badge' ) ? kjs_product_loop_badge( $product ) : '';
$image   = $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'kjs-pg-card__img' ) );
?>
<li <?php wc_product_class( 'kjs-pg-card group', $product ); ?>>
	<article class="kjs-pg-card__inner">
		<div>
			<a href="<?php the_permalink(); ?>" class="kjs-pg-card__media">
				<?php echo $image ? $image : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( $badge ) : ?>
					<span class="kjs-pg-card__badge"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
				<span class="kjs-pg-card__tag"><?php echo esc_html__( 'Nhập khẩu chính ngạch', 'korean-jujube-story' ); ?></span>
			</a>

			<div class="kjs-pg-card__body">
				<h3 class="kjs-pg-card__title">
					<a href="<?php the_permalink(); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
				</h3>

				<ul class="kjs-pg-card__meta">
					<?php if ( $origin ) : ?>
					<li>
						<span><?php echo esc_html__( 'Xuất xứ:', 'korean-jujube-story' ); ?></span>
						<strong><?php echo esc_html( $origin ); ?></strong>
					</li>
					<?php endif; ?>
					<?php if ( $region ) : ?>
					<li>
						<span><?php echo esc_html__( 'Vùng trồng:', 'korean-jujube-story' ); ?></span>
						<strong class="is-forest"><?php echo esc_html( $region ); ?></strong>
					</li>
					<?php endif; ?>
					<?php if ( $spec ) : ?>
					<li>
						<span><?php echo esc_html__( 'Quy cách:', 'korean-jujube-story' ); ?></span>
						<strong><?php echo esc_html( $spec ); ?></strong>
					</li>
					<?php endif; ?>
					<?php if ( $feature ) : ?>
					<li class="kjs-pg-card__feature">
						<span class="label"><?php echo esc_html__( 'Đặc điểm:', 'korean-jujube-story' ); ?></span>
						<?php echo esc_html( $feature ); ?>
					</li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<div class="kjs-pg-card__footer">
			<div class="kjs-pg-card__price">
				<span class="kjs-pg-card__price-label"><?php echo esc_html__( 'Giá niêm yết', 'korean-jujube-story' ); ?></span>
				<span class="kjs-pg-card__price-value"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			</div>
			<?php
			$ajax_class = ( $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock() ) ? ' ajax_add_to_cart' : '';
			$btn_class  = 'kjs-pg-card__cart button product_type_' . $product->get_type();
			if ( $product->is_purchasable() && $product->is_in_stock() ) {
				$btn_class .= ' add_to_cart_button' . $ajax_class;
			}
			printf(
				'<a href="%1$s" data-quantity="1" class="%2$s" data-product_id="%3$d" data-product_sku="%4$s" aria-label="%5$s" rel="nofollow"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i><span>%6$s</span></a>',
				esc_url( $product->add_to_cart_url() ),
				esc_attr( $btn_class ),
				(int) $product->get_id(),
				esc_attr( $product->get_sku() ),
				esc_attr( $product->add_to_cart_description() ),
				esc_html__( 'Thêm giỏ', 'korean-jujube-story' )
			);
			?>
		</div>
	</article>
</li>
