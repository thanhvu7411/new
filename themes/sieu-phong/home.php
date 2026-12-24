<?php
/**
 * News list. Used when Tin tức is the posts page.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="inner-page list-page">
	<section class="section"><div class="container">
		<div class="section-head"><h1><span class="accent">Tin Tức</span> &amp; Kiến Thức Ứng Dụng</h1></div>
		<?php if ( have_posts() ) : ?>
			<div class="news3 news-list">
				<?php
				while ( have_posts() ) :
					the_post();
					sp_render_news_card( get_post() );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="list-empty">Chưa có tin tức.</p>
		<?php endif; ?>
	</div></section>
</main>
<?php
get_footer();
