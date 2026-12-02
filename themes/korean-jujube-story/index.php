<?php
/**
 * Fallback index.
 *
 * @package Korean_Jujube_Story
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main class="max-w-3xl mx-auto px-4 py-12">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class( 'mb-10' ); ?>>
				<h1 class="font-serif text-3xl text-burgundy mb-4"><?php the_title(); ?></h1>
				<div class="prose"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Chưa có nội dung.', 'korean-jujube-story' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
