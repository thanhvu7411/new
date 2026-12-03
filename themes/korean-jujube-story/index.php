<?php
/**
 * Fallback index — same desktop/mobile chrome as homepage.
 *
 * @package Korean_Jujube_Story
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>

<div class="kjs-desktop">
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
</div>

<div class="kjs-mobile">
	<div class="kjs-mobile-shell">
		<?php get_template_part( 'template-parts/mobile', 'header' ); ?>
		<main id="mobile-scroll-area" class="flex-1 overflow-y-auto no-scrollbar pb-24">
			<section class="px-4 pt-5 pb-6 space-y-8">
				<?php
				rewind_posts();
				if ( have_posts() ) :
					while ( have_posts() ) :
						the_post();
						?>
						<article <?php post_class(); ?>>
							<h1 class="font-serif text-2xl text-burgundy mb-3"><?php the_title(); ?></h1>
							<div class="prose prose-sm max-w-none text-stone-700"><?php the_content(); ?></div>
						</article>
						<?php
					endwhile;
				else :
					?>
					<p><?php esc_html_e( 'Chưa có nội dung.', 'korean-jujube-story' ); ?></p>
				<?php endif; ?>
			</section>
			<?php get_template_part( 'template-parts/mobile', 'footer' ); ?>
		</main>
		<?php get_template_part( 'template-parts/mobile', 'overlays' ); ?>
	</div>
</div>

<?php
get_footer();
