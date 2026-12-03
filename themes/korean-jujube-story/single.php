<?php
/**
 * Single post — archive/product visual language.
 *
 * Hero sits outside <article> so Lamda TOC scopes to the content panel
 * (top aligned with nội dung), not the thumbnail.
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

ob_start();

while ( have_posts() ) :
	the_post();

	$cats      = get_the_category();
	$primary   = ! empty( $cats[0] ) ? $cats[0] : null;
	$date_disp = get_the_date();
	$date_iso  = get_the_date( DATE_W3C );
	$thumb     = get_the_post_thumbnail_url( get_the_ID(), 'large' );
	?>
	<div class="kjs-single-post">
		<div class="kjs-single-post__hero<?php echo $thumb ? ' has-thumb' : ''; ?>">
			<?php if ( $thumb ) : ?>
				<figure class="kjs-single-post__media">
					<img
						src="<?php echo esc_url( $thumb ); ?>"
						alt="<?php echo esc_attr( get_the_title() ); ?>"
						class="kjs-single-post__img"
						loading="eager"
						decoding="async"
					>
				</figure>
			<?php endif; ?>

			<header class="kjs-single-post__header p-6">
				<?php if ( $primary ) : ?>
					<a class="kjs-single-post__cat" href="<?php echo esc_url( get_category_link( $primary->term_id ) ); ?>">
						<?php echo esc_html( $primary->name ); ?>
					</a>
				<?php endif; ?>

				<h1 class="kjs-single-post__title font-serif"><?php the_title(); ?></h1>

				<div class="kjs-single-post__meta">
					<span class="kjs-single-post__date inline-flex items-center gap-2">
						<i data-lucide="calendar-days" class="w-3.5 h-3.5 text-burgundy shrink-0" aria-hidden="true"></i>
						<time datetime="<?php echo esc_attr( $date_iso ); ?>"><?php echo esc_html( $date_disp ); ?></time>
					</span>
				</div>
			</header>
		</div>

		<article <?php post_class( 'kjs-single-post__article article-inner' ); ?>>
			<div class="kjs-single-post__panel">
				<div class="kjs-article-content entry-content">
					<?php the_content(); ?>
				</div>
			</div>
		</article>

		<?php
		$related_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 4,
			'post__not_in'        => array( get_the_ID() ),
			'ignore_sticky_posts' => 1,
			'orderby'             => 'date',
			'order'               => 'DESC',
		);
		if ( $primary ) {
			$related_args['cat'] = (int) $primary->term_id;
		}
		$related = new WP_Query( $related_args );
		if ( $related->have_posts() ) :
			?>
			<section class="kjs-single-post__related" aria-labelledby="kjs-related-heading">
				<div class="kjs-single-post__related-head">
					<div class="kjs-single-post__eyebrow">
						<span class="kjs-single-post__rule"></span>
						<span><?php echo esc_html__( 'Đọc thêm', 'korean-jujube-story' ); ?></span>
					</div>
					<h2 id="kjs-related-heading" class="kjs-single-post__related-title font-serif">
						<?php echo esc_html__( 'Bài viết liên quan', 'korean-jujube-story' ); ?>
					</h2>
				</div>
				<div class="kjs-post-archive__grid">
					<?php
					while ( $related->have_posts() ) :
						$related->the_post();
						get_template_part( 'template-parts/content', 'post-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

$single_html = ob_get_clean();
?>

<div class="kjs-desktop">
	<div class="kjs-post-shell">
		<?php echo $single_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>

<div class="kjs-mobile">
	<div class="kjs-mobile-shell">
		<?php get_template_part( 'template-parts/mobile', 'header' ); ?>
		<main id="mobile-scroll-area" class="flex-1 overflow-y-auto no-scrollbar">
			<div class="kjs-post-shell kjs-post-shell--mobile px-4 pt-5 pb-6">
				<?php echo $single_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<?php get_template_part( 'template-parts/mobile', 'footer' ); ?>
		</main>
		<?php get_template_part( 'template-parts/mobile', 'overlays' ); ?>
	</div>
</div>

<?php
get_footer();
