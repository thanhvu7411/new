<?php
/**
 * Default testimonials and WooCommerce product reviews.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const SPS_REVIEWS_TEMPLATE = 'page-templates/reviews.php';
const SPS_REVIEWS_PER_PAGE = 10;

/**
 * @return array<int,array<string,string>>
 */
function sps_default_review_rows(): array {
	$quote = 'Đơn hàng đầu tiên của tôi đã được giao đến hôm nay trong tình trạng hoàn hảo. Từ lúc tôi gửi câu hỏi về sản phẩm, thực hiện mua hàng, cho đến khâu vận chuyển và cuối cùng là giao hàng, công ty các bạn luôn giữ liên lạc với tôi. Dịch vụ thật tuyệt vời. Tôi rất mong sẽ tiếp tục mua sắm trên trang web của các bạn trong tương lai và chắc chắn sẽ giới thiệu nơi này cho người khác.';
	return array(
		array(
			'text' => $quote,
			'cite' => '- KH Nguyễn Văn A',
		),
		array(
			'text' => 'Máy bơm chạy êm, đúng công suất như được tư vấn. Nhân viên hướng dẫn lắp đặt rõ ràng và giao hàng đúng hẹn.',
			'cite' => '- KH Trần Thị B',
		),
		array(
			'text' => 'Tôi cần bơm tăng áp cho nhà phố. Siêu Phong chọn đúng model, giá rõ ràng và bảo hành chính hãng.',
			'cite' => '- KH Lê Văn C',
		),
		array(
			'text' => 'Hỗ trợ kỹ thuật nhanh khi hệ thống tưới bị yếu áp. Đội ngũ nhiệt tình và sản phẩm hoạt động ổn định.',
			'cite' => '- KH Phạm Minh D',
		),
	);
}

/**
 * @return array<int,array<string,string>>
 */
function sps_get_default_reviews(): array {
	$defaults = sps_default_review_rows();
	$stored   = sps_home( 'reviews', array() );
	if ( ! is_array( $stored ) || ! $stored ) {
		$legacy = trim( (string) sps_home( 'testimonial' ) );
		if ( '' !== $legacy ) {
			$defaults[0]['text'] = $legacy;
			$cite                = trim( (string) sps_home( 'testimonial_cite' ) );
			if ( '' !== $cite ) {
				$defaults[0]['cite'] = $cite;
			}
		}
		return $defaults;
	}
	$out = array();
	foreach ( $defaults as $i => $fallback ) {
		$row   = isset( $stored[ $i ] ) && is_array( $stored[ $i ] ) ? $stored[ $i ] : array();
		$out[] = array(
			'text' => isset( $row['text'] ) && '' !== trim( (string) $row['text'] ) ? (string) $row['text'] : $fallback['text'],
			'cite' => isset( $row['cite'] ) && '' !== trim( (string) $row['cite'] ) ? (string) $row['cite'] : $fallback['cite'],
		);
	}
	return $out;
}

function sps_product_review_count(): int {
	if ( ! post_type_exists( 'product' ) ) {
		return 0;
	}
	return (int) get_comments(
		array(
			'status'    => 'approve',
			'type'      => 'review',
			'post_type' => 'product',
			'count'     => true,
		)
	);
}

/**
 * @return array<int,array<string,string>>
 */
function sps_product_reviews( int $page, int $per_page ): array {
	$page     = max( 1, $page );
	$per_page = max( 1, $per_page );
	$comments = get_comments(
		array(
			'status'    => 'approve',
			'type'      => 'review',
			'post_type' => 'product',
			'number'    => $per_page,
			'offset'    => ( $page - 1 ) * $per_page,
			'orderby'   => 'comment_date_gmt',
			'order'     => 'DESC',
		)
	);
	$out = array();
	if ( ! is_array( $comments ) ) {
		return $out;
	}
	foreach ( $comments as $comment ) {
		if ( ! $comment instanceof WP_Comment ) {
			continue;
		}
		$rating  = (int) get_comment_meta( $comment->comment_ID, 'rating', true );
		$product = get_the_title( (int) $comment->comment_post_ID );
		$out[]   = array(
			'text'    => (string) $comment->comment_content,
			'cite'    => '- KH ' . $comment->comment_author,
			'rating'  => (string) max( 0, min( 5, $rating ) ),
			'product' => is_string( $product ) ? $product : '',
			'url'     => (string) get_permalink( (int) $comment->comment_post_ID ),
			'date'    => get_comment_date( 'd/m/Y', $comment ),
		);
	}
	return $out;
}

/**
 * Reviews shown on the site. Product reviews win; otherwise the 4 defaults.
 *
 * @return array{items:array<int,array<string,string>>,total:int,source:string}
 */
