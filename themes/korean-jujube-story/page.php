<?php
/**
 * Default page template.
 *
 * @package Korean_Jujube_Story
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main class="max-w-3xl mx-auto px-4 py-12">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<article <?php post_class(); ?>>
			<h1 class="font-serif text-3xl text-burgundy mb-4"><?php the_title(); ?></h1>
			<div class="prose max-w-none"><?php the_content(); ?></div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
