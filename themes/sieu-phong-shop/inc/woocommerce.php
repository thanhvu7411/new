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
	$specs   = array_slice( sps_product_spec_rows( $product ), 0, 3 );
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
		<?php if ( $specs ) : ?>
			<ul class="product-specs">
				<?php foreach ( $specs as $spec ) : ?>
					<li><?php echo esc_html( $spec['label'] . ': ' . $spec['value'] ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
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

const SPS_PRODUCT_META_KEY = '_sps_product_tabs';

/**
 * @return array{highlights:string,applications:string,catalogue_id:string}
 */
function sps_product_tab_meta( int $product_id ): array {
	$stored = get_post_meta( $product_id, SPS_PRODUCT_META_KEY, true );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}
	return array(
		'highlights'   => isset( $stored['highlights'] ) ? (string) $stored['highlights'] : '',
		'applications' => isset( $stored['applications'] ) ? (string) $stored['applications'] : '',
		'catalogue_id' => isset( $stored['catalogue_id'] ) ? (string) absint( $stored['catalogue_id'] ) : '',
	);
}

function sps_register_product_tabs_metabox(): void {
	add_meta_box( 'sps-product-tabs', 'Tab sản phẩm', 'sps_render_product_tabs_metabox', 'product', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'sps_register_product_tabs_metabox' );

function sps_render_product_tabs_metabox( WP_Post $post ): void {
	$meta = sps_product_tab_meta( (int) $post->ID );
	$file = $meta['catalogue_id'] ? get_attached_file( (int) $meta['catalogue_id'] ) : '';
	wp_nonce_field( 'sps_product_tabs', 'sps_product_tabs_nonce' );
	echo '<p><label>Đặc điểm nổi bật<br><textarea class="widefat" rows="5" name="sps_product_tabs[highlights]">' . esc_textarea( $meta['highlights'] ) . '</textarea></label></p>';
	echo '<p><label>Ứng dụng<br><textarea class="widefat" rows="5" name="sps_product_tabs[applications]">' . esc_textarea( $meta['applications'] ) . '</textarea></label></p>';
	echo '<div class="sps-catalogue-field" data-sps-file-field>';
	echo '<p>Catalogue</p>';
	echo '<input type="hidden" name="sps_product_tabs[catalogue_id]" value="' . esc_attr( $meta['catalogue_id'] ) . '" data-sps-file-id>';
	echo '<p data-sps-file-name>' . esc_html( $file ? wp_basename( $file ) : 'Chưa chọn file' ) . '</p>';
	echo '<button type="button" class="button" data-sps-file-pick>Chọn file</button> ';
	echo '<button type="button" class="button-link" data-sps-file-clear>Bỏ file</button>';
	echo '</div>';
}

function sps_save_product_tabs( int $post_id ): void {
	if ( ! isset( $_POST['sps_product_tabs_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sps_product_tabs_nonce'] ) ), 'sps_product_tabs' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$raw = isset( $_POST['sps_product_tabs'] ) && is_array( $_POST['sps_product_tabs'] ) ? wp_unslash( $_POST['sps_product_tabs'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	update_post_meta(
		$post_id,
		SPS_PRODUCT_META_KEY,
		array(
			'highlights'   => isset( $raw['highlights'] ) ? sanitize_textarea_field( (string) $raw['highlights'] ) : '',
			'applications' => isset( $raw['applications'] ) ? sanitize_textarea_field( (string) $raw['applications'] ) : '',
			'catalogue_id' => isset( $raw['catalogue_id'] ) ? (string) absint( $raw['catalogue_id'] ) : '',
		)
	);
}
add_action( 'save_post_product', 'sps_save_product_tabs' );

function sps_product_admin_assets( string $hook ): void {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'product' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'sps-admin', SPS_THEME_URI . '/assets/js/admin.js', array( 'jquery' ), SPS_THEME_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'sps_product_admin_assets' );

/**
 * @param array<int,array{label:string,value:string}> $specs Specs.
 */
function sps_render_product_tabs( WC_Product $product, array $specs ): void {
	$meta      = sps_product_tab_meta( $product->get_id() );
	$catalogue = $meta['catalogue_id'] ? wp_get_attachment_url( (int) $meta['catalogue_id'] ) : '';
	$tabs      = array(
		'desc'         => 'Mô tả sản phẩm',
		'specs'        => 'Thông số kỹ thuật',
		'highlights'   => 'Đặc điểm nổi bật',
		'applications' => 'Ứng dụng',
		'catalogue'    => 'Catalogue',
	);
	?>
	<div class="sps-desc sps-product-tabs">
		<div class="sps-tab-head" data-sps-tabs>
			<div class="tabs" role="tablist">
				<?php $first = true; ?>
				<?php foreach ( $tabs as $id => $label ) : ?>
					<button type="button" role="tab" data-tab="<?php echo esc_attr( $id ); ?>" class="<?php echo $first ? 'is-active' : ''; ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
					<?php $first = false; ?>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="sps-tab-panel" data-panel="desc">
			<?php the_content(); ?>
		</div>
		<div class="sps-tab-panel" data-panel="specs" hidden>
			<?php if ( $specs ) : ?>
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
			<?php else : ?>
				<p>Đang cập nhật.</p>
			<?php endif; ?>
		</div>
		<div class="sps-tab-panel" data-panel="highlights" hidden>
			<?php echo '' !== trim( $meta['highlights'] ) ? wp_kses_post( wpautop( $meta['highlights'] ) ) : '<p>Đang cập nhật.</p>'; ?>
		</div>
		<div class="sps-tab-panel" data-panel="applications" hidden>
			<?php echo '' !== trim( $meta['applications'] ) ? wp_kses_post( wpautop( $meta['applications'] ) ) : '<p>Đang cập nhật.</p>'; ?>
		</div>
		<div class="sps-tab-panel" data-panel="catalogue" hidden>
			<?php if ( $catalogue ) : ?>
				<p><a href="<?php echo esc_url( $catalogue ); ?>" target="_blank" rel="noopener">Tải catalogue</a></p>
			<?php else : ?>
				<p>Đang cập nhật.</p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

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
	$phones = sps_header_hotlines();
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
