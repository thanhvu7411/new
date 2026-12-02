<?php
/**
 * Product card in loops.
 *
 * @package Korean_Jujube_Story
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( 'kjs-product-card', $product ); ?>>
	<a href="<?php the_permalink(); ?>" class="kjs-product-card__media">
		<?php do_action( 'woocommerce_before_shop_loop_item_title' ); ?>
	</a>
	<div class="kjs-product-card__body">
		<a href="<?php the_permalink(); ?>" class="kjs-product-card__title-link">
			<?php do_action( 'woocommerce_shop_loop_item_title' ); ?>
		</a>
		<?php do_action( 'woocommerce_after_shop_loop_item_title' ); ?>
		<div class="kjs-product-card__actions">
			<?php do_action( 'woocommerce_after_shop_loop_item' ); ?>
		</div>
	</div>
</li>
