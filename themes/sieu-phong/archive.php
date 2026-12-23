<?php
/**
 * Archive.
 *
 * @package Sieu_Phong
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="sp-page"><div class="container">
	<h1 class="entry-title"><?php the_archive_title(); ?></h1>
	<?php if ( have_posts() ) : ?>
		<div class="sp-archive-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class(); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="entry-content"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php endif; ?>
</div></main>
<?php
get_footer();
