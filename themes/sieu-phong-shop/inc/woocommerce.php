<?php
/**
 * Product cards, archive, and single product helpers.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param array<string,mixed> $args Query args.
 * @return array<int,WC_Product>
 */
function sps_query_products( array $args = array() ): array {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array();
	}
	$defaults = array(
		'status'  => 'publish',
		'limit'   => 5,
		'orderby' => 'date',
		'order'   => 'DESC',
		'return'  => 'objects',
	);
	$products = wc_get_products( array_merge( $defaults, $args ) );
	return is_array( $products ) ? $products : array();
}

function sps_product_badge( WC_Product $product ): string {
	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();
	if ( $regular <= 0 || $sale <= 0 || $sale >= $regular ) {
		return '';
	}
	$percent = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
	return $percent > 0 ? '-' . $percent . '%' : '';
}

function sps_render_product_card( WC_Product $product ): void {
	$link    = get_permalink( $product->get_id() );
	$image   = $product->get_image( 'woocommerce_thumbnail', array( 'alt' => $product->get_name() ) );
	$badge   = sps_product_badge( $product );
	$rating  = (float) $product->get_average_rating();
	$reviews = (int) $product->get_review_count();
	$regular = $product->get_regular_price();
	$price   = $product->get_price();
	?>
	<article class="product">
		<?php if ( $badge ) : ?><span class="badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?>
		<a class="thumb" href="<?php echo esc_url( $link ); ?>"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		<div class="stars">
			<?php
			$full = (int) round( $rating );
			echo esc_html( str_repeat( '★', max( 0, min( 5, $full ) ) ) . str_repeat( '☆', 5 - max( 0, min( 5, $full ) ) ) );
			?>
			<span>Reviews (<?php echo esc_html( (string) $reviews ); ?>)</span>
		</div>
		<h3><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
		<div class="price-row">
			<div class="price">
				<?php if ( $product->is_on_sale() && '' !== $regular ) : ?>
					<del><?php echo wp_kses_post( wc_price( $regular ) ); ?></del>
				<?php endif; ?>
				<b><?php echo '' !== $price ? wp_kses_post( wc_price( $price ) ) : 'Liên hệ'; ?></b>
			</div>
			<?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
				<a class="cart-btn" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" aria-label="<?php echo esc_attr( 'Thêm ' . $product->get_name() . ' vào giỏ hàng' ); ?>" data-product_id="<?php echo esc_attr( (string) $product->get_id() ); ?>">
					<?php echo sps_icon( 'cart-shopping' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php else : ?>
				<a class="cart-btn" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( $product->get_name() ); ?>"><?php echo sps_icon( 'cart-shopping' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
		</div>
	</article>
	<?php
}

/**
 * @param array<int,WC_Product> $products Products.
 */
function sps_render_product_row( array $products ): void {
	echo '<div class="prod-row">';
	foreach ( $products as $product ) {
		if ( $product instanceof WC_Product ) {
			sps_render_product_card( $product );
		}
	}
	echo '</div>';
}

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
