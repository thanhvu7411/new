<?php
/**
 * Template Name: Ý kiến khách hàng Siêu Phong Shop
 * Template Post Type: page
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$feed  = sps_review_feed( 1, SPS_REVIEWS_PER_PAGE );
$pages = (int) ceil( $feed['total'] / SPS_REVIEWS_PER_PAGE );
?>
<main class="inner-page list-page">
	<section class="section"><div class="container">
		<div class="section-head">
			<p class="eyebrow">Khách hàng nói gì</p>
			<h1><span class="accent">Ý kiến</span> khách hàng</h1>
			<p class="review-lead">Những chia sẻ thật từ người đã mua và dùng sản phẩm tại Siêu Phong.</p>
		</div>
		<div class="review-list" data-sps-review-list>
			<?php if ( $feed['items'] ) : ?>
				<?php foreach ( $feed['items'] as $item ) : ?>
					<?php sps_render_review_card( $item ); ?>
				<?php endforeach; ?>
			<?php else : ?>
				<p class="list-empty">Chưa có đánh giá.</p>
			<?php endif; ?>
		</div>
		<?php sps_render_review_pagination( 1, $pages ); ?>
	</div></section>
</main>
<?php
get_footer();
