<?php
/**
 * Footer — dual footers/modals on homepage, simple footer elsewhere.
 *
 * @package Korean_Jujube_Story
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<?php if ( is_page_template( 'page-templates/homepage.php' ) ) : ?>
	<?php get_template_part( 'template-parts/shared', 'b2b-modal' ); ?>

	<div class="kjs-desktop">
		<?php get_template_part( 'template-parts/desktop', 'footer' ); ?>
		<?php get_template_part( 'template-parts/desktop', 'modals' ); ?>
	</div>
<?php else : ?>
	<footer id="footer" class="bg-burgundy-dark text-cream-light border-t-4 border-champagne mt-12">
		<div class="max-w-7xl mx-auto px-4 py-10 text-sm text-cream/80">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
		</div>
	</footer>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