function sps_review_feed( int $page, int $per_page ): array {
	$total = sps_product_review_count();
	if ( $total > 0 ) {
		return array(
			'items'  => sps_product_reviews( $page, $per_page ),
			'total'  => $total,
			'source' => 'product',
		);
	}
	$defaults = sps_get_default_reviews();
	return array(
		'items'  => $defaults,
		'total'  => count( $defaults ),
		'source' => 'default',
	);
}

/**
 * @return array<int,array<string,string>>
 */
function sps_home_review_slides(): array {
	$feed = sps_review_feed( 1, 4 );
	return array_slice( $feed['items'], 0, 4 );
}

function sps_reviews_page_url(): string {
	$url = trim( (string) sps_home( 'reviews_url' ) );
	if ( '' === $url || '#' === $url ) {
		return sps_page_url( 'y-kien-khach-hang' );
	}
	return sps_link( $url );
}

function sps_review_stars( int $rating ): string {
	$rating = max( 0, min( 5, $rating ) );
	if ( $rating < 1 ) {
		return '';
	}
	return str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating );
}

function sps_review_author_name( string $cite ): string {
	$name = trim( (string) preg_replace( '/^-\s*(KH\s+)?/u', '', $cite ) );
	return '' !== $name ? $name : trim( $cite );
}

function sps_review_initial( string $name ): string {
	$name = trim( $name );
	if ( '' === $name ) {
		return 'K';
	}
	if ( function_exists( 'mb_substr' ) ) {
		return mb_strtoupper( mb_substr( $name, 0, 1, 'UTF-8' ), 'UTF-8' );
	}
	return strtoupper( substr( $name, 0, 1 ) );
}

/**
 * @param array<string,string> $item Review.
 */
function sps_render_review_slide( array $item ): void {
	$rating = isset( $item['rating'] ) ? (int) $item['rating'] : 0;
	$name   = sps_review_author_name( isset( $item['cite'] ) ? (string) $item['cite'] : '' );
	?>
	<blockquote>
		<?php if ( $rating > 0 ) : ?>
			<div class="review-stars" aria-label="<?php echo esc_attr( $rating . ' sao' ); ?>"><?php echo esc_html( sps_review_stars( $rating ) ); ?></div>
		<?php endif; ?>
		<p><?php echo esc_html( $item['text'] ); ?></p>
		<div class="review-author">
			<span class="review-avatar" aria-hidden="true"><?php echo esc_html( sps_review_initial( $name ) ); ?></span>
			<span>
				<cite><?php echo esc_html( $name ); ?></cite>
				<?php if ( ! empty( $item['product'] ) ) : ?>
					<small><?php echo esc_html( $item['product'] ); ?></small>
				<?php else : ?>
					<small>Khách hàng Siêu Phong</small>
				<?php endif; ?>
			</span>
		</div>
	</blockquote>
	<?php
}

/**
 * @param array<string,string> $item Review.
 */
function sps_render_review_card( array $item ): void {
	$rating = isset( $item['rating'] ) ? (int) $item['rating'] : 0;
	$name   = sps_review_author_name( isset( $item['cite'] ) ? (string) $item['cite'] : '' );
	?>
	<article class="review-card">
		<div class="review-card-top">
			<span class="review-avatar" aria-hidden="true"><?php echo esc_html( sps_review_initial( $name ) ); ?></span>
			<div>
				<cite><?php echo esc_html( $name ); ?></cite>
				<?php if ( ! empty( $item['date'] ) ) : ?>
					<time><?php echo esc_html( $item['date'] ); ?></time>
				<?php else : ?>
					<span class="review-role">Khách hàng</span>
				<?php endif; ?>
			</div>
			<?php if ( $rating > 0 ) : ?>
				<div class="review-stars" aria-label="<?php echo esc_attr( $rating . ' sao' ); ?>"><?php echo esc_html( sps_review_stars( $rating ) ); ?></div>
			<?php endif; ?>
		</div>
		<blockquote><?php echo esc_html( $item['text'] ); ?></blockquote>
		<?php if ( ! empty( $item['product'] ) && ! empty( $item['url'] ) ) : ?>
			<div class="review-meta">
				<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['product'] ); ?></a>
			</div>
		<?php endif; ?>
	</article>
	<?php
}

function sps_render_review_pagination( int $page, int $pages ): void {
	if ( $pages < 2 ) {
		return;
	}
	echo '<nav class="review-pagination" data-sps-review-pages aria-label="Phân trang đánh giá">';
	for ( $i = 1; $i <= $pages; $i++ ) {
		printf(
			'<button type="button" class="review-page%1$s" data-page="%2$d">%2$d</button>',
			$i === $page ? ' is-active' : '',
			$i
		);
	}
	echo '</nav>';
}

