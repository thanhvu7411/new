<?php
/**
 * Shared post archive markup (category / tag / blog / fallback).
 *
 * @package Korean_Jujube_Story
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = get_the_archive_title();
if ( is_home() && ! is_front_page() ) {
	$posts_page_id = (int) get_option( 'page_for_posts' );
	$title         = $posts_page_id ? get_the_title( $posts_page_id ) : __( 'Tin tức', 'korean-jujube-story' );
} elseif ( is_category() || is_tag() || is_tax() ) {
	$title = single_term_title( '', false );
} elseif ( is_home() || is_front_page() ) {
	$title = __( 'Tin tức', 'korean-jujube-story' );
}

$description = get_the_archive_description();
if ( ! $description && is_home() && ! is_front_page() ) {
	$posts_page_id = (int) get_option( 'page_for_posts' );
	if ( $posts_page_id ) {
		$description = get_post_field( 'post_content', $posts_page_id );
	}
}

$eyebrow = is_category()
	? __( 'Danh mục bài viết', 'korean-jujube-story' )
	: __( 'Chia sẻ & kiến thức', 'korean-jujube-story' );
?>
<section class="kjs-post-archive">
	<header class="kjs-post-archive__header p-6">
		<div class="kjs-post-archive__intro">
			<div class="kjs-post-archive__eyebrow">
				<span class="kjs-post-archive__rule"></span>
				<span><?php echo esc_html( $eyebrow ); ?></span>
			</div>
			<h1 class="kjs-post-archive__title font-serif"><?php echo esc_html( wp_strip_all_tags( $title ) ); ?></h1>
			<?php if ( $description ) : ?>
				<div class="kjs-post-archive__desc">
					<?php echo wp_kses_post( $description ); ?>
				</div>
			<?php endif; ?>
		</div>
	</header>

	<div class="kjs-post-archive__loop" data-kjs-post-loop>
		<?php if ( have_posts() ) : ?>
			<div class="kjs-post-archive__grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'post-card' );
				endwhile;
				?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => '&lsaquo;',
					'next_text' => '&rsaquo;',
					'class'     => 'kjs-post-pagination',
				)
			);
			?>
		<?php else : ?>
			<p class="kjs-post-archive__empty"><?php esc_html_e( 'Chưa có bài viết trong mục này.', 'korean-jujube-story' ); ?></p>
		<?php endif; ?>
	</div>
</section>
