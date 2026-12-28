<?php
/**
 * Single post.
 *
 * @package Sieu_Phong_Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$post_id  = (int) get_the_ID();
	$image    = get_the_post_thumbnail_url( $post_id, 'full' );
	$related  = array();
	foreach ( sps_latest_posts( 'post', 4 ) as $item ) {
		if ( (int) $item->ID !== $post_id ) {
			$related[] = $item;
		}
	}
	$related  = array_slice( $related, 0, 3 );
	$previous = get_previous_post();
	$next     = get_next_post();
	$category = get_the_category( $post_id );
	$cat_name = $category ? $category[0]->name : 'Tin tức';
	$phones   = sps_header_hotlines();
	?>
<main class="inner-page post-single">
	<section class="inner-hero post-hero">
		<?php if ( $image ) : ?>
			<img class="bg" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
		<?php endif; ?>
		<div class="container">
			<p class="eyebrow"><?php echo esc_html( $cat_name ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="inner-lead"><?php echo sps_icon( 'calendar-days' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></p>
		</div>
	</section>

	<section class="section"><div class="container post-single-layout">
		<article <?php post_class( 'post-single-article' ); ?>>
			<nav class="project-crumb" aria-label="Đường dẫn">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a>
				<span>/</span>
				<a href="<?php echo esc_url( sps_page_url( 'tin-tuc' ) ); ?>">Tin tức</a>
				<span>/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<div class="post-single-content">
				<?php the_content(); ?>
			</div>
			<?php if ( $previous || $next ) : ?>
				<nav class="post-nav" aria-label="Bài viết liền kề">
					<?php if ( $previous ) : ?>
						<a class="post-nav-link post-nav-prev" href="<?php echo esc_url( get_permalink( $previous ) ); ?>">
							<?php
							$prev_thumb = get_the_post_thumbnail_url( $previous, 'medium' );
							if ( $prev_thumb ) :
								?>
								<img src="<?php echo esc_url( $prev_thumb ); ?>" alt="">
							<?php endif; ?>
							<span>Bài trước</span>
							<b><?php echo esc_html( get_the_title( $previous ) ); ?></b>
						</a>
					<?php else : ?>
						<span class="post-nav-link is-empty"></span>
					<?php endif; ?>
					<?php if ( $next ) : ?>
						<a class="post-nav-link post-nav-next" href="<?php echo esc_url( get_permalink( $next ) ); ?>">
							<?php
							$next_thumb = get_the_post_thumbnail_url( $next, 'medium' );
							if ( $next_thumb ) :
								?>
								<img src="<?php echo esc_url( $next_thumb ); ?>" alt="">
							<?php endif; ?>
							<span>Bài sau</span>
							<b><?php echo esc_html( get_the_title( $next ) ); ?></b>
						</a>
					<?php endif; ?>
				</nav>
			<?php endif; ?>
		</article>
		<aside class="post-single-aside">
			<?php if ( shortcode_exists( 'lamda_toc' ) ) : ?>
				<div class="post-toc">
					<?php echo do_shortcode( '[lamda_toc]' ); ?>
				</div>
			<?php endif; ?>
			<div class="project-info-card">
				<h2>Cần tư vấn?</h2>
				<p class="post-aside-note">Siêu Phong hỗ trợ chọn máy bơm theo nhu cầu thực tế của công trình.</p>
				<?php foreach ( $phones as $phone ) : ?>
					<p class="post-aside-phone"><a href="<?php echo esc_url( sps_tel_href( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
				<?php endforeach; ?>
				<a class="btn btn-blue" href="<?php echo esc_url( sps_page_url( 'lien-he' ) ); ?>">Liên hệ tư vấn</a>
			</div>
		</aside>
	</div></section>

	<?php if ( $related ) : ?>
		<section class="section post-related"><div class="container">
			<div class="section-head left"><h2><span class="accent">Tin tức</span> khác</h2></div>
			<div class="news3">
				<?php foreach ( $related as $item ) : ?>
					<?php sps_render_news_card( $item ); ?>
				<?php endforeach; ?>
			</div>
		</div></section>
	<?php endif; ?>
</main>
	<?php
endwhile;

get_footer();