function sps_ajax_reviews(): void {
	check_ajax_referer( 'sps_reviews', 'nonce' );
	$page  = isset( $_POST['page'] ) ? max( 1, absint( $_POST['page'] ) ) : 1;
	$feed  = sps_review_feed( $page, SPS_REVIEWS_PER_PAGE );
	$pages = (int) ceil( $feed['total'] / SPS_REVIEWS_PER_PAGE );
	if ( $page > $pages && $pages > 0 ) {
		$page = $pages;
		$feed = sps_review_feed( $page, SPS_REVIEWS_PER_PAGE );
	}
	ob_start();
	if ( $feed['items'] ) {
		foreach ( $feed['items'] as $item ) {
			sps_render_review_card( $item );
		}
	} else {
		echo '<p class="list-empty">Chưa có đánh giá.</p>';
	}
	$html = (string) ob_get_clean();
	ob_start();
	sps_render_review_pagination( $page, $pages );
	$pager = (string) ob_get_clean();
	wp_send_json_success(
		array(
			'html'  => $html,
			'pager' => $pager,
			'page'  => $page,
		)
	);
}
add_action( 'wp_ajax_sps_reviews', 'sps_ajax_reviews' );
add_action( 'wp_ajax_nopriv_sps_reviews', 'sps_ajax_reviews' );

function sps_ensure_reviews_page(): void {
	sps_ensure_page( 'Ý kiến khách hàng', 'y-kien-khach-hang', SPS_REVIEWS_TEMPLATE );
}
add_action( 'init', 'sps_ensure_reviews_page', 26 );

function sps_reviews_metabox(): void {
	add_meta_box( 'sps-reviews', '4 ý kiến mặc định', 'sps_render_reviews_metabox', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'sps_reviews_metabox' );

function sps_render_reviews_metabox( WP_Post $post ): void {
	$template = get_page_template_slug( $post->ID );
	if ( SPS_HOME_TEMPLATE !== $template && SPS_REVIEWS_TEMPLATE !== $template ) {
		echo '<p>Chọn mẫu trang chủ hoặc trang ý kiến khách hàng để sửa 4 ý kiến mặc định.</p>';
		return;
	}
	wp_nonce_field( 'sps_save_reviews', 'sps_reviews_nonce' );
	echo '<p>Hiện khi chưa có đánh giá sản phẩm. Khi khách đã đánh giá sản phẩm, trang sẽ lấy các đánh giá đó.</p>';
	foreach ( sps_get_default_reviews() as $i => $row ) {
		echo '<div class="sp-home-sec">';
		printf( '<label class="sp-field"><span class="sp-label">Ý kiến %1$d</span><textarea class="large-text" rows="3" name="sps_reviews[%2$d][text]">%3$s</textarea></label>', (int) $i + 1, (int) $i, esc_textarea( $row['text'] ) );
		printf( '<label class="sp-field"><span class="sp-label">Người đánh giá</span><input type="text" class="large-text" name="sps_reviews[%1$d][cite]" value="%2$s"></label>', (int) $i, esc_attr( $row['cite'] ) );
		echo '</div>';
	}
}

function sps_save_reviews_meta( int $post_id ): void {
	if ( ! isset( $_POST['sps_reviews_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sps_reviews_nonce'] ) ), 'sps_save_reviews' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	$template = get_page_template_slug( $post_id );
	if ( SPS_HOME_TEMPLATE !== $template && SPS_REVIEWS_TEMPLATE !== $template ) {
		return;
	}
	$raw  = isset( $_POST['sps_reviews'] ) && is_array( $_POST['sps_reviews'] ) ? wp_unslash( $_POST['sps_reviews'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$rows = array();
	foreach ( sps_default_review_rows() as $i => $fallback ) {
		$row    = isset( $raw[ $i ] ) && is_array( $raw[ $i ] ) ? $raw[ $i ] : array();
		$rows[] = array(
			'text' => isset( $row['text'] ) ? sanitize_textarea_field( (string) $row['text'] ) : $fallback['text'],
			'cite' => isset( $row['cite'] ) ? sanitize_text_field( (string) $row['cite'] ) : $fallback['cite'],
		);
	}
	$home_id = sps_home_page_id();
	if ( $home_id < 1 ) {
		return;
	}
	$meta            = sps_get_home_meta( $home_id );
	$meta['reviews'] = $rows;
	update_post_meta( $home_id, SPS_HOME_META_KEY, $meta );
}
add_action( 'save_post_page', 'sps_save_reviews_meta', 20 );
