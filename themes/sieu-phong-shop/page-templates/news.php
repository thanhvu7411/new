<?php
/**
 * Template Name: Tin tức Siêu Phong Shop
 * Template Post Type: page
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$news  = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 9,
		'paged'               => $paged,
		'ignore_sticky_posts' => true,
	)
);
?>
<main class="inner-page list-page">
	<section class="section"><div class="container">
		<div class="section-head"><h1><span class="accent">Tin Tức</span> &amp; Kiến Thức Ứng Dụng</h1></div>
		<?php if ( $news->have_posts() ) : ?>
			<div class="news3 news-list">
				<?php
				while ( $news->have_posts() ) :
					$news->the_post();
					sps_render_news_card( get_post() );
				endwhile;
				?>
			</div>
			<div class="sps-pagination">
				<?php
				echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					array(
						'total'   => (int) $news->max_num_pages,
						'current' => $paged,
					)
				);
				?>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p class="list-empty">Chưa có tin tức.</p>
		<?php endif; ?>
	</div></section>
</main>
<?php
get_footer();
