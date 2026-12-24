<?php
/**
 * Single product.
 *
 * @package Sieu_Phong_Shop
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	global $product;
	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( get_the_ID() );
	}
	$gallery = $product ? $product->get_gallery_image_ids() : array();
	$image   = $product ? $product->get_image( 'large' ) : '';
	$related_args = array(
		'limit'   => 5,
		'exclude' => $product ? array( $product->get_id() ) : array(),
	);
	$slugs = $product ? wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'slugs' ) ) : array();
	if ( is_array( $slugs ) && $slugs ) {
		$related_args['category'] = $slugs;
	}
	$related = $product ? sps_query_products( $related_args ) : array();
	?>
	<main class="sps-single">
		<section class="section"><div class="container">
			<nav class="sps-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a> / <a href="<?php echo esc_url( sps_shop_url() ); ?>">Cửa hàng</a> / <span><?php the_title(); ?></span></nav>
			<div class="sps-product">
				<div class="sps-product-media">
					<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( $gallery ) : ?>
						<div class="sps-gallery">
							<?php foreach ( $gallery as $image_id ) : ?>
								<?php echo wp_get_attachment_image( $image_id, 'woocommerce_thumbnail' ); ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
				<div class="sps-product-info">
					<?php if ( $product && sps_product_badge( $product ) ) : ?>
						<span class="badge"><?php echo esc_html( sps_product_badge( $product ) ); ?></span>
					<?php endif; ?>
					<h1><?php the_title(); ?></h1>
					<div class="price">
						<?php if ( $product && $product->is_on_sale() && '' !== $product->get_regular_price() ) : ?>
							<del><?php echo wp_kses_post( wc_price( $product->get_regular_price() ) ); ?></del>
						<?php endif; ?>
						<b><?php echo $product && '' !== $product->get_price() ? wp_kses_post( wc_price( $product->get_price() ) ) : 'Liên hệ'; ?></b>
					</div>
					<div class="sps-excerpt"><?php echo wp_kses_post( wpautop( $product ? $product->get_short_description() : '' ) ); ?></div>
					<?php woocommerce_template_single_add_to_cart(); ?>
					<div class="sps-desc"><?php the_content(); ?></div>
				</div>
			</div>
		</div></section>
		<?php if ( $related ) : ?>
			<section class="section" style="padding-top:0"><div class="container">
				<div class="prod-head"><h2>Sản phẩm liên quan</h2></div>
				<?php sps_render_product_row( $related ); ?>
			</div></section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();
