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
		<?php if ( '' !== $price ) : ?>
			<span class="price-vat">(Giá chưa bao gồm VAT)</span>
		<?php endif; ?>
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

/**
 * @param array<int,WC_Product> $products Products.
 */
function sps_render_product_slider( array $products ): void {
	echo '<div class="sps-product-slider" data-sps-product-slider>';
	echo '<button type="button" class="sps-slider-btn sps-slider-prev" data-sps-slide="-1" aria-label="Sản phẩm trước">' . sps_icon( 'chevron-left' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<div class="sps-product-slider-viewport"><div class="sps-product-slider-track">';
	foreach ( $products as $product ) {
		if ( $product instanceof WC_Product ) {
			sps_render_product_card( $product );
		}
	}
	echo '</div></div>';
	echo '<button type="button" class="sps-slider-btn sps-slider-next" data-sps-slide="1" aria-label="Sản phẩm sau">' . sps_icon( 'chevron-right' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</div>';
}

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/**
 * @param array<string,mixed> $args Comment form args.
 * @return array<string,mixed>
 */
function sps_review_form_args( array $args ): array {
	$args['title_reply']          = 'Viết đánh giá';
	$args['title_reply_to']       = 'Trả lời %s';
	$args['label_submit']         = 'Gửi đánh giá';
	$args['comment_notes_before'] = '<p class="comment-notes">Chia sẻ trải nghiệm của bạn. Email không hiện công khai.</p>';
	$rating = '';
	if ( function_exists( 'wc_review_ratings_enabled' ) && wc_review_ratings_enabled() ) {
		$required = function_exists( 'wc_review_ratings_required' ) && wc_review_ratings_required();
		$rating   = '<div class="comment-form-rating"><label for="rating" id="comment-form-rating-label">Đánh giá của bạn' . ( $required ? ' <span class="required">*</span>' : '' ) . '</label><select name="rating" id="rating"' . ( $required ? ' required' : '' ) . '>
			<option value="">Xếp hạng&hellip;</option>
			<option value="5">Rất tốt</option>
			<option value="4">Tốt</option>
			<option value="3">Trung bình</option>
			<option value="2">Không tệ</option>
			<option value="1">Rất tệ</option>
		</select></div>';
	}
	$args['comment_field'] = $rating . '<p class="comment-form-comment"><label for="comment">Nội dung đánh giá <span class="required">*</span></label><textarea id="comment" name="comment" cols="45" rows="5" required></textarea></p>';
	return $args;
}
add_filter( 'woocommerce_product_review_comment_form_args', 'sps_review_form_args' );

add_filter(
	'woocommerce_price_format',
	static function () {
		return '%2$s%1$s';
	}
);

add_filter(
	'woocommerce_page_title',
	static function ( $title ) {
		if ( function_exists( 'is_shop' ) && is_shop() && 'Cửa hàng' === $title ) {
			return 'Sản phẩm';
		}
		return $title;
	}
);

function sps_render_product_hotlines(): void {
	$phones = array();
	foreach ( array( 'hotline_1', 'hotline_2' ) as $key ) {
		$phone = trim( sps_get_option( $key ) );
		if ( '' !== $phone ) {
			$phones[] = $phone;
		}
	}
	if ( ! $phones ) {
		return;
	}
	echo '<div class="sps-product-hotlines"><span>Hotline</span>';
	foreach ( $phones as $phone ) {
		printf(
			'<a href="%1$s">%2$s</a>',
			esc_url( sps_tel_href( $phone ) ),
			esc_html( $phone )
		);
	}
	echo '</div>';
}
