<?php
/**
 * Fallback index.
 *
 * @package Sieu_Phong_Shop
 */

get_header();
?>
<main class="section"><div class="container">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?>>
				<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
				<?php the_excerpt(); ?>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p>Không có nội dung.</p>
	<?php endif; ?>
</div></main>
<?php
get_footer();
