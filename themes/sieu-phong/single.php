<?php
/**
 * Single post.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id  = (int) get_the_ID();
	$image    = get_the_post_thumbnail_url( $post_id, 'full' );
	$related  = sp_related_posts( $post_id, 3 );
	$recent   = sp_related_posts( $post_id, 4 );
	$category = get_the_category( $post_id );
	$cat_name = $category ? $category[0]->name : 'Tin tức';
	$phone_1  = sp_get_option( 'hotline_1' );
	?>
<main class="inner-page post-single">
	<section class="inner-hero post-hero">
		<?php if ( $image ) : ?>
			<img class="bg" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
		<?php endif; ?>
		<div class="container">
			<p class="eyebrow"><?php echo esc_html( $cat_name ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="inner-lead"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i> <?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></p>
		</div>
	</section>

	<section class="section"><div class="container post-single-layout">
		<article <?php post_class( 'post-single-article' ); ?>>
			<nav class="project-crumb" aria-label="Đường dẫn">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a>
				<span>/</span>
				<a href="<?php echo esc_url( sp_page_url( 'tin-tuc' ) ); ?>">Tin tức</a>
				<span>/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<div class="entry-content post-single-content">
				<?php the_content(); ?>
			</div>
			<p class="post-back"><a href="<?php echo esc_url( sp_page_url( 'tin-tuc' ) ); ?>">← Tất cả tin tức</a></p>
		</article>
		<aside class="post-single-aside">
			<?php if ( $recent ) : ?>
				<div class="project-info-card post-recent-card">
					<h2>Tin mới</h2>
					<ul>
						<?php foreach ( $recent as $item ) : ?>
							<li>
								<a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a>
								<span><?php echo esc_html( get_the_date( 'd/m/Y', $item ) ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
			<div class="project-info-card">
				<h2>Cần tư vấn?</h2>
				<p class="post-aside-note">Siêu Phong hỗ trợ chọn máy bơm theo nhu cầu thực tế của công trình.</p>
				<?php if ( $phone_1 ) : ?>
					<p class="post-aside-phone"><a href="<?php echo esc_url( sp_tel_href( $phone_1 ) ); ?>"><?php echo esc_html( $phone_1 ); ?></a></p>
				<?php endif; ?>
				<a class="btn btn-blue" href="<?php echo esc_url( sp_page_url( 'lien-he' ) ); ?>">Liên hệ tư vấn</a>
			</div>
		</aside>
	</div></section>

	<?php if ( $related ) : ?>
		<section class="section post-related"><div class="container">
			<div class="section-head left"><h2><span class="accent">Tin tức</span> khác</h2></div>
			<div class="news3">
				<?php foreach ( $related as $item ) : ?>
					<?php sp_render_news_card( $item ); ?>
				<?php endforeach; ?>
			</div>
			<div class="center"><a class="btn btn-blue" href="<?php echo esc_url( sp_page_url( 'tin-tuc' ) ); ?>">Xem tất cả tin tức</a></div>
		</div></section>
	<?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
