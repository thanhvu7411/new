<?php
/**
 * Single post.
 *
 * @package Sieu_Phong_Shop
 */

get_header();
?>
<main class="section"><div class="container sps-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<h1><?php the_title(); ?></h1>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="sps-page-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
		<?php endif; ?>
		<div class="sps-page-content"><?php the_content(); ?></div>
	<?php endwhile; ?>
</div></main>
<?php
get_footer();
