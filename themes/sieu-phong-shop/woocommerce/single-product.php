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
	$image_ids = array();
	if ( $product && $product->get_image_id() ) {
		$image_ids[] = (int) $product->get_image_id();
	}
	if ( $product ) {
		foreach ( $product->get_gallery_image_ids() as $gallery_id ) {
			$gallery_id = (int) $gallery_id;
			if ( $gallery_id > 0 && ! in_array( $gallery_id, $image_ids, true ) ) {
				$image_ids[] = $gallery_id;
			}
		}
	}
	$related_args = array(
		'limit'   => 5,
		'exclude' => $product ? array( $product->get_id() ) : array(),
	);
	$slugs = $product ? wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'slugs' ) ) : array();
	if ( is_array( $slugs ) && $slugs ) {
		$related_args['category'] = $slugs;
	}
	$related = $product ? sps_query_products( $related_args ) : array();
	$first   = $image_ids ? $image_ids[0] : 0;
	$main_src = $first ? wp_get_attachment_image_url( $first, 'large' ) : '';
	$full_src = $first ? wp_get_attachment_image_url( $first, 'full' ) : '';
	?>
	<main class="sps-single">
		<section class="section"><div class="container">
			<nav class="sps-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a> / <a href="<?php echo esc_url( sps_shop_url() ); ?>">Sản phẩm</a> / <span><?php the_title(); ?></span></nav>
			<?php sps_render_shop_category_grid(); ?>
			<div class="sps-product">
				<div class="sps-product-media">
					<?php if ( $product && sps_product_badge( $product ) ) : ?>
						<span class="badge"><?php echo esc_html( sps_product_badge( $product ) ); ?></span>
					<?php endif; ?>
					<?php if ( $main_src ) : ?>
						<button class="sps-main-image" type="button" data-sps-open-lightbox aria-label="<?php echo esc_attr__( 'Xem ảnh lớn', 'sieu-phong-shop' ); ?>">
							<img src="<?php echo esc_url( $main_src ); ?>" data-full="<?php echo esc_url( $full_src ? $full_src : $main_src ); ?>" alt="<?php echo esc_attr( $product ? $product->get_name() : get_the_title() ); ?>">
						</button>
					<?php endif; ?>
					<?php if ( count( $image_ids ) > 1 ) : ?>
						<div class="sps-thumbs" data-sps-thumbs>
							<button class="sps-thumbs-prev" type="button" aria-label="<?php echo esc_attr__( 'Ảnh trước', 'sieu-phong-shop' ); ?>"><?php echo sps_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
							<div class="sps-thumbs-viewport">
								<div class="sps-thumbs-track">
									<?php foreach ( $image_ids as $index => $image_id ) : ?>
										<?php
										$thumb = wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' );
										$large = wp_get_attachment_image_url( $image_id, 'large' );
										$full  = wp_get_attachment_image_url( $image_id, 'full' );
										if ( ! $thumb || ! $large ) {
											continue;
										}
										?>
										<button class="sps-thumb<?php echo 0 === $index ? ' is-active' : ''; ?>" type="button" data-large="<?php echo esc_url( $large ); ?>" data-full="<?php echo esc_url( $full ? $full : $large ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Ảnh %d', $index + 1 ) ); ?>">
											<img src="<?php echo esc_url( $thumb ); ?>" alt="">
										</button>
									<?php endforeach; ?>
								</div>
							</div>
							<button class="sps-thumbs-next" type="button" aria-label="<?php echo esc_attr__( 'Ảnh sau', 'sieu-phong-shop' ); ?>"><?php echo sps_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>
					<?php endif; ?>
				</div>
				<div class="sps-product-info">
					<h1><?php the_title(); ?></h1>
					<div class="price">
						<?php if ( $product && $product->is_on_sale() && '' !== $product->get_regular_price() ) : ?>
							<del><?php echo wp_kses_post( wc_price( $product->get_regular_price() ) ); ?></del>
						<?php endif; ?>
						<b><?php echo $product && '' !== $product->get_price() ? wp_kses_post( wc_price( $product->get_price() ) ) : 'Liên hệ'; ?></b>
						<?php if ( $product && '' !== $product->get_price() ) : ?>
							<span class="price-vat">(Giá chưa bao gồm VAT)</span>
						<?php endif; ?>
					</div>
					<div class="sps-excerpt"><?php echo wp_kses_post( wpautop( $product ? $product->get_short_description() : '' ) ); ?></div>
					<div class="sps-buy-row">
						<?php woocommerce_template_single_add_to_cart(); ?>
						<?php sps_render_product_hotlines(); ?>
					</div>
					<?php
					$specs = $product ? sps_product_spec_rows( $product ) : array();
					if ( $specs ) :
						?>
						<div class="sps-specs">
							<h2>Thông số kỹ thuật</h2>
							<table>
								<tbody>
									<?php foreach ( $specs as $spec ) : ?>
										<tr>
											<th scope="row"><?php echo esc_html( $spec['label'] ); ?></th>
											<td><?php echo esc_html( $spec['value'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>
				</div>
			</div>
			<?php sps_render_product_tabs( $product, $product ? sps_product_spec_rows( $product ) : array() ); ?>
			<div class="sps-product-reviews">
				<?php comments_template(); ?>
			</div>
		</div></section>
		<?php if ( $related ) : ?>
			<section class="section" style="padding-top:0"><div class="container">
				<div class="prod-head"><h2>Sản phẩm liên quan</h2></div>
				<?php sps_render_product_row( $related ); ?>
			</div></section>
		<?php endif; ?>
	</main>
	<div class="sps-lightbox" data-sps-lightbox hidden>
		<button class="sps-lightbox-close" type="button" aria-label="<?php echo esc_attr__( 'Đóng', 'sieu-phong-shop' ); ?>"><?php echo sps_icon( 'xmark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<button class="sps-lightbox-prev" type="button" aria-label="<?php echo esc_attr__( 'Ảnh trước', 'sieu-phong-shop' ); ?>"><?php echo sps_icon( 'chevron-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
		<img src="" alt="">
		<button class="sps-lightbox-next" type="button" aria-label="<?php echo esc_attr__( 'Ảnh sau', 'sieu-phong-shop' ); ?>"><?php echo sps_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
	</div>
	<?php
endwhile;

get_footer();
